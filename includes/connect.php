<?php

$con = mysqli_connect(
    '127.0.0.1',
    'root',
    '',
    'db_cinema',
    3307
);

if (!$con) {
    die("Erro ao conectar: " . mysqli_connect_error());
}

mysqli_set_charset($con, "utf8");

?>