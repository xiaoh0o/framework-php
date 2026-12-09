<?php
namespace App\Library\Encrypt;

use App\Core\HttpException;

/**
 * MD5 加密解密
 */
class MD5 implements EncryptInterface
{
    public function encode(string $original)
    {
        return strtolower(md5($original));
    }

    public function decode(string $ciphertext)
    {
        throw new HttpException("该加密方式不支持解密！[MD5]");
    }

    // 验证
    public function validate(string $original, string $ciphertext)
    {
        return $this->encode($original) == strtolower($ciphertext);
    }
}
