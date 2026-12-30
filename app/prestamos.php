<?php
session_start();
require_once __DIR__ . '/Controlador.php';

header('Content-Type: text/plain; charset=utf-8');

$controlador = new Controlador();
echo $controlador->procesar();
