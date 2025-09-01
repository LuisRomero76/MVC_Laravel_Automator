<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Personas_administrativos;
use App\Models\Personas;

class Personas_administrativosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $personas = Personas::all();
        return view('personas_administrativos.index', compact('personas'));       
    }

    /**
     * Obtener los datos para DataTables.
     */
    public function getPersonas_administrativos(Request $request)
    {
        $draw = $request->input('draw');
        $start = $request->input('start');
        $length = $request->input('length');
        $search = $request->input('search.value');
        $orderColumn = $request->input('order.0.column');
        $orderDir = $request->input('order.0.dir');

        // Columnas de la tabla
        $columns = ['personas_administrativos.id_persona_administrativo', 'personas_administrativos.id_persona', 'personas_administrativos.cargo', 'personas_administrativos.fecha', 'personas_administrativos.estado', 'personas.nombres', ];

        // Iniciar la consulta
        $query = Personas_administrativos::query()
            ->join('personas', 'personas_administrativos.id_persona', '=', 'personas.id_persona')->select('personas_administrativos.*', 'personas.nombres as nombres_persona');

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
        $recordsTotal = Personas_administrativos::count();
        $recordsFiltered = $query->count();

        // Paginación
        $data = $query->offset($start)->limit($length)->get();

        // Formatear los datos para la respuesta JSON
        $formattedData = [];
        foreach ($data as $item) {
            $row = ['id_persona_administrativo' => $item->id_persona_administrativo, 'id_persona' => $item->id_persona, 'cargo' => $item->cargo, 'fecha' => $item->fecha, 'estado' => $item->estado, 'nombres_persona' => $item->nombres_persona, ];
            $row['action'] = '
                <button class="btn btn-sm btn-primary editRecord" data-id="' . $item->id_persona_administrativo . '">Editar</button>
                <button class="btn btn-sm btn-danger deleteRecord" data-id="' . $item->id_persona_administrativo . '">Eliminar</button>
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
            $request->validate(['id_persona' => 'required|string|max:255', 'cargo' => 'required|string|max:255', 'fecha' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

            Personas_administrativos::create($request->all());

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
        $request->validate(['id_persona' => 'required|string|max:255', 'cargo' => 'required|string|max:255', 'fecha' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

        $personas_administrativos = Personas_administrativos::findOrFail($id);
        $personas_administrativos->update($request->all());

        return response()->json(['success' => 'Registro actualizado correctamente.']);
    }

    /**
     * Obtener un registro para editar.
     */
    public function edit($id)
    {
        $personas_administrativos = Personas_administrativos::findOrFail($id);
        return response()->json($personas_administrativos);
    }

    /**
     * Eliminar un registro.
     */
    public function destroy($id)
    {
        $personas_administrativos = Personas_administrativos::findOrFail($id);
        $personas_administrativos->delete();
        return response()->json(['success' => 'Registro eliminado correctamente.']);
    }
}
