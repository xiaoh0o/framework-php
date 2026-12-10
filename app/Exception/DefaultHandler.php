<?php
namespace App\Exception;

use App\Core\Http\Response;
use Throwable;

/**
 * 异常输出处理
 */
class DefaultHandler
{
    public function render(Throwable $e)
    {
        $result = json_encode([
            "error"   => -1,
            "code"    => $e->getCode(),
            "message" => $e->getMessage(),
            "time"    => date("Y-m-d H:i:s"),
            "data"    => [],
        ], JSON_UNESCAPED_UNICODE);

        $headers = [
            "Content-type" => "application/json; charset=utf-8"
        ];

        return new Response($result, Response::HTTP_OK, $headers);
    }
}
