<?php
class Libro
{
    protected bool $prestado = false;

    public function __construct(
        protected string $titulo,
        protected string $autor
    ) {
    }

    public function diasPrestamo(): int
    {
        return 7;
    }

    public function estaPrestado(): bool
    {
        return $this->prestado;
    }

    public function setPrestado(bool $valor): void
    {
        $this->prestado = $valor;
    }

    public function prestar(): string
    {
        if ($this->prestado) {
            return "{$this->titulo} ya está prestado";
        }
        $this->prestado = true;
        return "Prestaste {$this->titulo}, de {$this->autor}, por {$this->diasPrestamo()} días";
    }

    public function devolver(): string
    {
        if (!$this->prestado) {
            return "{$this->titulo} no está prestado";
        }

        $this->prestado = false;
        return "Devolviste: {$this->titulo}";
    }

}
