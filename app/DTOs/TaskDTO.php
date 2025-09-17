<?php

namespace App\DTOs;

class TaskDTO
{
    private string $titulo;
    private string $estado;

    public function __construct(string $titulo, string $estado)
    {
        $this->titulo = $titulo;
        $this->estado = $estado;
    }

    public static function fromArray(array $data): self
    {
        return new self(
            $data['titulo'],
            $data['estado'],
        );
    }

    public function toArray(): array
    {
        return [
            'titulo' => $this->titulo,
            'estado' => $this->estado,
        ];
    }

    public function getTitulo(): string
    {
        return $this->titulo;
    }

    public function getEstado(): string
    {
        return $this->estado;
    }
}
