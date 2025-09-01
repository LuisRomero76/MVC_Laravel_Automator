<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Posgrados_transacciones_detalles;
use App\Models\Posgrados_contratos_detalles;
use App\Models\Posgrados_transacciones;

class Posgrados_transacciones_detallesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posgrado_transaccions = Posgrados_transacciones::all();
        $posgrado_contrato_detalles = Posgrados_contratos_detalles::all();
        return view('posgrados_transacciones_detalles.index', compact('posgrado_transaccions', 'posgrado_contrato_detalles'));       
    }

    /**
     * Obtener los datos para DataTables.
     */
    public function getPosgrados_transacciones_detalles(Request $request)
    {
        $draw = $request->input('draw');
        $start = $request->input('start');
        $length = $request->input('length');
        $search = $request->input('search.value');
        $orderColumn = $request->input('order.0.column');
        $orderDir = $request->input('order.0.dir');

        // Columnas de la tabla
        $columns = ['posgrados_transacciones_detalles.id_posgrado_transaccion_detalle', 'posgrados_transacciones_detalles.id_posgrado_transaccion', 'posgrados_transacciones_detalles.id_posgrado_contrato_detalle', 'posgrados_transacciones_detalles.fecha_deposito', 'posgrados_transacciones_detalles.numero_deposito', 'posgrados_transacciones_detalles.monto_deposito', 'posgrados_transacciones_detalles.fotografia_deposito', 'posgrados_transacciones_detalles.usado_transaccion', 'posgrados_transacciones_detalles.estado', 'posgrados_transacciones.fecha_transaccion', 'posgrados_contratos_detalles.monto_pagado', ];

        // Iniciar la consulta
        $query = Posgrados_transacciones_detalles::query()
            ->join('posgrados_transacciones', 'posgrados_transacciones_detalles.id_posgrado_transaccion', '=', 'posgrados_transacciones.id_posgrado_transaccion')
            ->join('posgrados_contratos_detalles', 'posgrados_transacciones_detalles.id_posgrado_contrato_detalle', '=', 'posgrados_contratos_detalles.id_posgrado_contrato_detalle')->select('posgrados_transacciones_detalles.*', 'posgrados_transacciones.fecha_transaccion as fecha_transaccion_posgrado_transaccion', 'posgrados_contratos_detalles.monto_pagado as monto_pagado_posgrado_contrato_detalle');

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
        $recordsTotal = Posgrados_transacciones_detalles::count();
        $recordsFiltered = $query->count();

        // Paginación
        $data = $query->offset($start)->limit($length)->get();

        // Formatear los datos para la respuesta JSON
        $formattedData = [];
        foreach ($data as $item) {
            $row = ['id_posgrado_transaccion_detalle' => $item->id_posgrado_transaccion_detalle, 'id_posgrado_transaccion' => $item->id_posgrado_transaccion, 'id_posgrado_contrato_detalle' => $item->id_posgrado_contrato_detalle, 'fecha_deposito' => $item->fecha_deposito, 'numero_deposito' => $item->numero_deposito, 'monto_deposito' => $item->monto_deposito, 'fotografia_deposito' => $item->fotografia_deposito, 'usado_transaccion' => $item->usado_transaccion, 'estado' => $item->estado, 'fecha_transaccion_posgrado_transaccion' => $item->fecha_transaccion_posgrado_transaccion, 'monto_pagado_posgrado_contrato_detalle' => $item->monto_pagado_posgrado_contrato_detalle, ];
            $row['action'] = '
                <button class="btn btn-sm btn-primary editRecord" data-id="' . $item->id_posgrado_transaccion_detalle . '">Editar</button>
                <button class="btn btn-sm btn-danger deleteRecord" data-id="' . $item->id_posgrado_transaccion_detalle . '">Eliminar</button>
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
            $request->validate(['id_posgrado_transaccion' => 'required|string|max:255', 'id_posgrado_contrato_detalle' => 'required|string|max:255', 'fecha_deposito' => 'required|string|max:255', 'numero_deposito' => 'required|string|max:255', 'monto_deposito' => 'required|string|max:255', 'fotografia_deposito' => 'required|string|max:255', 'usado_transaccion' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

            Posgrados_transacciones_detalles::create($request->all());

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
        $request->validate(['id_posgrado_transaccion' => 'required|string|max:255', 'id_posgrado_contrato_detalle' => 'required|string|max:255', 'fecha_deposito' => 'required|string|max:255', 'numero_deposito' => 'required|string|max:255', 'monto_deposito' => 'required|string|max:255', 'fotografia_deposito' => 'required|string|max:255', 'usado_transaccion' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

        $posgrados_transacciones_detalles = Posgrados_transacciones_detalles::findOrFail($id);
        $posgrados_transacciones_detalles->update($request->all());

        return response()->json(['success' => 'Registro actualizado correctamente.']);
    }

    /**
     * Obtener un registro para editar.
     */
    public function edit($id)
    {
        $posgrados_transacciones_detalles = Posgrados_transacciones_detalles::findOrFail($id);
        return response()->json($posgrados_transacciones_detalles);
    }

    /**
     * Eliminar un registro.
     */
    public function destroy($id)
    {
        $posgrados_transacciones_detalles = Posgrados_transacciones_detalles::findOrFail($id);
        $posgrados_transacciones_detalles->delete();
        return response()->json(['success' => 'Registro eliminado correctamente.']);
    }
}
