<?php

require_once __DIR__ . "/devuelveResultadoNoJson.php";

if (!function_exists('devuelveResultadoNoJson')) {
 function devuelveResultadoNoJson()
 {
  header("Content-Type: text/plain; charset=utf-8");
  echo "Error: resultado no valido para JSON.";
  exit();
 }
}

function devuelveJson($resultado)
{
 $json = json_encode($resultado);
 if ($json === false) {
  devuelveResultadoNoJson();
 } else {
  header("Content-Type: application/json; charset=utf-8");
  echo $json;
 }
 exit();
}
