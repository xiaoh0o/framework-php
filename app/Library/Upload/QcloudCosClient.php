<?php
namespace App\Library\Upload;

use App\Core\Http\Exception;
use Qcloud\Cos\Client;

/**
 * 腾讯云 COS 上传接口
 */
class QcloudCosClient
{
    protected Client $driver;

    public function __construct(
        protected string $region,
        protected string $secret_id,
        protected string $secret_key,
        protected string $bucket,
        protected string $domain = "https://img2.taosmd.cn"
    ) {

        $this->driver = new Client([
            'region' => $this->region,
            'scheme' => 'http',
            'credentials' => [
                'secretId' => $this->secret_id,
                'secretKey' => $this->secret_key
            ]
        ]);
    }

    // 上传图片
    public function upload(string $file, string $key)
    {
        if ($key == "") {
            throw new Exception("File path is empty!");
        }
        if (!file_exists($file)) {
            throw new Exception("Local file is not exist!");
        }
        $key = ltrim($key, "/");

        $fd = fopen($file, "rb");
        $this->driver->putObject([
            'Bucket' => $this->bucket,
            'Key' => $key,
            'Body' => $fd,
            'ContentMD5' => true
        ]);
        if (get_resource_type($fd) == "stream") {
            fclose($fd);
        }
        return $this->domain."/".$key;
    }

    // 通过路径获取地址
    public function getUrl(string $key)
    {
        if (stripos($key, $this->domain) === 0) {
            return $key;
        }
        $key = ltrim($key, "/");
        return "{$this->domain}/{$key}";
    }

    // 判断是否存在
    public function isExist(string $key): bool
    {
        $key = ltrim($key, "/");
        return $this->driver->doesObjectExist($this->bucket, $key);
    }

    /**
     * 删除一个文件
     *
     * @param string $key
     */
    public function delete(string $key)
    {
        $this->driver->deleteObject([
            'Bucket' => $this->bucket,
            'Key' => $key,
        ]);
        return true;
    }

    public function imageInfo(string $key): ?array
    {
        try {
            $result = $this->driver->ImageInfo([
                'Bucket' => $this->bucket,
                'Key' => $key,
            ]);
            $array = $result->toArray();
            if (isset($array['Data'])) {
                $data = json_decode($array['Data'], true);

                if (isset($data['width'])) {
                    $data['width'] = intval($data['width']);
                }
                if (isset($data['height'])) {
                    $data['height'] = intval($data['height']);
                }
                if (isset($data['size'])) {
                    $data['size'] = intval($data['size']);
                }

                return $data;
            }
        } catch (\Throwable $e) {
        }
        return null;
    }

    public function driver()
    {
        return $this->driver;
    }
}
