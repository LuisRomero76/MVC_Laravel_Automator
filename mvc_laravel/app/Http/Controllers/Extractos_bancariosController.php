<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Extractos_bancarios;

class Extractos_bancariosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('extractos_bancarios.index');       
    }

    /**
     * Obtener los datos para DataTables.
     */
    public function getExtractos_bancarios(Request $request)
    {
        $draw = $request->input('draw');
        $start = $request->input('start');
        $length = $request->input('length');
        $search = $request->input('search.value');
        $orderColumn = $request->input('order.0.column');
        $orderDir = $request->input('order.0.dir');

        // Columnas de la tabla
        $columns = ['extractos_bancarios.id_extracto_bancario', 'extractos_bancarios.nombre_completo', 'extractos_bancarios.carnet_identidad', 'extractos_bancarios.numero_codigo', 'extractos_bancarios.monto', 'extractos_bancarios.fecha', 'extractos_bancarios.hora', 'extractos_bancarios.procesando', 'extractos_bancarios.estado', ];

        // Iniciar la consulta
        $query = Extractos_bancarios::query()->select('extractos_bancarios.*');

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
        $recordsTotal = Extractos_bancarios::count();
        $recordsFiltered = $query->count();

        // Paginación
        $data = $query->offset($start)->limit($length)->get();

        // Formatear los datos para la respuesta JSON
        $formattedData = [];
        foreach ($data as $item) {
            $row = ['id_extracto_bancario' => $item->id_extracto_bancario, 'nombre_completo' => $item->nombre_completo, 'carnet_identidad' => $item->carnet_identidad, 'numero_codigo' => $item->numero_codigo, 'monto' => $item->monto, 'fecha' => $item->fecha, 'hora' => $item->hora, 'procesando' => $item->procesando, 'estado' => $item->estado, ];
            $row['action'] = '
                <button class="btn btn-sm btn-primary editRecord" data-id="' . $item->id_extracto_bancario . '">Editar</button>
                <button class="btn btn-sm btn-danger deleteRecord" data-id="' . $item->id_extracto_bancario . '">Eliminar</button>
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
            $request->validate(['nombre_completo' => 'required|string|max:255', 'carnet_identidad' => 'required|string|max:255', 'numero_codigo' => 'required|string|max:255', 'monto' => 'required|string|max:255', 'fecha' => 'required|string|max:255', 'hora' => 'required|string|max:255', 'procesando' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

            Extractos_bancarios::create($request->all());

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
        $request->validate(['nombre_completo' => 'required|string|max:255', 'carnet_identidad' => 'required|string|max:255', 'numero_codigo' => 'required|string|max:255', 'monto' => 'required|string|max:255', 'fecha' => 'required|string|max:255', 'hora' => 'required|string|max:255', 'procesando' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

        $extractos_bancarios = Extractos_bancarios::findOrFail($id);
        $extractos_bancarios->update($request->all());

        return response()->json(['success' => 'Registro actualizado correctamente.']);
    }

    /**
     * Obtener un registro para editar.
     */
    public function edit($id)
    {
        $extractos_bancarios = Extractos_bancarios::findOrFail($id);
        return response()->json($extractos_bancarios);
    }

    /**
     * Eliminar un registro.
     */
    public function destroy($id)
    {
        $extractos_bancarios = Extractos_bancarios::findOrFail($id);
        $extractos_bancarios->delete();
        return response()->json(['success' => 'Registro eliminado correctamente.']);
    }
}
