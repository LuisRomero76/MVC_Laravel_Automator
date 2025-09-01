<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Posgrado_asignaciones_docentes;
use App\Models\Gestiones_periodos;
use App\Models\Personas_docentes;
use App\Models\Posgrado_materias;
use App\Models\Posgrado_tipos_evaluaciones_notas;

class Posgrado_asignaciones_docentesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $persona_docentes = Personas_docentes::all();
        $posgrado_materias = Posgrado_materias::all();
        $posgrado_tipo_evaluacion_notas = Posgrado_tipos_evaluaciones_notas::all();
        $gestion_periodos = Gestiones_periodos::all();
        return view('posgrado_asignaciones_docentes.index', compact('persona_docentes', 'posgrado_materias', 'posgrado_tipo_evaluacion_notas', 'gestion_periodos'));       
    }

    /**
     * Obtener los datos para DataTables.
     */
    public function getPosgrado_asignaciones_docentes(Request $request)
    {
        $draw = $request->input('draw');
        $start = $request->input('start');
        $length = $request->input('length');
        $search = $request->input('search.value');
        $orderColumn = $request->input('order.0.column');
        $orderDir = $request->input('order.0.dir');

        // Columnas de la tabla
        $columns = ['posgrado_asignaciones_docentes.id_posgrado_asignacion_docente', 'posgrado_asignaciones_docentes.id_persona_docente', 'posgrado_asignaciones_docentes.id_posgrado_materia', 'posgrado_asignaciones_docentes.id_posgrado_tipo_evaluacion_nota', 'posgrado_asignaciones_docentes.id_gestion_periodo', 'posgrado_asignaciones_docentes.tipo_calificacion', 'posgrado_asignaciones_docentes.grupo', 'posgrado_asignaciones_docentes.cupo_maximo_estudiante', 'posgrado_asignaciones_docentes.finaliza_planilla_calificacion', 'posgrado_asignaciones_docentes.fecha_limite_examen_final', 'posgrado_asignaciones_docentes.fecha_limite_nota_2da_instancia', 'posgrado_asignaciones_docentes.fecha_limite_nota_examen_mesa', 'posgrado_asignaciones_docentes.fecha_finalizacion_planilla', 'posgrado_asignaciones_docentes.hash', 'posgrado_asignaciones_docentes.codigo_barras', 'posgrado_asignaciones_docentes.codigo_qr', 'posgrado_asignaciones_docentes.estado', 'personas_docentes.fecha_ingreso', 'posgrado_materias.nombre', 'posgrado_tipos_evaluaciones_notas.nombre', 'gestiones_periodos.periodo', ];

        // Iniciar la consulta
        $query = Posgrado_asignaciones_docentes::query()
            ->join('personas_docentes', 'posgrado_asignaciones_docentes.id_persona_docente', '=', 'personas_docentes.id_persona_docente')
            ->join('posgrado_materias', 'posgrado_asignaciones_docentes.id_posgrado_materia', '=', 'posgrado_materias.id_posgrado_materia')
            ->join('posgrado_tipos_evaluaciones_notas', 'posgrado_asignaciones_docentes.id_posgrado_tipo_evaluacion_nota', '=', 'posgrado_tipos_evaluaciones_notas.id_posgrado_tipo_evaluacion_nota')
            ->join('gestiones_periodos', 'posgrado_asignaciones_docentes.id_gestion_periodo', '=', 'gestiones_periodos.id_gestion_periodo')->select('posgrado_asignaciones_docentes.*', 'personas_docentes.fecha_ingreso as fecha_ingreso_persona_docente', 'posgrado_materias.nombre as nombre_posgrado_materia', 'posgrado_tipos_evaluaciones_notas.nombre as nombre_posgrado_tipo_evaluacion_nota', 'gestiones_periodos.periodo as periodo_gestion_periodo');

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
        $recordsTotal = Posgrado_asignaciones_docentes::count();
        $recordsFiltered = $query->count();

        // Paginación
        $data = $query->offset($start)->limit($length)->get();

        // Formatear los datos para la respuesta JSON
        $formattedData = [];
        foreach ($data as $item) {
            $row = ['id_posgrado_asignacion_docente' => $item->id_posgrado_asignacion_docente, 'id_persona_docente' => $item->id_persona_docente, 'id_posgrado_materia' => $item->id_posgrado_materia, 'id_posgrado_tipo_evaluacion_nota' => $item->id_posgrado_tipo_evaluacion_nota, 'id_gestion_periodo' => $item->id_gestion_periodo, 'tipo_calificacion' => $item->tipo_calificacion, 'grupo' => $item->grupo, 'cupo_maximo_estudiante' => $item->cupo_maximo_estudiante, 'finaliza_planilla_calificacion' => $item->finaliza_planilla_calificacion, 'fecha_limite_examen_final' => $item->fecha_limite_examen_final, 'fecha_limite_nota_2da_instancia' => $item->fecha_limite_nota_2da_instancia, 'fecha_limite_nota_examen_mesa' => $item->fecha_limite_nota_examen_mesa, 'fecha_finalizacion_planilla' => $item->fecha_finalizacion_planilla, 'hash' => $item->hash, 'codigo_barras' => $item->codigo_barras, 'codigo_qr' => $item->codigo_qr, 'estado' => $item->estado, 'fecha_ingreso_persona_docente' => $item->fecha_ingreso_persona_docente, 'nombre_posgrado_materia' => $item->nombre_posgrado_materia, 'nombre_posgrado_tipo_evaluacion_nota' => $item->nombre_posgrado_tipo_evaluacion_nota, 'periodo_gestion_periodo' => $item->periodo_gestion_periodo, ];
            $row['action'] = '
                <button class="btn btn-sm btn-primary editRecord" data-id="' . $item->id_posgrado_asignacion_docente . '">Editar</button>
                <button class="btn btn-sm btn-danger deleteRecord" data-id="' . $item->id_posgrado_asignacion_docente . '">Eliminar</button>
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
            $request->validate(['id_persona_docente' => 'required|string|max:255', 'id_posgrado_materia' => 'required|string|max:255', 'id_posgrado_tipo_evaluacion_nota' => 'required|string|max:255', 'id_gestion_periodo' => 'required|string|max:255', 'tipo_calificacion' => 'required|string|max:255', 'grupo' => 'required|string|max:255', 'cupo_maximo_estudiante' => 'required|string|max:255', 'finaliza_planilla_calificacion' => 'required|string|max:255', 'fecha_limite_examen_final' => 'required|string|max:255', 'fecha_limite_nota_2da_instancia' => 'required|string|max:255', 'fecha_limite_nota_examen_mesa' => 'required|string|max:255', 'fecha_finalizacion_planilla' => 'required|string|max:255', 'hash' => 'required|string|max:255', 'codigo_barras' => 'required|string|max:255', 'codigo_qr' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

            Posgrado_asignaciones_docentes::create($request->all());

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
        $request->validate(['id_persona_docente' => 'required|string|max:255', 'id_posgrado_materia' => 'required|string|max:255', 'id_posgrado_tipo_evaluacion_nota' => 'required|string|max:255', 'id_gestion_periodo' => 'required|string|max:255', 'tipo_calificacion' => 'required|string|max:255', 'grupo' => 'required|string|max:255', 'cupo_maximo_estudiante' => 'required|string|max:255', 'finaliza_planilla_calificacion' => 'required|string|max:255', 'fecha_limite_examen_final' => 'required|string|max:255', 'fecha_limite_nota_2da_instancia' => 'required|string|max:255', 'fecha_limite_nota_examen_mesa' => 'required|string|max:255', 'fecha_finalizacion_planilla' => 'required|string|max:255', 'hash' => 'required|string|max:255', 'codigo_barras' => 'required|string|max:255', 'codigo_qr' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

        $posgrado_asignaciones_docentes = Posgrado_asignaciones_docentes::findOrFail($id);
        $posgrado_asignaciones_docentes->update($request->all());

        return response()->json(['success' => 'Registro actualizado correctamente.']);
    }

    /**
     * Obtener un registro para editar.
     */
    public function edit($id)
    {
        $posgrado_asignaciones_docentes = Posgrado_asignaciones_docentes::findOrFail($id);
        return response()->json($posgrado_asignaciones_docentes);
    }

    /**
     * Eliminar un registro.
     */
    public function destroy($id)
    {
        $posgrado_asignaciones_docentes = Posgrado_asignaciones_docentes::findOrFail($id);
        $posgrado_asignaciones_docentes->delete();
        return response()->json(['success' => 'Registro eliminado correctamente.']);
    }
}
