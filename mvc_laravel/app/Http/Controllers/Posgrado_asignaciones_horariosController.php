<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Posgrado_asignaciones_horarios;
use App\Models\Ambientes;
use App\Models\Dias;
use App\Models\Horas_clases;
use App\Models\Posgrado_asignaciones_docentes;

class Posgrado_asignaciones_horariosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posgrado_asignacion_docentes = Posgrado_asignaciones_docentes::all();
        $ambientes = Ambientes::all();
        $dias = Dias::all();
        $hora_clases = Horas_clases::all();
        return view('posgrado_asignaciones_horarios.index', compact('posgrado_asignacion_docentes', 'ambientes', 'dias', 'hora_clases'));       
    }

    /**
     * Obtener los datos para DataTables.
     */
    public function getPosgrado_asignaciones_horarios(Request $request)
    {
        $draw = $request->input('draw');
        $start = $request->input('start');
        $length = $request->input('length');
        $search = $request->input('search.value');
        $orderColumn = $request->input('order.0.column');
        $orderDir = $request->input('order.0.dir');

        // Columnas de la tabla
        $columns = ['posgrado_asignaciones_horarios.id_posgrado_asignacion_horario', 'posgrado_asignaciones_horarios.id_posgrado_asignacion_docente', 'posgrado_asignaciones_horarios.id_ambiente', 'posgrado_asignaciones_horarios.id_dia', 'posgrado_asignaciones_horarios.id_hora_clase', 'posgrado_asignaciones_horarios.clase_link', 'posgrado_asignaciones_horarios.clase_descripcion', 'posgrado_asignaciones_horarios.fecha_registro', 'posgrado_asignaciones_horarios.estado', 'posgrado_asignaciones_docentes.tipo_calificacion', 'ambientes.nombre', 'dias.nombre', 'horas_clases.estado', ];

        // Iniciar la consulta
        $query = Posgrado_asignaciones_horarios::query()
            ->join('posgrado_asignaciones_docentes', 'posgrado_asignaciones_horarios.id_posgrado_asignacion_docente', '=', 'posgrado_asignaciones_docentes.id_posgrado_asignacion_docente')
            ->join('ambientes', 'posgrado_asignaciones_horarios.id_ambiente', '=', 'ambientes.id_ambiente')
            ->join('dias', 'posgrado_asignaciones_horarios.id_dia', '=', 'dias.id_dia')
            ->join('horas_clases', 'posgrado_asignaciones_horarios.id_hora_clase', '=', 'horas_clases.id_hora_clase')->select('posgrado_asignaciones_horarios.*', 'posgrado_asignaciones_docentes.tipo_calificacion as tipo_calificacion_posgrado_asignacion_docente', 'ambientes.nombre as nombre_ambiente', 'dias.nombre as nombre_dia', 'horas_clases.estado as estado_hora_clase');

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
        $recordsTotal = Posgrado_asignaciones_horarios::count();
        $recordsFiltered = $query->count();

        // Paginación
        $data = $query->offset($start)->limit($length)->get();

        // Formatear los datos para la respuesta JSON
        $formattedData = [];
        foreach ($data as $item) {
            $row = ['id_posgrado_asignacion_horario' => $item->id_posgrado_asignacion_horario, 'id_posgrado_asignacion_docente' => $item->id_posgrado_asignacion_docente, 'id_ambiente' => $item->id_ambiente, 'id_dia' => $item->id_dia, 'id_hora_clase' => $item->id_hora_clase, 'clase_link' => $item->clase_link, 'clase_descripcion' => $item->clase_descripcion, 'fecha_registro' => $item->fecha_registro, 'estado' => $item->estado, 'tipo_calificacion_posgrado_asignacion_docente' => $item->tipo_calificacion_posgrado_asignacion_docente, 'nombre_ambiente' => $item->nombre_ambiente, 'nombre_dia' => $item->nombre_dia, 'estado_hora_clase' => $item->estado_hora_clase, ];
            $row['action'] = '
                <button class="btn btn-sm btn-primary editRecord" data-id="' . $item->id_posgrado_asignacion_horario . '">Editar</button>
                <button class="btn btn-sm btn-danger deleteRecord" data-id="' . $item->id_posgrado_asignacion_horario . '">Eliminar</button>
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
            $request->validate(['id_posgrado_asignacion_docente' => 'required|string|max:255', 'id_ambiente' => 'required|string|max:255', 'id_dia' => 'required|string|max:255', 'id_hora_clase' => 'required|string|max:255', 'clase_link' => 'required|string|max:255', 'clase_descripcion' => 'required|string|max:255', 'fecha_registro' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

            Posgrado_asignaciones_horarios::create($request->all());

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
        $request->validate(['id_posgrado_asignacion_docente' => 'required|string|max:255', 'id_ambiente' => 'required|string|max:255', 'id_dia' => 'required|string|max:255', 'id_hora_clase' => 'required|string|max:255', 'clase_link' => 'required|string|max:255', 'clase_descripcion' => 'required|string|max:255', 'fecha_registro' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

        $posgrado_asignaciones_horarios = Posgrado_asignaciones_horarios::findOrFail($id);
        $posgrado_asignaciones_horarios->update($request->all());

        return response()->json(['success' => 'Registro actualizado correctamente.']);
    }

    /**
     * Obtener un registro para editar.
     */
    public function edit($id)
    {
        $posgrado_asignaciones_horarios = Posgrado_asignaciones_horarios::findOrFail($id);
        return response()->json($posgrado_asignaciones_horarios);
    }

    /**
     * Eliminar un registro.
     */
    public function destroy($id)
    {
        $posgrado_asignaciones_horarios = Posgrado_asignaciones_horarios::findOrFail($id);
        $posgrado_asignaciones_horarios->delete();
        return response()->json(['success' => 'Registro eliminado correctamente.']);
    }
}
