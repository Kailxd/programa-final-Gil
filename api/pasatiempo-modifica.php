<?php

require_once __DIR__ . "/../libservidorphp/manejaErrores.php";
require_once __DIR__ . "/../libservidorphp/recibeEnteroObligatorio.php";
require_once __DIR__ . "/../libservidorphp/recibeTextoObligatorio.php";
require_once __DIR__ . "/../libservidorphp/devuelveJson.php";
require_once __DIR__ . "/Bd.php";

if (!function_exists('recibeEnteroObligatorio')) {
    function recibeEnteroObligatorio(string $name): int
    {
        $value = $_REQUEST[$name] ?? null;
        if ($value === null || $value === '') {
            http_response_code(400);
            devuelveJson(["error" => "Missing required integer parameter '$name'"]);
            exit;
        }
        if (filter_var($value, FILTER_VALIDATE_INT) === false) {
            http_response_code(400);
            devuelveJson(["error" => "Invalid integer parameter '$name'"]);
            exit;
        }
        return (int) $value;
    }
}

if (!function_exists('recibeTextoObligatorio')) {
    function recibeTextoObligatorio(string $name): string
    {
        $value = $_REQUEST[$name] ?? null;
        if ($value === null || trim((string) $value) === '') {
            http_response_code(400);
            devuelveJson(["error" => "Missing required text parameter '$name'"]);
            exit;
        }
        return trim((string) $value);
    }
}

$id = recibeEnteroObligatorio("id");
$nombre = recibeTextoObligatorio("nombre");
$edad = recibeTextoObligatorio("edad");
$serie = recibeTextoObligatorio("serie");
$comida = recibeTextoObligatorio("comida");
$artista = recibeTextoObligatorio("artista");

$bd = Bd::conexion();
$stmt = $bd->prepare(
 "UPDATE PASATIEMPO
   SET
    PAS_NOMBRE = TRIM(:PAS_NOMBRE),
    PAS_EDAD = TRIM(:PAS_EDAD),
    PAS_SERIE = TRIM(:PAS_SERIE),
    PAS_COMIDA = TRIM(:PAS_COMIDA),
    PAS_ARTISTA = TRIM(:PAS_ARTISTA)
   WHERE
    PAS_ID = :PAS_ID"
);
$stmt->execute([
 ":PAS_NOMBRE" => $nombre,
 ":PAS_EDAD" => $edad,
 ":PAS_SERIE" => $serie,
 ":PAS_COMIDA" => $comida,
 ":PAS_ARTISTA" => $artista,
 ":PAS_ID" => $id,
]);

devuelveJson([
 "id" => ["value" => $id],
 "nombre" => ["value" => $nombre],
 "edad" => ["value" => $edad],
 "serie" => ["value" => $serie],
 "comida" => ["value" => $comida],
 "artista" => ["value" => $artista],
]);