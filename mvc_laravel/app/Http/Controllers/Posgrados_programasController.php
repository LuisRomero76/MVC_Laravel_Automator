<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Posgrados_programas;
use App\Models\Carreras;
use App\Models\Modalidades;
use App\Models\Niveles_academicos;

class Posgrados_programasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $nivel_academicos = Niveles_academicos::all();
        $carreras = Carreras::all();
        $modalidads = Modalidades::all();
        return view('posgrados_programas.index', compact('nivel_academicos', 'carreras', 'modalidads'));       
    }

    /**
     * Obtener los datos para DataTables.
     */
    public function getPosgrados_programas(Request $request)
    {
        $draw = $request->input('draw');
        $start = $request->input('start');
        $length = $request->input('length');
        $search = $request->input('search.value');
        $orderColumn = $request->input('order.0.column');
        $orderDir = $request->input('order.0.dir');

        // Columnas de la tabla
        $columns = ['posgrados_programas.id_posgrado_programa', 'posgrados_programas.id_nivel_academico', 'posgrados_programas.id_carrera', 'posgrados_programas.gestion', 'posgrados_programas.nombre', 'posgrados_programas.id_modalidad', 'posgrados_programas.fecha_inicio', 'posgrados_programas.fecha_fin', 'posgrados_programas.fecha_inicio_inscrito', 'posgrados_programas.fecha_fin_inscrito', 'posgrados_programas.numero_max_cuotas', 'posgrados_programas.documento', 'posgrados_programas.costo_total', 'posgrados_programas.formato_contrato', 'posgrados_programas.formato_contrato_docente', 'posgrados_programas.estado', 'niveles_academicos.nombre', 'carreras.nombre', 'modalidades.nombre', ];

        // Iniciar la consulta
        $query = Posgrados_programas::query()
            ->join('niveles_academicos', 'posgrados_programas.id_nivel_academico', '=', 'niveles_academicos.id_nivel_academico')
            ->join('carreras', 'posgrados_programas.id_carrera', '=', 'carreras.id_carrera')
            ->join('modalidades', 'posgrados_programas.id_modalidad', '=', 'modalidades.id_modalidad')->select('posgrados_programas.*', 'niveles_academicos.nombre as nombre_nivel_academico', 'carreras.nombre as nombre_carrera', 'modalidades.nombre as nombre_modalidad');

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
        $recordsTotal = Posgrados_programas::count();
        $recordsFiltered = $query->count();

        // Paginación
        $data = $query->offset($start)->limit($length)->get();

        // Formatear los datos para la respuesta JSON
        $formattedData = [];
        foreach ($data as $item) {
            $row = ['id_posgrado_programa' => $item->id_posgrado_programa, 'id_nivel_academico' => $item->id_nivel_academico, 'id_carrera' => $item->id_carrera, 'gestion' => $item->gestion, 'nombre' => $item->nombre, 'id_modalidad' => $item->id_modalidad, 'fecha_inicio' => $item->fecha_inicio, 'fecha_fin' => $item->fecha_fin, 'fecha_inicio_inscrito' => $item->fecha_inicio_inscrito, 'fecha_fin_inscrito' => $item->fecha_fin_inscrito, 'numero_max_cuotas' => $item->numero_max_cuotas, 'documento' => $item->documento, 'costo_total' => $item->costo_total, 'formato_contrato' => $item->formato_contrato, 'formato_contrato_docente' => $item->formato_contrato_docente, 'estado' => $item->estado, 'nombre_nivel_academico' => $item->nombre_nivel_academico, 'nombre_carrera' => $item->nombre_carrera, 'nombre_modalidad' => $item->nombre_modalidad, ];
            $row['action'] = '
                <button class="btn btn-sm btn-primary editRecord" data-id="' . $item->id_posgrado_programa . '">Editar</button>
                <button class="btn btn-sm btn-danger deleteRecord" data-id="' . $item->id_posgrado_programa . '">Eliminar</button>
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
            $request->validate(['id_nivel_academico' => 'required|string|max:255', 'id_carrera' => 'required|string|max:255', 'gestion' => 'required|string|max:255', 'nombre' => 'required|string|max:255', 'id_modalidad' => 'required|string|max:255', 'fecha_inicio' => 'required|string|max:255', 'fecha_fin' => 'required|string|max:255', 'fecha_inicio_inscrito' => 'required|string|max:255', 'fecha_fin_inscrito' => 'required|string|max:255', 'numero_max_cuotas' => 'required|string|max:255', 'documento' => 'required|string|max:255', 'costo_total' => 'required|string|max:255', 'formato_contrato' => 'required|string|max:255', 'formato_contrato_docente' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

            Posgrados_programas::create($request->all());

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
        $request->validate(['id_nivel_academico' => 'required|string|max:255', 'id_carrera' => 'required|string|max:255', 'gestion' => 'required|string|max:255', 'nombre' => 'required|string|max:255', 'id_modalidad' => 'required|string|max:255', 'fecha_inicio' => 'required|string|max:255', 'fecha_fin' => 'required|string|max:255', 'fecha_inicio_inscrito' => 'required|string|max:255', 'fecha_fin_inscrito' => 'required|string|max:255', 'numero_max_cuotas' => 'required|string|max:255', 'documento' => 'required|string|max:255', 'costo_total' => 'required|string|max:255', 'formato_contrato' => 'required|string|max:255', 'formato_contrato_docente' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

        $posgrados_programas = Posgrados_programas::findOrFail($id);
        $posgrados_programas->update($request->all());

        return response()->json(['success' => 'Registro actualizado correctamente.']);
    }

    /**
     * Obtener un registro para editar.
     */
    public function edit($id)
    {
        $posgrados_programas = Posgrados_programas::findOrFail($id);
        return response()->json($posgrados_programas);
    }

    /**
     * Eliminar un registro.
     */
    public function destroy($id)
    {
        $posgrados_programas = Posgrados_programas::findOrFail($id);
        $posgrados_programas->delete();
        return response()->json(['success' => 'Registro eliminado correctamente.']);
    }
}
