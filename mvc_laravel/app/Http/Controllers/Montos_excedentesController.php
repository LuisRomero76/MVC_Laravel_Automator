<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Montos_excedentes;
use App\Models\Posgrados_transacciones_detalles;

class Montos_excedentesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posgrado_transaccion_detalles = Posgrados_transacciones_detalles::all();
        return view('montos_excedentes.index', compact('posgrado_transaccion_detalles'));       
    }

    /**
     * Obtener los datos para DataTables.
     */
    public function getMontos_excedentes(Request $request)
    {
        $draw = $request->input('draw');
        $start = $request->input('start');
        $length = $request->input('length');
        $search = $request->input('search.value');
        $orderColumn = $request->input('order.0.column');
        $orderDir = $request->input('order.0.dir');

        // Columnas de la tabla
        $columns = ['montos_excedentes.id_monto_exedente', 'montos_excedentes.id_posgrado_transaccion_detalle', 'montos_excedentes.monto_excedente', 'montos_excedentes.procesando', 'montos_excedentes.estado', 'posgrados_transacciones_detalles.monto_deposito', ];

        // Iniciar la consulta
        $query = Montos_excedentes::query()
            ->join('posgrados_transacciones_detalles', 'montos_excedentes.id_posgrado_transaccion_detalle', '=', 'posgrados_transacciones_detalles.id_posgrado_transaccion_detalle')->select('montos_excedentes.*', 'posgrados_transacciones_detalles.monto_deposito as monto_deposito_posgrado_transaccion_detalle');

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
        $recordsTotal = Montos_excedentes::count();
        $recordsFiltered = $query->count();

        // Paginación
        $data = $query->offset($start)->limit($length)->get();

        // Formatear los datos para la respuesta JSON
        $formattedData = [];
        foreach ($data as $item) {
            $row = ['id_monto_exedente' => $item->id_monto_exedente, 'id_posgrado_transaccion_detalle' => $item->id_posgrado_transaccion_detalle, 'monto_excedente' => $item->monto_excedente, 'procesando' => $item->procesando, 'estado' => $item->estado, 'monto_deposito_posgrado_transaccion_detalle' => $item->monto_deposito_posgrado_transaccion_detalle, ];
            $row['action'] = '
                <button class="btn btn-sm btn-primary editRecord" data-id="' . $item->id_monto_exedente . '">Editar</button>
                <button class="btn btn-sm btn-danger deleteRecord" data-id="' . $item->id_monto_exedente . '">Eliminar</button>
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
            $request->validate(['id_posgrado_transaccion_detalle' => 'required|string|max:255', 'monto_excedente' => 'required|string|max:255', 'procesando' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

            Montos_excedentes::create($request->all());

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
        $request->validate(['id_posgrado_transaccion_detalle' => 'required|string|max:255', 'monto_excedente' => 'required|string|max:255', 'procesando' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

        $montos_excedentes = Montos_excedentes::findOrFail($id);
        $montos_excedentes->update($request->all());

        return response()->json(['success' => 'Registro actualizado correctamente.']);
    }

    /**
     * Obtener un registro para editar.
     */
    public function edit($id)
    {
        $montos_excedentes = Montos_excedentes::findOrFail($id);
        return response()->json($montos_excedentes);
    }

    /**
     * Eliminar un registro.
     */
    public function destroy($id)
    {
        $montos_excedentes = Montos_excedentes::findOrFail($id);
        $montos_excedentes->delete();
        return response()->json(['success' => 'Registro eliminado correctamente.']);
    }
}
