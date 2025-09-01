<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cuentas_cargos_posgrados;
use App\Models\Posgrados_programas;

class Cuentas_cargos_posgradosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posgrado_programas = Posgrados_programas::all();
        return view('cuentas_cargos_posgrados.index', compact('posgrado_programas'));       
    }

    /**
     * Obtener los datos para DataTables.
     */
    public function getCuentas_cargos_posgrados(Request $request)
    {
        $draw = $request->input('draw');
        $start = $request->input('start');
        $length = $request->input('length');
        $search = $request->input('search.value');
        $orderColumn = $request->input('order.0.column');
        $orderDir = $request->input('order.0.dir');

        // Columnas de la tabla
        $columns = ['cuentas_cargos_posgrados.id_cuenta_cargo_posgrado', 'cuentas_cargos_posgrados.id_posgrado_programa', 'cuentas_cargos_posgrados.nombre', 'cuentas_cargos_posgrados.numero_formulario', 'cuentas_cargos_posgrados.estado', 'posgrados_programas.nombre', ];

        // Iniciar la consulta
        $query = Cuentas_cargos_posgrados::query()
            ->join('posgrados_programas', 'cuentas_cargos_posgrados.id_posgrado_programa', '=', 'posgrados_programas.id_posgrado_programa')->select('cuentas_cargos_posgrados.*', 'posgrados_programas.nombre as nombre_posgrado_programa');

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
        $recordsTotal = Cuentas_cargos_posgrados::count();
        $recordsFiltered = $query->count();

        // Paginación
        $data = $query->offset($start)->limit($length)->get();

        // Formatear los datos para la respuesta JSON
        $formattedData = [];
        foreach ($data as $item) {
            $row = ['id_cuenta_cargo_posgrado' => $item->id_cuenta_cargo_posgrado, 'id_posgrado_programa' => $item->id_posgrado_programa, 'nombre' => $item->nombre, 'numero_formulario' => $item->numero_formulario, 'estado' => $item->estado, 'nombre_posgrado_programa' => $item->nombre_posgrado_programa, ];
            $row['action'] = '
                <button class="btn btn-sm btn-primary editRecord" data-id="' . $item->id_cuenta_cargo_posgrado . '">Editar</button>
                <button class="btn btn-sm btn-danger deleteRecord" data-id="' . $item->id_cuenta_cargo_posgrado . '">Eliminar</button>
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
            $request->validate(['id_posgrado_programa' => 'required|string|max:255', 'nombre' => 'required|string|max:255', 'numero_formulario' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

            Cuentas_cargos_posgrados::create($request->all());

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
        $request->validate(['id_posgrado_programa' => 'required|string|max:255', 'nombre' => 'required|string|max:255', 'numero_formulario' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

        $cuentas_cargos_posgrados = Cuentas_cargos_posgrados::findOrFail($id);
        $cuentas_cargos_posgrados->update($request->all());

        return response()->json(['success' => 'Registro actualizado correctamente.']);
    }

    /**
     * Obtener un registro para editar.
     */
    public function edit($id)
    {
        $cuentas_cargos_posgrados = Cuentas_cargos_posgrados::findOrFail($id);
        return response()->json($cuentas_cargos_posgrados);
    }

    /**
     * Eliminar un registro.
     */
    public function destroy($id)
    {
        $cuentas_cargos_posgrados = Cuentas_cargos_posgrados::findOrFail($id);
        $cuentas_cargos_posgrados->delete();
        return response()->json(['success' => 'Registro eliminado correctamente.']);
    }
}
