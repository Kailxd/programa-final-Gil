<?php

require_once __DIR__ . "/devuelveResultadoNoJson.php";

function devuelveCreated($urlDelNuevo, $resultado)
{
 $json = json_encode($resultado);
 if ($json === false) {
    // Fallback: if the helper function is not available, define a simple response here
    if (function_exists('devuelveResultadoNoJson')) {
     devuelveResultadoNoJson();
    } else {
     http_response_code(500);
     header("Content-Type: text/plain; charset=utf-8");
     echo "Internal Server Error: unable to encode JSON";
    }
 } else {
  http_response_code(201);
  header("Location: $urlDelNuevo");
  header("Content-Type: application/json; charset=utf-8");
  echo $json;
 }
}
