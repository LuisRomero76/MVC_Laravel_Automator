<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Carreras;
use App\Models\Carreras_niveles_academicos;
use App\Models\Facultades;
use App\Models\Modalidades;
use App\Models\Sedes;

class CarrerasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $facultads = Facultades::all();
        $carrera_nivel_academicos = Carreras_niveles_academicos::all();
        $sedes = Sedes::all();
        $modalidads = Modalidades::all();
        return view('carreras.index', compact('facultads', 'carrera_nivel_academicos', 'sedes', 'modalidads'));       
    }

    /**
     * Obtener los datos para DataTables.
     */
    public function getCarreras(Request $request)
    {
        $draw = $request->input('draw');
        $start = $request->input('start');
        $length = $request->input('length');
        $search = $request->input('search.value');
        $orderColumn = $request->input('order.0.column');
        $orderDir = $request->input('order.0.dir');

        // Columnas de la tabla
        $columns = ['carreras.id_carrera', 'carreras.id_facultad', 'carreras.id_modalidad', 'carreras.id_carrera_nivel_academico', 'carreras.id_sede', 'carreras.nombre', 'carreras.nombre_abreviado', 'carreras.fecha_aprobacion_curriculo', 'carreras.fecha_creacion', 'carreras.resolucion', 'carreras.direccion', 'carreras.latitud', 'carreras.longitud', 'carreras.fax', 'carreras.telefono', 'carreras.telefono_interno', 'carreras.casilla', 'carreras.email', 'carreras.sitio_web', 'carreras.estado', 'facultades.nombre', 'carreras_niveles_academicos.nombre', 'sedes.nombre', 'modalidades.nombre', ];

        // Iniciar la consulta
        $query = Carreras::query()
            ->join('facultades', 'carreras.id_facultad', '=', 'facultades.id_facultad')
            ->join('carreras_niveles_academicos', 'carreras.id_carrera_nivel_academico', '=', 'carreras_niveles_academicos.id_carrera_nivel_academico')
            ->join('sedes', 'carreras.id_sede', '=', 'sedes.id_sede')
            ->join('modalidades', 'carreras.id_modalidad', '=', 'modalidades.id_modalidad')->select('carreras.*', 'facultades.nombre as nombre_facultad', 'carreras_niveles_academicos.nombre as nombre_carrera_nivel_academico', 'sedes.nombre as nombre_sede', 'modalidades.nombre as nombre_modalidad');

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
        $recordsTotal = Carreras::count();
        $recordsFiltered = $query->count();

        // Paginación
        $data = $query->offset($start)->limit($length)->get();

        // Formatear los datos para la respuesta JSON
        $formattedData = [];
        foreach ($data as $item) {
            $row = ['id_carrera' => $item->id_carrera, 'id_facultad' => $item->id_facultad, 'id_modalidad' => $item->id_modalidad, 'id_carrera_nivel_academico' => $item->id_carrera_nivel_academico, 'id_sede' => $item->id_sede, 'nombre' => $item->nombre, 'nombre_abreviado' => $item->nombre_abreviado, 'fecha_aprobacion_curriculo' => $item->fecha_aprobacion_curriculo, 'fecha_creacion' => $item->fecha_creacion, 'resolucion' => $item->resolucion, 'direccion' => $item->direccion, 'latitud' => $item->latitud, 'longitud' => $item->longitud, 'fax' => $item->fax, 'telefono' => $item->telefono, 'telefono_interno' => $item->telefono_interno, 'casilla' => $item->casilla, 'email' => $item->email, 'sitio_web' => $item->sitio_web, 'estado' => $item->estado, 'nombre_facultad' => $item->nombre_facultad, 'nombre_carrera_nivel_academico' => $item->nombre_carrera_nivel_academico, 'nombre_sede' => $item->nombre_sede, 'nombre_modalidad' => $item->nombre_modalidad, ];
            $row['action'] = '
                <button class="btn btn-sm btn-primary editRecord" data-id="' . $item->id_carrera . '">Editar</button>
                <button class="btn btn-sm btn-danger deleteRecord" data-id="' . $item->id_carrera . '">Eliminar</button>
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
            $request->validate(['id_facultad' => 'required|string|max:255', 'id_modalidad' => 'required|string|max:255', 'id_carrera_nivel_academico' => 'required|string|max:255', 'id_sede' => 'required|string|max:255', 'nombre' => 'required|string|max:255', 'nombre_abreviado' => 'required|string|max:255', 'fecha_aprobacion_curriculo' => 'required|string|max:255', 'fecha_creacion' => 'required|string|max:255', 'resolucion' => 'required|string|max:255', 'direccion' => 'required|string|max:255', 'latitud' => 'required|string|max:255', 'longitud' => 'required|string|max:255', 'fax' => 'required|string|max:255', 'telefono' => 'required|string|max:255', 'telefono_interno' => 'required|string|max:255', 'casilla' => 'required|string|max:255', 'email' => 'required|string|max:255', 'sitio_web' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

            Carreras::create($request->all());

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
        $request->validate(['id_facultad' => 'required|string|max:255', 'id_modalidad' => 'required|string|max:255', 'id_carrera_nivel_academico' => 'required|string|max:255', 'id_sede' => 'required|string|max:255', 'nombre' => 'required|string|max:255', 'nombre_abreviado' => 'required|string|max:255', 'fecha_aprobacion_curriculo' => 'required|string|max:255', 'fecha_creacion' => 'required|string|max:255', 'resolucion' => 'required|string|max:255', 'direccion' => 'required|string|max:255', 'latitud' => 'required|string|max:255', 'longitud' => 'required|string|max:255', 'fax' => 'required|string|max:255', 'telefono' => 'required|string|max:255', 'telefono_interno' => 'required|string|max:255', 'casilla' => 'required|string|max:255', 'email' => 'required|string|max:255', 'sitio_web' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

        $carreras = Carreras::findOrFail($id);
        $carreras->update($request->all());

        return response()->json(['success' => 'Registro actualizado correctamente.']);
    }

    /**
     * Obtener un registro para editar.
     */
    public function edit($id)
    {
        $carreras = Carreras::findOrFail($id);
        return response()->json($carreras);
    }

    /**
     * Eliminar un registro.
     */
    public function destroy($id)
    {
        $carreras = Carreras::findOrFail($id);
        $carreras->delete();
        return response()->json(['success' => 'Registro eliminado correctamente.']);
    }
}
