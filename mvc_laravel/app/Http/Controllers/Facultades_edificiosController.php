<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Facultades_edificios;
use App\Models\Edificios;
use App\Models\Facultades;

class Facultades_edificiosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $facultads = Facultades::all();
        $edificios = Edificios::all();
        return view('facultades_edificios.index', compact('facultads', 'edificios'));       
    }

    /**
     * Obtener los datos para DataTables.
     */
    public function getFacultades_edificios(Request $request)
    {
        $draw = $request->input('draw');
        $start = $request->input('start');
        $length = $request->input('length');
        $search = $request->input('search.value');
        $orderColumn = $request->input('order.0.column');
        $orderDir = $request->input('order.0.dir');

        // Columnas de la tabla
        $columns = ['facultades_edificios.id_facultad_edificio', 'facultades_edificios.id_facultad', 'facultades_edificios.id_edificio', 'facultades_edificios.fecha_asignacion', 'facultades_edificios.estado', 'facultades.nombre', 'edificios.nombre', ];

        // Iniciar la consulta
        $query = Facultades_edificios::query()
            ->join('facultades', 'facultades_edificios.id_facultad', '=', 'facultades.id_facultad')
            ->join('edificios', 'facultades_edificios.id_edificio', '=', 'edificios.id_edificio')->select('facultades_edificios.*', 'facultades.nombre as nombre_facultad', 'edificios.nombre as nombre_edificio');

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
        $recordsTotal = Facultades_edificios::count();
        $recordsFiltered = $query->count();

        // Paginación
        $data = $query->offset($start)->limit($length)->get();

        // Formatear los datos para la respuesta JSON
        $formattedData = [];
        foreach ($data as $item) {
            $row = ['id_facultad_edificio' => $item->id_facultad_edificio, 'id_facultad' => $item->id_facultad, 'id_edificio' => $item->id_edificio, 'fecha_asignacion' => $item->fecha_asignacion, 'estado' => $item->estado, 'nombre_facultad' => $item->nombre_facultad, 'nombre_edificio' => $item->nombre_edificio, ];
            $row['action'] = '
                <button class="btn btn-sm btn-primary editRecord" data-id="' . $item->id_facultad_edificio . '">Editar</button>
                <button class="btn btn-sm btn-danger deleteRecord" data-id="' . $item->id_facultad_edificio . '">Eliminar</button>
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
            $request->validate(['id_facultad' => 'required|string|max:255', 'id_edificio' => 'required|string|max:255', 'fecha_asignacion' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

            Facultades_edificios::create($request->all());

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
        $request->validate(['id_facultad' => 'required|string|max:255', 'id_edificio' => 'required|string|max:255', 'fecha_asignacion' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

        $facultades_edificios = Facultades_edificios::findOrFail($id);
        $facultades_edificios->update($request->all());

        return response()->json(['success' => 'Registro actualizado correctamente.']);
    }

    /**
     * Obtener un registro para editar.
     */
    public function edit($id)
    {
        $facultades_edificios = Facultades_edificios::findOrFail($id);
        return response()->json($facultades_edificios);
    }

    /**
     * Eliminar un registro.
     */
    public function destroy($id)
    {
        $facultades_edificios = Facultades_edificios::findOrFail($id);
        $facultades_edificios->delete();
        return response()->json(['success' => 'Registro eliminado correctamente.']);
    }
}
