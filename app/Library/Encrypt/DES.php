<?php
namespace App\Library\Encrypt;

/**
 * 加密解密
 */
class DES implements EncryptInterface
{
    private $method     = "DES-EDE3-CBC";
    private $privateKey = '189096e143919277c3ceddf3ebe12b67'; // 默认密钥 md5("生工贸易")

    // 设置加密密钥
    public function setPrivateKey(string $privateKey)
    {
        $this->privateKey = $privateKey;
    }

    // 解密
    public function encode(string $content)
    {
        $data = openssl_encrypt(
            $content,
            $this->method,
            $this->privateKey,
            \OPENSSL_RAW_DATA
        );
        return base64_encode($data);
    }

    // 加密
    public function decode(string $content)
    {
        return openssl_decrypt(
            base64_decode($content),
            $this->method,
            $this->privateKey,
            \OPENSSL_RAW_DATA
        );
    }

    // 验证
    public function validate(string $original, string $ciphertext)
    {
        if ($this->encode($original) == $ciphertext) {
            return true;
        }
        return false;
    }
}
