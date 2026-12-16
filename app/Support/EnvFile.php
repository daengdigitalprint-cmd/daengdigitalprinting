<?php

namespace App\Support;

use Illuminate\Support\Facades\Log;

/**
 * Menulis pengaturan admin ke file .env. Hanya kunci di daftar ALLOWED_KEYS
 * yang boleh diubah, dan nilai selalu satu baris dalam tanda kutip.
 */
class EnvFile
{
    public const ALLOWED_KEYS = [
        'WHATSAPP_NUMBER',
        'WHATSAPP_BUSINESS_NAME',
        'APP_NAME',
        'APP_URL',
        'MIDTRANS_MERCHANT_ID',
        'MIDTRANS_CLIENT_KEY',
        'MIDTRANS_SERVER_KEY',
        'MIDTRANS_IS_PRODUCTION',
        'MIDTRANS_IS_SANITIZED',
        'MIDTRANS_IS_3DS',
        'MIDTRANS_SANDBOX_ON_LIVE',
        'MIDTRANS_ENABLED_CHANNELS',
    ];

    /**
     * @param  array<string, string>  $values
     */
    public static function set(array $values): void
    {
        $path = app()->environmentFilePath();
        if (! is_file($path)) {
            return;
        }

        $content = file_get_contents($path);

        foreach ($values as $key => $value) {
            if (! in_array($key, self::ALLOWED_KEYS, true)) {
                Log::warning('Attempted to update disallowed .env key', ['key' => $key]);

                continue;
            }

            $value = str_replace(["\r", "\n"], '', (string) $value);
            $value = str_replace(['\\', '"'], ['\\\\', '\\"'], $value);
            $line = $key . '="' . $value . '"';

            $pattern = '/^' . preg_quote($key, '/') . '=.*/m';
            $content = preg_match($pattern, $content)
                ? preg_replace_callback($pattern, fn () => $line, $content)
                : rtrim($content, "\n") . "\n" . $line . "\n";
        }

        file_put_contents($path, $content);
    }
}
