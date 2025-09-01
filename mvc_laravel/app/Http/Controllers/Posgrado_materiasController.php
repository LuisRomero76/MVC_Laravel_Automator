<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Posgrado_materias;
use App\Models\Posgrado_niveles;
use App\Models\Posgrados_programas;

class Posgrado_materiasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posgrado_programas = Posgrados_programas::all();
        $posgrado_nivels = Posgrado_niveles::all();
        return view('posgrado_materias.index', compact('posgrado_programas', 'posgrado_nivels'));       
    }

    /**
     * Obtener los datos para DataTables.
     */
    public function getPosgrado_materias(Request $request)
    {
        $draw = $request->input('draw');
        $start = $request->input('start');
        $length = $request->input('length');
        $search = $request->input('search.value');
        $orderColumn = $request->input('order.0.column');
        $orderDir = $request->input('order.0.dir');

        // Columnas de la tabla
        $columns = ['posgrado_materias.id_posgrado_materia', 'posgrado_materias.id_posgrado_programa', 'posgrado_materias.id_posgrado_nivel', 'posgrado_materias.sigla', 'posgrado_materias.nombre', 'posgrado_materias.nivel_curso', 'posgrado_materias.cantidad_hora_teorica', 'posgrado_materias.cantidad_hora_practica', 'posgrado_materias.cantidad_hora_laboratorio', 'posgrado_materias.cantidad_hora_plataforma', 'posgrado_materias.cantidad_hora_virtual', 'posgrado_materias.cantidad_credito', 'posgrado_materias.color', 'posgrado_materias.icono', 'posgrado_materias.imagen', 'posgrado_materias.estado', 'posgrados_programas.nombre', 'posgrado_niveles.nombre', ];

        // Iniciar la consulta
        $query = Posgrado_materias::query()
            ->join('posgrados_programas', 'posgrado_materias.id_posgrado_programa', '=', 'posgrados_programas.id_posgrado_programa')
            ->join('posgrado_niveles', 'posgrado_materias.id_posgrado_nivel', '=', 'posgrado_niveles.id_posgrado_nivel')->select('posgrado_materias.*', 'posgrados_programas.nombre as nombre_posgrado_programa', 'posgrado_niveles.nombre as nombre_posgrado_nivel');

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
        $recordsTotal = Posgrado_materias::count();
        $recordsFiltered = $query->count();

        // Paginación
        $data = $query->offset($start)->limit($length)->get();

        // Formatear los datos para la respuesta JSON
        $formattedData = [];
        foreach ($data as $item) {
            $row = ['id_posgrado_materia' => $item->id_posgrado_materia, 'id_posgrado_programa' => $item->id_posgrado_programa, 'id_posgrado_nivel' => $item->id_posgrado_nivel, 'sigla' => $item->sigla, 'nombre' => $item->nombre, 'nivel_curso' => $item->nivel_curso, 'cantidad_hora_teorica' => $item->cantidad_hora_teorica, 'cantidad_hora_practica' => $item->cantidad_hora_practica, 'cantidad_hora_laboratorio' => $item->cantidad_hora_laboratorio, 'cantidad_hora_plataforma' => $item->cantidad_hora_plataforma, 'cantidad_hora_virtual' => $item->cantidad_hora_virtual, 'cantidad_credito' => $item->cantidad_credito, 'color' => $item->color, 'icono' => $item->icono, 'imagen' => $item->imagen, 'estado' => $item->estado, 'nombre_posgrado_programa' => $item->nombre_posgrado_programa, 'nombre_posgrado_nivel' => $item->nombre_posgrado_nivel, ];
            $row['action'] = '
                <button class="btn btn-sm btn-primary editRecord" data-id="' . $item->id_posgrado_materia . '">Editar</button>
                <button class="btn btn-sm btn-danger deleteRecord" data-id="' . $item->id_posgrado_materia . '">Eliminar</button>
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
            $request->validate(['id_posgrado_programa' => 'required|string|max:255', 'id_posgrado_nivel' => 'required|string|max:255', 'sigla' => 'required|string|max:255', 'nombre' => 'required|string|max:255', 'nivel_curso' => 'required|string|max:255', 'cantidad_hora_teorica' => 'required|string|max:255', 'cantidad_hora_practica' => 'required|string|max:255', 'cantidad_hora_laboratorio' => 'required|string|max:255', 'cantidad_hora_plataforma' => 'required|string|max:255', 'cantidad_hora_virtual' => 'required|string|max:255', 'cantidad_credito' => 'required|string|max:255', 'color' => 'required|string|max:255', 'icono' => 'required|string|max:255', 'imagen' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

            Posgrado_materias::create($request->all());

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
        $request->validate(['id_posgrado_programa' => 'required|string|max:255', 'id_posgrado_nivel' => 'required|string|max:255', 'sigla' => 'required|string|max:255', 'nombre' => 'required|string|max:255', 'nivel_curso' => 'required|string|max:255', 'cantidad_hora_teorica' => 'required|string|max:255', 'cantidad_hora_practica' => 'required|string|max:255', 'cantidad_hora_laboratorio' => 'required|string|max:255', 'cantidad_hora_plataforma' => 'required|string|max:255', 'cantidad_hora_virtual' => 'required|string|max:255', 'cantidad_credito' => 'required|string|max:255', 'color' => 'required|string|max:255', 'icono' => 'required|string|max:255', 'imagen' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

        $posgrado_materias = Posgrado_materias::findOrFail($id);
        $posgrado_materias->update($request->all());

        return response()->json(['success' => 'Registro actualizado correctamente.']);
    }

    /**
     * Obtener un registro para editar.
     */
    public function edit($id)
    {
        $posgrado_materias = Posgrado_materias::findOrFail($id);
        return response()->json($posgrado_materias);
    }

    /**
     * Eliminar un registro.
     */
    public function destroy($id)
    {
        $posgrado_materias = Posgrado_materias::findOrFail($id);
        $posgrado_materias->delete();
        return response()->json(['success' => 'Registro eliminado correctamente.']);
    }
}
