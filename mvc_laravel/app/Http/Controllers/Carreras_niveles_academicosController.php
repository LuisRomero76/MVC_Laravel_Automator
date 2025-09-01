<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Carreras_niveles_academicos;

class Carreras_niveles_academicosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('carreras_niveles_academicos.index');       
    }

    /**
     * Obtener los datos para DataTables.
     */
    public function getCarreras_niveles_academicos(Request $request)
    {
        $draw = $request->input('draw');
        $start = $request->input('start');
        $length = $request->input('length');
        $search = $request->input('search.value');
        $orderColumn = $request->input('order.0.column');
        $orderDir = $request->input('order.0.dir');

        // Columnas de la tabla
        $columns = ['carreras_niveles_academicos.id_carrera_nivel_academico', 'carreras_niveles_academicos.nombre', 'carreras_niveles_academicos.descripcion', 'carreras_niveles_academicos.estado', ];

        // Iniciar la consulta
        $query = Carreras_niveles_academicos::query()->select('carreras_niveles_academicos.*');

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
        $recordsTotal = Carreras_niveles_academicos::count();
        $recordsFiltered = $query->count();

        // Paginación
        $data = $query->offset($start)->limit($length)->get();

        // Formatear los datos para la respuesta JSON
        $formattedData = [];
        foreach ($data as $item) {
            $row = ['id_carrera_nivel_academico' => $item->id_carrera_nivel_academico, 'nombre' => $item->nombre, 'descripcion' => $item->descripcion, 'estado' => $item->estado, ];
            $row['action'] = '
                <button class="btn btn-sm btn-primary editRecord" data-id="' . $item->id_carrera_nivel_academico . '">Editar</button>
                <button class="btn btn-sm btn-danger deleteRecord" data-id="' . $item->id_carrera_nivel_academico . '">Eliminar</button>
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

            Carreras_niveles_academicos::create($request->all());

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

        $carreras_niveles_academicos = Carreras_niveles_academicos::findOrFail($id);
        $carreras_niveles_academicos->update($request->all());

        return response()->json(['success' => 'Registro actualizado correctamente.']);
    }

    /**
     * Obtener un registro para editar.
     */
    public function edit($id)
    {
        $carreras_niveles_academicos = Carreras_niveles_academicos::findOrFail($id);
        return response()->json($carreras_niveles_academicos);
    }

    /**
     * Eliminar un registro.
     */
    public function destroy($id)
    {
        $carreras_niveles_academicos = Carreras_niveles_academicos::findOrFail($id);
        $carreras_niveles_academicos->delete();
        return response()->json(['success' => 'Registro eliminado correctamente.']);
    }
}
