<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Emision_cedulas;

class Emision_cedulasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('emision_cedulas.index');       
    }

    /**
     * Obtener los datos para DataTables.
     */
    public function getEmision_cedulas(Request $request)
    {
        $draw = $request->input('draw');
        $start = $request->input('start');
        $length = $request->input('length');
        $search = $request->input('search.value');
        $orderColumn = $request->input('order.0.column');
        $orderDir = $request->input('order.0.dir');

        // Columnas de la tabla
        $columns = ['emision_cedulas.id_emision_cedula', 'emision_cedulas.nombre', 'emision_cedulas.descripcion', 'emision_cedulas.estado', ];

        // Iniciar la consulta
        $query = Emision_cedulas::query()->select('emision_cedulas.*');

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
        $recordsTotal = Emision_cedulas::count();
        $recordsFiltered = $query->count();

        // Paginación
        $data = $query->offset($start)->limit($length)->get();

        // Formatear los datos para la respuesta JSON
        $formattedData = [];
        foreach ($data as $item) {
            $row = ['id_emision_cedula' => $item->id_emision_cedula, 'nombre' => $item->nombre, 'descripcion' => $item->descripcion, 'estado' => $item->estado, ];
            $row['action'] = '
                <button class="btn btn-sm btn-primary editRecord" data-id="' . $item->id_emision_cedula . '">Editar</button>
                <button class="btn btn-sm btn-danger deleteRecord" data-id="' . $item->id_emision_cedula . '">Eliminar</button>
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
            $request->validate(['nombre' => 'required|string|max:255', 'descripcion' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

            Emision_cedulas::create($request->all());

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
        $request->validate(['nombre' => 'required|string|max:255', 'descripcion' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

        $emision_cedulas = Emision_cedulas::findOrFail($id);
        $emision_cedulas->update($request->all());

        return response()->json(['success' => 'Registro actualizado correctamente.']);
    }

    /**
     * Obtener un registro para editar.
     */
    public function edit($id)
    {
        $emision_cedulas = Emision_cedulas::findOrFail($id);
        return response()->json($emision_cedulas);
    }

    /**
     * Eliminar un registro.
     */
    public function destroy($id)
    {
        $emision_cedulas = Emision_cedulas::findOrFail($id);
        $emision_cedulas->delete();
        return response()->json(['success' => 'Registro eliminado correctamente.']);
    }
}
