<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Posgrado_calificaciones;
use App\Models\Personas_alumnos_posgrados;
use App\Models\Posgrado_asignaciones_docentes;

class Posgrado_calificacionesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $persona_alumno_posgrados = Personas_alumnos_posgrados::all();
        $posgrado_asignacion_docentes = Posgrado_asignaciones_docentes::all();
        return view('posgrado_calificaciones.index', compact('persona_alumno_posgrados', 'posgrado_asignacion_docentes'));       
    }

    /**
     * Obtener los datos para DataTables.
     */
    public function getPosgrado_calificaciones(Request $request)
    {
        $draw = $request->input('draw');
        $start = $request->input('start');
        $length = $request->input('length');
        $search = $request->input('search.value');
        $orderColumn = $request->input('order.0.column');
        $orderDir = $request->input('order.0.dir');

        // Columnas de la tabla
        $columns = ['posgrado_calificaciones.id_postgrado_calificacion', 'posgrado_calificaciones.id_persona_alumno_posgrado', 'posgrado_calificaciones.id_posgrado_asignacion_docente', 'posgrado_calificaciones.tipo_programacion', 'posgrado_calificaciones.control_asistencia', 'posgrado_calificaciones.configuracion', 'posgrado_calificaciones.calificacion1', 'posgrado_calificaciones.calificacion2', 'posgrado_calificaciones.calificacion3', 'posgrado_calificaciones.calificacion4', 'posgrado_calificaciones.calificacion5', 'posgrado_calificaciones.calificacion6', 'posgrado_calificaciones.calificacion7', 'posgrado_calificaciones.calificacion8', 'posgrado_calificaciones.calificacion9', 'posgrado_calificaciones.calificacion10', 'posgrado_calificaciones.calificacion11', 'posgrado_calificaciones.calificacion12', 'posgrado_calificaciones.calificacion13', 'posgrado_calificaciones.calificacion14', 'posgrado_calificaciones.calificacion15', 'posgrado_calificaciones.calificacion16', 'posgrado_calificaciones.calificacion17', 'posgrado_calificaciones.calificacion18', 'posgrado_calificaciones.calificacion19', 'posgrado_calificaciones.calificacion20', 'posgrado_calificaciones.nota_final', 'posgrado_calificaciones.nota_2da_instancia', 'posgrado_calificaciones.nota_examen_mesa', 'posgrado_calificaciones.observacion', 'posgrado_calificaciones.tipo', 'posgrado_calificaciones.estado', 'personas_alumnos_posgrados.fecha', 'posgrado_asignaciones_docentes.id_gestion_periodo', ];

        // Iniciar la consulta
        $query = Posgrado_calificaciones::query()
            ->join('personas_alumnos_posgrados', 'posgrado_calificaciones.id_persona_alumno_posgrado', '=', 'personas_alumnos_posgrados.id_persona_alumno_posgrado')
            ->join('posgrado_asignaciones_docentes', 'posgrado_calificaciones.id_posgrado_asignacion_docente', '=', 'posgrado_asignaciones_docentes.id_posgrado_asignacion_docente')->select('posgrado_calificaciones.*', 'personas_alumnos_posgrados.fecha as fecha_persona_alumno_posgrado', 'posgrado_asignaciones_docentes.id_gestion_periodo as id_gestion_periodo_posgrado_asignacion_docente');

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
        $recordsTotal = Posgrado_calificaciones::count();
        $recordsFiltered = $query->count();

        // Paginación
        $data = $query->offset($start)->limit($length)->get();

        // Formatear los datos para la respuesta JSON
        $formattedData = [];
        foreach ($data as $item) {
            $row = ['id_postgrado_calificacion' => $item->id_postgrado_calificacion, 'id_persona_alumno_posgrado' => $item->id_persona_alumno_posgrado, 'id_posgrado_asignacion_docente' => $item->id_posgrado_asignacion_docente, 'tipo_programacion' => $item->tipo_programacion, 'control_asistencia' => $item->control_asistencia, 'configuracion' => $item->configuracion, 'calificacion1' => $item->calificacion1, 'calificacion2' => $item->calificacion2, 'calificacion3' => $item->calificacion3, 'calificacion4' => $item->calificacion4, 'calificacion5' => $item->calificacion5, 'calificacion6' => $item->calificacion6, 'calificacion7' => $item->calificacion7, 'calificacion8' => $item->calificacion8, 'calificacion9' => $item->calificacion9, 'calificacion10' => $item->calificacion10, 'calificacion11' => $item->calificacion11, 'calificacion12' => $item->calificacion12, 'calificacion13' => $item->calificacion13, 'calificacion14' => $item->calificacion14, 'calificacion15' => $item->calificacion15, 'calificacion16' => $item->calificacion16, 'calificacion17' => $item->calificacion17, 'calificacion18' => $item->calificacion18, 'calificacion19' => $item->calificacion19, 'calificacion20' => $item->calificacion20, 'nota_final' => $item->nota_final, 'nota_2da_instancia' => $item->nota_2da_instancia, 'nota_examen_mesa' => $item->nota_examen_mesa, 'observacion' => $item->observacion, 'tipo' => $item->tipo, 'estado' => $item->estado, 'fecha_persona_alumno_posgrado' => $item->fecha_persona_alumno_posgrado, 'id_gestion_periodo_posgrado_asignacion_docente' => $item->id_gestion_periodo_posgrado_asignacion_docente, ];
            $row['action'] = '
                <button class="btn btn-sm btn-primary editRecord" data-id="' . $item->id_postgrado_calificacion . '">Editar</button>
                <button class="btn btn-sm btn-danger deleteRecord" data-id="' . $item->id_postgrado_calificacion . '">Eliminar</button>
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
            $request->validate(['id_persona_alumno_posgrado' => 'required|string|max:255', 'id_posgrado_asignacion_docente' => 'required|string|max:255', 'tipo_programacion' => 'required|string|max:255', 'control_asistencia' => 'required|string|max:255', 'configuracion' => 'required|string|max:255', 'calificacion1' => 'required|string|max:255', 'calificacion2' => 'required|string|max:255', 'calificacion3' => 'required|string|max:255', 'calificacion4' => 'required|string|max:255', 'calificacion5' => 'required|string|max:255', 'calificacion6' => 'required|string|max:255', 'calificacion7' => 'required|string|max:255', 'calificacion8' => 'required|string|max:255', 'calificacion9' => 'required|string|max:255', 'calificacion10' => 'required|string|max:255', 'calificacion11' => 'required|string|max:255', 'calificacion12' => 'required|string|max:255', 'calificacion13' => 'required|string|max:255', 'calificacion14' => 'required|string|max:255', 'calificacion15' => 'required|string|max:255', 'calificacion16' => 'required|string|max:255', 'calificacion17' => 'required|string|max:255', 'calificacion18' => 'required|string|max:255', 'calificacion19' => 'required|string|max:255', 'calificacion20' => 'required|string|max:255', 'nota_final' => 'required|string|max:255', 'nota_2da_instancia' => 'required|string|max:255', 'nota_examen_mesa' => 'required|string|max:255', 'observacion' => 'required|string|max:255', 'tipo' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

            Posgrado_calificaciones::create($request->all());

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
        $request->validate(['id_persona_alumno_posgrado' => 'required|string|max:255', 'id_posgrado_asignacion_docente' => 'required|string|max:255', 'tipo_programacion' => 'required|string|max:255', 'control_asistencia' => 'required|string|max:255', 'configuracion' => 'required|string|max:255', 'calificacion1' => 'required|string|max:255', 'calificacion2' => 'required|string|max:255', 'calificacion3' => 'required|string|max:255', 'calificacion4' => 'required|string|max:255', 'calificacion5' => 'required|string|max:255', 'calificacion6' => 'required|string|max:255', 'calificacion7' => 'required|string|max:255', 'calificacion8' => 'required|string|max:255', 'calificacion9' => 'required|string|max:255', 'calificacion10' => 'required|string|max:255', 'calificacion11' => 'required|string|max:255', 'calificacion12' => 'required|string|max:255', 'calificacion13' => 'required|string|max:255', 'calificacion14' => 'required|string|max:255', 'calificacion15' => 'required|string|max:255', 'calificacion16' => 'required|string|max:255', 'calificacion17' => 'required|string|max:255', 'calificacion18' => 'required|string|max:255', 'calificacion19' => 'required|string|max:255', 'calificacion20' => 'required|string|max:255', 'nota_final' => 'required|string|max:255', 'nota_2da_instancia' => 'required|string|max:255', 'nota_examen_mesa' => 'required|string|max:255', 'observacion' => 'required|string|max:255', 'tipo' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

        $posgrado_calificaciones = Posgrado_calificaciones::findOrFail($id);
        $posgrado_calificaciones->update($request->all());

        return response()->json(['success' => 'Registro actualizado correctamente.']);
    }

    /**
     * Obtener un registro para editar.
     */
    public function edit($id)
    {
        $posgrado_calificaciones = Posgrado_calificaciones::findOrFail($id);
        return response()->json($posgrado_calificaciones);
    }

    /**
     * Eliminar un registro.
     */
    public function destroy($id)
    {
        $posgrado_calificaciones = Posgrado_calificaciones::findOrFail($id);
        $posgrado_calificaciones->delete();
        return response()->json(['success' => 'Registro eliminado correctamente.']);
    }
}
