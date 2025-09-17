<?php

namespace App\Domain\Contracts;

interface TaskGrouperContract
{
    /**
     * Agrupa tareas por estado y devuelve array con títulos.
     *
     * @param array<int, array{titulo:string, estado:string}> $tareas
     * @return array<string, array<int, string>>
     */
    public function groupByEstado(array $tareas): array;
}
