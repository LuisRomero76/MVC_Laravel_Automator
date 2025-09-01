<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Posgrados_transacciones_detalles_desglose;
use App\Models\Posgrados_contratos_detalles;
use App\Models\Posgrados_transacciones_detalles;

class Posgrados_transacciones_detalles_desgloseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posgrado_contrato_detalles = Posgrados_contratos_detalles::all();
        $posgrado_transaccion_detalles = Posgrados_transacciones_detalles::all();
        return view('posgrados_transacciones_detalles_desglose.index', compact('posgrado_contrato_detalles', 'posgrado_transaccion_detalles'));       
    }

    /**
     * Obtener los datos para DataTables.
     */
    public function getPosgrados_transacciones_detalles_desglose(Request $request)
    {
        $draw = $request->input('draw');
        $start = $request->input('start');
        $length = $request->input('length');
        $search = $request->input('search.value');
        $orderColumn = $request->input('order.0.column');
        $orderDir = $request->input('order.0.dir');

        // Columnas de la tabla
        $columns = ['posgrados_transacciones_detalles_desglose.id_transaccion_desglose', 'posgrados_transacciones_detalles_desglose.id_posgrado_contrato_detalle', 'posgrados_transacciones_detalles_desglose.id_posgrado_transaccion_detalle', 'posgrados_transacciones_detalles_desglose.monto_desglosado', 'posgrados_transacciones_detalles_desglose.descripcion', 'posgrados_transacciones_detalles_desglose.estado', 'posgrados_contratos_detalles.monto_adeudado', 'posgrados_transacciones_detalles.fotografia_deposito', ];

        // Iniciar la consulta
        $query = Posgrados_transacciones_detalles_desglose::query()
            ->join('posgrados_contratos_detalles', 'posgrados_transacciones_detalles_desglose.id_posgrado_contrato_detalle', '=', 'posgrados_contratos_detalles.id_posgrado_contrato_detalle')
            ->join('posgrados_transacciones_detalles', 'posgrados_transacciones_detalles_desglose.id_posgrado_transaccion_detalle', '=', 'posgrados_transacciones_detalles.id_posgrado_transaccion_detalle')->select('posgrados_transacciones_detalles_desglose.*', 'posgrados_contratos_detalles.monto_adeudado as monto_adeudado_posgrado_contrato_detalle', 'posgrados_transacciones_detalles.fotografia_deposito as fotografia_deposito_posgrado_transaccion_detalle');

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
        $recordsTotal = Posgrados_transacciones_detalles_desglose::count();
        $recordsFiltered = $query->count();

        // Paginación
        $data = $query->offset($start)->limit($length)->get();

        // Formatear los datos para la respuesta JSON
        $formattedData = [];
        foreach ($data as $item) {
            $row = ['id_transaccion_desglose' => $item->id_transaccion_desglose, 'id_posgrado_contrato_detalle' => $item->id_posgrado_contrato_detalle, 'id_posgrado_transaccion_detalle' => $item->id_posgrado_transaccion_detalle, 'monto_desglosado' => $item->monto_desglosado, 'descripcion' => $item->descripcion, 'estado' => $item->estado, 'monto_adeudado_posgrado_contrato_detalle' => $item->monto_adeudado_posgrado_contrato_detalle, 'fotografia_deposito_posgrado_transaccion_detalle' => $item->fotografia_deposito_posgrado_transaccion_detalle, ];
            $row['action'] = '
                <button class="btn btn-sm btn-primary editRecord" data-id="' . $item->id_transaccion_desglose . '">Editar</button>
                <button class="btn btn-sm btn-danger deleteRecord" data-id="' . $item->id_transaccion_desglose . '">Eliminar</button>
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
            $request->validate(['id_posgrado_contrato_detalle' => 'required|string|max:255', 'id_posgrado_transaccion_detalle' => 'required|string|max:255', 'monto_desglosado' => 'required|string|max:255', 'descripcion' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

            Posgrados_transacciones_detalles_desglose::create($request->all());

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
        $request->validate(['id_posgrado_contrato_detalle' => 'required|string|max:255', 'id_posgrado_transaccion_detalle' => 'required|string|max:255', 'monto_desglosado' => 'required|string|max:255', 'descripcion' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

        $posgrados_transacciones_detalles_desglose = Posgrados_transacciones_detalles_desglose::findOrFail($id);
        $posgrados_transacciones_detalles_desglose->update($request->all());

        return response()->json(['success' => 'Registro actualizado correctamente.']);
    }

    /**
     * Obtener un registro para editar.
     */
    public function edit($id)
    {
        $posgrados_transacciones_detalles_desglose = Posgrados_transacciones_detalles_desglose::findOrFail($id);
        return response()->json($posgrados_transacciones_detalles_desglose);
    }

    /**
     * Eliminar un registro.
     */
    public function destroy($id)
    {
        $posgrados_transacciones_detalles_desglose = Posgrados_transacciones_detalles_desglose::findOrFail($id);
        $posgrados_transacciones_detalles_desglose->delete();
        return response()->json(['success' => 'Registro eliminado correctamente.']);
    }
}
