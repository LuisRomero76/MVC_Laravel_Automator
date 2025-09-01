<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Posgrados_contratos;
use App\Models\Cuentas_cargos_posgrados;
use App\Models\Personas_alumnos_posgrados;
use App\Models\Personas_decanos;
use App\Models\Personas_directores_posgrados;
use App\Models\Personas_facultades_administradores;

class Posgrados_contratosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cuenta_cargo_posgrados = Cuentas_cargos_posgrados::all();
        $persona_alumno_posgrados = Personas_alumnos_posgrados::all();
        $persona_director_posgrados = Personas_directores_posgrados::all();
        $persona_facultad_administradors = Personas_facultades_administradores::all();
        $persona_decanos = Personas_decanos::all();
        return view('posgrados_contratos.index', compact('cuenta_cargo_posgrados', 'persona_alumno_posgrados', 'persona_director_posgrados', 'persona_facultad_administradors', 'persona_decanos'));       
    }

    /**
     * Obtener los datos para DataTables.
     */
    public function getPosgrados_contratos(Request $request)
    {
        $draw = $request->input('draw');
        $start = $request->input('start');
        $length = $request->input('length');
        $search = $request->input('search.value');
        $orderColumn = $request->input('order.0.column');
        $orderDir = $request->input('order.0.dir');

        // Columnas de la tabla
        $columns = ['posgrados_contratos.id_posgrado_contrato', 'posgrados_contratos.id_cuenta_cargo_posgrado', 'posgrados_contratos.id_persona_alumno_posgrado', 'posgrados_contratos.numero_cuotas', 'posgrados_contratos.id_persona_director_posgrado', 'posgrados_contratos.id_persona_facultad_administrador', 'posgrados_contratos.id_persona_decano', 'posgrados_contratos.estado', 'cuentas_cargos_posgrados.nombre', 'personas_alumnos_posgrados.fecha', 'personas_directores_posgrados.fecha_fin', 'personas_facultades_administradores.firma_digital', 'personas_decanos.resolucion', ];

        // Iniciar la consulta
        $query = Posgrados_contratos::query()
            ->join('cuentas_cargos_posgrados', 'posgrados_contratos.id_cuenta_cargo_posgrado', '=', 'cuentas_cargos_posgrados.id_cuenta_cargo_posgrado')
            ->join('personas_alumnos_posgrados', 'posgrados_contratos.id_persona_alumno_posgrado', '=', 'personas_alumnos_posgrados.id_persona_alumno_posgrado')
            ->join('personas_directores_posgrados', 'posgrados_contratos.id_persona_director_posgrado', '=', 'personas_directores_posgrados.id_persona_director_posgrado')
            ->join('personas_facultades_administradores', 'posgrados_contratos.id_persona_facultad_administrador', '=', 'personas_facultades_administradores.id_persona_facultad_administrador')
            ->join('personas_decanos', 'posgrados_contratos.id_persona_decano', '=', 'personas_decanos.id_persona_decano')->select('posgrados_contratos.*', 'cuentas_cargos_posgrados.nombre as nombre_cuenta_cargo_posgrado', 'personas_alumnos_posgrados.fecha as fecha_persona_alumno_posgrado', 'personas_directores_posgrados.fecha_fin as fecha_fin_persona_director_posgrado', 'personas_facultades_administradores.firma_digital as firma_digital_persona_facultad_administrador', 'personas_decanos.resolucion as resolucion_persona_decano');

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
        $recordsTotal = Posgrados_contratos::count();
        $recordsFiltered = $query->count();

        // Paginación
        $data = $query->offset($start)->limit($length)->get();

        // Formatear los datos para la respuesta JSON
        $formattedData = [];
        foreach ($data as $item) {
            $row = ['id_posgrado_contrato' => $item->id_posgrado_contrato, 'id_cuenta_cargo_posgrado' => $item->id_cuenta_cargo_posgrado, 'id_persona_alumno_posgrado' => $item->id_persona_alumno_posgrado, 'numero_cuotas' => $item->numero_cuotas, 'id_persona_director_posgrado' => $item->id_persona_director_posgrado, 'id_persona_facultad_administrador' => $item->id_persona_facultad_administrador, 'id_persona_decano' => $item->id_persona_decano, 'estado' => $item->estado, 'nombre_cuenta_cargo_posgrado' => $item->nombre_cuenta_cargo_posgrado, 'fecha_persona_alumno_posgrado' => $item->fecha_persona_alumno_posgrado, 'fecha_fin_persona_director_posgrado' => $item->fecha_fin_persona_director_posgrado, 'firma_digital_persona_facultad_administrador' => $item->firma_digital_persona_facultad_administrador, 'resolucion_persona_decano' => $item->resolucion_persona_decano, ];
            $row['action'] = '
                <button class="btn btn-sm btn-primary editRecord" data-id="' . $item->id_posgrado_contrato . '">Editar</button>
                <button class="btn btn-sm btn-danger deleteRecord" data-id="' . $item->id_posgrado_contrato . '">Eliminar</button>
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
            $request->validate(['id_cuenta_cargo_posgrado' => 'required|string|max:255', 'id_persona_alumno_posgrado' => 'required|string|max:255', 'numero_cuotas' => 'required|string|max:255', 'id_persona_director_posgrado' => 'required|string|max:255', 'id_persona_facultad_administrador' => 'required|string|max:255', 'id_persona_decano' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

            Posgrados_contratos::create($request->all());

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
        $request->validate(['id_cuenta_cargo_posgrado' => 'required|string|max:255', 'id_persona_alumno_posgrado' => 'required|string|max:255', 'numero_cuotas' => 'required|string|max:255', 'id_persona_director_posgrado' => 'required|string|max:255', 'id_persona_facultad_administrador' => 'required|string|max:255', 'id_persona_decano' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

        $posgrados_contratos = Posgrados_contratos::findOrFail($id);
        $posgrados_contratos->update($request->all());

        return response()->json(['success' => 'Registro actualizado correctamente.']);
    }

    /**
     * Obtener un registro para editar.
     */
    public function edit($id)
    {
        $posgrados_contratos = Posgrados_contratos::findOrFail($id);
        return response()->json($posgrados_contratos);
    }

    /**
     * Eliminar un registro.
     */
    public function destroy($id)
    {
        $posgrados_contratos = Posgrados_contratos::findOrFail($id);
        $posgrados_contratos->delete();
        return response()->json(['success' => 'Registro eliminado correctamente.']);
    }
}
