<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/tasks",
     *     tags={"Tasks"},
     *     summary="Listar tareas con filtros",
     *     operationId="getTasks",
     *     @OA\Parameter(name="status", in="query", description="Estado de la tarea", required=false,
     *         @OA\Schema(type="string", enum={"pending","in_progress","done"})
     *     ),
     *     @OA\Parameter(name="priority", in="query", description="Prioridad de la tarea", required=false,
     *         @OA\Schema(type="string", enum={"low","medium","high"})
     *     ),
     *     @OA\Parameter(name="due_date", in="query", description="Fecha de vencimiento", required=false,
     *         @OA\Schema(type="string", format="date")
     *     ),
     *     @OA\Parameter(name="project_id", in="query", description="ID del proyecto", required=false,
     *         @OA\Schema(type="string", format="uuid")
     *     ),
     *     @OA\Response(response=200, description="OK")
     * )
     */
    public function index(Request $request) {
        $q = Task::query()->with('project');

        $q->when($request->filled('status'), fn($qq) => $qq->where('status', $request->status));
        $q->when($request->filled('priority'), fn($qq) => $qq->where('priority', $request->priority));
        $q->when($request->filled('project_id'), fn($qq) => $qq->where('project_id', $request->project_id));
        $q->when($request->filled('due_date'), fn($qq) => $qq->whereDate('due_date', $request->due_date));

        return response()->json($q->latest()->paginate(15));
    }

    /**
     * @OA\Post(
     *     path="/api/tasks",
     *     tags={"Tasks"},
     *     summary="Crear nueva tarea",
     *     operationId="storeTask",
     *     @OA\Response(response=201, description="Created")
     * )
     */
    public function store(StoreTaskRequest $request) {
        $task = Task::create($request->validated());
        return response()->json($task, 201);
    }

    /**
     * @OA\Get(
     *     path="/api/tasks/{id}",
     *     tags={"Tasks"},
     *     summary="Obtener detalle de una tarea",
     *     operationId="showTask",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="UUID de la tarea",
     *         @OA\Schema(type="string", format="uuid")
     *     ),
     *     @OA\Response(response=200, description="OK")
     * )
     */
    public function show(string $id) {
        $task = Task::with('project')->findOrFail($id);
        return response()->json($task);
    }

    /**
     * @OA\Put(
     *     path="/api/tasks/{id}",
     *     tags={"Tasks"},
     *     summary="Actualizar tarea",
     *     operationId="updateTask",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="UUID de la tarea",
     *         @OA\Schema(type="string", format="uuid")
     *     ),
     *     @OA\Response(response=200, description="OK")
     * )
     */
    public function update(UpdateTaskRequest $request, string $id) {
        $task = Task::findOrFail($id);
        $task->update($request->validated());
        return response()->json($task);
    }

    /**
     * @OA\Delete(
     *     path="/api/tasks/{id}",
     *     tags={"Tasks"},
     *     summary="Eliminar tarea",
     *     operationId="deleteTask",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="UUID de la tarea",
     *         @OA\Schema(type="string", format="uuid")
     *     ),
     *     @OA\Response(response=204, description="No Content")
     * )
     */
    public function destroy(string $id) {
        $task = Task::findOrFail($id);
        $task->delete();
        return response()->noContent();
    }
}
