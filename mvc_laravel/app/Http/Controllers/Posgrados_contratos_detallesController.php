<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Posgrados_contratos_detalles;
use App\Models\Cuentas_cargos_conceptos_posgrados;
use App\Models\Posgrados_contratos;

class Posgrados_contratos_detallesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posgrado_contratos = Posgrados_contratos::all();
        $cuenta_cargo_concepto_posgrados = Cuentas_cargos_conceptos_posgrados::all();
        return view('posgrados_contratos_detalles.index', compact('posgrado_contratos', 'cuenta_cargo_concepto_posgrados'));       
    }

    /**
     * Obtener los datos para DataTables.
     */
    public function getPosgrados_contratos_detalles(Request $request)
    {
        $draw = $request->input('draw');
        $start = $request->input('start');
        $length = $request->input('length');
        $search = $request->input('search.value');
        $orderColumn = $request->input('order.0.column');
        $orderDir = $request->input('order.0.dir');

        // Columnas de la tabla
        $columns = ['posgrados_contratos_detalles.id_posgrado_contrato_detalle', 'posgrados_contratos_detalles.id_posgrado_contrato', 'posgrados_contratos_detalles.id_cuenta_cargo_concepto_posgrado', 'posgrados_contratos_detalles.pagado', 'posgrados_contratos_detalles.monto_pagado', 'posgrados_contratos_detalles.monto_adeudado', 'posgrados_contratos_detalles.estado', 'posgrados_contratos.id_persona_facultad_administrador', 'cuentas_cargos_conceptos_posgrados.descuento', ];

        // Iniciar la consulta
        $query = Posgrados_contratos_detalles::query()
            ->join('posgrados_contratos', 'posgrados_contratos_detalles.id_posgrado_contrato', '=', 'posgrados_contratos.id_posgrado_contrato')
            ->join('cuentas_cargos_conceptos_posgrados', 'posgrados_contratos_detalles.id_cuenta_cargo_concepto_posgrado', '=', 'cuentas_cargos_conceptos_posgrados.id_cuenta_cargo_concepto_posgrado')->select('posgrados_contratos_detalles.*', 'posgrados_contratos.id_persona_facultad_administrador as id_persona_facultad_administrador_posgrado_contrato', 'cuentas_cargos_conceptos_posgrados.descuento as descuento_cuenta_cargo_concepto_posgrado');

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
        $recordsTotal = Posgrados_contratos_detalles::count();
        $recordsFiltered = $query->count();

        // Paginación
        $data = $query->offset($start)->limit($length)->get();

        // Formatear los datos para la respuesta JSON
        $formattedData = [];
        foreach ($data as $item) {
            $row = ['id_posgrado_contrato_detalle' => $item->id_posgrado_contrato_detalle, 'id_posgrado_contrato' => $item->id_posgrado_contrato, 'id_cuenta_cargo_concepto_posgrado' => $item->id_cuenta_cargo_concepto_posgrado, 'pagado' => $item->pagado, 'monto_pagado' => $item->monto_pagado, 'monto_adeudado' => $item->monto_adeudado, 'estado' => $item->estado, 'id_persona_facultad_administrador_posgrado_contrato' => $item->id_persona_facultad_administrador_posgrado_contrato, 'descuento_cuenta_cargo_concepto_posgrado' => $item->descuento_cuenta_cargo_concepto_posgrado, ];
            $row['action'] = '
                <button class="btn btn-sm btn-primary editRecord" data-id="' . $item->id_posgrado_contrato_detalle . '">Editar</button>
                <button class="btn btn-sm btn-danger deleteRecord" data-id="' . $item->id_posgrado_contrato_detalle . '">Eliminar</button>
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
            $request->validate(['id_posgrado_contrato' => 'required|string|max:255', 'id_cuenta_cargo_concepto_posgrado' => 'required|string|max:255', 'pagado' => 'required|string|max:255', 'monto_pagado' => 'required|string|max:255', 'monto_adeudado' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

            Posgrados_contratos_detalles::create($request->all());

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
        $request->validate(['id_posgrado_contrato' => 'required|string|max:255', 'id_cuenta_cargo_concepto_posgrado' => 'required|string|max:255', 'pagado' => 'required|string|max:255', 'monto_pagado' => 'required|string|max:255', 'monto_adeudado' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

        $posgrados_contratos_detalles = Posgrados_contratos_detalles::findOrFail($id);
        $posgrados_contratos_detalles->update($request->all());

        return response()->json(['success' => 'Registro actualizado correctamente.']);
    }

    /**
     * Obtener un registro para editar.
     */
    public function edit($id)
    {
        $posgrados_contratos_detalles = Posgrados_contratos_detalles::findOrFail($id);
        return response()->json($posgrados_contratos_detalles);
    }

    /**
     * Eliminar un registro.
     */
    public function destroy($id)
    {
        $posgrados_contratos_detalles = Posgrados_contratos_detalles::findOrFail($id);
        $posgrados_contratos_detalles->delete();
        return response()->json(['success' => 'Registro eliminado correctamente.']);
    }
}
