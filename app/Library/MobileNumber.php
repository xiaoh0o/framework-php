<?php
namespace App\Library;

use App\Core\HttpException;

/**
 * 手机号码
 */
class MobileNumber
{
    protected string $prefix;
    protected string $number;

    const PREFIX_CN = "+86";  // 中国
    const PREFIX_HK = "+852"; // 香港
    const PREFIX_MO = "+853"; // 澳门
    const PREFIX_TW = "+886"; // 台湾
    const PREFIX_KR = "+82";  // 韩国
    const PREFIX_US = "+1";   // 美国
    const PREFIX_CA = "+1";   // 加拿大
    const PREFIX_AU = "+61";  // 澳大利亚
    const PREFIX_SG = "+65";  // 新加坡

    const PREFIXS = [
        self::PREFIX_CN => "中国",
        self::PREFIX_HK => "香港",
        self::PREFIX_MO => "澳门",
        self::PREFIX_TW => "台湾",
        self::PREFIX_KR => "韩国",
        self::PREFIX_US => "美国",
        self::PREFIX_CA => "加拿大",
        self::PREFIX_AU => "澳大利亚",
        self::PREFIX_SG => "新加坡",
    ];

    protected static array $patterns = [
        self::PREFIX_CN => "/^(\+?86(?:\s|-|\+)?)?(1[3-9]{1}\d{9}(?:-\d+)?)$/",
        self::PREFIX_HK => "/^(\+?852(?:\s|-|\+)?)?([6|9]\d{7})$/",
        self::PREFIX_MO => "/^(\+?853(?:\s|-|\+)?)?(6[6|8]\d{5})$/",
        self::PREFIX_TW => "/^(\+?886(?:\s|-|\+)?)?(09\d{8})$/",
        self::PREFIX_KR => '/^(\+?82(?:\s|-|\+)?)?0[71](?:\d{8,9})$/',
        self::PREFIX_US => '/^(\+?1(?:\s|-|\+)?)?\d{3}(?:\s|-)?\d{3}(?:\s|-)?\d{4}$/',
        self::PREFIX_CA => '/^(\+?1(?:\s|-|\+)?)?\d{3}(?:\s|-)?\d{3}(?:\s|-)?\d{4}$/',
        self::PREFIX_AU => '/^(\+?61(?:\s|-|\+)?)?\d{2}(?:\s|-)?\d{4}(?:\s|-)?\d{4}$/',
        self::PREFIX_SG => '/^(\+)?65(?:\s|-)[1-9]\d{3}(?:\s|-)?\d{4}$/'
    ];

    public function __construct(string|int $number)
    {
        $number = strval($number);
        $result = [];
        if (self::validate($number, $result)) {
            $this->prefix = $result[0];
            $this->number = $result[1];
        } else {
            throw new HttpException("无效的手机号码！", HttpException::INVALID_ARGUMENT);
        }
    }

    /**
     * 手机号验证
     *
     * @param string|int $number
     * @param array $result
     * @return bool
     */
    public static function validate($number, ?array &$result = [])
    {
        $number = strval($number);
        foreach (self::$patterns as $prefix => $pattern) {
            if (preg_match($pattern, $number, $matches)) {
                $result = [$prefix, $matches[2]];
                return true;
            }
        }
        return false;
    }

    // 获取支持的地区
    public static function prefixs()
    {
        return array_keys(self::PREFIXS);
    }

    public function prefix()
    {
        return $this->prefix;
    }

    // 返回完整号码
    public function value()
    {
        if ($this->prefix == self::PREFIX_CN) {
            return $this->number;
        }
        return "{$this->prefix}{$this->number}";
    }

    // 安全输出
    public function safeValue()
    {
        if ($this->prefix == self::PREFIX_CN) {
            $prefix = "";
        } else {
            $prefix = $this->prefix;
        }
        return $prefix. substr($this->number, 0, 3) . "*****". substr($this->number, -3, 3);
    }
}
