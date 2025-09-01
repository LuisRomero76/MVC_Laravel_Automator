<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Personas_roles;
use App\Models\Personas;
use App\Models\Roles;

class Personas_rolesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $personas = Personas::all();
        $rols = Roles::all();
        return view('personas_roles.index', compact('personas', 'rols'));       
    }

    /**
     * Obtener los datos para DataTables.
     */
    public function getPersonas_roles(Request $request)
    {
        $draw = $request->input('draw');
        $start = $request->input('start');
        $length = $request->input('length');
        $search = $request->input('search.value');
        $orderColumn = $request->input('order.0.column');
        $orderDir = $request->input('order.0.dir');

        // Columnas de la tabla
        $columns = ['personas_roles.id_persona_rol', 'personas_roles.id_persona', 'personas_roles.id_rol', 'personas_roles.fecha_asignacion', 'personas_roles.estado', 'personas.nombres', 'roles.nombre', ];

        // Iniciar la consulta
        $query = Personas_roles::query()
            ->join('personas', 'personas_roles.id_persona', '=', 'personas.id_persona')
            ->join('roles', 'personas_roles.id_rol', '=', 'roles.id_rol')->select('personas_roles.*', 'personas.nombres as nombres_persona', 'roles.nombre as nombre_rol');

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
        $recordsTotal = Personas_roles::count();
        $recordsFiltered = $query->count();

        // Paginación
        $data = $query->offset($start)->limit($length)->get();

        // Formatear los datos para la respuesta JSON
        $formattedData = [];
        foreach ($data as $item) {
            $row = ['id_persona_rol' => $item->id_persona_rol, 'id_persona' => $item->id_persona, 'id_rol' => $item->id_rol, 'fecha_asignacion' => $item->fecha_asignacion, 'estado' => $item->estado, 'nombres_persona' => $item->nombres_persona, 'nombre_rol' => $item->nombre_rol, ];
            $row['action'] = '
                <button class="btn btn-sm btn-primary editRecord" data-id="' . $item->id_persona_rol . '">Editar</button>
                <button class="btn btn-sm btn-danger deleteRecord" data-id="' . $item->id_persona_rol . '">Eliminar</button>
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
            $request->validate(['id_persona' => 'required|string|max:255', 'id_rol' => 'required|string|max:255', 'fecha_asignacion' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

            Personas_roles::create($request->all());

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
        $request->validate(['id_persona' => 'required|string|max:255', 'id_rol' => 'required|string|max:255', 'fecha_asignacion' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

        $personas_roles = Personas_roles::findOrFail($id);
        $personas_roles->update($request->all());

        return response()->json(['success' => 'Registro actualizado correctamente.']);
    }

    /**
     * Obtener un registro para editar.
     */
    public function edit($id)
    {
        $personas_roles = Personas_roles::findOrFail($id);
        return response()->json($personas_roles);
    }

    /**
     * Eliminar un registro.
     */
    public function destroy($id)
    {
        $personas_roles = Personas_roles::findOrFail($id);
        $personas_roles->delete();
        return response()->json(['success' => 'Registro eliminado correctamente.']);
    }
}
