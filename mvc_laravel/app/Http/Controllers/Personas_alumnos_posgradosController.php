<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Personas_alumnos_posgrados;
use App\Models\Personas;
use App\Models\Posgrados_programas;

class Personas_alumnos_posgradosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $personas = Personas::all();
        $posgrado_programas = Posgrados_programas::all();
        return view('personas_alumnos_posgrados.index', compact('personas', 'posgrado_programas'));       
    }

    /**
     * Obtener los datos para DataTables.
     */
    public function getPersonas_alumnos_posgrados(Request $request)
    {
        $draw = $request->input('draw');
        $start = $request->input('start');
        $length = $request->input('length');
        $search = $request->input('search.value');
        $orderColumn = $request->input('order.0.column');
        $orderDir = $request->input('order.0.dir');

        // Columnas de la tabla
        $columns = ['personas_alumnos_posgrados.id_persona_alumno_posgrado', 'personas_alumnos_posgrados.id_persona', 'personas_alumnos_posgrados.id_posgrado_programa', 'personas_alumnos_posgrados.fecha', 'personas_alumnos_posgrados.inscrito', 'personas_alumnos_posgrados.estado', 'personas.nombres', 'posgrados_programas.nombre', ];

        // Iniciar la consulta
        $query = Personas_alumnos_posgrados::query()
            ->join('personas', 'personas_alumnos_posgrados.id_persona', '=', 'personas.id_persona')
            ->join('posgrados_programas', 'personas_alumnos_posgrados.id_posgrado_programa', '=', 'posgrados_programas.id_posgrado_programa')->select('personas_alumnos_posgrados.*', 'personas.nombres as nombres_persona', 'posgrados_programas.nombre as nombre_posgrado_programa');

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
        $recordsTotal = Personas_alumnos_posgrados::count();
        $recordsFiltered = $query->count();

        // Paginación
        $data = $query->offset($start)->limit($length)->get();

        // Formatear los datos para la respuesta JSON
        $formattedData = [];
        foreach ($data as $item) {
            $row = ['id_persona_alumno_posgrado' => $item->id_persona_alumno_posgrado, 'id_persona' => $item->id_persona, 'id_posgrado_programa' => $item->id_posgrado_programa, 'fecha' => $item->fecha, 'inscrito' => $item->inscrito, 'estado' => $item->estado, 'nombres_persona' => $item->nombres_persona, 'nombre_posgrado_programa' => $item->nombre_posgrado_programa, ];
            $row['action'] = '
                <button class="btn btn-sm btn-primary editRecord" data-id="' . $item->id_persona_alumno_posgrado . '">Editar</button>
                <button class="btn btn-sm btn-danger deleteRecord" data-id="' . $item->id_persona_alumno_posgrado . '">Eliminar</button>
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
            $request->validate(['id_persona' => 'required|string|max:255', 'id_posgrado_programa' => 'required|string|max:255', 'fecha' => 'required|string|max:255', 'inscrito' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

            Personas_alumnos_posgrados::create($request->all());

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
        $request->validate(['id_persona' => 'required|string|max:255', 'id_posgrado_programa' => 'required|string|max:255', 'fecha' => 'required|string|max:255', 'inscrito' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

        $personas_alumnos_posgrados = Personas_alumnos_posgrados::findOrFail($id);
        $personas_alumnos_posgrados->update($request->all());

        return response()->json(['success' => 'Registro actualizado correctamente.']);
    }

    /**
     * Obtener un registro para editar.
     */
    public function edit($id)
    {
        $personas_alumnos_posgrados = Personas_alumnos_posgrados::findOrFail($id);
        return response()->json($personas_alumnos_posgrados);
    }

    /**
     * Eliminar un registro.
     */
    public function destroy($id)
    {
        $personas_alumnos_posgrados = Personas_alumnos_posgrados::findOrFail($id);
        $personas_alumnos_posgrados->delete();
        return response()->json(['success' => 'Registro eliminado correctamente.']);
    }
}
