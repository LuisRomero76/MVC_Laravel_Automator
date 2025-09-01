<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Personas_facultades_administradores;
use App\Models\Personas;

class Personas_facultades_administradoresController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $personas = Personas::all();
        return view('personas_facultades_administradores.index', compact('personas'));       
    }

    /**
     * Obtener los datos para DataTables.
     */
    public function getPersonas_facultades_administradores(Request $request)
    {
        $draw = $request->input('draw');
        $start = $request->input('start');
        $length = $request->input('length');
        $search = $request->input('search.value');
        $orderColumn = $request->input('order.0.column');
        $orderDir = $request->input('order.0.dir');

        // Columnas de la tabla
        $columns = ['personas_facultades_administradores.id_persona_facultad_administrador', 'personas_facultades_administradores.id_persona', 'personas_facultades_administradores.fecha_inicio', 'personas_facultades_administradores.fecha_fin', 'personas_facultades_administradores.firma_digital', 'personas_facultades_administradores.estado', 'personas.nombres', ];

        // Iniciar la consulta
        $query = Personas_facultades_administradores::query()
            ->join('personas', 'personas_facultades_administradores.id_persona', '=', 'personas.id_persona')->select('personas_facultades_administradores.*', 'personas.nombres as nombres_persona');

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
        $recordsTotal = Personas_facultades_administradores::count();
        $recordsFiltered = $query->count();

        // Paginación
        $data = $query->offset($start)->limit($length)->get();

        // Formatear los datos para la respuesta JSON
        $formattedData = [];
        foreach ($data as $item) {
            $row = ['id_persona_facultad_administrador' => $item->id_persona_facultad_administrador, 'id_persona' => $item->id_persona, 'fecha_inicio' => $item->fecha_inicio, 'fecha_fin' => $item->fecha_fin, 'firma_digital' => $item->firma_digital, 'estado' => $item->estado, 'nombres_persona' => $item->nombres_persona, ];
            $row['action'] = '
                <button class="btn btn-sm btn-primary editRecord" data-id="' . $item->id_persona_facultad_administrador . '">Editar</button>
                <button class="btn btn-sm btn-danger deleteRecord" data-id="' . $item->id_persona_facultad_administrador . '">Eliminar</button>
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

            Personas_facultades_administradores::create($request->all());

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

        $personas_facultades_administradores = Personas_facultades_administradores::findOrFail($id);
        $personas_facultades_administradores->update($request->all());

        return response()->json(['success' => 'Registro actualizado correctamente.']);
    }

    /**
     * Obtener un registro para editar.
     */
    public function edit($id)
    {
        $personas_facultades_administradores = Personas_facultades_administradores::findOrFail($id);
        return response()->json($personas_facultades_administradores);
    }

    /**
     * Eliminar un registro.
     */
    public function destroy($id)
    {
        $personas_facultades_administradores = Personas_facultades_administradores::findOrFail($id);
        $personas_facultades_administradores->delete();
        return response()->json(['success' => 'Registro eliminado correctamente.']);
    }
}
