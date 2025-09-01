<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Facultades;
use App\Models\Areas;

class FacultadesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $areas = Areas::all();
        return view('facultades.index', compact('areas'));       
    }

    /**
     * Obtener los datos para DataTables.
     */
    public function getFacultades(Request $request)
    {
        $draw = $request->input('draw');
        $start = $request->input('start');
        $length = $request->input('length');
        $search = $request->input('search.value');
        $orderColumn = $request->input('order.0.column');
        $orderDir = $request->input('order.0.dir');

        // Columnas de la tabla
        $columns = ['facultades.id_facultad', 'facultades.id_area', 'facultades.nombre', 'facultades.nombre_abreviado', 'facultades.direccion', 'facultades.telefono', 'facultades.telefono_interno', 'facultades.fax', 'facultades.email', 'facultades.latitud', 'facultades.longitud', 'facultades.fecha_creacion', 'facultades.escudo', 'facultades.imagen', 'facultades.estado_virtual', 'facultades.estado', 'areas.nombre', ];

        // Iniciar la consulta
        $query = Facultades::query()
            ->join('areas', 'facultades.id_area', '=', 'areas.id_area')->select('facultades.*', 'areas.nombre as nombre_area');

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
        $recordsTotal = Facultades::count();
        $recordsFiltered = $query->count();

        // Paginación
        $data = $query->offset($start)->limit($length)->get();

        // Formatear los datos para la respuesta JSON
        $formattedData = [];
        foreach ($data as $item) {
            $row = ['id_facultad' => $item->id_facultad, 'id_area' => $item->id_area, 'nombre' => $item->nombre, 'nombre_abreviado' => $item->nombre_abreviado, 'direccion' => $item->direccion, 'telefono' => $item->telefono, 'telefono_interno' => $item->telefono_interno, 'fax' => $item->fax, 'email' => $item->email, 'latitud' => $item->latitud, 'longitud' => $item->longitud, 'fecha_creacion' => $item->fecha_creacion, 'escudo' => $item->escudo, 'imagen' => $item->imagen, 'estado_virtual' => $item->estado_virtual, 'estado' => $item->estado, 'nombre_area' => $item->nombre_area, ];
            $row['action'] = '
                <button class="btn btn-sm btn-primary editRecord" data-id="' . $item->id_facultad . '">Editar</button>
                <button class="btn btn-sm btn-danger deleteRecord" data-id="' . $item->id_facultad . '">Eliminar</button>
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
            $request->validate(['id_area' => 'required|string|max:255', 'nombre' => 'required|string|max:255', 'nombre_abreviado' => 'required|string|max:255', 'direccion' => 'required|string|max:255', 'telefono' => 'required|string|max:255', 'telefono_interno' => 'required|string|max:255', 'fax' => 'required|string|max:255', 'email' => 'required|string|max:255', 'latitud' => 'required|string|max:255', 'longitud' => 'required|string|max:255', 'fecha_creacion' => 'required|string|max:255', 'escudo' => 'required|string|max:255', 'imagen' => 'required|string|max:255', 'estado_virtual' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

            Facultades::create($request->all());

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
        $request->validate(['id_area' => 'required|string|max:255', 'nombre' => 'required|string|max:255', 'nombre_abreviado' => 'required|string|max:255', 'direccion' => 'required|string|max:255', 'telefono' => 'required|string|max:255', 'telefono_interno' => 'required|string|max:255', 'fax' => 'required|string|max:255', 'email' => 'required|string|max:255', 'latitud' => 'required|string|max:255', 'longitud' => 'required|string|max:255', 'fecha_creacion' => 'required|string|max:255', 'escudo' => 'required|string|max:255', 'imagen' => 'required|string|max:255', 'estado_virtual' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

        $facultades = Facultades::findOrFail($id);
        $facultades->update($request->all());

        return response()->json(['success' => 'Registro actualizado correctamente.']);
    }

    /**
     * Obtener un registro para editar.
     */
    public function edit($id)
    {
        $facultades = Facultades::findOrFail($id);
        return response()->json($facultades);
    }

    /**
     * Eliminar un registro.
     */
    public function destroy($id)
    {
        $facultades = Facultades::findOrFail($id);
        $facultades->delete();
        return response()->json(['success' => 'Registro eliminado correctamente.']);
    }
}
