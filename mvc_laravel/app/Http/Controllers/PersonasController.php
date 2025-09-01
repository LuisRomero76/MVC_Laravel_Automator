<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Personas;
use App\Models\Emision_cedulas;
use App\Models\Estados_civiles;
use App\Models\Grupos_sanguineos;
use App\Models\Localidades;
use App\Models\Sexos;

class PersonasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $localidads = Localidades::all();
        $sexos = Sexos::all();
        $grupo_sanguineos = Grupos_sanguineos::all();
        $estado_civils = Estados_civiles::all();
        $emision_cedulas = Emision_cedulas::all();
        return view('personas.index', compact('localidads', 'sexos', 'grupo_sanguineos', 'estado_civils', 'emision_cedulas'));       
    }

    /**
     * Obtener los datos para DataTables.
     */
    public function getPersonas(Request $request)
    {
        $draw = $request->input('draw');
        $start = $request->input('start');
        $length = $request->input('length');
        $search = $request->input('search.value');
        $orderColumn = $request->input('order.0.column');
        $orderDir = $request->input('order.0.dir');

        // Columnas de la tabla
        $columns = ['personas.id_persona', 'personas.id_localidad', 'personas.numero_identificacion_personal', 'personas.id_emision_cedula', 'personas.paterno', 'personas.materno', 'personas.nombres', 'personas.id_sexo', 'personas.id_grupo_sanguineo', 'personas.fecha_nacimiento', 'personas.direccion', 'personas.latitud', 'personas.longitud', 'personas.telefono_celular', 'personas.telefono_fijo', 'personas.zona', 'personas.id_estado_civil', 'personas.email', 'personas.fotografia', 'personas.abreviacion_titulo', 'personas.estado', 'localidades.nombre', 'sexos.nombre', 'grupos_sanguineos.nombre', 'estados_civiles.nombre', 'emision_cedulas.nombre', ];

        // Iniciar la consulta
        $query = Personas::query()
            ->join('localidades', 'personas.id_localidad', '=', 'localidades.id_localidad')
            ->join('sexos', 'personas.id_sexo', '=', 'sexos.id_sexo')
            ->join('grupos_sanguineos', 'personas.id_grupo_sanguineo', '=', 'grupos_sanguineos.id_grupo_sanguineo')
            ->join('estados_civiles', 'personas.id_estado_civil', '=', 'estados_civiles.id_estado_civil')
            ->join('emision_cedulas', 'personas.id_emision_cedula', '=', 'emision_cedulas.id_emision_cedula')->select('personas.*', 'localidades.nombre as nombre_localidad', 'sexos.nombre as nombre_sexo', 'grupos_sanguineos.nombre as nombre_grupo_sanguineo', 'estados_civiles.nombre as nombre_estado_civil', 'emision_cedulas.nombre as nombre_emision_cedula');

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
        $recordsTotal = Personas::count();
        $recordsFiltered = $query->count();

        // Paginación
        $data = $query->offset($start)->limit($length)->get();

        // Formatear los datos para la respuesta JSON
        $formattedData = [];
        foreach ($data as $item) {
            $row = ['id_persona' => $item->id_persona, 'id_localidad' => $item->id_localidad, 'numero_identificacion_personal' => $item->numero_identificacion_personal, 'id_emision_cedula' => $item->id_emision_cedula, 'paterno' => $item->paterno, 'materno' => $item->materno, 'nombres' => $item->nombres, 'id_sexo' => $item->id_sexo, 'id_grupo_sanguineo' => $item->id_grupo_sanguineo, 'fecha_nacimiento' => $item->fecha_nacimiento, 'direccion' => $item->direccion, 'latitud' => $item->latitud, 'longitud' => $item->longitud, 'telefono_celular' => $item->telefono_celular, 'telefono_fijo' => $item->telefono_fijo, 'zona' => $item->zona, 'id_estado_civil' => $item->id_estado_civil, 'email' => $item->email, 'fotografia' => $item->fotografia, 'abreviacion_titulo' => $item->abreviacion_titulo, 'estado' => $item->estado, 'nombre_localidad' => $item->nombre_localidad, 'nombre_sexo' => $item->nombre_sexo, 'nombre_grupo_sanguineo' => $item->nombre_grupo_sanguineo, 'nombre_estado_civil' => $item->nombre_estado_civil, 'nombre_emision_cedula' => $item->nombre_emision_cedula, ];
            $row['action'] = '
                <button class="btn btn-sm btn-primary editRecord" data-id="' . $item->id_persona . '">Editar</button>
                <button class="btn btn-sm btn-danger deleteRecord" data-id="' . $item->id_persona . '">Eliminar</button>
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
            $request->validate(['id_localidad' => 'required|string|max:255', 'numero_identificacion_personal' => 'required|string|max:255', 'id_emision_cedula' => 'required|string|max:255', 'paterno' => 'required|string|max:255', 'materno' => 'required|string|max:255', 'nombres' => 'required|string|max:255', 'id_sexo' => 'required|string|max:255', 'id_grupo_sanguineo' => 'required|string|max:255', 'fecha_nacimiento' => 'required|string|max:255', 'direccion' => 'required|string|max:255', 'latitud' => 'required|string|max:255', 'longitud' => 'required|string|max:255', 'telefono_celular' => 'required|string|max:255', 'telefono_fijo' => 'required|string|max:255', 'zona' => 'required|string|max:255', 'id_estado_civil' => 'required|string|max:255', 'email' => 'required|string|max:255', 'fotografia' => 'required|string|max:255', 'abreviacion_titulo' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

            Personas::create($request->all());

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
        $request->validate(['id_localidad' => 'required|string|max:255', 'numero_identificacion_personal' => 'required|string|max:255', 'id_emision_cedula' => 'required|string|max:255', 'paterno' => 'required|string|max:255', 'materno' => 'required|string|max:255', 'nombres' => 'required|string|max:255', 'id_sexo' => 'required|string|max:255', 'id_grupo_sanguineo' => 'required|string|max:255', 'fecha_nacimiento' => 'required|string|max:255', 'direccion' => 'required|string|max:255', 'latitud' => 'required|string|max:255', 'longitud' => 'required|string|max:255', 'telefono_celular' => 'required|string|max:255', 'telefono_fijo' => 'required|string|max:255', 'zona' => 'required|string|max:255', 'id_estado_civil' => 'required|string|max:255', 'email' => 'required|string|max:255', 'fotografia' => 'required|string|max:255', 'abreviacion_titulo' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

        $personas = Personas::findOrFail($id);
        $personas->update($request->all());

        return response()->json(['success' => 'Registro actualizado correctamente.']);
    }

    /**
     * Obtener un registro para editar.
     */
    public function edit($id)
    {
        $personas = Personas::findOrFail($id);
        return response()->json($personas);
    }

    /**
     * Eliminar un registro.
     */
    public function destroy($id)
    {
        $personas = Personas::findOrFail($id);
        $personas->delete();
        return response()->json(['success' => 'Registro eliminado correctamente.']);
    }
}
