<?php
namespace App\Controller\Frontend;

use Throwable;

/**
 * 异常输出处理
 */
class ExceptionHandler
{
    use CommonTrait;

    public function render(Throwable $e)
    {
        return $this->echoResult(false, $e->getMessage(), $e->getCode(), []);
    }
}
