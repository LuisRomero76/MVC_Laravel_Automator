<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Posgrados_contratos_detalles_desglose;
use App\Models\Posgrados_contratos_detalles;

class Posgrados_contratos_detalles_desgloseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posgrado_contrato_detalles = Posgrados_contratos_detalles::all();
        return view('posgrados_contratos_detalles_desglose.index', compact('posgrado_contrato_detalles'));       
    }

    /**
     * Obtener los datos para DataTables.
     */
    public function getPosgrados_contratos_detalles_desglose(Request $request)
    {
        $draw = $request->input('draw');
        $start = $request->input('start');
        $length = $request->input('length');
        $search = $request->input('search.value');
        $orderColumn = $request->input('order.0.column');
        $orderDir = $request->input('order.0.dir');

        // Columnas de la tabla
        $columns = ['posgrados_contratos_detalles_desglose.id_posgrado_desglose', 'posgrados_contratos_detalles_desglose.id_posgrado_contrato_detalle', 'posgrados_contratos_detalles_desglose.monto', 'posgrados_contratos_detalles_desglose.descripcion', 'posgrados_contratos_detalles_desglose.pagado', 'posgrados_contratos_detalles_desglose.estado', 'posgrados_contratos_detalles.estado', ];

        // Iniciar la consulta
        $query = Posgrados_contratos_detalles_desglose::query()
            ->join('posgrados_contratos_detalles', 'posgrados_contratos_detalles_desglose.id_posgrado_contrato_detalle', '=', 'posgrados_contratos_detalles.id_posgrado_contrato_detalle')->select('posgrados_contratos_detalles_desglose.*', 'posgrados_contratos_detalles.estado as estado_posgrado_contrato_detalle');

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
        $recordsTotal = Posgrados_contratos_detalles_desglose::count();
        $recordsFiltered = $query->count();

        // Paginación
        $data = $query->offset($start)->limit($length)->get();

        // Formatear los datos para la respuesta JSON
        $formattedData = [];
        foreach ($data as $item) {
            $row = ['id_posgrado_desglose' => $item->id_posgrado_desglose, 'id_posgrado_contrato_detalle' => $item->id_posgrado_contrato_detalle, 'monto' => $item->monto, 'descripcion' => $item->descripcion, 'pagado' => $item->pagado, 'estado' => $item->estado, 'estado_posgrado_contrato_detalle' => $item->estado_posgrado_contrato_detalle, ];
            $row['action'] = '
                <button class="btn btn-sm btn-primary editRecord" data-id="' . $item->id_posgrado_desglose . '">Editar</button>
                <button class="btn btn-sm btn-danger deleteRecord" data-id="' . $item->id_posgrado_desglose . '">Eliminar</button>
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
            $request->validate(['id_posgrado_contrato_detalle' => 'required|string|max:255', 'monto' => 'required|string|max:255', 'descripcion' => 'required|string|max:255', 'pagado' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

            Posgrados_contratos_detalles_desglose::create($request->all());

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
        $request->validate(['id_posgrado_contrato_detalle' => 'required|string|max:255', 'monto' => 'required|string|max:255', 'descripcion' => 'required|string|max:255', 'pagado' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

        $posgrados_contratos_detalles_desglose = Posgrados_contratos_detalles_desglose::findOrFail($id);
        $posgrados_contratos_detalles_desglose->update($request->all());

        return response()->json(['success' => 'Registro actualizado correctamente.']);
    }

    /**
     * Obtener un registro para editar.
     */
    public function edit($id)
    {
        $posgrados_contratos_detalles_desglose = Posgrados_contratos_detalles_desglose::findOrFail($id);
        return response()->json($posgrados_contratos_detalles_desglose);
    }

    /**
     * Eliminar un registro.
     */
    public function destroy($id)
    {
        $posgrados_contratos_detalles_desglose = Posgrados_contratos_detalles_desglose::findOrFail($id);
        $posgrados_contratos_detalles_desglose->delete();
        return response()->json(['success' => 'Registro eliminado correctamente.']);
    }
}
