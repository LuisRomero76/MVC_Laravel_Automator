<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Posgrados_transacciones;
use App\Models\Personas_alumnos_posgrados;
use App\Models\Posgrados_contratos;

class Posgrados_transaccionesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posgrado_contratos = Posgrados_contratos::all();
        $persona_alumno_posgrados = Personas_alumnos_posgrados::all();
        return view('posgrados_transacciones.index', compact('posgrado_contratos', 'persona_alumno_posgrados'));       
    }

    /**
     * Obtener los datos para DataTables.
     */
    public function getPosgrados_transacciones(Request $request)
    {
        $draw = $request->input('draw');
        $start = $request->input('start');
        $length = $request->input('length');
        $search = $request->input('search.value');
        $orderColumn = $request->input('order.0.column');
        $orderDir = $request->input('order.0.dir');

        // Columnas de la tabla
        $columns = ['posgrados_transacciones.id_posgrado_transaccion', 'posgrados_transacciones.id_posgrado_contrato', 'posgrados_transacciones.id_persona_alumno_posgrado', 'posgrados_transacciones.fecha_transaccion', 'posgrados_transacciones.estado', 'posgrados_contratos.id_persona_facultad_administrador', 'personas_alumnos_posgrados.inscrito', ];

        // Iniciar la consulta
        $query = Posgrados_transacciones::query()
            ->join('posgrados_contratos', 'posgrados_transacciones.id_posgrado_contrato', '=', 'posgrados_contratos.id_posgrado_contrato')
            ->join('personas_alumnos_posgrados', 'posgrados_transacciones.id_persona_alumno_posgrado', '=', 'personas_alumnos_posgrados.id_persona_alumno_posgrado')->select('posgrados_transacciones.*', 'posgrados_contratos.id_persona_facultad_administrador as id_persona_facultad_administrador_posgrado_contrato', 'personas_alumnos_posgrados.inscrito as inscrito_persona_alumno_posgrado');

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
        $recordsTotal = Posgrados_transacciones::count();
        $recordsFiltered = $query->count();

        // Paginación
        $data = $query->offset($start)->limit($length)->get();

        // Formatear los datos para la respuesta JSON
        $formattedData = [];
        foreach ($data as $item) {
            $row = ['id_posgrado_transaccion' => $item->id_posgrado_transaccion, 'id_posgrado_contrato' => $item->id_posgrado_contrato, 'id_persona_alumno_posgrado' => $item->id_persona_alumno_posgrado, 'fecha_transaccion' => $item->fecha_transaccion, 'estado' => $item->estado, 'id_persona_facultad_administrador_posgrado_contrato' => $item->id_persona_facultad_administrador_posgrado_contrato, 'inscrito_persona_alumno_posgrado' => $item->inscrito_persona_alumno_posgrado, ];
            $row['action'] = '
                <button class="btn btn-sm btn-primary editRecord" data-id="' . $item->id_posgrado_transaccion . '">Editar</button>
                <button class="btn btn-sm btn-danger deleteRecord" data-id="' . $item->id_posgrado_transaccion . '">Eliminar</button>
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
            $request->validate(['id_posgrado_contrato' => 'required|string|max:255', 'id_persona_alumno_posgrado' => 'required|string|max:255', 'fecha_transaccion' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

            Posgrados_transacciones::create($request->all());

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
        $request->validate(['id_posgrado_contrato' => 'required|string|max:255', 'id_persona_alumno_posgrado' => 'required|string|max:255', 'fecha_transaccion' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

        $posgrados_transacciones = Posgrados_transacciones::findOrFail($id);
        $posgrados_transacciones->update($request->all());

        return response()->json(['success' => 'Registro actualizado correctamente.']);
    }

    /**
     * Obtener un registro para editar.
     */
    public function edit($id)
    {
        $posgrados_transacciones = Posgrados_transacciones::findOrFail($id);
        return response()->json($posgrados_transacciones);
    }

    /**
     * Eliminar un registro.
     */
    public function destroy($id)
    {
        $posgrados_transacciones = Posgrados_transacciones::findOrFail($id);
        $posgrados_transacciones->delete();
        return response()->json(['success' => 'Registro eliminado correctamente.']);
    }
}
