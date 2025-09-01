<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pisos;

class PisosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('pisos.index');       
    }

    /**
     * Obtener los datos para DataTables.
     */
    public function getPisos(Request $request)
    {
        $draw = $request->input('draw');
        $start = $request->input('start');
        $length = $request->input('length');
        $search = $request->input('search.value');
        $orderColumn = $request->input('order.0.column');
        $orderDir = $request->input('order.0.dir');

        // Columnas de la tabla
        $columns = ['pisos.id_piso', 'pisos.numero', 'pisos.nombre', 'pisos.estado', ];

        // Iniciar la consulta
        $query = Pisos::query()->select('pisos.*');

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
        $recordsTotal = Pisos::count();
        $recordsFiltered = $query->count();

        // Paginación
        $data = $query->offset($start)->limit($length)->get();

        // Formatear los datos para la respuesta JSON
        $formattedData = [];
        foreach ($data as $item) {
            $row = ['id_piso' => $item->id_piso, 'numero' => $item->numero, 'nombre' => $item->nombre, 'estado' => $item->estado, ];
            $row['action'] = '
                <button class="btn btn-sm btn-primary editRecord" data-id="' . $item->id_piso . '">Editar</button>
                <button class="btn btn-sm btn-danger deleteRecord" data-id="' . $item->id_piso . '">Eliminar</button>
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
            $request->validate(['numero' => 'required|string|max:255', 'nombre' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

            Pisos::create($request->all());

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
        $request->validate(['numero' => 'required|string|max:255', 'nombre' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

        $pisos = Pisos::findOrFail($id);
        $pisos->update($request->all());

        return response()->json(['success' => 'Registro actualizado correctamente.']);
    }

    /**
     * Obtener un registro para editar.
     */
    public function edit($id)
    {
        $pisos = Pisos::findOrFail($id);
        return response()->json($pisos);
    }

    /**
     * Eliminar un registro.
     */
    public function destroy($id)
    {
        $pisos = Pisos::findOrFail($id);
        $pisos->delete();
        return response()->json(['success' => 'Registro eliminado correctamente.']);
    }
}
