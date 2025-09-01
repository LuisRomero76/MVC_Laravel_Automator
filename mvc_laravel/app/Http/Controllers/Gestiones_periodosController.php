<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Gestiones_periodos;

class Gestiones_periodosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('gestiones_periodos.index');       
    }

    /**
     * Obtener los datos para DataTables.
     */
    public function getGestiones_periodos(Request $request)
    {
        $draw = $request->input('draw');
        $start = $request->input('start');
        $length = $request->input('length');
        $search = $request->input('search.value');
        $orderColumn = $request->input('order.0.column');
        $orderDir = $request->input('order.0.dir');

        // Columnas de la tabla
        $columns = ['gestiones_periodos.id_gestion_periodo', 'gestiones_periodos.gestion', 'gestiones_periodos.periodo', 'gestiones_periodos.tipo', 'gestiones_periodos.estado', ];

        // Iniciar la consulta
        $query = Gestiones_periodos::query()->select('gestiones_periodos.*');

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
        $recordsTotal = Gestiones_periodos::count();
        $recordsFiltered = $query->count();

        // Paginación
        $data = $query->offset($start)->limit($length)->get();

        // Formatear los datos para la respuesta JSON
        $formattedData = [];
        foreach ($data as $item) {
            $row = ['id_gestion_periodo' => $item->id_gestion_periodo, 'gestion' => $item->gestion, 'periodo' => $item->periodo, 'tipo' => $item->tipo, 'estado' => $item->estado, ];
            $row['action'] = '
                <button class="btn btn-sm btn-primary editRecord" data-id="' . $item->id_gestion_periodo . '">Editar</button>
                <button class="btn btn-sm btn-danger deleteRecord" data-id="' . $item->id_gestion_periodo . '">Eliminar</button>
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
            $request->validate(['gestion' => 'required|string|max:255', 'periodo' => 'required|string|max:255', 'tipo' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

            Gestiones_periodos::create($request->all());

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
        $request->validate(['gestion' => 'required|string|max:255', 'periodo' => 'required|string|max:255', 'tipo' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

        $gestiones_periodos = Gestiones_periodos::findOrFail($id);
        $gestiones_periodos->update($request->all());

        return response()->json(['success' => 'Registro actualizado correctamente.']);
    }

    /**
     * Obtener un registro para editar.
     */
    public function edit($id)
    {
        $gestiones_periodos = Gestiones_periodos::findOrFail($id);
        return response()->json($gestiones_periodos);
    }

    /**
     * Eliminar un registro.
     */
    public function destroy($id)
    {
        $gestiones_periodos = Gestiones_periodos::findOrFail($id);
        $gestiones_periodos->delete();
        return response()->json(['success' => 'Registro eliminado correctamente.']);
    }
}
