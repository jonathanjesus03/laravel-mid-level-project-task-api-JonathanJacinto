<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    /**
     * @OA\Get(
     *  path="/api/projects",
     *  tags={"Projects"},
     *  summary="Listar proyectos con filtros",
     *  @OA\Parameter(name="status", in="query", @OA\Schema(type="string", enum={"active","inactive"})),
     *  @OA\Parameter(name="name", in="query", @OA\Schema(type="string")),
     *  @OA\Parameter(name="from", in="query", @OA\Schema(type="string", format="date")),
     *  @OA\Parameter(name="to", in="query", @OA\Schema(type="string", format="date")),
     *  @OA\Response(response=200, description="OK")
     * )
     */
    public function index(Request $request) {
        $q = Project::query();

        $q->when($request->filled('status'), fn($qq) => $qq->where('status', $request->status));
        $q->when($request->filled('name'), fn($qq) =>
            $qq->where('name','like','%'.$request->name.'%')
        );
        if ($request->filled('from') || $request->filled('to')) {
            $from = $request->input('from', '1900-01-01');
            $to   = $request->input('to',   now()->toDateString());
            $q->whereBetween('created_at', [$from, $to]);
        }

        return response()->json($q->latest()->paginate(15));
    }

    /**
     * @OA\Post(
     *  path="/api/projects",
     *  tags={"Projects"},
     *  summary="Crear proyecto",
     *  @OA\RequestBody(
     *      required=true,
     *      @OA\JsonContent(
     *          required={"name","status"},
     *          @OA\Property(property="name", type="string"),
     *          @OA\Property(property="description", type="string"),
     *          @OA\Property(property="status", type="string", enum={"active","inactive"})
     *      )
     *  ),
     *  @OA\Response(response=201, description="Created")
     * )
     */
    public function store(StoreProjectRequest $request) {
        $project = Project::create($request->validated());
        return response()->json($project, 201);
    }

    /**
     * @OA\Get(
     *  path="/api/projects/{id}",
     *  tags={"Projects"},
     *  summary="Obtener proyecto por ID",
     *  @OA\Parameter(
     *      name="id",
     *      in="path",
     *      required=true,
     *      @OA\Schema(type="string", format="uuid")
     *  ),
     *  @OA\Response(response=200, description="OK")
     * )
     */
    public function show(string $id) {
        $project = Project::with('tasks')->findOrFail($id);
        return response()->json($project);
    }

    /**
     * @OA\Put(
     *  path="/api/projects/{id}",
     *  tags={"Projects"},
     *  summary="Actualizar proyecto",
     *  @OA\Parameter(
     *      name="id",
     *      in="path",
     *      required=true,
     *      @OA\Schema(type="string", format="uuid")
     *  ),
     *  @OA\Response(response=200, description="OK")
     * )
     */
    public function update(UpdateProjectRequest $request, string $id) {
        $project = Project::findOrFail($id);
        $project->update($request->validated());
        return response()->json($project);
    }

    /**
     * @OA\Delete(
     *  path="/api/projects/{id}",
     *  tags={"Projects"},
     *  summary="Eliminar proyecto",
     *  @OA\Parameter(
     *      name="id",
     *      in="path",
     *      required=true,
     *      @OA\Schema(type="string", format="uuid")
     *  ),
     *  @OA\Response(response=204, description="No Content")
     * )
     */
    public function destroy(string $id) {
        $project = Project::findOrFail($id);
        $project->delete(); // soft delete
        return response()->noContent();
    }
}
