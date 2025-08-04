<?php

require_once __DIR__ . "/../lib/php/devuelveJson.php";
require_once __DIR__ . "/../lib/php/devuelveErrorInterno.php";

try {

 $lista = [
  [
   "nombre" => "Elizalde Vera",
   "chiste" => "¿Qué le dice un semáforo a otro? No me mires, que me estoy cambiando."
  ],
  [
   "nombre" => "Perez Vidal",
   "chiste" => "¿Por qué los pájaros no usan Facebook? Porque ya tienen Twitter "
  ],
  [
   "nombre" => "Najera Ñequiz",
   "chiste" => "¿Cuál es el último animal que subió al arca de Noé? El delfín."
  ],
  [
   "nombre" => "Cadena Juarez",
   "chiste" => "¿Qué le dice un techo a otro? Te-cho de menos."
  ]
 
 ];

 // Genera el código HTML de la lista.
 $render = "";
 foreach ($lista as $modelo) {
  /* Codifica nombre y color para que cambie los caracteres
   * especiales y el texto no se pueda interpretar como HTML.
   * Esta técnica evita la inyección de código. */
  $nombre = htmlentities($modelo["nombre"]);
  $chiste = htmlentities($modelo["chiste"]);
  $render .=
   "<dt>{$nombre}</dt>
    <dd>{$chiste}</dd>";
 }

 devuelveJson(["lista" => ["innerHTML" => $render]]);
} catch (Throwable $error) {

 devuelveErrorInterno($error);
}
