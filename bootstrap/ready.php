<?php
## 准备阶段

use Symfony\Component\Dotenv\Dotenv;

// 加载环境变量配置
// .env         为生产端配置
// .env.local   为本地配置不可提交到生产端，存在该文件时会覆盖掉.env中的变量
$dotenv = new Dotenv();
$dotenv->loadEnv(ROOT_PATH.'/.env');

// 加载常量
require(__DIR__."/defines.php");
require(__DIR__."/functions.php");

// 时区
date_default_timezone_set("Asia/Shanghai");

// 开启 SESSION
if (PHP_SAPI != "cli" && session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
