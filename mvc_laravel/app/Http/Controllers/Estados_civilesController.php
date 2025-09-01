<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Estados_civiles;

class Estados_civilesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('estados_civiles.index');       
    }

    /**
     * Obtener los datos para DataTables.
     */
    public function getEstados_civiles(Request $request)
    {
        $draw = $request->input('draw');
        $start = $request->input('start');
        $length = $request->input('length');
        $search = $request->input('search.value');
        $orderColumn = $request->input('order.0.column');
        $orderDir = $request->input('order.0.dir');

        // Columnas de la tabla
        $columns = ['estados_civiles.id_estado_civil', 'estados_civiles.nombre', 'estados_civiles.estado', ];

        // Iniciar la consulta
        $query = Estados_civiles::query()->select('estados_civiles.*');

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
        $recordsTotal = Estados_civiles::count();
        $recordsFiltered = $query->count();

        // Paginación
        $data = $query->offset($start)->limit($length)->get();

        // Formatear los datos para la respuesta JSON
        $formattedData = [];
        foreach ($data as $item) {
            $row = ['id_estado_civil' => $item->id_estado_civil, 'nombre' => $item->nombre, 'estado' => $item->estado, ];
            $row['action'] = '
                <button class="btn btn-sm btn-primary editRecord" data-id="' . $item->id_estado_civil . '">Editar</button>
                <button class="btn btn-sm btn-danger deleteRecord" data-id="' . $item->id_estado_civil . '">Eliminar</button>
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
            $request->validate(['nombre' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

            Estados_civiles::create($request->all());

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
        $request->validate(['nombre' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

        $estados_civiles = Estados_civiles::findOrFail($id);
        $estados_civiles->update($request->all());

        return response()->json(['success' => 'Registro actualizado correctamente.']);
    }

    /**
     * Obtener un registro para editar.
     */
    public function edit($id)
    {
        $estados_civiles = Estados_civiles::findOrFail($id);
        return response()->json($estados_civiles);
    }

    /**
     * Eliminar un registro.
     */
    public function destroy($id)
    {
        $estados_civiles = Estados_civiles::findOrFail($id);
        $estados_civiles->delete();
        return response()->json(['success' => 'Registro eliminado correctamente.']);
    }
}
