<?php

require_once __DIR__ . "/INTERNAL_SERVER_ERROR.php";

function devuelveResultadoNoJson()
{
 $code = defined('INTERNAL_SERVER_ERROR') ? INTERNAL_SERVER_ERROR : 500;
 http_response_code($code);
 header("Content-Type: application/problem+json; charset=utf-8");

 $response = [
     'status' => $code,
     'title' => 'El resultado no puede representarse como JSON.',
     'type' => '/errors/resultadonojson.html',
 ];

 echo json_encode($response, JSON_UNESCAPED_UNICODE);
}
