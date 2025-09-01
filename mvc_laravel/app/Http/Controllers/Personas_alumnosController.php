<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Personas_alumnos;
use App\Models\Carreras;
use App\Models\Personas;

class Personas_alumnosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $personas = Personas::all();
        $carreras = Carreras::all();
        return view('personas_alumnos.index', compact('personas', 'carreras'));       
    }

    /**
     * Obtener los datos para DataTables.
     */
    public function getPersonas_alumnos(Request $request)
    {
        $draw = $request->input('draw');
        $start = $request->input('start');
        $length = $request->input('length');
        $search = $request->input('search.value');
        $orderColumn = $request->input('order.0.column');
        $orderDir = $request->input('order.0.dir');

        // Columnas de la tabla
        $columns = ['personas_alumnos.id_persona_alumno', 'personas_alumnos.id_persona', 'personas_alumnos.id_carrera', 'personas_alumnos.fecha', 'personas_alumnos.estado', 'personas.nombres', 'carreras.nombre', ];

        // Iniciar la consulta
        $query = Personas_alumnos::query()
            ->join('personas', 'personas_alumnos.id_persona', '=', 'personas.id_persona')
            ->join('carreras', 'personas_alumnos.id_carrera', '=', 'carreras.id_carrera')->select('personas_alumnos.*', 'personas.nombres as nombres_persona', 'carreras.nombre as nombre_carrera');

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
        $recordsTotal = Personas_alumnos::count();
        $recordsFiltered = $query->count();

        // Paginación
        $data = $query->offset($start)->limit($length)->get();

        // Formatear los datos para la respuesta JSON
        $formattedData = [];
        foreach ($data as $item) {
            $row = ['id_persona_alumno' => $item->id_persona_alumno, 'id_persona' => $item->id_persona, 'id_carrera' => $item->id_carrera, 'fecha' => $item->fecha, 'estado' => $item->estado, 'nombres_persona' => $item->nombres_persona, 'nombre_carrera' => $item->nombre_carrera, ];
            $row['action'] = '
                <button class="btn btn-sm btn-primary editRecord" data-id="' . $item->id_persona_alumno . '">Editar</button>
                <button class="btn btn-sm btn-danger deleteRecord" data-id="' . $item->id_persona_alumno . '">Eliminar</button>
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
            $request->validate(['id_persona' => 'required|string|max:255', 'id_carrera' => 'required|string|max:255', 'fecha' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

            Personas_alumnos::create($request->all());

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
        $request->validate(['id_persona' => 'required|string|max:255', 'id_carrera' => 'required|string|max:255', 'fecha' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

        $personas_alumnos = Personas_alumnos::findOrFail($id);
        $personas_alumnos->update($request->all());

        return response()->json(['success' => 'Registro actualizado correctamente.']);
    }

    /**
     * Obtener un registro para editar.
     */
    public function edit($id)
    {
        $personas_alumnos = Personas_alumnos::findOrFail($id);
        return response()->json($personas_alumnos);
    }

    /**
     * Eliminar un registro.
     */
    public function destroy($id)
    {
        $personas_alumnos = Personas_alumnos::findOrFail($id);
        $personas_alumnos->delete();
        return response()->json(['success' => 'Registro eliminado correctamente.']);
    }
}
