<?php
namespace App\Library\Signature;

/**
 * MD5 签名
 */
class MD5
{
    protected $filterKeys = ["sign", "sign_type"];

    public function __construct(
        protected string $client_id,
        protected string $secret
    ) {
    }

    // 设置过滤掉的参数
    public function setFilterKeys(array $filterKeys)
    {
        $this->filterKeys = $filterKeys;
    }

    /**
     * 计算签名
     *
     * @param array $params
     * @return string
     */
    public function sign(array $params)
    {
        $params = $this->filter($params);
        ksort($params);

        $stringToBeSigned = $this->secret;
        foreach ($params as $k => $v) {
            if (is_array($v)) {
                ksort($v);
                $v = json_encode($v);
            }
            $stringToBeSigned .= "$k$v";
        }
        unset($k, $v);
        $stringToBeSigned .= $this->secret;

        return strtoupper(md5($stringToBeSigned));
    }

    // 验证签名
    public function validate(array $args, string $sign)
    {
        return $this->sign($args) == $sign;
    }

    // 过滤掉空值
    protected function filter(array $args)
    {
        $result = [];
        foreach ($args as $key => $val) {
            if (in_array($key, $this->filterKeys) || $this->isEmpty($val)) {
                continue;
            }
            if (!is_array($val) && "@" == substr($val, 0, 1)) {
                continue;
            }
            $result[$key] = $val;
        }
        return $result;
    }

    /**
     * 校验$value是否非空
     * if not set ,return true;
     * if is null , return true;
     **/
    protected function isEmpty(mixed $value)
    {
        if (!isset($value)) {
            return true;
        }
        if (is_null($value)) {
            return true;
        }
        if ($value === "") {
            return true;
        }
        return false;
    }
}
