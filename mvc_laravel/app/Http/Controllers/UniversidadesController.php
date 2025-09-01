<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Universidades;

class UniversidadesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('universidades.index');       
    }

    /**
     * Obtener los datos para DataTables.
     */
    public function getUniversidades(Request $request)
    {
        $draw = $request->input('draw');
        $start = $request->input('start');
        $length = $request->input('length');
        $search = $request->input('search.value');
        $orderColumn = $request->input('order.0.column');
        $orderDir = $request->input('order.0.dir');

        // Columnas de la tabla
        $columns = ['universidades.id_universidad', 'universidades.nombre', 'universidades.nombre_abreviado', 'universidades.inicial', 'universidades.estado', ];

        // Iniciar la consulta
        $query = Universidades::query()->select('universidades.*');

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
        $recordsTotal = Universidades::count();
        $recordsFiltered = $query->count();

        // Paginación
        $data = $query->offset($start)->limit($length)->get();

        // Formatear los datos para la respuesta JSON
        $formattedData = [];
        foreach ($data as $item) {
            $row = ['id_universidad' => $item->id_universidad, 'nombre' => $item->nombre, 'nombre_abreviado' => $item->nombre_abreviado, 'inicial' => $item->inicial, 'estado' => $item->estado, ];
            $row['action'] = '
                <button class="btn btn-sm btn-primary editRecord" data-id="' . $item->id_universidad . '">Editar</button>
                <button class="btn btn-sm btn-danger deleteRecord" data-id="' . $item->id_universidad . '">Eliminar</button>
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
            $request->validate(['nombre' => 'required|string|max:255', 'nombre_abreviado' => 'required|string|max:255', 'inicial' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

            Universidades::create($request->all());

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
        $request->validate(['nombre' => 'required|string|max:255', 'nombre_abreviado' => 'required|string|max:255', 'inicial' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

        $universidades = Universidades::findOrFail($id);
        $universidades->update($request->all());

        return response()->json(['success' => 'Registro actualizado correctamente.']);
    }

    /**
     * Obtener un registro para editar.
     */
    public function edit($id)
    {
        $universidades = Universidades::findOrFail($id);
        return response()->json($universidades);
    }

    /**
     * Eliminar un registro.
     */
    public function destroy($id)
    {
        $universidades = Universidades::findOrFail($id);
        $universidades->delete();
        return response()->json(['success' => 'Registro eliminado correctamente.']);
    }
}
