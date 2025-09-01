<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Posgrado_alumnos_documentos;
use App\Models\Niveles_academicos_tramites_documentos;
use App\Models\Personas_alumnos_posgrados;

class Posgrado_alumnos_documentosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $persona_alumno_posgrados = Personas_alumnos_posgrados::all();
        $nivel_academico_tramite_documentos = Niveles_academicos_tramites_documentos::all();
        return view('posgrado_alumnos_documentos.index', compact('persona_alumno_posgrados', 'nivel_academico_tramite_documentos'));       
    }

    /**
     * Obtener los datos para DataTables.
     */
    public function getPosgrado_alumnos_documentos(Request $request)
    {
        $draw = $request->input('draw');
        $start = $request->input('start');
        $length = $request->input('length');
        $search = $request->input('search.value');
        $orderColumn = $request->input('order.0.column');
        $orderDir = $request->input('order.0.dir');

        // Columnas de la tabla
        $columns = ['posgrado_alumnos_documentos.id_posgrado_alumno_documento', 'posgrado_alumnos_documentos.id_persona_alumno_posgrado', 'posgrado_alumnos_documentos.id_nivel_academico_tramite_documento', 'posgrado_alumnos_documentos.fecha_subida', 'posgrado_alumnos_documentos.archivo', 'posgrado_alumnos_documentos.verificado', 'posgrado_alumnos_documentos.fecha_verificacion', 'posgrado_alumnos_documentos.estado', 'personas_alumnos_posgrados.inscrito', 'niveles_academicos_tramites_documentos.estado', ];

        // Iniciar la consulta
        $query = Posgrado_alumnos_documentos::query()
            ->join('personas_alumnos_posgrados', 'posgrado_alumnos_documentos.id_persona_alumno_posgrado', '=', 'personas_alumnos_posgrados.id_persona_alumno_posgrado')
            ->join('niveles_academicos_tramites_documentos', 'posgrado_alumnos_documentos.id_nivel_academico_tramite_documento', '=', 'niveles_academicos_tramites_documentos.id_nivel_academico_tramite_documento')->select('posgrado_alumnos_documentos.*', 'personas_alumnos_posgrados.inscrito as inscrito_persona_alumno_posgrado', 'niveles_academicos_tramites_documentos.estado as estado_nivel_academico_tramite_documento');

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
        $recordsTotal = Posgrado_alumnos_documentos::count();
        $recordsFiltered = $query->count();

        // Paginación
        $data = $query->offset($start)->limit($length)->get();

        // Formatear los datos para la respuesta JSON
        $formattedData = [];
        foreach ($data as $item) {
            $row = ['id_posgrado_alumno_documento' => $item->id_posgrado_alumno_documento, 'id_persona_alumno_posgrado' => $item->id_persona_alumno_posgrado, 'id_nivel_academico_tramite_documento' => $item->id_nivel_academico_tramite_documento, 'fecha_subida' => $item->fecha_subida, 'archivo' => $item->archivo, 'verificado' => $item->verificado, 'fecha_verificacion' => $item->fecha_verificacion, 'estado' => $item->estado, 'inscrito_persona_alumno_posgrado' => $item->inscrito_persona_alumno_posgrado, 'estado_nivel_academico_tramite_documento' => $item->estado_nivel_academico_tramite_documento, ];
            $row['action'] = '
                <button class="btn btn-sm btn-primary editRecord" data-id="' . $item->id_posgrado_alumno_documento . '">Editar</button>
                <button class="btn btn-sm btn-danger deleteRecord" data-id="' . $item->id_posgrado_alumno_documento . '">Eliminar</button>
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
            $request->validate(['id_persona_alumno_posgrado' => 'required|string|max:255', 'id_nivel_academico_tramite_documento' => 'required|string|max:255', 'fecha_subida' => 'required|string|max:255', 'archivo' => 'required|string|max:255', 'verificado' => 'required|string|max:255', 'fecha_verificacion' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

            Posgrado_alumnos_documentos::create($request->all());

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
        $request->validate(['id_persona_alumno_posgrado' => 'required|string|max:255', 'id_nivel_academico_tramite_documento' => 'required|string|max:255', 'fecha_subida' => 'required|string|max:255', 'archivo' => 'required|string|max:255', 'verificado' => 'required|string|max:255', 'fecha_verificacion' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

        $posgrado_alumnos_documentos = Posgrado_alumnos_documentos::findOrFail($id);
        $posgrado_alumnos_documentos->update($request->all());

        return response()->json(['success' => 'Registro actualizado correctamente.']);
    }

    /**
     * Obtener un registro para editar.
     */
    public function edit($id)
    {
        $posgrado_alumnos_documentos = Posgrado_alumnos_documentos::findOrFail($id);
        return response()->json($posgrado_alumnos_documentos);
    }

    /**
     * Eliminar un registro.
     */
    public function destroy($id)
    {
        $posgrado_alumnos_documentos = Posgrado_alumnos_documentos::findOrFail($id);
        $posgrado_alumnos_documentos->delete();
        return response()->json(['success' => 'Registro eliminado correctamente.']);
    }
}
