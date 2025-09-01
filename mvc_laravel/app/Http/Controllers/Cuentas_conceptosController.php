<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cuentas_conceptos;

class Cuentas_conceptosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('cuentas_conceptos.index');       
    }

    /**
     * Obtener los datos para DataTables.
     */
    public function getCuentas_conceptos(Request $request)
    {
        $draw = $request->input('draw');
        $start = $request->input('start');
        $length = $request->input('length');
        $search = $request->input('search.value');
        $orderColumn = $request->input('order.0.column');
        $orderDir = $request->input('order.0.dir');

        // Columnas de la tabla
        $columns = ['cuentas_conceptos.id_cuenta_concepto', 'cuentas_conceptos.nombre', 'cuentas_conceptos.descripcion', 'cuentas_conceptos.estado', ];

        // Iniciar la consulta
        $query = Cuentas_conceptos::query()->select('cuentas_conceptos.*');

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
        $recordsTotal = Cuentas_conceptos::count();
        $recordsFiltered = $query->count();

        // Paginación
        $data = $query->offset($start)->limit($length)->get();

        // Formatear los datos para la respuesta JSON
        $formattedData = [];
        foreach ($data as $item) {
            $row = ['id_cuenta_concepto' => $item->id_cuenta_concepto, 'nombre' => $item->nombre, 'descripcion' => $item->descripcion, 'estado' => $item->estado, ];
            $row['action'] = '
                <button class="btn btn-sm btn-primary editRecord" data-id="' . $item->id_cuenta_concepto . '">Editar</button>
                <button class="btn btn-sm btn-danger deleteRecord" data-id="' . $item->id_cuenta_concepto . '">Eliminar</button>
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

            Cuentas_conceptos::create($request->all());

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

        $cuentas_conceptos = Cuentas_conceptos::findOrFail($id);
        $cuentas_conceptos->update($request->all());

        return response()->json(['success' => 'Registro actualizado correctamente.']);
    }

    /**
     * Obtener un registro para editar.
     */
    public function edit($id)
    {
        $cuentas_conceptos = Cuentas_conceptos::findOrFail($id);
        return response()->json($cuentas_conceptos);
    }

    /**
     * Eliminar un registro.
     */
    public function destroy($id)
    {
        $cuentas_conceptos = Cuentas_conceptos::findOrFail($id);
        $cuentas_conceptos->delete();
        return response()->json(['success' => 'Registro eliminado correctamente.']);
    }
}
