<?php

## 定义常量

define("APP_ENV", $_ENV['APP_ENV']);

// App\Core\Configture
define("CONFIG_PATH", ROOT_PATH. "/". $_ENV['APP_CONFIG']);

// 
define("UPLAOD_PATH", ROOT_PATH."/public/uploads");

// App\Core\Log\Logger
define("LOG_PATH",    ROOT_PATH."/storage/logs");
