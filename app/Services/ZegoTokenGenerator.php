<?php

namespace App\Services;

class ZegoTokenGenerator
{
    private static function makeNonce()
    {
        return rand();
    }

    private static function makeRandomIv($number = 16)
    {
        $str = "0123456789abcdefghijklmnopqrstuvwxyz";
        $result = [];
        $strLen = strlen($str);
        for ($i = 0; $i < $number; $i++) {
            $result[] = $str[rand(0, $strLen - 1)];
        }
        return implode('', $result);
    }

    public static function generateToken04($appId, $userId, $serverSecret, $expireTime = 7200, $payload = '')
    {
        if (empty($userId)) {
            throw new \Exception('userId cannot be empty');
        }

        if (empty($serverSecret) || strlen($serverSecret) != 32) {
            throw new \Exception('secret must be a 32 byte string');
        }

        $appId = (int)$appId;
        $timestamp = time();
        $nonce = self::makeNonce();

        $data = [
            'app_id' => $appId,
            'user_id' => $userId,
            'nonce' => $nonce,
            'ctime' => $timestamp,
            'expire' => $timestamp + $expireTime,
            'payload' => $payload
        ];

        $plaintext = json_encode($data);
        $iv = self::makeRandomIv();

        // Use AES-256-CBC as the secret is 32 bytes
        $encrypted = openssl_encrypt($plaintext, 'aes-256-cbc', $serverSecret, OPENSSL_RAW_DATA, $iv);

        $binary = pack('J', $data['expire']); // 64-bit big-endian
        $binary .= pack('n', strlen($iv)) . $iv;
        $binary .= pack('n', strlen($encrypted)) . $encrypted;

        return '04' . base64_encode($binary);
    }

    public static function generateTokenWithRoom($appId, $userId, $serverSecret, $expireTime = 7200, $roomId)
    {
        $payload = json_encode([
            'room_id' => $roomId,
            'privilege' => [
                1 => 1,
                2 => 1
            ],
        ]);

        return self::generateToken04($appId, $userId, $serverSecret, $expireTime, $payload);
    }
}
