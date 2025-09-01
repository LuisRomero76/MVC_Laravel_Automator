<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cuentas_cargos_posgrados_conceptos;
use App\Models\Cuentas_cargos_posgrados;
use App\Models\Cuentas_conceptos;

class Cuentas_cargos_posgrados_conceptosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cuenta_cargo_posgrados = Cuentas_cargos_posgrados::all();
        $cuenta_conceptos = Cuentas_conceptos::all();
        return view('cuentas_cargos_posgrados_conceptos.index', compact('cuenta_cargo_posgrados', 'cuenta_conceptos'));       
    }

    /**
     * Obtener los datos para DataTables.
     */
    public function getCuentas_cargos_posgrados_conceptos(Request $request)
    {
        $draw = $request->input('draw');
        $start = $request->input('start');
        $length = $request->input('length');
        $search = $request->input('search.value');
        $orderColumn = $request->input('order.0.column');
        $orderDir = $request->input('order.0.dir');

        // Columnas de la tabla
        $columns = ['cuentas_cargos_posgrados_conceptos.id_cuenta_cargo_posgrado_concepto', 'cuentas_cargos_posgrados_conceptos.id_cuenta_cargo_posgrado', 'cuentas_cargos_posgrados_conceptos.id_cuenta_concepto', 'cuentas_cargos_posgrados_conceptos.tiene_descuento', 'cuentas_cargos_posgrados_conceptos.estado', 'cuentas_cargos_posgrados.nombre', 'cuentas_conceptos.nombre', ];

        // Iniciar la consulta
        $query = Cuentas_cargos_posgrados_conceptos::query()
            ->join('cuentas_cargos_posgrados', 'cuentas_cargos_posgrados_conceptos.id_cuenta_cargo_posgrado', '=', 'cuentas_cargos_posgrados.id_cuenta_cargo_posgrado')
            ->join('cuentas_conceptos', 'cuentas_cargos_posgrados_conceptos.id_cuenta_concepto', '=', 'cuentas_conceptos.id_cuenta_concepto')->select('cuentas_cargos_posgrados_conceptos.*', 'cuentas_cargos_posgrados.nombre as nombre_cuenta_cargo_posgrado', 'cuentas_conceptos.nombre as nombre_cuenta_concepto');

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
        $recordsTotal = Cuentas_cargos_posgrados_conceptos::count();
        $recordsFiltered = $query->count();

        // Paginación
        $data = $query->offset($start)->limit($length)->get();

        // Formatear los datos para la respuesta JSON
        $formattedData = [];
        foreach ($data as $item) {
            $row = ['id_cuenta_cargo_posgrado_concepto' => $item->id_cuenta_cargo_posgrado_concepto, 'id_cuenta_cargo_posgrado' => $item->id_cuenta_cargo_posgrado, 'id_cuenta_concepto' => $item->id_cuenta_concepto, 'tiene_descuento' => $item->tiene_descuento, 'estado' => $item->estado, 'nombre_cuenta_cargo_posgrado' => $item->nombre_cuenta_cargo_posgrado, 'nombre_cuenta_concepto' => $item->nombre_cuenta_concepto, ];
            $row['action'] = '
                <button class="btn btn-sm btn-primary editRecord" data-id="' . $item->id_cuenta_cargo_posgrado_concepto . '">Editar</button>
                <button class="btn btn-sm btn-danger deleteRecord" data-id="' . $item->id_cuenta_cargo_posgrado_concepto . '">Eliminar</button>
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
            $request->validate(['id_cuenta_cargo_posgrado' => 'required|string|max:255', 'id_cuenta_concepto' => 'required|string|max:255', 'tiene_descuento' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

            Cuentas_cargos_posgrados_conceptos::create($request->all());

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
        $request->validate(['id_cuenta_cargo_posgrado' => 'required|string|max:255', 'id_cuenta_concepto' => 'required|string|max:255', 'tiene_descuento' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

        $cuentas_cargos_posgrados_conceptos = Cuentas_cargos_posgrados_conceptos::findOrFail($id);
        $cuentas_cargos_posgrados_conceptos->update($request->all());

        return response()->json(['success' => 'Registro actualizado correctamente.']);
    }

    /**
     * Obtener un registro para editar.
     */
    public function edit($id)
    {
        $cuentas_cargos_posgrados_conceptos = Cuentas_cargos_posgrados_conceptos::findOrFail($id);
        return response()->json($cuentas_cargos_posgrados_conceptos);
    }

    /**
     * Eliminar un registro.
     */
    public function destroy($id)
    {
        $cuentas_cargos_posgrados_conceptos = Cuentas_cargos_posgrados_conceptos::findOrFail($id);
        $cuentas_cargos_posgrados_conceptos->delete();
        return response()->json(['success' => 'Registro eliminado correctamente.']);
    }
}
