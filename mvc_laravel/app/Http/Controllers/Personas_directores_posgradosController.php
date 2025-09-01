<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Personas_directores_posgrados;
use App\Models\Personas;

class Personas_directores_posgradosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $personas = Personas::all();
        return view('personas_directores_posgrados.index', compact('personas'));       
    }

    /**
     * Obtener los datos para DataTables.
     */
    public function getPersonas_directores_posgrados(Request $request)
    {
        $draw = $request->input('draw');
        $start = $request->input('start');
        $length = $request->input('length');
        $search = $request->input('search.value');
        $orderColumn = $request->input('order.0.column');
        $orderDir = $request->input('order.0.dir');

        // Columnas de la tabla
        $columns = ['personas_directores_posgrados.id_persona_director_posgrado', 'personas_directores_posgrados.id_persona', 'personas_directores_posgrados.fecha_inicio', 'personas_directores_posgrados.fecha_fin', 'personas_directores_posgrados.firma_digital', 'personas_directores_posgrados.estado', 'personas.nombres', ];

        // Iniciar la consulta
        $query = Personas_directores_posgrados::query()
            ->join('personas', 'personas_directores_posgrados.id_persona', '=', 'personas.id_persona')->select('personas_directores_posgrados.*', 'personas.nombres as nombres_persona');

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
        $recordsTotal = Personas_directores_posgrados::count();
        $recordsFiltered = $query->count();

        // Paginación
        $data = $query->offset($start)->limit($length)->get();

        // Formatear los datos para la respuesta JSON
        $formattedData = [];
        foreach ($data as $item) {
            $row = ['id_persona_director_posgrado' => $item->id_persona_director_posgrado, 'id_persona' => $item->id_persona, 'fecha_inicio' => $item->fecha_inicio, 'fecha_fin' => $item->fecha_fin, 'firma_digital' => $item->firma_digital, 'estado' => $item->estado, 'nombres_persona' => $item->nombres_persona, ];
            $row['action'] = '
                <button class="btn btn-sm btn-primary editRecord" data-id="' . $item->id_persona_director_posgrado . '">Editar</button>
                <button class="btn btn-sm btn-danger deleteRecord" data-id="' . $item->id_persona_director_posgrado . '">Eliminar</button>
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
            $request->validate(['id_persona' => 'required|string|max:255', 'fecha_inicio' => 'required|string|max:255', 'fecha_fin' => 'required|string|max:255', 'firma_digital' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

            Personas_directores_posgrados::create($request->all());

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
        $request->validate(['id_persona' => 'required|string|max:255', 'fecha_inicio' => 'required|string|max:255', 'fecha_fin' => 'required|string|max:255', 'firma_digital' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

        $personas_directores_posgrados = Personas_directores_posgrados::findOrFail($id);
        $personas_directores_posgrados->update($request->all());

        return response()->json(['success' => 'Registro actualizado correctamente.']);
    }

    /**
     * Obtener un registro para editar.
     */
    public function edit($id)
    {
        $personas_directores_posgrados = Personas_directores_posgrados::findOrFail($id);
        return response()->json($personas_directores_posgrados);
    }

    /**
     * Eliminar un registro.
     */
    public function destroy($id)
    {
        $personas_directores_posgrados = Personas_directores_posgrados::findOrFail($id);
        $personas_directores_posgrados->delete();
        return response()->json(['success' => 'Registro eliminado correctamente.']);
    }
}
