<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Niveles_academicos_tramites_documentos;
use App\Models\Niveles_academicos;
use App\Models\Tramites_documentos;

class Niveles_academicos_tramites_documentosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $nivel_academicos = Niveles_academicos::all();
        $tramite_documentos = Tramites_documentos::all();
        return view('niveles_academicos_tramites_documentos.index', compact('nivel_academicos', 'tramite_documentos'));       
    }

    /**
     * Obtener los datos para DataTables.
     */
    public function getNiveles_academicos_tramites_documentos(Request $request)
    {
        $draw = $request->input('draw');
        $start = $request->input('start');
        $length = $request->input('length');
        $search = $request->input('search.value');
        $orderColumn = $request->input('order.0.column');
        $orderDir = $request->input('order.0.dir');

        // Columnas de la tabla
        $columns = ['niveles_academicos_tramites_documentos.id_nivel_academico_tramite_documento', 'niveles_academicos_tramites_documentos.id_nivel_academico', 'niveles_academicos_tramites_documentos.id_tramite_documento', 'niveles_academicos_tramites_documentos.fecha', 'niveles_academicos_tramites_documentos.estado', 'niveles_academicos.nombre', 'tramites_documentos.nombre', ];

        // Iniciar la consulta
        $query = Niveles_academicos_tramites_documentos::query()
            ->join('niveles_academicos', 'niveles_academicos_tramites_documentos.id_nivel_academico', '=', 'niveles_academicos.id_nivel_academico')
            ->join('tramites_documentos', 'niveles_academicos_tramites_documentos.id_tramite_documento', '=', 'tramites_documentos.id_tramite_documento')->select('niveles_academicos_tramites_documentos.*', 'niveles_academicos.nombre as nombre_nivel_academico', 'tramites_documentos.nombre as nombre_tramite_documento');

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
        $recordsTotal = Niveles_academicos_tramites_documentos::count();
        $recordsFiltered = $query->count();

        // Paginación
        $data = $query->offset($start)->limit($length)->get();

        // Formatear los datos para la respuesta JSON
        $formattedData = [];
        foreach ($data as $item) {
            $row = ['id_nivel_academico_tramite_documento' => $item->id_nivel_academico_tramite_documento, 'id_nivel_academico' => $item->id_nivel_academico, 'id_tramite_documento' => $item->id_tramite_documento, 'fecha' => $item->fecha, 'estado' => $item->estado, 'nombre_nivel_academico' => $item->nombre_nivel_academico, 'nombre_tramite_documento' => $item->nombre_tramite_documento, ];
            $row['action'] = '
                <button class="btn btn-sm btn-primary editRecord" data-id="' . $item->id_nivel_academico_tramite_documento . '">Editar</button>
                <button class="btn btn-sm btn-danger deleteRecord" data-id="' . $item->id_nivel_academico_tramite_documento . '">Eliminar</button>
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
            $request->validate(['id_nivel_academico' => 'required|string|max:255', 'id_tramite_documento' => 'required|string|max:255', 'fecha' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

            Niveles_academicos_tramites_documentos::create($request->all());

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
        $request->validate(['id_nivel_academico' => 'required|string|max:255', 'id_tramite_documento' => 'required|string|max:255', 'fecha' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

        $niveles_academicos_tramites_documentos = Niveles_academicos_tramites_documentos::findOrFail($id);
        $niveles_academicos_tramites_documentos->update($request->all());

        return response()->json(['success' => 'Registro actualizado correctamente.']);
    }

    /**
     * Obtener un registro para editar.
     */
    public function edit($id)
    {
        $niveles_academicos_tramites_documentos = Niveles_academicos_tramites_documentos::findOrFail($id);
        return response()->json($niveles_academicos_tramites_documentos);
    }

    /**
     * Eliminar un registro.
     */
    public function destroy($id)
    {
        $niveles_academicos_tramites_documentos = Niveles_academicos_tramites_documentos::findOrFail($id);
        $niveles_academicos_tramites_documentos->delete();
        return response()->json(['success' => 'Registro eliminado correctamente.']);
    }
}
