<?php
namespace App\Library;

use App\Core\HttpException;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

/**
 * JWT 实现
 */
class JsonWebToken
{
    protected int    $expires_in = 7200; // 默认过期时间 2小时
    protected string $name       = "";
    protected string $privateKey = "acacdf52eba9d15a2ba2b55a49c4183fcdc917ea"; // 签名密钥（默认随机字符串）

    public function setTokenName(string $name)
    {
        $this->name = trim($name);
    }

    public function setExpiresIn(int $expires_in)
    {
        if ($expires_in > 0) {
            $this->expires_in = $expires_in;
        }
    }

    public function setPrivateKey(string $privateKey)
    {
        $this->privateKey = trim($privateKey);
    }

    // 创建
    public function encode(array $data, int $expires_in = 0)
    {
        if ($expires_in <= 0) {
            $expires_in = $this->expires_in;
        }

        $payload = array(
            "iss"  => $this->name,
            "iat"  => time(), // 签发时间
            "exp"  => time() + $expires_in, // 过期时间
            "data" => $data,
        );
        return JWT::encode($payload, $this->privateKey, 'HS256');
    }

    // 解码
    public function decode(string $jwt)
    {
        try {
            // payload is stdClass
            $payload = JWT::decode($jwt, new Key($this->privateKey, 'HS256'));
            // 转换成数组
            $data = json_decode(json_encode($payload), true);
        } catch (\Throwable $e) {
            throw new HttpException("Invalid token", HttpException::UNAUTHENTICATED);
        }

        if ($data['exp'] < time()) {
            throw new HttpException("Token has expired", HttpException::UNAUTHENTICATED);
        }

        return $data;
    }
}
