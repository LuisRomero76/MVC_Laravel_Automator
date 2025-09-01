<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuarios;
use App\Models\Personas;

class UsuariosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $personas = Personas::all();
        return view('usuarios.index', compact('personas'));       
    }

    /**
     * Obtener los datos para DataTables.
     */
    public function getUsuarios(Request $request)
    {
        $draw = $request->input('draw');
        $start = $request->input('start');
        $length = $request->input('length');
        $search = $request->input('search.value');
        $orderColumn = $request->input('order.0.column');
        $orderDir = $request->input('order.0.dir');

        // Columnas de la tabla
        $columns = ['usuarios.id_usuario', 'usuarios.id_persona', 'usuarios.nombreemail', 'usuarios.password', 'usuarios.tipo', 'usuarios.fecha', 'usuarios.fecha_finalizacion', 'usuarios.observacion', 'usuarios.estado', 'personas.nombres', ];

        // Iniciar la consulta
        $query = Usuarios::query()
            ->join('personas', 'usuarios.id_persona', '=', 'personas.id_persona')->select('usuarios.*', 'personas.nombres as nombres_persona');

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
        $recordsTotal = Usuarios::count();
        $recordsFiltered = $query->count();

        // Paginación
        $data = $query->offset($start)->limit($length)->get();

        // Formatear los datos para la respuesta JSON
        $formattedData = [];
        foreach ($data as $item) {
            $row = ['id_usuario' => $item->id_usuario, 'id_persona' => $item->id_persona, 'nombreemail' => $item->nombreemail, 'password' => $item->password, 'tipo' => $item->tipo, 'fecha' => $item->fecha, 'fecha_finalizacion' => $item->fecha_finalizacion, 'observacion' => $item->observacion, 'estado' => $item->estado, 'nombres_persona' => $item->nombres_persona, ];
            $row['action'] = '
                <button class="btn btn-sm btn-primary editRecord" data-id="' . $item->id_usuario . '">Editar</button>
                <button class="btn btn-sm btn-danger deleteRecord" data-id="' . $item->id_usuario . '">Eliminar</button>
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
            $request->validate(['id_persona' => 'required|string|max:255', 'nombreemail' => 'required|string|max:255', 'password' => 'required|string|max:255', 'tipo' => 'required|string|max:255', 'fecha' => 'required|string|max:255', 'fecha_finalizacion' => 'required|string|max:255', 'observacion' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

            Usuarios::create($request->all());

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
        $request->validate(['id_persona' => 'required|string|max:255', 'nombreemail' => 'required|string|max:255', 'password' => 'required|string|max:255', 'tipo' => 'required|string|max:255', 'fecha' => 'required|string|max:255', 'fecha_finalizacion' => 'required|string|max:255', 'observacion' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

        $usuarios = Usuarios::findOrFail($id);
        $usuarios->update($request->all());

        return response()->json(['success' => 'Registro actualizado correctamente.']);
    }

    /**
     * Obtener un registro para editar.
     */
    public function edit($id)
    {
        $usuarios = Usuarios::findOrFail($id);
        return response()->json($usuarios);
    }

    /**
     * Eliminar un registro.
     */
    public function destroy($id)
    {
        $usuarios = Usuarios::findOrFail($id);
        $usuarios->delete();
        return response()->json(['success' => 'Registro eliminado correctamente.']);
    }
}
