<?php
require_once __DIR__ . '/Libro.php';

class Revista extends Libro
{
    public function diasPrestamo(): int
    {
        return 3;
    }
}
