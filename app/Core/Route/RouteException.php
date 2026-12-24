<?php
namespace App\Core\Route;

class RouteException extends \Exception
{
    const ROUTE_FOUND        = 200;
    const ROUTE_NOT_FOUND    = 404;
    const METHOD_NOT_ALLOWED = 405;
}
