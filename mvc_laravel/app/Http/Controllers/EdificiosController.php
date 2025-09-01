<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Edificios;
use App\Models\Campus;

class EdificiosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $campus = Campus::all();
        return view('edificios.index', compact('campus'));       
    }

    /**
     * Obtener los datos para DataTables.
     */
    public function getEdificios(Request $request)
    {
        $draw = $request->input('draw');
        $start = $request->input('start');
        $length = $request->input('length');
        $search = $request->input('search.value');
        $orderColumn = $request->input('order.0.column');
        $orderDir = $request->input('order.0.dir');

        // Columnas de la tabla
        $columns = ['edificios.id_edificio', 'edificios.id_campu', 'edificios.nombre', 'edificios.direccion', 'edificios.latitud', 'edificios.longitud', 'edificios.imagen', 'edificios.estado', 'campus.nombre', ];

        // Iniciar la consulta
        $query = Edificios::query()
            ->join('campus', 'edificios.id_campu', '=', 'campus.id_campu')->select('edificios.*', 'campus.nombre as nombre_campu');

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
        $recordsTotal = Edificios::count();
        $recordsFiltered = $query->count();

        // Paginación
        $data = $query->offset($start)->limit($length)->get();

        // Formatear los datos para la respuesta JSON
        $formattedData = [];
        foreach ($data as $item) {
            $row = ['id_edificio' => $item->id_edificio, 'id_campu' => $item->id_campu, 'nombre' => $item->nombre, 'direccion' => $item->direccion, 'latitud' => $item->latitud, 'longitud' => $item->longitud, 'imagen' => $item->imagen, 'estado' => $item->estado, 'nombre_campu' => $item->nombre_campu, ];
            $row['action'] = '
                <button class="btn btn-sm btn-primary editRecord" data-id="' . $item->id_edificio . '">Editar</button>
                <button class="btn btn-sm btn-danger deleteRecord" data-id="' . $item->id_edificio . '">Eliminar</button>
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
            $request->validate(['id_campu' => 'required|string|max:255', 'nombre' => 'required|string|max:255', 'direccion' => 'required|string|max:255', 'latitud' => 'required|string|max:255', 'longitud' => 'required|string|max:255', 'imagen' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

            Edificios::create($request->all());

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
        $request->validate(['id_campu' => 'required|string|max:255', 'nombre' => 'required|string|max:255', 'direccion' => 'required|string|max:255', 'latitud' => 'required|string|max:255', 'longitud' => 'required|string|max:255', 'imagen' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

        $edificios = Edificios::findOrFail($id);
        $edificios->update($request->all());

        return response()->json(['success' => 'Registro actualizado correctamente.']);
    }

    /**
     * Obtener un registro para editar.
     */
    public function edit($id)
    {
        $edificios = Edificios::findOrFail($id);
        return response()->json($edificios);
    }

    /**
     * Eliminar un registro.
     */
    public function destroy($id)
    {
        $edificios = Edificios::findOrFail($id);
        $edificios->delete();
        return response()->json(['success' => 'Registro eliminado correctamente.']);
    }
}
