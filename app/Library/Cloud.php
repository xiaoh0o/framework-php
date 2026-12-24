<?php
namespace App\Library;

use App\Core\Configure;
use App\Core\Http\Exception;
use App\Library\Upload\QcloudCosClient;

/**
 * 云文件上传
 */
class Cloud
{
    protected static $drivers = [];

    private function __construct()
    {
    }

    // 获取引用
    public static function instance(string $name = "")
    {
        $configs = Configure::get("cloud");

        // 获取驱动名称
        if ($name == "") {
            $name = $configs['default'];
        }

        // 判断是否已存在
        if (isset(self::$drivers[$name])) {
            return self::$drivers[$name];
        }

        if (isset($configs['drivers'][$name])) {
            $config = $configs["drivers"][$name];
        } else {
            throw new Exception("Not found cloud configs!", Exception::INTERNAL);
        }

        // 创建
        switch ($name) {
            case "qcloud":
                $client = new QcloudCosClient(
                    $config['region'],
                    $config['secret_id'],
                    $config['secret_key'],
                    $config['bucket'],
                    $config['domain']
                );
                self::$drivers[$name] = $client;
                break;
            default:
                throw new Exception("抱歉，暂不支持！");
        }
        return self::$drivers[$name];
    }

    public function __clone()
    {
        throw new Exception("单例模式，不可复制！");
    }
}
