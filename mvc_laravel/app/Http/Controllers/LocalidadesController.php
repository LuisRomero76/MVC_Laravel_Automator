<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Localidades;
use App\Models\Provincias;

class LocalidadesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $provincias = Provincias::all();
        return view('localidades.index', compact('provincias'));       
    }

    /**
     * Obtener los datos para DataTables.
     */
    public function getLocalidades(Request $request)
    {
        $draw = $request->input('draw');
        $start = $request->input('start');
        $length = $request->input('length');
        $search = $request->input('search.value');
        $orderColumn = $request->input('order.0.column');
        $orderDir = $request->input('order.0.dir');

        // Columnas de la tabla
        $columns = ['localidades.id_localidad', 'localidades.id_provincia', 'localidades.nombre', 'localidades.estado', 'provincias.nombre', ];

        // Iniciar la consulta
        $query = Localidades::query()
            ->join('provincias', 'localidades.id_provincia', '=', 'provincias.id_provincia')->select('localidades.*', 'provincias.nombre as nombre_provincia');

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
        $recordsTotal = Localidades::count();
        $recordsFiltered = $query->count();

        // Paginación
        $data = $query->offset($start)->limit($length)->get();

        // Formatear los datos para la respuesta JSON
        $formattedData = [];
        foreach ($data as $item) {
            $row = ['id_localidad' => $item->id_localidad, 'id_provincia' => $item->id_provincia, 'nombre' => $item->nombre, 'estado' => $item->estado, 'nombre_provincia' => $item->nombre_provincia, ];
            $row['action'] = '
                <button class="btn btn-sm btn-primary editRecord" data-id="' . $item->id_localidad . '">Editar</button>
                <button class="btn btn-sm btn-danger deleteRecord" data-id="' . $item->id_localidad . '">Eliminar</button>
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
            $request->validate(['id_provincia' => 'required|string|max:255', 'nombre' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

            Localidades::create($request->all());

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
        $request->validate(['id_provincia' => 'required|string|max:255', 'nombre' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

        $localidades = Localidades::findOrFail($id);
        $localidades->update($request->all());

        return response()->json(['success' => 'Registro actualizado correctamente.']);
    }

    /**
     * Obtener un registro para editar.
     */
    public function edit($id)
    {
        $localidades = Localidades::findOrFail($id);
        return response()->json($localidades);
    }

    /**
     * Eliminar un registro.
     */
    public function destroy($id)
    {
        $localidades = Localidades::findOrFail($id);
        $localidades->delete();
        return response()->json(['success' => 'Registro eliminado correctamente.']);
    }
}
