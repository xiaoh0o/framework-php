<?php
namespace App\Library\Encrypt;

use App\Core\HttpException;

/**
 * password_hash() 方式加密
 */
class PasswordHash implements EncryptInterface
{
    public function encode(string $original)
    {
        return password_hash($original, \PASSWORD_DEFAULT);
    }

    public function decode(string $ciphertext)
    {
        throw new HttpException("该加密方式不支持解码！");
    }

    // 验证
    public function validate(string $original, string $ciphertext)
    {
        return password_verify($original, $ciphertext);
    }
}
