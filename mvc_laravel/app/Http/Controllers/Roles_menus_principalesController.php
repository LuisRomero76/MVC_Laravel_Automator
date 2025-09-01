<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Roles_menus_principales;
use App\Models\Menus_principales;
use App\Models\Roles;

class Roles_menus_principalesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $rols = Roles::all();
        $menu_principals = Menus_principales::all();
        return view('roles_menus_principales.index', compact('rols', 'menu_principals'));       
    }

    /**
     * Obtener los datos para DataTables.
     */
    public function getRoles_menus_principales(Request $request)
    {
        $draw = $request->input('draw');
        $start = $request->input('start');
        $length = $request->input('length');
        $search = $request->input('search.value');
        $orderColumn = $request->input('order.0.column');
        $orderDir = $request->input('order.0.dir');

        // Columnas de la tabla
        $columns = ['roles_menus_principales.id_rol_menu_principal', 'roles_menus_principales.id_rol', 'roles_menus_principales.id_menu_principal', 'roles_menus_principales.estado', 'roles.nombre', 'menus_principales.nombre', ];

        // Iniciar la consulta
        $query = Roles_menus_principales::query()
            ->join('roles', 'roles_menus_principales.id_rol', '=', 'roles.id_rol')
            ->join('menus_principales', 'roles_menus_principales.id_menu_principal', '=', 'menus_principales.id_menu_principal')->select('roles_menus_principales.*', 'roles.nombre as nombre_rol', 'menus_principales.nombre as nombre_menu_principal');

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
        $recordsTotal = Roles_menus_principales::count();
        $recordsFiltered = $query->count();

        // Paginación
        $data = $query->offset($start)->limit($length)->get();

        // Formatear los datos para la respuesta JSON
        $formattedData = [];
        foreach ($data as $item) {
            $row = ['id_rol_menu_principal' => $item->id_rol_menu_principal, 'id_rol' => $item->id_rol, 'id_menu_principal' => $item->id_menu_principal, 'estado' => $item->estado, 'nombre_rol' => $item->nombre_rol, 'nombre_menu_principal' => $item->nombre_menu_principal, ];
            $row['action'] = '
                <button class="btn btn-sm btn-primary editRecord" data-id="' . $item->id_rol_menu_principal . '">Editar</button>
                <button class="btn btn-sm btn-danger deleteRecord" data-id="' . $item->id_rol_menu_principal . '">Eliminar</button>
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
            $request->validate(['id_rol' => 'required|string|max:255', 'id_menu_principal' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

            Roles_menus_principales::create($request->all());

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
        $request->validate(['id_rol' => 'required|string|max:255', 'id_menu_principal' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

        $roles_menus_principales = Roles_menus_principales::findOrFail($id);
        $roles_menus_principales->update($request->all());

        return response()->json(['success' => 'Registro actualizado correctamente.']);
    }

    /**
     * Obtener un registro para editar.
     */
    public function edit($id)
    {
        $roles_menus_principales = Roles_menus_principales::findOrFail($id);
        return response()->json($roles_menus_principales);
    }

    /**
     * Eliminar un registro.
     */
    public function destroy($id)
    {
        $roles_menus_principales = Roles_menus_principales::findOrFail($id);
        $roles_menus_principales->delete();
        return response()->json(['success' => 'Registro eliminado correctamente.']);
    }
}
