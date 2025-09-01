<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cuentas_cargos_conceptos_posgrados;
use App\Models\Cuentas_cargos_posgrados_conceptos;

class Cuentas_cargos_conceptos_posgradosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cuenta_cargo_posgrado_conceptos = Cuentas_cargos_posgrados_conceptos::all();
        return view('cuentas_cargos_conceptos_posgrados.index', compact('cuenta_cargo_posgrado_conceptos'));       
    }

    /**
     * Obtener los datos para DataTables.
     */
    public function getCuentas_cargos_conceptos_posgrados(Request $request)
    {
        $draw = $request->input('draw');
        $start = $request->input('start');
        $length = $request->input('length');
        $search = $request->input('search.value');
        $orderColumn = $request->input('order.0.column');
        $orderDir = $request->input('order.0.dir');

        // Columnas de la tabla
        $columns = ['cuentas_cargos_conceptos_posgrados.id_cuenta_cargo_concepto_posgrado', 'cuentas_cargos_conceptos_posgrados.id_cuenta_cargo_posgrado_concepto', 'cuentas_cargos_conceptos_posgrados.costo', 'cuentas_cargos_conceptos_posgrados.porcentaje', 'cuentas_cargos_conceptos_posgrados.descuento', 'cuentas_cargos_conceptos_posgrados.monto_pagar', 'cuentas_cargos_conceptos_posgrados.fecha', 'cuentas_cargos_conceptos_posgrados.desglose', 'cuentas_cargos_conceptos_posgrados.estado', 'cuentas_cargos_posgrados_conceptos.estado', ];

        // Iniciar la consulta
        $query = Cuentas_cargos_conceptos_posgrados::query()
            ->join('cuentas_cargos_posgrados_conceptos', 'cuentas_cargos_conceptos_posgrados.id_cuenta_cargo_posgrado_concepto', '=', 'cuentas_cargos_posgrados_conceptos.id_cuenta_cargo_posgrado_concepto')->select('cuentas_cargos_conceptos_posgrados.*', 'cuentas_cargos_posgrados_conceptos.estado as estado_cuenta_cargo_posgrado_concepto');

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
        $recordsTotal = Cuentas_cargos_conceptos_posgrados::count();
        $recordsFiltered = $query->count();

        // Paginación
        $data = $query->offset($start)->limit($length)->get();

        // Formatear los datos para la respuesta JSON
        $formattedData = [];
        foreach ($data as $item) {
            $row = ['id_cuenta_cargo_concepto_posgrado' => $item->id_cuenta_cargo_concepto_posgrado, 'id_cuenta_cargo_posgrado_concepto' => $item->id_cuenta_cargo_posgrado_concepto, 'costo' => $item->costo, 'porcentaje' => $item->porcentaje, 'descuento' => $item->descuento, 'monto_pagar' => $item->monto_pagar, 'fecha' => $item->fecha, 'desglose' => $item->desglose, 'estado' => $item->estado, 'estado_cuenta_cargo_posgrado_concepto' => $item->estado_cuenta_cargo_posgrado_concepto, ];
            $row['action'] = '
                <button class="btn btn-sm btn-primary editRecord" data-id="' . $item->id_cuenta_cargo_concepto_posgrado . '">Editar</button>
                <button class="btn btn-sm btn-danger deleteRecord" data-id="' . $item->id_cuenta_cargo_concepto_posgrado . '">Eliminar</button>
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
            $request->validate(['id_cuenta_cargo_posgrado_concepto' => 'required|string|max:255', 'costo' => 'required|string|max:255', 'porcentaje' => 'required|string|max:255', 'descuento' => 'required|string|max:255', 'monto_pagar' => 'required|string|max:255', 'fecha' => 'required|string|max:255', 'desglose' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

            Cuentas_cargos_conceptos_posgrados::create($request->all());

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
        $request->validate(['id_cuenta_cargo_posgrado_concepto' => 'required|string|max:255', 'costo' => 'required|string|max:255', 'porcentaje' => 'required|string|max:255', 'descuento' => 'required|string|max:255', 'monto_pagar' => 'required|string|max:255', 'fecha' => 'required|string|max:255', 'desglose' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

        $cuentas_cargos_conceptos_posgrados = Cuentas_cargos_conceptos_posgrados::findOrFail($id);
        $cuentas_cargos_conceptos_posgrados->update($request->all());

        return response()->json(['success' => 'Registro actualizado correctamente.']);
    }

    /**
     * Obtener un registro para editar.
     */
    public function edit($id)
    {
        $cuentas_cargos_conceptos_posgrados = Cuentas_cargos_conceptos_posgrados::findOrFail($id);
        return response()->json($cuentas_cargos_conceptos_posgrados);
    }

    /**
     * Eliminar un registro.
     */
    public function destroy($id)
    {
        $cuentas_cargos_conceptos_posgrados = Cuentas_cargos_conceptos_posgrados::findOrFail($id);
        $cuentas_cargos_conceptos_posgrados->delete();
        return response()->json(['success' => 'Registro eliminado correctamente.']);
    }
}
