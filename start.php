<?php
define('ROOT_PATH', __DIR__);

use App\Core\Bootstrap;
use App\Core\Container;

// 自动加载
require(ROOT_PATH. '/vendor/autoload.php');

// 启动准备
require(ROOT_PATH. '/bootstrap/ready.php');

// 启动执行
$app = new Container();
$bootstrap = new Bootstrap($app);
$bootstrap->run();
