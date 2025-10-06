<?php

use Orz14\Crypt;
use PHPUnit\Framework\TestCase;

class CryptTest extends TestCase
{
  private string $key;

  protected function setUp(): void
  {
    $this->key = random_bytes(32);
    putenv('CROSS_ENCRYPTION_KEY=' . base64_encode($this->key));
  }

  public function testEncryptAndDecrypt()
  {
    $plain = 'Hello, World!';
    $encrypted = Crypt::encrypt($plain);
    $this->assertIsString($encrypted, 'Encrypted text should be a string');

    $decrypted = Crypt::decrypt($encrypted);
    $this->assertEquals($plain, $decrypted, 'Decrypted text should match original plain text');
  }

  public function testDecryptWithWrongKeyReturnsNull()
  {
    $plain = 'Sensitive Data';
    $encrypted = Crypt::encrypt($plain);

    $otherKey = random_bytes(32);
    putenv('CROSS_ENCRYPTION_KEY=' . base64_encode($otherKey));

    $decrypted = Crypt::decrypt($encrypted);
    $this->assertNull($decrypted, 'Decryption with wrong key should return null');
  }

  public function testDecryptInvalidCipherReturnsNull()
  {
    $invalidCipher = base64_encode('notavalidciphertext');
    $decrypted = Crypt::decrypt($invalidCipher);
    $this->assertNull($decrypted, 'Decryption with invalid cipher text should return null');
  }
}
