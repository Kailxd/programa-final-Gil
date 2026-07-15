<?php

require_once __DIR__ . "/recibeTexto.php";

// Provide a fallback implementation if recibeTexto is not defined by the included file.
if (!function_exists('recibeTexto')) {
    /**
     * Recupera un valor de texto recibido por GET, POST o COOKIE.
     * Devuelve false si no se encuentra el parámetro.
     */
    function recibeTexto(string $parametro)
    {
        if (array_key_exists($parametro, $_GET)) {
            return $_GET[$parametro];
        }
        if (array_key_exists($parametro, $_POST)) {
            return $_POST[$parametro];
        }
        if (array_key_exists($parametro, $_COOKIE)) {
            return $_COOKIE[$parametro];
        }
        return false;
    }
}

/**
 * Devuelve el valor entero de un parámetro recibido en el
 * servidor por medio de GET, POST o cookie.
 * 
 * Si el parámetro no se recibe, devuelve false
 *
 * Si se recibe una cadena vacía, se devuelve null.
 * 
 * Si parámetro no se puede convertir a entero, se genera
 * un error.
 */
function recibeEntero(string $parametro): false|null|int
{
 $valor = recibeTexto($parametro);
 if ($valor === false) {
  return false;
 } else {
  $valor = trim($valor);
  if ($valor === "") {
   return null;
  } else {
   return (int) $valor;
  }
 }
}
