<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Provincias;
use App\Models\Departamentos;

class ProvinciasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $departamentos = Departamentos::all();
        return view('provincias.index', compact('departamentos'));       
    }

    /**
     * Obtener los datos para DataTables.
     */
    public function getProvincias(Request $request)
    {
        $draw = $request->input('draw');
        $start = $request->input('start');
        $length = $request->input('length');
        $search = $request->input('search.value');
        $orderColumn = $request->input('order.0.column');
        $orderDir = $request->input('order.0.dir');

        // Columnas de la tabla
        $columns = ['provincias.id_provincia', 'provincias.id_departamento', 'provincias.nombre', 'provincias.estado', 'departamentos.nombre', ];

        // Iniciar la consulta
        $query = Provincias::query()
            ->join('departamentos', 'provincias.id_departamento', '=', 'departamentos.id_departamento')->select('provincias.*', 'departamentos.nombre as nombre_departamento');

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
        $recordsTotal = Provincias::count();
        $recordsFiltered = $query->count();

        // Paginación
        $data = $query->offset($start)->limit($length)->get();

        // Formatear los datos para la respuesta JSON
        $formattedData = [];
        foreach ($data as $item) {
            $row = ['id_provincia' => $item->id_provincia, 'id_departamento' => $item->id_departamento, 'nombre' => $item->nombre, 'estado' => $item->estado, 'nombre_departamento' => $item->nombre_departamento, ];
            $row['action'] = '
                <button class="btn btn-sm btn-primary editRecord" data-id="' . $item->id_provincia . '">Editar</button>
                <button class="btn btn-sm btn-danger deleteRecord" data-id="' . $item->id_provincia . '">Eliminar</button>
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
            $request->validate(['id_departamento' => 'required|string|max:255', 'nombre' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

            Provincias::create($request->all());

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
        $request->validate(['id_departamento' => 'required|string|max:255', 'nombre' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

        $provincias = Provincias::findOrFail($id);
        $provincias->update($request->all());

        return response()->json(['success' => 'Registro actualizado correctamente.']);
    }

    /**
     * Obtener un registro para editar.
     */
    public function edit($id)
    {
        $provincias = Provincias::findOrFail($id);
        return response()->json($provincias);
    }

    /**
     * Eliminar un registro.
     */
    public function destroy($id)
    {
        $provincias = Provincias::findOrFail($id);
        $provincias->delete();
        return response()->json(['success' => 'Registro eliminado correctamente.']);
    }
}
