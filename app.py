import json
import os
import random
import threading
from collections import deque, Counter

import cv2
import numpy as np
import face_recognition
from flask import Flask, jsonify, request

app = Flask(__name__)

# ============================================================
# PENGATURAN
# ============================================================

KNOWN_FACES_DIR = "known_faces"

# --- Pengenalan wajah -------------------------------------------------
# Pengenalan awal tetap ketat (aman).
MATCH_TOLERANCE = 0.50
# Setelah identitas terkunci, pencocokan sedikit lebih longgar
# (wajah sedang membuka mulut / menoleh). Standar library: 0.60.
LOCKED_TOLERANCE = 0.60

UPSAMPLE = 1
BLUR_THRESHOLD = 12.0

IDENTITY_WINDOW = 5
MIN_SAMPLES = 3

# Frame berturut-turut tidak cocok sebelum "Wajah tidak dikenali"
UNKNOWN_FRAMES = 3
# Saat challenge berjalan, identitas dicek tiap beberapa frame saja
# (supaya respons lebih cepat), jadi jumlah ini dihitung per pengecekan.
LOCKED_UNKNOWN_FRAMES = 5
IDENTITY_CHECK_EVERY = 3

# --- Pilihan challenge ------------------------------------------------
# Pilihan: "mouth" (buka mulut), "blink" (kedip), "turn" (nengok)
# "mouth" paling mudah & tahan terhadap koneksi/proses yang lambat.
CHALLENGE_ADMIN = ("mouth",)            # verifikasi login admin
CHALLENGE_NORMAL = ("blink", "mouth")   # deteksi wajah biasa (/detect)
ENROLL_CHALLENGES = ("mouth", "blink")  # pendaftaran wajah admin

CHALLENGE_LABELS = {
    "blink": "Kedipkan mata",
    "mouth": "Buka mulut",
    "turn": "Tengok sedikit ke samping",
}

# --- Buka mulut -------------------------------------------------------
# Rasio bukaan bibir bagian dalam terhadap lebar mulut.
# Mulut tertutup sekitar 0.00-0.06. Turunkan (mis. 0.20) agar lebih mudah.
MOUTH_OPEN_THRESHOLD = 0.25
MOUTH_HOLD_FRAMES = 2

# --- Kedip ------------------------------------------------------------
BLINK_RATIO = 0.80
MAX_CLOSED_FRAMES = 18

# --- Nengok (opsional) ------------------------------------------------
TURN_THRESHOLD = 0.15
TURN_HOLD_FRAMES = 2

# Wajah dianggap "lurus" jika |yaw| di bawah ini
FRONTAL_YAW = 0.10
# Konfirmasi akhir: wajah lurus & cocok ketat sebanyak ini
CONFIRM_FRAMES = 2

# True = cetak nilai challenge di terminal (untuk menyetel ambang)
DEBUG_CHALLENGE = False

CHALLENGE_TIMEOUT = 30.0
FACE_LOST_RESET = 3.0
FACE_LOST_RESET_TURN = 8.0

# --- Pendaftaran wajah admin -----------------------------------------
ENROLL_TIMEOUT = 60.0
ENROLL_READY_FRAMES = 3
ENROLL_CAPTURES = 3
ENROLL_JITTERS = 2
ENROLL_MISMATCH_FRAMES = 5

for _group in (CHALLENGE_ADMIN, CHALLENGE_NORMAL, ENROLL_CHALLENGES):
    for _kind in _group:
        if _kind not in CHALLENGE_LABELS:
            raise ValueError(f"Challenge tidak dikenal: {_kind}")

lock = threading.Lock()

# ============================================================
# DATA WAJAH YANG SUDAH TERDAFTAR
# ============================================================

known_encodings = []
known_names = []


def load_known_faces():
    global known_encodings, known_names

    encodings = []
    names = []

    if not os.path.isdir(KNOWN_FACES_DIR):
        os.makedirs(KNOWN_FACES_DIR, exist_ok=True)

    for filename in os.listdir(KNOWN_FACES_DIR):
        path = os.path.join(KNOWN_FACES_DIR, filename)

        if not filename.lower().endswith((".jpg", ".jpeg", ".png")):
            continue

        image = face_recognition.load_image_file(path)
        found = face_recognition.face_encodings(image)

        if not found:
            print(f"Wajah tidak ditemukan: {filename}")
            continue

        encodings.append(found[0])
        names.append(os.path.splitext(filename)[0])

    with lock:
        known_encodings = encodings
        known_names = names

    print(f"Jumlah wajah dikenal: {len(known_names)}")


# ============================================================
# SESSION
# ============================================================

class ChallengeState:
    """Status satu challenge yang sedang berjalan."""

    def start_challenge(self):
        self.blink_target = 1
        self.blink_count = 0
        self.closed_frames = 0
        self.eye_open_reference = None

        self.mouth_hold = 0

        self.turn_hold = 0
        self.turn_direction = random.choice(["right", "left"])


class Session(ChallengeState):
    def __init__(self, admin_mode=False):
        self.admin_mode = admin_mode
        self.reset_challenge()

    def reset_challenge(self):
        self.started_at = None
        self.stage = "recognition"   # recognition -> challenge -> confirm -> granted

        self.identity_history = deque(maxlen=IDENTITY_WINDOW)
        self.locked_name = None
        self.identity_frame = 0
        self.frame_counter = 0
        self.unknown_streak = 0

        self.challenges = list(
            CHALLENGE_ADMIN if self.admin_mode else CHALLENGE_NORMAL
        )
        self.challenge_index = 0
        self.confirm_count = 0

        self.last_face_time = None
        self.start_challenge()


class EnrollSession(ChallengeState):
    def __init__(self):
        self.reset()

    def reset(self):
        self.started_at = None
        self.stage = "position"      # position -> challenge -> capture

        self.reference = None
        self.ready_frames = 0
        self.mismatch_streak = 0
        self.frame_counter = 0

        self.challenges = list(ENROLL_CHALLENGES)
        self.challenge_index = 0

        self.captures = []
        self.last_face_time = None
        self.start_challenge()


S = Session()
ADMIN_S = Session(admin_mode=True)
ENROLL = EnrollSession()


# ============================================================
# FUNGSI BANTUAN
# ============================================================

def sharpness(image):
    return cv2.Laplacian(image, cv2.CV_64F).var()


def eye_aspect_ratio(eye):
    points = np.array(eye, dtype=np.float64)

    vertical_1 = np.linalg.norm(points[1] - points[5])
    vertical_2 = np.linalg.norm(points[2] - points[4])
    horizontal = np.linalg.norm(points[0] - points[3])

    if horizontal == 0:
        return 0

    return (vertical_1 + vertical_2) / (2.0 * horizontal)


def mouth_open_ratio(landmarks):
    """
    Rasio bukaan mulut = rata-rata jarak vertikal bibir bagian dalam
    dibagi lebar mulut. Mulut tertutup ~0, terbuka lebar > 0.3.
    """
    top = np.array(landmarks["top_lip"], dtype=np.float64)
    bottom = np.array(landmarks["bottom_lip"], dtype=np.float64)

    # Pasangan titik bibir dalam atas-bawah (dlib 61-67, 62-66, 63-65)
    gaps = [
        np.linalg.norm(top[10] - bottom[8]),
        np.linalg.norm(top[9] - bottom[9]),
        np.linalg.norm(top[8] - bottom[10]),
    ]

    width = np.linalg.norm(top[0] - top[6])

    if width == 0:
        return 0.0

    return float(np.mean(gaps) / width)


def head_yaw(landmarks):
    """
    Perkiraan arah hadap kepala.
    Negatif = menoleh ke kanan pengguna, positif = ke kiri pengguna
    (gambar dari kamera TIDAK dimirror).
    """
    nose_x = np.mean(
        np.array(landmarks["nose_tip"], dtype=np.float64)[:, 0]
    )

    left_center = np.mean(
        np.array(landmarks["left_eye"], dtype=np.float64), axis=0
    )
    right_center = np.mean(
        np.array(landmarks["right_eye"], dtype=np.float64), axis=0
    )

    eye_distance = np.linalg.norm(right_center - left_center)
    eye_mid_x = (left_center[0] + right_center[0]) / 2.0

    eye_yaw = 0.0
    if eye_distance > 0:
        eye_yaw = (nose_x - eye_mid_x) / eye_distance

    jaw = np.array(landmarks["chin"], dtype=np.float64)
    jaw_left = jaw[0][0]
    jaw_right = jaw[-1][0]
    jaw_width = jaw_right - jaw_left

    jaw_yaw = 0.0
    if jaw_width > 0:
        jaw_mid_x = (jaw_left + jaw_right) / 2.0
        jaw_yaw = (nose_x - jaw_mid_x) / jaw_width * 2.0

    return float((eye_yaw + jaw_yaw) / 2.0)


def norm_box(location, width, height):
    top, right, bottom, left = location

    return {
        "top": int(top / height * 1000),
        "right": int(right / width * 1000),
        "bottom": int(bottom / height * 1000),
        "left": int(left / width * 1000),
    }


def update_blink(session, landmarks):
    """Hitung kedipan. Mengembalikan True jika target kedipan tercapai."""
    left_eye = eye_aspect_ratio(landmarks["left_eye"])
    right_eye = eye_aspect_ratio(landmarks["right_eye"])
    eye_value = (left_eye + right_eye) / 2.0

    if eye_value > 0:
        if session.eye_open_reference is None:
            session.eye_open_reference = eye_value
        else:
            session.eye_open_reference = max(
                session.eye_open_reference,
                eye_value,
            )

    if session.eye_open_reference is None:
        return False

    threshold = session.eye_open_reference * BLINK_RATIO

    if eye_value < threshold:
        session.closed_frames += 1
    else:
        if 1 <= session.closed_frames <= MAX_CLOSED_FRAMES:
            session.blink_count += 1
        session.closed_frames = 0

    return session.blink_count >= session.blink_target


def turn_passed(direction, yaw):
    if direction == "right":
        return yaw < -TURN_THRESHOLD
    return yaw > TURN_THRESHOLD


def turn_progress(direction, yaw):
    value = -yaw if direction == "right" else yaw
    return round(max(0.0, min(1.0, value / TURN_THRESHOLD)), 2)


def current_kind(session):
    if 0 <= session.challenge_index < len(session.challenges):
        return session.challenges[session.challenge_index]
    return None


def challenge_instruction(session, kind):
    if kind == "blink":
        return "Pejamkan mata sekitar 1 detik, lalu buka kembali."

    if kind == "mouth":
        return "Buka mulut lebar-lebar dan tahan sebentar."

    if kind == "turn":
        side = "kanan" if session.turn_direction == "right" else "kiri"
        return f"Tengok sedikit ke {side}."

    return "Ikuti instruksi di layar."


def run_challenge(session, kind, landmarks):
    """
    Menjalankan satu langkah challenge.
    Mengembalikan (selesai?, data_tambahan_untuk_respons).
    """
    extra = {}

    if kind == "blink":
        done = update_blink(session, landmarks)
        extra["blink_count"] = session.blink_count

    elif kind == "mouth":
        ratio = mouth_open_ratio(landmarks)

        if ratio >= MOUTH_OPEN_THRESHOLD:
            session.mouth_hold += 1
        else:
            session.mouth_hold = max(0, session.mouth_hold - 1)

        done = session.mouth_hold >= MOUTH_HOLD_FRAMES

        extra["mouth_ratio"] = round(ratio, 3)
        extra["challenge_progress"] = round(
            min(1.0, ratio / MOUTH_OPEN_THRESHOLD), 2
        )

        if DEBUG_CHALLENGE:
            print(
                f"[MOUTH] rasio={ratio:.3f} | ambang={MOUTH_OPEN_THRESHOLD} "
                f"| hold={session.mouth_hold}"
            )

    elif kind == "turn":
        yaw = head_yaw(landmarks)

        if turn_passed(session.turn_direction, yaw):
            session.turn_hold += 1
        else:
            session.turn_hold = max(0, session.turn_hold - 1)

        done = session.turn_hold >= TURN_HOLD_FRAMES

        extra["yaw"] = round(yaw, 3)
        extra["challenge_progress"] = turn_progress(
            session.turn_direction, yaw
        )

        if DEBUG_CHALLENGE:
            print(
                f"[YAW] {yaw:+.3f} | arah={session.turn_direction} "
                f"| ambang={TURN_THRESHOLD} | hold={session.turn_hold}"
            )

    else:
        done = True

    return done, extra


def detect_faces(rgb, extra_effort=False):
    """
    Deteksi wajah. Saat challenge berjalan (extra_effort=True) dan wajah
    tidak ditemukan, coba lagi dengan upsample lebih besar.
    """
    locations = face_recognition.face_locations(
        rgb,
        number_of_times_to_upsample=UPSAMPLE,
        model="hog",
    )

    if not locations and extra_effort:
        locations = face_recognition.face_locations(
            rgb,
            number_of_times_to_upsample=UPSAMPLE + 1,
            model="hog",
        )

    return locations


def best_match(encoding, admin_encoding, allowed_names, only_name=None):
    """Mengembalikan (nama, jarak) kandidat terbaik."""
    if admin_encoding is not None:
        reference = np.array(admin_encoding, dtype=np.float64)
        distance = float(
            face_recognition.face_distance([reference], encoding)[0]
        )
        return "admin", distance

    if not known_encodings:
        return None, 1.0

    distances = face_recognition.face_distance(known_encodings, encoding)

    candidates = [
        i for i in range(len(known_names))
        if (allowed_names is None or known_names[i] in allowed_names)
        and (only_name is None or known_names[i] == only_name)
    ]

    if not candidates:
        return None, 1.0

    best = min(candidates, key=lambda i: distances[i])
    return known_names[best], float(distances[best])


# ============================================================
# RESPONS VERIFIKASI
# ============================================================

def build_steps(session):
    steps = [
        {"id": "face", "label": "Posisikan satu wajah di depan kamera"},
        {
            "id": "recognition",
            "label": "Wajah Admin dikenali" if session.admin_mode
            else "Wajah dikenali",
        },
    ]

    for kind in session.challenges:
        steps.append({"id": kind, "label": CHALLENGE_LABELS[kind]})

    return steps


def progress_of(session):
    total = 2 + len(session.challenges)

    if session.stage == "challenge":
        return 2 + session.challenge_index

    if session.stage == "confirm":
        return total - 1

    if session.stage == "granted":
        return total

    return 0


def resp(state, message, instruction="", session=None, **extra):
    result = {
        "state": state,
        "message": message,
        "instruction": instruction,
    }

    if session is not None:
        result["steps"] = build_steps(session)
        result["stage"] = session.stage
        result["progress"] = progress_of(session)

    result.update(extra)
    return result


def deny_unknown(session, face_box):
    if session.admin_mode:
        message = "Wajah tidak dikenali. Anda bukan Admin."
        instruction = (
            "Akses ditolak, wajah tidak terdaftar. "
            "Hanya Admin terdaftar yang dapat melanjutkan."
        )
    else:
        message = "Wajah tidak dikenali."
        instruction = "Wajah Anda tidak terdaftar di sistem."

    return resp(
        "denied",
        message,
        instruction,
        session=session,
        name="unknown",
        face=face_box,
    )


def granted_response(session, name, face_box):
    if session.admin_mode:
        return resp(
            "granted",
            "Verifikasi wajah admin berhasil!",
            "Verifikasi berhasil. Silakan masuk.",
            session=session,
            name=name,
            face=face_box,
        )

    return resp(
        "granted",
        "Verifikasi wajah berhasil.",
        "Verifikasi berhasil.",
        session=session,
        name=name,
        face=face_box,
    )


def decode_frame():
    if not request.data:
        return None

    data = np.frombuffer(request.data, dtype=np.uint8)
    return cv2.imdecode(data, cv2.IMREAD_COLOR)


# ============================================================
# ANALISIS WAJAH (VERIFIKASI)
# ============================================================

def analyze(frame, session=S, allowed_names=None, admin_encoding=None):
    with lock:

        if frame is None:
            return resp(
                "denied",
                "Gambar kamera tidak dapat dibaca.",
                "Periksa kamera Anda dan coba kembali.",
                session=session,
            )

        now = cv2.getTickCount() / cv2.getTickFrequency()

        if session.started_at is None:
            session.started_at = now

        if now - session.started_at > CHALLENGE_TIMEOUT:
            session.reset_challenge()

            return resp(
                "denied",
                "Waktu verifikasi habis.",
                "Silakan mulai kembali dan ikuti instruksi dengan santai.",
                session=session,
            )

        height, width = frame.shape[:2]
        rgb = cv2.cvtColor(frame, cv2.COLOR_BGR2RGB)

        locked = session.locked_name is not None
        kind = current_kind(session)

        locations = detect_faces(rgb, extra_effort=locked)

        # ----------------------------------------------------
        # WAJAH TIDAK TERDETEKSI
        # ----------------------------------------------------

        if len(locations) == 0:

            if session.last_face_time is None:
                session.last_face_time = now

            turning = session.stage == "challenge" and kind == "turn"

            lost_limit = FACE_LOST_RESET_TURN if turning else FACE_LOST_RESET

            if now - session.last_face_time > lost_limit:
                session.reset_challenge()

            if turning:
                instruction = (
                    "Menoleh sedikit saja, lalu tetap jaga wajah "
                    "terlihat di kamera."
                )
            else:
                instruction = (
                    "Posisikan seluruh wajah di tengah kamera, hadapkan ke "
                    "kamera, dan pastikan pencahayaan cukup."
                )

            return resp(
                "waiting",
                "Wajah belum terlihat oleh kamera.",
                instruction,
                session=session,
            )

        # ----------------------------------------------------
        # LEBIH DARI SATU WAJAH
        # ----------------------------------------------------

        if len(locations) > 1:
            return resp(
                "waiting",
                "Ada lebih dari satu wajah di kamera.",
                "Pastikan hanya wajah Anda yang terlihat di kamera.",
                session=session,
            )

        session.last_face_time = now

        face_box = norm_box(locations[0], width, height)

        # ----------------------------------------------------
        # IDENTITAS
        # Pengenalan awal: tiap frame (ketat).
        # Saat challenge: dicek tiap beberapa frame supaya cepat,
        # dan selalu dicek saat konfirmasi akhir.
        # ----------------------------------------------------

        session.frame_counter += 1

        need_identity = (
            not locked
            or session.stage == "confirm"
            or session.frame_counter % IDENTITY_CHECK_EVERY == 0
        )

        strict_ok = False
        name = session.locked_name

        if need_identity:

            encodings = face_recognition.face_encodings(
                rgb,
                locations,
                num_jitters=1,
                model="small",
            )

            if not encodings:
                return resp(
                    "waiting",
                    "Wajah terlihat, tetapi belum dapat diproses.",
                    "Hadapkan wajah ke kamera, jangan bergerak, dan pastikan pencahayaan cukup.",
                    session=session,
                    face=face_box,
                )

            encoding = encodings[0]

            if not locked:

                name, distance = best_match(
                    encoding,
                    admin_encoding,
                    allowed_names,
                )

                matched = name is not None and distance < MATCH_TOLERANCE

                session.identity_history.append(
                    name if matched else "unknown"
                )

                if not matched:
                    session.unknown_streak += 1

                    if session.unknown_streak >= UNKNOWN_FRAMES:
                        return deny_unknown(session, face_box)

                    return resp(
                        "processing",
                        "Sedang mengenali wajah...",
                        "Hadapkan wajah ke kamera dan pastikan wajah terlihat jelas.",
                        session=session,
                        name="unknown",
                        face=face_box,
                    )

                session.unknown_streak = 0

                if (
                    Counter(session.identity_history).get(name, 0)
                    < MIN_SAMPLES
                ):
                    return resp(
                        "processing",
                        "Sedang mengenali wajah...",
                        "Hadapkan wajah ke kamera dan pastikan wajah terlihat jelas.",
                        session=session,
                        name="unknown",
                        face=face_box,
                    )

                # Kunci identitas, mulai challenge pertama
                session.locked_name = name
                session.stage = "challenge"
                session.challenge_index = 0
                session.start_challenge()
                strict_ok = True

            else:

                _, distance = best_match(
                    encoding,
                    admin_encoding,
                    allowed_names,
                    only_name=name,
                )

                strict_ok = distance < MATCH_TOLERANCE

                if distance < LOCKED_TOLERANCE:
                    session.unknown_streak = 0
                else:
                    session.unknown_streak += 1

                    if session.unknown_streak >= LOCKED_UNKNOWN_FRAMES:
                        session.reset_challenge()
                        session.unknown_streak = UNKNOWN_FRAMES
                        return deny_unknown(session, face_box)

        session.identity_frame += 1

        # ----------------------------------------------------
        # SUDAH BERHASIL SEBELUMNYA
        # ----------------------------------------------------

        if session.stage == "granted":
            return granted_response(session, name, face_box)

        # ----------------------------------------------------
        # LANDMARK (MATA, MULUT, KEPALA)
        # ----------------------------------------------------

        landmarks_list = face_recognition.face_landmarks(rgb, locations)

        if not landmarks_list:
            return resp(
                "processing",
                "Wajah dikenali, tetapi bagian wajah belum terbaca jelas.",
                "Hadapkan wajah ke kamera dan pastikan seluruh wajah terlihat.",
                session=session,
                name=name,
                face=face_box,
            )

        landmarks = landmarks_list[0]

        # ====================================================
        # CHALLENGE
        # ====================================================

        if session.stage == "challenge":

            kind = current_kind(session)

            done, extra = run_challenge(session, kind, landmarks)

            if done:
                session.challenge_index += 1

                # Semua challenge selesai -> konfirmasi akhir
                if session.challenge_index >= len(session.challenges):
                    session.stage = "confirm"
                    session.confirm_count = 0

                    return resp(
                        "processing",
                        "Gerakan terdeteksi.",
                        "Tutup mulut dan hadapkan wajah lurus ke kamera, tahan sebentar.",
                        session=session,
                        name=name,
                        face=face_box,
                    )

                # Lanjut ke challenge berikutnya
                session.start_challenge()
                next_kind = current_kind(session)

                return resp(
                    "processing",
                    "Gerakan terdeteksi.",
                    challenge_instruction(session, next_kind),
                    session=session,
                    name=name,
                    face=face_box,
                )

            message = (
                "Wajah Admin berhasil dikenali."
                if session.admin_mode
                else "Wajah berhasil dikenali."
            )

            return resp(
                "processing",
                message,
                challenge_instruction(session, kind),
                session=session,
                name=name,
                face=face_box,
                **extra,
            )

        # ====================================================
        # KONFIRMASI AKHIR: WAJAH LURUS + COCOK KETAT
        # ====================================================

        if session.stage == "confirm":

            yaw = head_yaw(landmarks)
            frontal = abs(yaw) < FRONTAL_YAW

            if frontal and strict_ok:
                session.confirm_count += 1

            if session.confirm_count >= CONFIRM_FRAMES:
                session.stage = "granted"
                return granted_response(session, name, face_box)

            return resp(
                "processing",
                "Memastikan identitas...",
                "Tutup mulut dan hadapkan wajah lurus ke kamera, tahan sebentar.",
                session=session,
                name=name,
                face=face_box,
            )

        return resp(
            "processing",
            "Sedang memverifikasi wajah...",
            "Pertahankan posisi wajah di depan kamera.",
            session=session,
            name=name,
            face=face_box,
        )


# ============================================================
# PENDAFTARAN WAJAH ADMIN (DENGAN CHALLENGE)
# ============================================================

def enroll_steps(session):
    steps = [{"id": "position", "label": "Posisikan wajah lurus ke kamera"}]

    for kind in session.challenges:
        steps.append({"id": kind, "label": CHALLENGE_LABELS[kind]})

    steps.append({"id": "capture", "label": "Pengambilan data wajah"})

    return steps


def enroll_progress(session):
    if session.stage == "challenge":
        return 1 + session.challenge_index

    if session.stage == "capture":
        return 1 + len(session.challenges)

    return 0


def enroll_resp(state, message, instruction, session, **extra):
    result = {
        "state": state,
        "message": message,
        "instruction": instruction,
        "steps": enroll_steps(session),
        "stage": session.stage,
        "progress": enroll_progress(session),
    }

    result.update(extra)
    return result


def enroll_distance(session, encoding):
    return float(
        face_recognition.face_distance([session.reference], encoding)[0]
    )


def analyze_enroll(frame, restart=False):
    with lock:
        session = ENROLL

        if restart:
            session.reset()

        if frame is None:
            return enroll_resp(
                "denied",
                "Gambar kamera tidak dapat dibaca.",
                "Periksa kamera Anda dan coba kembali.",
                session,
            )

        now = cv2.getTickCount() / cv2.getTickFrequency()

        if session.started_at is None:
            session.started_at = now

        if now - session.started_at > ENROLL_TIMEOUT:
            session.reset()

            return enroll_resp(
                "denied",
                "Waktu pendaftaran habis.",
                "Silakan mulai kembali dan ikuti instruksi dengan santai.",
                session,
            )

        height, width = frame.shape[:2]
        rgb = cv2.cvtColor(frame, cv2.COLOR_BGR2RGB)

        kind = current_kind(session)

        locations = detect_faces(
            rgb,
            extra_effort=session.stage in ("challenge", "capture"),
        )

        # ----------------------------------------------------
        # WAJAH TIDAK TERDETEKSI
        # ----------------------------------------------------

        if len(locations) == 0:

            if session.last_face_time is None:
                session.last_face_time = now

            turning = session.stage == "challenge" and kind == "turn"

            lost_limit = FACE_LOST_RESET_TURN if turning else FACE_LOST_RESET

            if (
                session.stage != "position"
                and now - session.last_face_time > lost_limit
            ):
                session.reset()

            return enroll_resp(
                "waiting",
                "Wajah belum terlihat oleh kamera.",
                "Posisikan seluruh wajah di tengah kamera dan pastikan pencahayaan cukup.",
                session,
            )

        if len(locations) > 1:
            return enroll_resp(
                "waiting",
                "Ada lebih dari satu wajah di kamera.",
                "Pastikan hanya satu wajah yang terlihat.",
                session,
            )

        session.last_face_time = now

        face_box = norm_box(locations[0], width, height)

        session.frame_counter += 1

        # Encoding hanya dihitung bila perlu (supaya cepat)
        need_encoding = (
            session.stage in ("position", "capture")
            or session.frame_counter % IDENTITY_CHECK_EVERY == 0
        )

        encoding = None

        if need_encoding:
            encodings = face_recognition.face_encodings(
                rgb,
                locations,
                num_jitters=1,
                model="small",
            )

            if not encodings:
                return enroll_resp(
                    "waiting",
                    "Wajah terlihat, tetapi belum dapat diproses.",
                    "Hadapkan wajah ke kamera dan pastikan pencahayaan cukup.",
                    session,
                    face=face_box,
                )

            encoding = encodings[0]

        landmarks_list = face_recognition.face_landmarks(rgb, locations)

        if not landmarks_list:
            return enroll_resp(
                "waiting",
                "Wajah terlihat, tetapi bagian wajah belum terbaca.",
                "Hadapkan wajah ke kamera dan pastikan seluruh wajah terlihat.",
                session,
                face=face_box,
            )

        landmarks = landmarks_list[0]
        yaw = head_yaw(landmarks)
        frontal = abs(yaw) < FRONTAL_YAW

        top, right, bottom, left = locations[0]
        crop = frame[max(top, 0):bottom, max(left, 0):right]
        sharp_ok = crop.size > 0 and sharpness(crop) >= BLUR_THRESHOLD

        # ----------------------------------------------------
        # TAHAP 1: POSISI WAJAH
        # ----------------------------------------------------

        if session.stage == "position":

            if frontal and sharp_ok:
                if (
                    session.reference is None
                    or enroll_distance(session, encoding) >= MATCH_TOLERANCE
                ):
                    session.reference = encoding
                    session.ready_frames = 1
                else:
                    session.ready_frames += 1
            else:
                session.ready_frames = 0

            if session.ready_frames >= ENROLL_READY_FRAMES:
                session.stage = "challenge"
                session.challenge_index = 0
                session.mismatch_streak = 0
                session.start_challenge()

                return enroll_resp(
                    "processing",
                    "Posisi wajah sudah bagus.",
                    challenge_instruction(session, current_kind(session)),
                    session,
                    face=face_box,
                )

            if not frontal:
                instruction = "Hadapkan wajah lurus ke kamera."
            elif not sharp_ok:
                instruction = "Gambar buram. Diam sejenak dan pastikan pencahayaan cukup."
            else:
                instruction = "Tahan posisi wajah."

            return enroll_resp(
                "processing",
                "Wajah terdeteksi.",
                instruction,
                session,
                face=face_box,
            )

        # ----------------------------------------------------
        # PASTIKAN ORANG YANG SAMA SELAMA PENDAFTARAN
        # ----------------------------------------------------

        distance = None

        if encoding is not None:
            distance = enroll_distance(session, encoding)

            if distance < LOCKED_TOLERANCE:
                session.mismatch_streak = 0
            else:
                session.mismatch_streak += 1

                if session.mismatch_streak >= ENROLL_MISMATCH_FRAMES:
                    session.reset()

                    return enroll_resp(
                        "denied",
                        "Wajah berubah selama pendaftaran.",
                        "Mulai kembali dan pastikan hanya satu orang yang mendaftar.",
                        session,
                        face=face_box,
                    )

        # ----------------------------------------------------
        # TAHAP 2: CHALLENGE
        # ----------------------------------------------------

        if session.stage == "challenge":

            kind = current_kind(session)

            done, extra = run_challenge(session, kind, landmarks)

            if done:
                session.challenge_index += 1

                if session.challenge_index >= len(session.challenges):
                    session.stage = "capture"
                    session.captures = []

                    return enroll_resp(
                        "processing",
                        "Gerakan terdeteksi.",
                        "Bagus! Tutup mulut dan hadapkan wajah lurus ke kamera, lalu tahan.",
                        session,
                        face=face_box,
                    )

                session.start_challenge()

                return enroll_resp(
                    "processing",
                    "Gerakan terdeteksi.",
                    challenge_instruction(session, current_kind(session)),
                    session,
                    face=face_box,
                )

            return enroll_resp(
                "processing",
                "Wajah terdeteksi.",
                challenge_instruction(session, kind),
                session,
                face=face_box,
                **extra,
            )

        # ----------------------------------------------------
        # TAHAP 3: AMBIL DATA WAJAH (LURUS, JELAS, SAMA ORANG)
        # ----------------------------------------------------

        if session.stage == "capture":

            if (
                frontal
                and sharp_ok
                and distance is not None
                and distance < MATCH_TOLERANCE
            ):

                good = face_recognition.face_encodings(
                    rgb,
                    locations,
                    num_jitters=ENROLL_JITTERS,
                    model="small",
                )

                if good:
                    session.captures.append(good[0])

            if len(session.captures) >= ENROLL_CAPTURES:

                final_encoding = np.mean(session.captures, axis=0)

                result = enroll_resp(
                    "granted",
                    "Wajah berhasil didaftarkan.",
                    "Pendaftaran selesai.",
                    session,
                    face=face_box,
                    encoding=final_encoding.tolist(),
                    progress=2 + len(session.challenges),
                )

                session.reset()
                return result

            return enroll_resp(
                "processing",
                "Mengambil data wajah "
                f"({len(session.captures)}/{ENROLL_CAPTURES})...",
                "Hadapkan wajah lurus ke kamera dan tahan.",
                session,
                face=face_box,
            )

        session.reset()

        return enroll_resp(
            "waiting",
            "Memulai ulang pendaftaran.",
            "Posisikan wajah di depan kamera.",
            session,
        )


# ============================================================
# DETEKSI WAJAH BIASA
# ============================================================

@app.route("/detect", methods=["POST"])
def detect():

    frame = decode_frame()

    if frame is None:
        return jsonify({
            "state": "denied",
            "message": "Gambar kamera tidak ditemukan.",
        }), 400

    result = analyze(frame, S)

    return jsonify(result)


# ============================================================
# PENDAFTARAN WAJAH ADMIN (SATU FOTO, VERSI LAMA)
# ============================================================

@app.route("/admin/enroll", methods=["POST"])
def admin_enroll():

    frame = decode_frame()

    if frame is None:
        return jsonify({
            "success": False,
            "message": "Gambar kamera tidak ditemukan.",
        }), 400

    rgb = cv2.cvtColor(frame, cv2.COLOR_BGR2RGB)

    locations = face_recognition.face_locations(
        rgb,
        number_of_times_to_upsample=UPSAMPLE,
        model="hog",
    )

    if len(locations) == 0:
        return jsonify({
            "success": False,
            "message": "Wajah belum terlihat. Posisikan wajah di tengah kamera dan pastikan pencahayaan cukup.",
        }), 422

    if len(locations) > 1:
        return jsonify({
            "success": False,
            "message": "Ada lebih dari satu wajah di kamera. Pastikan hanya satu wajah terlihat.",
        }), 422

    top, right, bottom, left = locations[0]

    crop = frame[top:bottom, left:right]

    if crop.size == 0:
        return jsonify({
            "success": False,
            "message": "Gambar wajah tidak valid. Silakan coba kembali.",
        }), 422

    if sharpness(crop) < BLUR_THRESHOLD:
        return jsonify({
            "success": False,
            "message": "Gambar wajah buram. Diam sejenak dan pastikan pencahayaan cukup.",
        }), 422

    encodings = face_recognition.face_encodings(
        rgb,
        locations,
        num_jitters=2,
        model="small",
    )

    if not encodings:
        return jsonify({
            "success": False,
            "message": "Wajah belum dapat diproses. Coba posisikan wajah lebih jelas di depan kamera.",
        }), 422

    return jsonify({
        "success": True,
        "message": "Wajah berhasil didaftarkan.",
        "encoding": encodings[0].tolist(),
    })


# ============================================================
# PENDAFTARAN WAJAH ADMIN (DENGAN CHALLENGE)
# ============================================================

@app.route("/admin/enroll/detect", methods=["POST"])
def admin_enroll_detect():

    frame = decode_frame()

    if frame is None:
        return jsonify({
            "state": "denied",
            "message": "Gambar kamera tidak ditemukan.",
        }), 400

    restart = request.args.get("restart") == "1"

    return jsonify(analyze_enroll(frame, restart=restart))


@app.route("/admin/enroll/reset", methods=["POST"])
def admin_enroll_reset():

    with lock:
        ENROLL.reset()

    return jsonify({
        "success": True,
        "message": "Sesi pendaftaran wajah berhasil direset.",
    })


# ============================================================
# VERIFIKASI WAJAH ADMIN
# ============================================================

@app.route("/admin/detect", methods=["POST"])
def admin_detect():

    frame = decode_frame()

    if frame is None:
        return jsonify({
            "state": "denied",
            "message": "Gambar kamera tidak ditemukan.",
        }), 400

    encoding_header = request.headers.get(
        "X-Admin-Encoding",
        "",
    )

    if not encoding_header:
        return jsonify({
            "state": "denied",
            "message": "Data wajah admin tidak ditemukan.",
        }), 400

    try:

        admin_encoding = np.array(
            json.loads(encoding_header),
            dtype=np.float64,
        )

        if admin_encoding.shape != (128,):
            raise ValueError("Encoding wajah tidak valid.")

    except Exception:

        return jsonify({
            "state": "denied",
            "message": "Data encoding wajah admin tidak valid.",
        }), 400

    result = analyze(
        frame,
        ADMIN_S,
        allowed_names=["admin"],
        admin_encoding=admin_encoding,
    )

    return jsonify(result)


# ============================================================
# RESET VERIFIKASI ADMIN
# ============================================================

@app.route("/admin/reset", methods=["POST"])
def admin_reset():

    with lock:
        ADMIN_S.reset_challenge()

    return jsonify({
        "success": True,
        "message": "Sesi verifikasi admin berhasil direset.",
    })


# ============================================================
# RESET DETEKSI BIASA
# ============================================================

@app.route("/reset", methods=["POST"])
def reset():

    with lock:
        S.reset_challenge()

    return jsonify({
        "success": True,
        "message": "Sesi deteksi berhasil direset.",
    })


# ============================================================
# RELOAD DATA WAJAH
# ============================================================

@app.route("/reload", methods=["POST"])
def reload_faces():

    try:

        load_known_faces()

        return jsonify({
            "success": True,
            "message": "Data wajah berhasil dimuat ulang.",
            "count": len(known_names),
        })

    except Exception as error:

        print("Gagal memuat wajah:", error)

        return jsonify({
            "success": False,
            "message": "Gagal memuat data wajah.",
        }), 500


# ============================================================
# MENJALANKAN SERVER
# ============================================================

if __name__ == "__main__":

    load_known_faces()

    print("Server berjalan. Buka http://127.0.0.1:5000")

    app.run(
        host="127.0.0.1",
        port=5000,
        debug=False,
        threaded=True,
    )