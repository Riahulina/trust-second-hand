<?php

namespace App\Services;

class GoogleAuthenticatorService
{
    private const PERIOD = 30;
    private const DIGITS = 6;
    private const ISSUER = 'TRUST Second-Hand';

    public function generateSecret(): string
    {
        return $this->base32Encode(random_bytes(20));
    }

    public function getProvisioningUri(
        string $secret,
        string $account
    ): string {
        $label = rawurlencode(self::ISSUER . ':' . $account);

        return 'otpauth://totp/' . $label
            . '?secret=' . $secret
            . '&issuer=' . rawurlencode(self::ISSUER)
            . '&algorithm=SHA1'
            . '&digits=' . self::DIGITS
            . '&period=' . self::PERIOD;
    }

    public function findMatchingCounter(
        string $secret,
        string $code
    ): ?int {
        $code = trim($code);

        if (!preg_match('/^[0-9]{6}$/', $code)) {
            return null;
        }

        $currentCounter = (int) floor(time() / self::PERIOD);

        for ($offset = -1; $offset <= 1; $offset++) {
            $counter = $currentCounter + $offset;

            if ($counter < 0) {
                continue;
            }

            $expected = $this->generateCode($secret, $counter);

            if (hash_equals($expected, $code)) {
                return $counter;
            }
        }

        return null;
    }

    public function verifyCode(
        string $secret,
        string $code
    ): bool {
        return $this->findMatchingCounter($secret, $code) !== null;
    }

    private function generateCode(
        string $secret,
        int $counter
    ): string {
        $key = $this->base32Decode($secret);

        $message = pack(
            'N2',
            ($counter >> 32) & 0xFFFFFFFF,
            $counter & 0xFFFFFFFF
        );

        $hash = hash_hmac('sha1', $message, $key, true);
        $offset = ord($hash[19]) & 0x0F;

        $value =
            ((ord($hash[$offset]) & 0x7F) << 24) |
            ((ord($hash[$offset + 1]) & 0xFF) << 16) |
            ((ord($hash[$offset + 2]) & 0xFF) << 8) |
            (ord($hash[$offset + 3]) & 0xFF);

        $otp = $value % (10 ** self::DIGITS);

        return str_pad(
            (string) $otp,
            self::DIGITS,
            '0',
            STR_PAD_LEFT
        );
    }

    private function base32Encode(string $data): string
    {
        $alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
        $binary = '';

        foreach (str_split($data) as $char) {
            $binary .= str_pad(
                decbin(ord($char)),
                8,
                '0',
                STR_PAD_LEFT
            );
        }

        $result = '';

        foreach (str_split($binary, 5) as $chunk) {
            if (strlen($chunk) < 5) {
                $chunk = str_pad($chunk, 5, '0');
            }

            $result .= $alphabet[bindec($chunk)];
        }

        return $result;
    }

    private function base32Decode(string $secret): string
    {
        $alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
        $secret = strtoupper(trim($secret));
        $binary = '';

        foreach (str_split($secret) as $char) {
            $position = strpos($alphabet, $char);

            if ($position === false) {
                throw new \InvalidArgumentException(
                    'Secret Google Authenticator tidak valid.'
                );
            }

            $binary .= str_pad(
                decbin($position),
                5,
                '0',
                STR_PAD_LEFT
            );
        }

        $result = '';

        foreach (str_split($binary, 8) as $chunk) {
            if (strlen($chunk) === 8) {
                $result .= chr(bindec($chunk));
            }
        }

        return $result;
    }
}