<?php

namespace App\Application\Services;

use App\Domain\Contracts\TaskGrouperContract;
use App\DTOs\TaskDTO;
use Illuminate\Support\Collection;

final class TaskGrouper implements TaskGrouperContract
{
  public function groupByEstado(array $tareas): array
  {
    return collect($tareas)
      ->map(fn($tarea) => $tarea instanceof TaskDTO ? $tarea : TaskDTO::fromArray($tarea))
      ->groupBy(fn(TaskDTO $tarea) => $tarea->getEstado())
      ->map(fn(Collection $grupo) => $grupo->map(fn(TaskDTO $t) => $t->getTitulo())->values()->all())
      ->all();
  }
}
