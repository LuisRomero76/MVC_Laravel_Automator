<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Areas;
use App\Models\Universidades;

class AreasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $universidads = Universidades::all();
        return view('areas.index', compact('universidads'));       
    }

    /**
     * Obtener los datos para DataTables.
     */
    public function getAreas(Request $request)
    {
        $draw = $request->input('draw');
        $start = $request->input('start');
        $length = $request->input('length');
        $search = $request->input('search.value');
        $orderColumn = $request->input('order.0.column');
        $orderDir = $request->input('order.0.dir');

        // Columnas de la tabla
        $columns = ['areas.id_area', 'areas.id_universidad', 'areas.nombre', 'areas.nombre_abreviado', 'areas.estado', 'universidades.nombre', ];

        // Iniciar la consulta
        $query = Areas::query()
            ->join('universidades', 'areas.id_universidad', '=', 'universidades.id_universidad')->select('areas.*', 'universidades.nombre as nombre_universidad');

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
        $recordsTotal = Areas::count();
        $recordsFiltered = $query->count();

        // Paginación
        $data = $query->offset($start)->limit($length)->get();

        // Formatear los datos para la respuesta JSON
        $formattedData = [];
        foreach ($data as $item) {
            $row = ['id_area' => $item->id_area, 'id_universidad' => $item->id_universidad, 'nombre' => $item->nombre, 'nombre_abreviado' => $item->nombre_abreviado, 'estado' => $item->estado, 'nombre_universidad' => $item->nombre_universidad, ];
            $row['action'] = '
                <button class="btn btn-sm btn-primary editRecord" data-id="' . $item->id_area . '">Editar</button>
                <button class="btn btn-sm btn-danger deleteRecord" data-id="' . $item->id_area . '">Eliminar</button>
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
            $request->validate(['id_universidad' => 'required|string|max:255', 'nombre' => 'required|string|max:255', 'nombre_abreviado' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

            Areas::create($request->all());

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
        $request->validate(['id_universidad' => 'required|string|max:255', 'nombre' => 'required|string|max:255', 'nombre_abreviado' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

        $areas = Areas::findOrFail($id);
        $areas->update($request->all());

        return response()->json(['success' => 'Registro actualizado correctamente.']);
    }

    /**
     * Obtener un registro para editar.
     */
    public function edit($id)
    {
        $areas = Areas::findOrFail($id);
        return response()->json($areas);
    }

    /**
     * Eliminar un registro.
     */
    public function destroy($id)
    {
        $areas = Areas::findOrFail($id);
        $areas->delete();
        return response()->json(['success' => 'Registro eliminado correctamente.']);
    }
}
