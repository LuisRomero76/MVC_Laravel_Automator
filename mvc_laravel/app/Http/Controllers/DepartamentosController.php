<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Departamentos;
use App\Models\Paises;

class DepartamentosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $paiss = Paises::all();
        return view('departamentos.index', compact('paiss'));       
    }

    /**
     * Obtener los datos para DataTables.
     */
    public function getDepartamentos(Request $request)
    {
        $draw = $request->input('draw');
        $start = $request->input('start');
        $length = $request->input('length');
        $search = $request->input('search.value');
        $orderColumn = $request->input('order.0.column');
        $orderDir = $request->input('order.0.dir');

        // Columnas de la tabla
        $columns = ['departamentos.id_departamento', 'departamentos.id_pais', 'departamentos.nombre', 'departamentos.estado', 'paises.nombre', ];

        // Iniciar la consulta
        $query = Departamentos::query()
            ->join('paises', 'departamentos.id_pais', '=', 'paises.id_pais')->select('departamentos.*', 'paises.nombre as nombre_pais');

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
        $recordsTotal = Departamentos::count();
        $recordsFiltered = $query->count();

        // Paginación
        $data = $query->offset($start)->limit($length)->get();

        // Formatear los datos para la respuesta JSON
        $formattedData = [];
        foreach ($data as $item) {
            $row = ['id_departamento' => $item->id_departamento, 'id_pais' => $item->id_pais, 'nombre' => $item->nombre, 'estado' => $item->estado, 'nombre_pais' => $item->nombre_pais, ];
            $row['action'] = '
                <button class="btn btn-sm btn-primary editRecord" data-id="' . $item->id_departamento . '">Editar</button>
                <button class="btn btn-sm btn-danger deleteRecord" data-id="' . $item->id_departamento . '">Eliminar</button>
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
            $request->validate(['id_pais' => 'required|string|max:255', 'nombre' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

            Departamentos::create($request->all());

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
        $request->validate(['id_pais' => 'required|string|max:255', 'nombre' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

        $departamentos = Departamentos::findOrFail($id);
        $departamentos->update($request->all());

        return response()->json(['success' => 'Registro actualizado correctamente.']);
    }

    /**
     * Obtener un registro para editar.
     */
    public function edit($id)
    {
        $departamentos = Departamentos::findOrFail($id);
        return response()->json($departamentos);
    }

    /**
     * Eliminar un registro.
     */
    public function destroy($id)
    {
        $departamentos = Departamentos::findOrFail($id);
        $departamentos->delete();
        return response()->json(['success' => 'Registro eliminado correctamente.']);
    }
}
