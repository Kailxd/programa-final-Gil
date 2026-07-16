<?php

class Bd
{
 private static ?PDO $pdo = null;

 static function conexion(): PDO
 {
  if (self::$pdo === null) {

   self::$pdo = new PDO(
    // cadena de conexión
    "sqlite:" . __DIR__ . "/srvbd.db",
    // usuario
    null,
    // contraseña
    null,
    // Opciones: pdos no persistentes y lanza excepciones.
    [PDO::ATTR_PERSISTENT => false, PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
   );

   self::$pdo->exec(
 "CREATE TABLE IF NOT EXISTS PASATIEMPO (
   PAS_ID INTEGER,
   PAS_NOMBRE TEXT NOT NULL,
   PAS_EDAD TEXT NOT NULL,
   PAS_SERIE TEXT NOT NULL,
   PAS_COMIDA TEXT NOT NULL,
   PAS_ARTISTA TEXT NOT NULL,
   CONSTRAINT PK_PAS PRIMARY KEY(PAS_ID),
   CONSTRAINT UQ_PAS_NOM UNIQUE(PAS_NOMBRE),
   CONSTRAINT CHK_PAS_NOM CHECK(LENGTH(PAS_NOMBRE) > 0),
   CONSTRAINT CHK_PAS_EDAD CHECK(LENGTH(PAS_EDAD) > 0),
   CONSTRAINT CHK_PAS_SERIE CHECK(LENGTH(PAS_SERIE) > 0),
   CONSTRAINT CHK_PAS_COMIDA CHECK(LENGTH(PAS_COMIDA) > 0),
   CONSTRAINT CHK_PAS_ARTISTA CHECK(LENGTH(PAS_ARTISTA) > 0)
  )"
);
  }

  return self::$pdo;
 }
}
