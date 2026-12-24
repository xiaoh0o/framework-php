<?php
use App\Core\Container;
use App\Core\Http\Request;

function app(string $name = ""): object
{
    if ($name == "") {
        return Container::instance();
    }
    return Container::instance()->get($name);
}

function request(): Request
{
    return app(Request::class);
}

// 是否开发模式
function isDevelopment()
{
    if (($_ENV['APP_ENV'] ?? "") === "dev") {
        return true;
    }
    return false;
}
