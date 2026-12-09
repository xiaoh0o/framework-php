<?php
namespace App\Library\Encrypt;

interface EncryptInterface
{
    // 加密
    public function encode(string $data);

    // 解密
    public function decode(string $ciphertext);

    // 验证
    public function validate(string $data, string $ciphertext);
}
