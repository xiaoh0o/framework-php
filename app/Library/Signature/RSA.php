<?PHP
namespace App\Library\Signature;

use App\Core\HttpException;

/**
 * RSA 签名
 */
class RSA
{
    protected string $privateKey;
    protected string $publicKey;
    protected int    $signMethod = OPENSSL_ALGO_SHA256;
    protected $signAlgos = [
        "RSA"  => OPENSSL_ALGO_SHA1,
        "RSA2" => OPENSSL_ALGO_SHA256,
    ];

    /**
     * 签名算法
     * RSA  使用 SHA1
     * RSA2 使用 SHA256
     *
     * @param string $signMethod
     * @return void
     */
    public function setSignMethod(string $signMethod)
    {
        $signMethod = strtoupper($signMethod);
        if (in_array($signMethod, array_keys($this->signAlgos))) {
            $this->signMethod = $this->signAlgos[$signMethod];
        } else {
            throw new HttpException("签名算法错误，先只支持[RSA, RSA2]");
        }
    }

    // 设置私钥
    public function setPrivateKey(string $privateKey)
    {
        $privateKey = trim($privateKey);
        $formats = [
            ["-----BEGIN RSA PRIVATE KEY-----",     "-----END RSA PRIVATE KEY-----"], // PKCS#1
            ["-----BEGIN PRIVATE KEY-----",         "-----END PRIVATE KEY-----"], // PKCS#8
            ["-----BEGIN OPENSSH PRIVATE KEY-----", "-----END OPENSSH PRIVATE KEY-----"]
        ];

        $useFormat = $formats[0];
        foreach ($formats as $format) {
            if (strpos($privateKey, $format[0]) === 0) {
                $privateKey = str_replace($format, "", $privateKey);
                $useFormat = $format;
                break;
            }
        }
        $privateKey = str_replace("\n", "", $privateKey);

        $this->privateKey  = $useFormat[0] . PHP_EOL;
        $this->privateKey .= wordwrap($privateKey, 64, "\n", true) . PHP_EOL;
        $this->privateKey .= $useFormat[1];
    }

    // 设置公钥
    public function setPublicKey(string $publicKey)
    {
        $segments = [
            "-----BEGIN PUBLIC KEY-----",
            "-----END PUBLIC KEY-----",
            "\n"
        ];
        $publicKey = str_replace($segments, "", $publicKey);

        // 重建公钥格式
        $this->publicKey  = "-----BEGIN PUBLIC KEY-----" . PHP_EOL;
        $this->publicKey .= wordwrap($publicKey, 64, "\n", true) . PHP_EOL;
        $this->publicKey .= "-----END PUBLIC KEY-----";
    }

    // 签名
    public function sign(string $content)
    {
        if ($this->privateKey == "") {
            throw new HttpException("Your private key is empty!");
        }
        $resource = openssl_pkey_get_private($this->privateKey);
        if ($resource == false) {
            throw new HttpException("The format of your private key is incorrect!");
        }
        openssl_sign($content, $sign, $resource, $this->signMethod);
        return base64_encode($sign);
    }

    /**
     * 验证签名
     *
     * @param string $content
     * @param string $sign
     * @return bool
     */
    public function validate(string $content, string $sign)
    {
        if ($this->publicKey == "") {
            throw new HttpException("Your public key is empty!");
        }
        $resource = openssl_pkey_get_public($this->publicKey);
        if ($resource == false) {
            throw new HttpException("The format of your public key is incorrect!");
        }
        $status = (bool)openssl_verify($content, base64_decode($sign), $resource, $this->signMethod);
        return $status;
    }
}
