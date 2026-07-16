<?php

require_once __DIR__ . "/../libservidorphp/manejaErrores.php";
require_once __DIR__ . "/../libservidorphp/recibeTextoObligatorio.php";
require_once __DIR__ . "/../libservidorphp/devuelveCreated.php";
require_once __DIR__ . "/Bd.php";

if (!function_exists('recibeTextoObligatorio')) {
    function recibeTextoObligatorio(string $nombre): string
    {
        $valor = $_REQUEST[$nombre] ?? null;
        if ($valor === null || trim($valor) === '') {
            http_response_code(400);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(["error" => "Falta el parámetro obligatorio '$nombre'"], JSON_UNESCAPED_UNICODE);
            exit;
        }

        return trim((string) $valor);
    }
}

$nombre = recibeTextoObligatorio("nombre");
$edad = recibeTextoObligatorio("edad");
$serie = recibeTextoObligatorio("serie");
$comida = recibeTextoObligatorio("comida");
$artista = recibeTextoObligatorio("artista");

$bd = Bd::conexion();
$stmt = $bd->prepare(
 "INSERT INTO PASATIEMPO (
    PAS_NOMBRE,
    PAS_EDAD,
    PAS_SERIE,
    PAS_COMIDA,
    PAS_ARTISTA
   ) values (
    TRIM(:PAS_NOMBRE),
    TRIM(:PAS_EDAD),
    TRIM(:PAS_SERIE),
    TRIM(:PAS_COMIDA),
    TRIM(:PAS_ARTISTA)
   )"
);
$stmt->execute([
 ":PAS_NOMBRE" => $nombre,
 ":PAS_EDAD" => $edad,
 ":PAS_SERIE" => $serie,
 ":PAS_COMIDA" => $comida,
 ":PAS_ARTISTA" => $artista
]);

$id = $bd->lastInsertId();

$query = http_build_query(["id" => $id]);

devuelveCreated(
 "/api/pasatiempo-vista-modifica.php?$query",
 [
  "id" => ["value" => $id],
  "nombre" => ["value" => $nombre],
  "edad" => ["value" => $edad],
  "serie" => ["value" => $serie],
  "comida" => ["value" => $comida],
  "artista" => ["value" => $artista],
 ]
);