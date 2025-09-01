<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Personas_decanos;
use App\Models\Facultades;
use App\Models\Personas;

class Personas_decanosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $facultads = Facultades::all();
        $personas = Personas::all();
        return view('personas_decanos.index', compact('facultads', 'personas'));       
    }

    /**
     * Obtener los datos para DataTables.
     */
    public function getPersonas_decanos(Request $request)
    {
        $draw = $request->input('draw');
        $start = $request->input('start');
        $length = $request->input('length');
        $search = $request->input('search.value');
        $orderColumn = $request->input('order.0.column');
        $orderDir = $request->input('order.0.dir');

        // Columnas de la tabla
        $columns = ['personas_decanos.id_persona_decano', 'personas_decanos.id_facultad', 'personas_decanos.id_persona', 'personas_decanos.fecha_inicio', 'personas_decanos.fecha_fin', 'personas_decanos.resolucion', 'personas_decanos.firma_digital', 'personas_decanos.observacion', 'personas_decanos.estado', 'facultades.nombre', 'personas.nombres', ];

        // Iniciar la consulta
        $query = Personas_decanos::query()
            ->join('facultades', 'personas_decanos.id_facultad', '=', 'facultades.id_facultad')
            ->join('personas', 'personas_decanos.id_persona', '=', 'personas.id_persona')->select('personas_decanos.*', 'facultades.nombre as nombre_facultad', 'personas.nombres as nombres_persona');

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
        $recordsTotal = Personas_decanos::count();
        $recordsFiltered = $query->count();

        // Paginación
        $data = $query->offset($start)->limit($length)->get();

        // Formatear los datos para la respuesta JSON
        $formattedData = [];
        foreach ($data as $item) {
            $row = ['id_persona_decano' => $item->id_persona_decano, 'id_facultad' => $item->id_facultad, 'id_persona' => $item->id_persona, 'fecha_inicio' => $item->fecha_inicio, 'fecha_fin' => $item->fecha_fin, 'resolucion' => $item->resolucion, 'firma_digital' => $item->firma_digital, 'observacion' => $item->observacion, 'estado' => $item->estado, 'nombre_facultad' => $item->nombre_facultad, 'nombres_persona' => $item->nombres_persona, ];
            $row['action'] = '
                <button class="btn btn-sm btn-primary editRecord" data-id="' . $item->id_persona_decano . '">Editar</button>
                <button class="btn btn-sm btn-danger deleteRecord" data-id="' . $item->id_persona_decano . '">Eliminar</button>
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
            $request->validate(['id_facultad' => 'required|string|max:255', 'id_persona' => 'required|string|max:255', 'fecha_inicio' => 'required|string|max:255', 'fecha_fin' => 'required|string|max:255', 'resolucion' => 'required|string|max:255', 'firma_digital' => 'required|string|max:255', 'observacion' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

            Personas_decanos::create($request->all());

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
        $request->validate(['id_facultad' => 'required|string|max:255', 'id_persona' => 'required|string|max:255', 'fecha_inicio' => 'required|string|max:255', 'fecha_fin' => 'required|string|max:255', 'resolucion' => 'required|string|max:255', 'firma_digital' => 'required|string|max:255', 'observacion' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

        $personas_decanos = Personas_decanos::findOrFail($id);
        $personas_decanos->update($request->all());

        return response()->json(['success' => 'Registro actualizado correctamente.']);
    }

    /**
     * Obtener un registro para editar.
     */
    public function edit($id)
    {
        $personas_decanos = Personas_decanos::findOrFail($id);
        return response()->json($personas_decanos);
    }

    /**
     * Eliminar un registro.
     */
    public function destroy($id)
    {
        $personas_decanos = Personas_decanos::findOrFail($id);
        $personas_decanos->delete();
        return response()->json(['success' => 'Registro eliminado correctamente.']);
    }
}
