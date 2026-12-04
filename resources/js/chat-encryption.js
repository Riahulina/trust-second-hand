const DB_NAME = 'trustmarket-e2ee';
const DB_VERSION = 1;
const STORE_NAME = 'user_keys';

const encoder = new TextEncoder();
const decoder = new TextDecoder();

const HKDF_SALT = encoder.encode('trustmarket-e2ee-hkdf-salt-v1');
const KEY_CONTEXT = 'trustmarket-chat-encryption-v1';

function openKeyDatabase() {
    return new Promise((resolve, reject) => {
        const request = indexedDB.open(DB_NAME, DB_VERSION);

        request.onupgradeneeded = () => {
            const db = request.result;

            if (!db.objectStoreNames.contains(STORE_NAME)) {
                db.createObjectStore(STORE_NAME);
            }
        };

        request.onsuccess = () => resolve(request.result);
        request.onerror = () => reject(request.error);
    });
}

async function getStoredKeys(userId) {
    const db = await openKeyDatabase();

    return new Promise((resolve, reject) => {
        const transaction = db.transaction(STORE_NAME, 'readonly');
        const request = transaction.objectStore(STORE_NAME).get(`user:${userId}`);

        request.onsuccess = () => resolve(request.result ?? null);
        request.onerror = () => reject(request.error);

        transaction.oncomplete = () => db.close();
        transaction.onerror = () => {
            db.close();
            reject(transaction.error);
        };
    });
}

async function saveStoredKeys(userId, keyRecord) {
    const db = await openKeyDatabase();

    return new Promise((resolve, reject) => {
        const transaction = db.transaction(STORE_NAME, 'readwrite');

        transaction.objectStore(STORE_NAME).put(
            keyRecord,
            `user:${userId}`
        );

        transaction.oncomplete = () => {
            db.close();
            resolve();
        };

        transaction.onerror = () => {
            db.close();
            reject(transaction.error);
        };
    });
}

async function deleteStoredKeys(userId) {
    const db = await openKeyDatabase();

    return new Promise((resolve, reject) => {
        const transaction = db.transaction(STORE_NAME, 'readwrite');

        transaction.objectStore(STORE_NAME).delete(`user:${userId}`);

        transaction.oncomplete = () => {
            db.close();
            resolve();
        };

        transaction.onerror = () => {
            db.close();
            reject(transaction.error);
        };
    });
}

function toBase64(bytes) {
    let binary = '';

    for (const byte of bytes) {
        binary += String.fromCharCode(byte);
    }

    return btoa(binary);
}

function fromBase64(value) {
    const binary = atob(value);

    return Uint8Array.from(binary, character => character.charCodeAt(0));
}

function publicKeyOnly(jwk) {
    return {
        kty: jwk.kty,
        crv: jwk.crv,
        x: jwk.x,
        y: jwk.y,
    };
}

async function generateUserKeys() {
    const keyPair = await crypto.subtle.generateKey(
        {
            name: 'ECDH',
            namedCurve: 'P-256',
        },
        true,
        ['deriveBits']
    );

    const publicJwk = await crypto.subtle.exportKey(
        'jwk',
        keyPair.publicKey
    );

    const privateJwk = await crypto.subtle.exportKey(
        'jwk',
        keyPair.privateKey
    );

    // Impor ulang kunci privat agar tidak dapat diekspor lagi.
    const privateKey = await crypto.subtle.importKey(
        'jwk',
        privateJwk,
        {
            name: 'ECDH',
            namedCurve: 'P-256',
        },
        false,
        ['deriveBits']
    );

    // Hapus referensi JWK privat dari alur aplikasi.
    Object.keys(privateJwk).forEach(key => {
        privateJwk[key] = '';
    });

    return {
        privateKey,
        publicJwk: publicKeyOnly(publicJwk),
    };
}

async function requestJson(url, options = {}) {
    const response = await fetch(url, {
        ...options,
        cache: 'no-store',
        headers: {
            Accept: 'application/json',
            ...(options.headers || {}),
        },
    });

    let data = {};

    try {
        data = await response.json();
    } catch {
        // Respons tanpa JSON ditangani melalui status HTTP.
    }

    if (!response.ok) {
        const error = new Error(
            data.message || 'Permintaan enkripsi gagal.'
        );

        error.status = response.status;

        throw error;
    }

    return data;
}

async function registerPublicKey(url, publicJwk) {
    const csrfToken = document
        .querySelector('meta[name="csrf-token"]')
        ?.getAttribute('content');

    if (!csrfToken) {
        throw new Error('Token keamanan CSRF tidak ditemukan.');
    }

    return requestJson(url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
        },
        body: JSON.stringify({
            public_key: publicKeyOnly(publicJwk),
        }),
    });
}

async function getEncryptionKey(userId, registrationUrl) {
    let stored = await getStoredKeys(userId);
    let newlyGenerated = false;

    if (!stored) {
        const generated = await generateUserKeys();

        stored = {
            privateKey: generated.privateKey,
            publicJwk: generated.publicJwk,
        };

        await saveStoredKeys(userId, stored);
        newlyGenerated = true;
    }

    try {
        await registerPublicKey(
            registrationUrl,
            stored.publicJwk
        );
    } catch (error) {
        if (error.status === 409 && newlyGenerated) {
            await deleteStoredKeys(userId);

            throw new Error(
                'Akun ini sudah memiliki kunci enkripsi, tetapi kunci privat tidak ditemukan di browser ini. Riwayat chat lama tidak dapat dibuka dari perangkat ini.'
            );
        }

        throw error;
    }

    return stored;
}

async function deriveChatKey(privateKey, peerPublicJwk, chatId) {
    const peerPublicKey = await crypto.subtle.importKey(
        'jwk',
        publicKeyOnly(peerPublicJwk),
        {
            name: 'ECDH',
            namedCurve: 'P-256',
        },
        false,
        []
    );

    const sharedSecret = await crypto.subtle.deriveBits(
        {
            name: 'ECDH',
            public: peerPublicKey,
        },
        privateKey,
        256
    );

    const hkdfKey = await crypto.subtle.importKey(
        'raw',
        sharedSecret,
        'HKDF',
        false,
        ['deriveKey']
    );

    const encryptionKey = await crypto.subtle.deriveKey(
        {
            name: 'HKDF',
            hash: 'SHA-256',
            salt: HKDF_SALT,
            info: encoder.encode(`${KEY_CONTEXT}:${chatId}`),
        },
        hkdfKey,
        {
            name: 'AES-GCM',
            length: 256,
        },
        false,
        ['encrypt', 'decrypt']
    );

    return encryptionKey;
}

export async function initializeChatEncryption({
    userId,
    chatId,
    registrationUrl,
    peerKeyUrl,
}) {
    if (!crypto?.subtle || !indexedDB) {
        throw new Error(
            'Browser tidak mendukung fitur enkripsi yang diperlukan.'
        );
    }

    const ownKeys = await getEncryptionKey(
        userId,
        registrationUrl
    );

    const peerResponse = await requestJson(peerKeyUrl);

    if (!peerResponse.public_key) {
        throw new Error('Kunci publik lawan bicara tidak ditemukan.');
    }

    const encryptionKey = await deriveChatKey(
        ownKeys.privateKey,
        peerResponse.public_key,
        chatId
    );

    return {
        async encryptMessage(plainText) {
            if (typeof plainText !== 'string' || !plainText.trim()) {
                throw new Error('Pesan tidak boleh kosong.');
            }

            const iv = crypto.getRandomValues(new Uint8Array(12));

            const encrypted = await crypto.subtle.encrypt(
                {
                    name: 'AES-GCM',
                    iv,
                    tagLength: 128,
                },
                encryptionKey,
                encoder.encode(plainText)
            );

            return {
                message: toBase64(new Uint8Array(encrypted)),
                encryption_iv: toBase64(iv),
                encryption_version: 1,
            };
        },

        async decryptMessage(ciphertext, ivBase64) {
            const encryptedBytes = fromBase64(ciphertext);
            const iv = fromBase64(ivBase64);

            if (iv.length !== 12) {
                throw new Error('Format IV pesan tidak valid.');
            }

            const decrypted = await crypto.subtle.decrypt(
                {
                    name: 'AES-GCM',
                    iv,
                    tagLength: 128,
                },
                encryptionKey,
                encryptedBytes
            );

            return decoder.decode(decrypted);
        },
    };
}
