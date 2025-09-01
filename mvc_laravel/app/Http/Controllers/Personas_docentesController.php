<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Personas_docentes;
use App\Models\Personas;

class Personas_docentesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $personas = Personas::all();
        return view('personas_docentes.index', compact('personas'));       
    }

    /**
     * Obtener los datos para DataTables.
     */
    public function getPersonas_docentes(Request $request)
    {
        $draw = $request->input('draw');
        $start = $request->input('start');
        $length = $request->input('length');
        $search = $request->input('search.value');
        $orderColumn = $request->input('order.0.column');
        $orderDir = $request->input('order.0.dir');

        // Columnas de la tabla
        $columns = ['personas_docentes.id_persona_docente', 'personas_docentes.id_persona', 'personas_docentes.fecha_ingreso', 'personas_docentes.fecha', 'personas_docentes.estado', 'personas.nombres', ];

        // Iniciar la consulta
        $query = Personas_docentes::query()
            ->join('personas', 'personas_docentes.id_persona', '=', 'personas.id_persona')->select('personas_docentes.*', 'personas.nombres as nombres_persona');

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
        $recordsTotal = Personas_docentes::count();
        $recordsFiltered = $query->count();

        // Paginación
        $data = $query->offset($start)->limit($length)->get();

        // Formatear los datos para la respuesta JSON
        $formattedData = [];
        foreach ($data as $item) {
            $row = ['id_persona_docente' => $item->id_persona_docente, 'id_persona' => $item->id_persona, 'fecha_ingreso' => $item->fecha_ingreso, 'fecha' => $item->fecha, 'estado' => $item->estado, 'nombres_persona' => $item->nombres_persona, ];
            $row['action'] = '
                <button class="btn btn-sm btn-primary editRecord" data-id="' . $item->id_persona_docente . '">Editar</button>
                <button class="btn btn-sm btn-danger deleteRecord" data-id="' . $item->id_persona_docente . '">Eliminar</button>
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
            $request->validate(['id_persona' => 'required|string|max:255', 'fecha_ingreso' => 'required|string|max:255', 'fecha' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

            Personas_docentes::create($request->all());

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
        $request->validate(['id_persona' => 'required|string|max:255', 'fecha_ingreso' => 'required|string|max:255', 'fecha' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

        $personas_docentes = Personas_docentes::findOrFail($id);
        $personas_docentes->update($request->all());

        return response()->json(['success' => 'Registro actualizado correctamente.']);
    }

    /**
     * Obtener un registro para editar.
     */
    public function edit($id)
    {
        $personas_docentes = Personas_docentes::findOrFail($id);
        return response()->json($personas_docentes);
    }

    /**
     * Eliminar un registro.
     */
    public function destroy($id)
    {
        $personas_docentes = Personas_docentes::findOrFail($id);
        $personas_docentes->delete();
        return response()->json(['success' => 'Registro eliminado correctamente.']);
    }
}
