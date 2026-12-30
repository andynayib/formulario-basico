<?php
require_once __DIR__ . '/Libro.php';

class Tesis extends Libro
{
    public function diasPrestamo(): int
    {
        return 14;
    }
}
