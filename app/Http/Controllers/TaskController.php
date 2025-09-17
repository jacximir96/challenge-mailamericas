<?php

namespace App\Http\Controllers;

use App\Domain\Contracts\TaskGrouperContract;
use App\Http\Requests\GroupTasksRequest;
use Illuminate\Http\JsonResponse;

class TaskController extends Controller
{
    private TaskGrouperContract $taskGrouper;

    public function __construct(TaskGrouperContract $taskGrouper)
    {
        $this->taskGrouper = $taskGrouper;
    }

    public function demo(): JsonResponse
    {
        $tareas = [
            ['titulo' => 'Tarea A', 'estado' => 'pendiente'],
            ['titulo' => 'Tarea B', 'estado' => 'completada'],
            ['titulo' => 'Tarea C', 'estado' => 'pendiente'],
            ['titulo' => 'Tarea D', 'estado' => 'en_progreso'],
            ['titulo' => 'Tarea E', 'estado' => 'completada'],
        ];

        return response()->json($this->taskGrouper->groupByEstado($tareas));
    }

    public function group(GroupTasksRequest $request): JsonResponse
    {
        $agrupadas = $this->taskGrouper->groupByEstado(
            $request->validated()['tareas']
        );

        return response()->json($agrupadas);
    }

    public function testCollection(): JsonResponse
    {
        $result = collect([1, 2, 3, 4])
            ->map(fn($n) => $n * 2)
            ->filter(fn($n) => $n > 5)
            ->values()
            ->all();

        return response()->json($result);
    }
}
