<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Posgrado_clases_videos;
use App\Models\Posgrado_asignaciones_horarios;

class Posgrado_clases_videosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posgrado_asignacion_horarios = Posgrado_asignaciones_horarios::all();
        return view('posgrado_clases_videos.index', compact('posgrado_asignacion_horarios'));       
    }

    /**
     * Obtener los datos para DataTables.
     */
    public function getPosgrado_clases_videos(Request $request)
    {
        $draw = $request->input('draw');
        $start = $request->input('start');
        $length = $request->input('length');
        $search = $request->input('search.value');
        $orderColumn = $request->input('order.0.column');
        $orderDir = $request->input('order.0.dir');

        // Columnas de la tabla
        $columns = ['posgrado_clases_videos.id_posgrado_clase_video', 'posgrado_clases_videos.id_posgrado_asignacion_horario', 'posgrado_clases_videos.clase_link', 'posgrado_clases_videos.clase_fecha', 'posgrado_clases_videos.clase_hora_inicio', 'posgrado_clases_videos.clase_hora_fin', 'posgrado_clases_videos.clase_duracion', 'posgrado_clases_videos.fecha_registro', 'posgrado_clases_videos.estado', 'posgrado_asignaciones_horarios.id_hora_clase', ];

        // Iniciar la consulta
        $query = Posgrado_clases_videos::query()
            ->join('posgrado_asignaciones_horarios', 'posgrado_clases_videos.id_posgrado_asignacion_horario', '=', 'posgrado_asignaciones_horarios.id_posgrado_asignacion_horario')->select('posgrado_clases_videos.*', 'posgrado_asignaciones_horarios.id_hora_clase as id_hora_clase_posgrado_asignacion_horario');

        // Búsqueda global
        if (!empty($search)) {
            $query->where(function ($q) use ($search, $columns) {
                foreach ($columns as $column) {
                    $q->orWhere($column, 'like', '%' . $search . '%');
                }
            });
        }

        // Ordenamiento
        if (isset($orderColumn)) {
            $query->orderBy($columns[$orderColumn], $orderDir);
        }

        // Contar registros totales y filtrados
        $recordsTotal = Posgrado_clases_videos::count();
        $recordsFiltered = $query->count();

        // Paginación
        $data = $query->offset($start)->limit($length)->get();

        // Formatear los datos para la respuesta JSON
        $formattedData = [];
        foreach ($data as $item) {
            $row = ['id_posgrado_clase_video' => $item->id_posgrado_clase_video, 'id_posgrado_asignacion_horario' => $item->id_posgrado_asignacion_horario, 'clase_link' => $item->clase_link, 'clase_fecha' => $item->clase_fecha, 'clase_hora_inicio' => $item->clase_hora_inicio, 'clase_hora_fin' => $item->clase_hora_fin, 'clase_duracion' => $item->clase_duracion, 'fecha_registro' => $item->fecha_registro, 'estado' => $item->estado, 'id_hora_clase_posgrado_asignacion_horario' => $item->id_hora_clase_posgrado_asignacion_horario, ];
            $row['action'] = '
                <button class="btn btn-sm btn-primary editRecord" data-id="' . $item->id_posgrado_clase_video . '">Editar</button>
                <button class="btn btn-sm btn-danger deleteRecord" data-id="' . $item->id_posgrado_clase_video . '">Eliminar</button>
            ';
            $formattedData[] = $row;
        }

        // Retornar la respuesta JSON
        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $formattedData,
        ]);
    }

    /**
     * Almacenar un nuevo registro.
     */
    public function store(Request $request)
    {
        try {
            $request->validate(['id_posgrado_asignacion_horario' => 'required|string|max:255', 'clase_link' => 'required|string|max:255', 'clase_fecha' => 'required|string|max:255', 'clase_hora_inicio' => 'required|string|max:255', 'clase_hora_fin' => 'required|string|max:255', 'clase_duracion' => 'required|string|max:255', 'fecha_registro' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

            Posgrado_clases_videos::create($request->all());

            return response()->json(['success' => 'Registro creado correctamente.']);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Actualizar un registro existente.
     */
    public function update(Request $request, $id)
    {
        $request->validate(['id_posgrado_asignacion_horario' => 'required|string|max:255', 'clase_link' => 'required|string|max:255', 'clase_fecha' => 'required|string|max:255', 'clase_hora_inicio' => 'required|string|max:255', 'clase_hora_fin' => 'required|string|max:255', 'clase_duracion' => 'required|string|max:255', 'fecha_registro' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

        $posgrado_clases_videos = Posgrado_clases_videos::findOrFail($id);
        $posgrado_clases_videos->update($request->all());

        return response()->json(['success' => 'Registro actualizado correctamente.']);
    }

    /**
     * Obtener un registro para editar.
     */
    public function edit($id)
    {
        $posgrado_clases_videos = Posgrado_clases_videos::findOrFail($id);
        return response()->json($posgrado_clases_videos);
    }

    /**
     * Eliminar un registro.
     */
    public function destroy($id)
    {
        $posgrado_clases_videos = Posgrado_clases_videos::findOrFail($id);
        $posgrado_clases_videos->delete();
        return response()->json(['success' => 'Registro eliminado correctamente.']);
    }
}
