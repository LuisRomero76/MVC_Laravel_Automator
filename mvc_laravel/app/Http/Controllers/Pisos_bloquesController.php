<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pisos_bloques;
use App\Models\Bloques;
use App\Models\Pisos;

class Pisos_bloquesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $bloques = Bloques::all();
        $pisos = Pisos::all();
        return view('pisos_bloques.index', compact('bloques', 'pisos'));       
    }

    /**
     * Obtener los datos para DataTables.
     */
    public function getPisos_bloques(Request $request)
    {
        $draw = $request->input('draw');
        $start = $request->input('start');
        $length = $request->input('length');
        $search = $request->input('search.value');
        $orderColumn = $request->input('order.0.column');
        $orderDir = $request->input('order.0.dir');

        // Columnas de la tabla
        $columns = ['pisos_bloques.id_piso_bloque', 'pisos_bloques.id_bloque', 'pisos_bloques.id_piso', 'pisos_bloques.nombre', 'pisos_bloques.cantidad_ambientes', 'pisos_bloques.imagen', 'pisos_bloques.estado', 'bloques.nombre', 'pisos.nombre', ];

        // Iniciar la consulta
        $query = Pisos_bloques::query()
            ->join('bloques', 'pisos_bloques.id_bloque', '=', 'bloques.id_bloque')
            ->join('pisos', 'pisos_bloques.id_piso', '=', 'pisos.id_piso')->select('pisos_bloques.*', 'bloques.nombre as nombre_bloque', 'pisos.nombre as nombre_piso');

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
        $recordsTotal = Pisos_bloques::count();
        $recordsFiltered = $query->count();

        // Paginación
        $data = $query->offset($start)->limit($length)->get();

        // Formatear los datos para la respuesta JSON
        $formattedData = [];
        foreach ($data as $item) {
            $row = ['id_piso_bloque' => $item->id_piso_bloque, 'id_bloque' => $item->id_bloque, 'id_piso' => $item->id_piso, 'nombre' => $item->nombre, 'cantidad_ambientes' => $item->cantidad_ambientes, 'imagen' => $item->imagen, 'estado' => $item->estado, 'nombre_bloque' => $item->nombre_bloque, 'nombre_piso' => $item->nombre_piso, ];
            $row['action'] = '
                <button class="btn btn-sm btn-primary editRecord" data-id="' . $item->id_piso_bloque . '">Editar</button>
                <button class="btn btn-sm btn-danger deleteRecord" data-id="' . $item->id_piso_bloque . '">Eliminar</button>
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
            $request->validate(['id_bloque' => 'required|string|max:255', 'id_piso' => 'required|string|max:255', 'nombre' => 'required|string|max:255', 'cantidad_ambientes' => 'required|string|max:255', 'imagen' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

            Pisos_bloques::create($request->all());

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
        $request->validate(['id_bloque' => 'required|string|max:255', 'id_piso' => 'required|string|max:255', 'nombre' => 'required|string|max:255', 'cantidad_ambientes' => 'required|string|max:255', 'imagen' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

        $pisos_bloques = Pisos_bloques::findOrFail($id);
        $pisos_bloques->update($request->all());

        return response()->json(['success' => 'Registro actualizado correctamente.']);
    }

    /**
     * Obtener un registro para editar.
     */
    public function edit($id)
    {
        $pisos_bloques = Pisos_bloques::findOrFail($id);
        return response()->json($pisos_bloques);
    }

    /**
     * Eliminar un registro.
     */
    public function destroy($id)
    {
        $pisos_bloques = Pisos_bloques::findOrFail($id);
        $pisos_bloques->delete();
        return response()->json(['success' => 'Registro eliminado correctamente.']);
    }
}
