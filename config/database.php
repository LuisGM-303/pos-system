<?php

const DB_SERVER = 'localhost';
const DB_USERNAME = 'dev';
const DB_PASSWORD = 'S4wmizry6irgtCn+';
const DB_NAME = 'pos_system';

$connection = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME, 3306);

if (!$connection) {
    die("La conexion a la base de datos ha fallado: " . mysqli_connect_error());
}
