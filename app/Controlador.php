<?php
require_once __DIR__ . '/Libro.php';
require_once __DIR__ . '/Revista.php';
require_once __DIR__ . '/Tesis.php';

class Controlador
{
    public function procesar(): string
    {
        $titulo = trim($_POST['titulo'] ?? '');
        $autor = trim($_POST['autor'] ?? '');
        $tipo = $_POST['tipo'] ?? '';
        $accion = $_POST['accion'] ?? '';

        if ($titulo === '' || $autor === '' || $tipo === '' || $accion === '') {
            return "Completa todos los campos";
        }

        $clave = mb_strtolower($titulo);
        $prestado = $_SESSION['libros'][$clave]['prestado'] ?? false;

        $libro = $this->crearLibro($tipo, $titulo, $autor);
        $libro->setPrestado($prestado);

        if ($accion === 'prestar') {
            $respuesta = $libro->prestar();
        } else {
            $respuesta = $libro->devolver();
        }

        $_SESSION['libros'][$clave] = [
            'titulo' => $titulo,
            'autor' => $autor,
            'tipo' => $tipo,
            'prestado' => $libro->estaPrestado(),
        ];

        return $respuesta;
    }

    private function crearLibro(string $tipo, string $titulo, string $autor): Libro
    {
        switch ($tipo) {
            case 'revista':
                return new Revista($titulo, $autor);
            case 'tesis':
                return new Tesis($titulo, $autor);
            default:
                return new Libro($titulo, $autor);
        }
    }
}
