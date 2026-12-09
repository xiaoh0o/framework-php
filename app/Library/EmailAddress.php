<?php
namespace App\Library;

use App\Core\HttpException;

/**
 * 电子邮箱类
 */
class EmailAddress
{
    protected string $value;

    public function __construct(string $email)
    {
        $email = trim($email);
        if (static::validate($email)) {
            $this->value = $email;
        } else {
            throw new HttpException("无效的电子邮箱地址！", HttpException::INVALID_ARGUMENT);
        }
    }

    public static function validate(string $email)
    {
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return true;
        }
        return false;
    }

    public function value()
    {
        return $this->value;
    }

    // 安全地址，给邮箱地址加省略号
    public function safeValue()
    {
        $array = explode("@", $this->value, 2);

        // 用户名
        if (strlen($array[0]) > 3) {
            $username = substr($array[0], 0, 3);
        } else {
            $username = substr($array[0], 0, 1);
        }
        $username .= "***";

        return $username ."@". $array[1];
    }
}
