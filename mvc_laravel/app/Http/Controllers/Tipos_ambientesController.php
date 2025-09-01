<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tipos_ambientes;

class Tipos_ambientesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('tipos_ambientes.index');       
    }

    /**
     * Obtener los datos para DataTables.
     */
    public function getTipos_ambientes(Request $request)
    {
        $draw = $request->input('draw');
        $start = $request->input('start');
        $length = $request->input('length');
        $search = $request->input('search.value');
        $orderColumn = $request->input('order.0.column');
        $orderDir = $request->input('order.0.dir');

        // Columnas de la tabla
        $columns = ['tipos_ambientes.id_tipo_ambiente', 'tipos_ambientes.nombre', 'tipos_ambientes.estado', ];

        // Iniciar la consulta
        $query = Tipos_ambientes::query()->select('tipos_ambientes.*');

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
        $recordsTotal = Tipos_ambientes::count();
        $recordsFiltered = $query->count();

        // Paginación
        $data = $query->offset($start)->limit($length)->get();

        // Formatear los datos para la respuesta JSON
        $formattedData = [];
        foreach ($data as $item) {
            $row = ['id_tipo_ambiente' => $item->id_tipo_ambiente, 'nombre' => $item->nombre, 'estado' => $item->estado, ];
            $row['action'] = '
                <button class="btn btn-sm btn-primary editRecord" data-id="' . $item->id_tipo_ambiente . '">Editar</button>
                <button class="btn btn-sm btn-danger deleteRecord" data-id="' . $item->id_tipo_ambiente . '">Eliminar</button>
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

            Tipos_ambientes::create($request->all());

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

        $tipos_ambientes = Tipos_ambientes::findOrFail($id);
        $tipos_ambientes->update($request->all());

        return response()->json(['success' => 'Registro actualizado correctamente.']);
    }

    /**
     * Obtener un registro para editar.
     */
    public function edit($id)
    {
        $tipos_ambientes = Tipos_ambientes::findOrFail($id);
        return response()->json($tipos_ambientes);
    }

    /**
     * Eliminar un registro.
     */
    public function destroy($id)
    {
        $tipos_ambientes = Tipos_ambientes::findOrFail($id);
        $tipos_ambientes->delete();
        return response()->json(['success' => 'Registro eliminado correctamente.']);
    }
}
