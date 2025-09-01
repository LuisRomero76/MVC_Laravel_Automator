<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Configuraciones;
use App\Models\Universidades;

class ConfiguracionesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $universidads = Universidades::all();
        return view('configuraciones.index', compact('universidads'));       
    }

    /**
     * Obtener los datos para DataTables.
     */
    public function getConfiguraciones(Request $request)
    {
        $draw = $request->input('draw');
        $start = $request->input('start');
        $length = $request->input('length');
        $search = $request->input('search.value');
        $orderColumn = $request->input('order.0.column');
        $orderDir = $request->input('order.0.dir');

        // Columnas de la tabla
        $columns = ['configuraciones.id_configuracion', 'configuraciones.id_universidad', 'configuraciones.tipo', 'configuraciones.descripcion', 'configuraciones.estado', 'universidades.nombre', ];

        // Iniciar la consulta
        $query = Configuraciones::query()
            ->join('universidades', 'configuraciones.id_universidad', '=', 'universidades.id_universidad')->select('configuraciones.*', 'universidades.nombre as nombre_universidad');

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
        $recordsTotal = Configuraciones::count();
        $recordsFiltered = $query->count();

        // Paginación
        $data = $query->offset($start)->limit($length)->get();

        // Formatear los datos para la respuesta JSON
        $formattedData = [];
        foreach ($data as $item) {
            $row = ['id_configuracion' => $item->id_configuracion, 'id_universidad' => $item->id_universidad, 'tipo' => $item->tipo, 'descripcion' => $item->descripcion, 'estado' => $item->estado, 'nombre_universidad' => $item->nombre_universidad, ];
            $row['action'] = '
                <button class="btn btn-sm btn-primary editRecord" data-id="' . $item->id_configuracion . '">Editar</button>
                <button class="btn btn-sm btn-danger deleteRecord" data-id="' . $item->id_configuracion . '">Eliminar</button>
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
            $request->validate(['id_universidad' => 'required|string|max:255', 'tipo' => 'required|string|max:255', 'descripcion' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

            Configuraciones::create($request->all());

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
        $request->validate(['id_universidad' => 'required|string|max:255', 'tipo' => 'required|string|max:255', 'descripcion' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

        $configuraciones = Configuraciones::findOrFail($id);
        $configuraciones->update($request->all());

        return response()->json(['success' => 'Registro actualizado correctamente.']);
    }

    /**
     * Obtener un registro para editar.
     */
    public function edit($id)
    {
        $configuraciones = Configuraciones::findOrFail($id);
        return response()->json($configuraciones);
    }

    /**
     * Eliminar un registro.
     */
    public function destroy($id)
    {
        $configuraciones = Configuraciones::findOrFail($id);
        $configuraciones->delete();
        return response()->json(['success' => 'Registro eliminado correctamente.']);
    }
}
