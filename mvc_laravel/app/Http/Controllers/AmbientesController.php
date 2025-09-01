<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ambientes;
use App\Models\Pisos_bloques;
use App\Models\Tipos_ambientes;

class AmbientesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $piso_bloques = Pisos_bloques::all();
        $tipo_ambientes = Tipos_ambientes::all();
        return view('ambientes.index', compact('piso_bloques', 'tipo_ambientes'));       
    }

    /**
     * Obtener los datos para DataTables.
     */
    public function getAmbientes(Request $request)
    {
        $draw = $request->input('draw');
        $start = $request->input('start');
        $length = $request->input('length');
        $search = $request->input('search.value');
        $orderColumn = $request->input('order.0.column');
        $orderDir = $request->input('order.0.dir');

        // Columnas de la tabla
        $columns = ['ambientes.id_ambiente', 'ambientes.id_piso_bloque', 'ambientes.id_tipo_ambiente', 'ambientes.nombre', 'ambientes.codigo', 'ambientes.capacidad', 'ambientes.metro_cuadrado', 'ambientes.imagen_exterior', 'ambientes.imagen_interior', 'ambientes.estado', 'pisos_bloques.nombre', 'tipos_ambientes.nombre', ];

        // Iniciar la consulta
        $query = Ambientes::query()
            ->join('pisos_bloques', 'ambientes.id_piso_bloque', '=', 'pisos_bloques.id_piso_bloque')
            ->join('tipos_ambientes', 'ambientes.id_tipo_ambiente', '=', 'tipos_ambientes.id_tipo_ambiente')->select('ambientes.*', 'pisos_bloques.nombre as nombre_piso_bloque', 'tipos_ambientes.nombre as nombre_tipo_ambiente');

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
        $recordsTotal = Ambientes::count();
        $recordsFiltered = $query->count();

        // Paginación
        $data = $query->offset($start)->limit($length)->get();

        // Formatear los datos para la respuesta JSON
        $formattedData = [];
        foreach ($data as $item) {
            $row = ['id_ambiente' => $item->id_ambiente, 'id_piso_bloque' => $item->id_piso_bloque, 'id_tipo_ambiente' => $item->id_tipo_ambiente, 'nombre' => $item->nombre, 'codigo' => $item->codigo, 'capacidad' => $item->capacidad, 'metro_cuadrado' => $item->metro_cuadrado, 'imagen_exterior' => $item->imagen_exterior, 'imagen_interior' => $item->imagen_interior, 'estado' => $item->estado, 'nombre_piso_bloque' => $item->nombre_piso_bloque, 'nombre_tipo_ambiente' => $item->nombre_tipo_ambiente, ];
            $row['action'] = '
                <button class="btn btn-sm btn-primary editRecord" data-id="' . $item->id_ambiente . '">Editar</button>
                <button class="btn btn-sm btn-danger deleteRecord" data-id="' . $item->id_ambiente . '">Eliminar</button>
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
            $request->validate(['id_piso_bloque' => 'required|string|max:255', 'id_tipo_ambiente' => 'required|string|max:255', 'nombre' => 'required|string|max:255', 'codigo' => 'required|string|max:255', 'capacidad' => 'required|string|max:255', 'metro_cuadrado' => 'required|string|max:255', 'imagen_exterior' => 'required|string|max:255', 'imagen_interior' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

            Ambientes::create($request->all());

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
        $request->validate(['id_piso_bloque' => 'required|string|max:255', 'id_tipo_ambiente' => 'required|string|max:255', 'nombre' => 'required|string|max:255', 'codigo' => 'required|string|max:255', 'capacidad' => 'required|string|max:255', 'metro_cuadrado' => 'required|string|max:255', 'imagen_exterior' => 'required|string|max:255', 'imagen_interior' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

        $ambientes = Ambientes::findOrFail($id);
        $ambientes->update($request->all());

        return response()->json(['success' => 'Registro actualizado correctamente.']);
    }

    /**
     * Obtener un registro para editar.
     */
    public function edit($id)
    {
        $ambientes = Ambientes::findOrFail($id);
        return response()->json($ambientes);
    }

    /**
     * Eliminar un registro.
     */
    public function destroy($id)
    {
        $ambientes = Ambientes::findOrFail($id);
        $ambientes->delete();
        return response()->json(['success' => 'Registro eliminado correctamente.']);
    }
}
