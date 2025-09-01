<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tipos_evaluaciones_notas;

class Tipos_evaluaciones_notasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('tipos_evaluaciones_notas.index');       
    }

    /**
     * Obtener los datos para DataTables.
     */
    public function getTipos_evaluaciones_notas(Request $request)
    {
        $draw = $request->input('draw');
        $start = $request->input('start');
        $length = $request->input('length');
        $search = $request->input('search.value');
        $orderColumn = $request->input('order.0.column');
        $orderDir = $request->input('order.0.dir');

        // Columnas de la tabla
        $columns = ['tipos_evaluaciones_notas.id_tipo_evaluacion_nota', 'tipos_evaluaciones_notas.nombre', 'tipos_evaluaciones_notas.parcial', 'tipos_evaluaciones_notas.practica', 'tipos_evaluaciones_notas.laboratorio', 'tipos_evaluaciones_notas.examen_final', 'tipos_evaluaciones_notas.nota_minima_aprobacion', 'tipos_evaluaciones_notas.estado', ];

        // Iniciar la consulta
        $query = Tipos_evaluaciones_notas::query()->select('tipos_evaluaciones_notas.*');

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
        $recordsTotal = Tipos_evaluaciones_notas::count();
        $recordsFiltered = $query->count();

        // Paginación
        $data = $query->offset($start)->limit($length)->get();

        // Formatear los datos para la respuesta JSON
        $formattedData = [];
        foreach ($data as $item) {
            $row = ['id_tipo_evaluacion_nota' => $item->id_tipo_evaluacion_nota, 'nombre' => $item->nombre, 'parcial' => $item->parcial, 'practica' => $item->practica, 'laboratorio' => $item->laboratorio, 'examen_final' => $item->examen_final, 'nota_minima_aprobacion' => $item->nota_minima_aprobacion, 'estado' => $item->estado, ];
            $row['action'] = '
                <button class="btn btn-sm btn-primary editRecord" data-id="' . $item->id_tipo_evaluacion_nota . '">Editar</button>
                <button class="btn btn-sm btn-danger deleteRecord" data-id="' . $item->id_tipo_evaluacion_nota . '">Eliminar</button>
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
            $request->validate(['nombre' => 'required|string|max:255', 'parcial' => 'required|string|max:255', 'practica' => 'required|string|max:255', 'laboratorio' => 'required|string|max:255', 'examen_final' => 'required|string|max:255', 'nota_minima_aprobacion' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

            Tipos_evaluaciones_notas::create($request->all());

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
        $request->validate(['nombre' => 'required|string|max:255', 'parcial' => 'required|string|max:255', 'practica' => 'required|string|max:255', 'laboratorio' => 'required|string|max:255', 'examen_final' => 'required|string|max:255', 'nota_minima_aprobacion' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

        $tipos_evaluaciones_notas = Tipos_evaluaciones_notas::findOrFail($id);
        $tipos_evaluaciones_notas->update($request->all());

        return response()->json(['success' => 'Registro actualizado correctamente.']);
    }

    /**
     * Obtener un registro para editar.
     */
    public function edit($id)
    {
        $tipos_evaluaciones_notas = Tipos_evaluaciones_notas::findOrFail($id);
        return response()->json($tipos_evaluaciones_notas);
    }

    /**
     * Eliminar un registro.
     */
    public function destroy($id)
    {
        $tipos_evaluaciones_notas = Tipos_evaluaciones_notas::findOrFail($id);
        $tipos_evaluaciones_notas->delete();
        return response()->json(['success' => 'Registro eliminado correctamente.']);
    }
}
