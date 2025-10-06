<?php

namespace Orz14;

class Crypt
{
  protected static string $method = 'AES-256-CBC';

  protected static function getKey(): string
  {
    $key = getenv('CROSS_ENCRYPTION_KEY');
    if (!$key) {
      throw new \RuntimeException('CROSS_ENCRYPTION_KEY env variable is not set.');
    }
    return base64_decode($key);
  }

  public static function encrypt(string $plainText): string
  {
    $iv = random_bytes(openssl_cipher_iv_length(static::$method));

    $encrypted = openssl_encrypt(
      $plainText,
      static::$method,
      static::getKey(),
      OPENSSL_RAW_DATA,
      $iv
    );

    if ($encrypted === false) {
      throw new \RuntimeException('Encryption failed.');
    }

    return base64_encode($iv . $encrypted);
  }

  public static function decrypt(string $cipherText): ?string
  {
    $data = base64_decode($cipherText);

    $ivLength = openssl_cipher_iv_length(static::$method);
    $iv = substr($data, 0, $ivLength);
    $cipher = substr($data, $ivLength);

    $decrypted = openssl_decrypt(
      $cipher,
      static::$method,
      static::getKey(),
      OPENSSL_RAW_DATA,
      $iv
    );

    return $decrypted === false ? null : $decrypted;
  }
}
