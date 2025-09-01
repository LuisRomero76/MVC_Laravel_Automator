<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menus;
use App\Models\Menus_principales;

class MenusController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $menu_principals = Menus_principales::all();
        return view('menus.index', compact('menu_principals'));       
    }

    /**
     * Obtener los datos para DataTables.
     */
    public function getMenus(Request $request)
    {
        $draw = $request->input('draw');
        $start = $request->input('start');
        $length = $request->input('length');
        $search = $request->input('search.value');
        $orderColumn = $request->input('order.0.column');
        $orderDir = $request->input('order.0.dir');

        // Columnas de la tabla
        $columns = ['menus.id_menu', 'menus.id_menu_principal', 'menus.nombre', 'menus.directorio', 'menus.icono', 'menus.imagen', 'menus.color', 'menus.orden', 'menus.estado', 'menus_principales.nombre', ];

        // Iniciar la consulta
        $query = Menus::query()
            ->join('menus_principales', 'menus.id_menu_principal', '=', 'menus_principales.id_menu_principal')->select('menus.*', 'menus_principales.nombre as nombre_menu_principal');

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
        $recordsTotal = Menus::count();
        $recordsFiltered = $query->count();

        // Paginación
        $data = $query->offset($start)->limit($length)->get();

        // Formatear los datos para la respuesta JSON
        $formattedData = [];
        foreach ($data as $item) {
            $row = ['id_menu' => $item->id_menu, 'id_menu_principal' => $item->id_menu_principal, 'nombre' => $item->nombre, 'directorio' => $item->directorio, 'icono' => $item->icono, 'imagen' => $item->imagen, 'color' => $item->color, 'orden' => $item->orden, 'estado' => $item->estado, 'nombre_menu_principal' => $item->nombre_menu_principal, ];
            $row['action'] = '
                <button class="btn btn-sm btn-primary editRecord" data-id="' . $item->id_menu . '">Editar</button>
                <button class="btn btn-sm btn-danger deleteRecord" data-id="' . $item->id_menu . '">Eliminar</button>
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
            $request->validate(['id_menu_principal' => 'required|string|max:255', 'nombre' => 'required|string|max:255', 'directorio' => 'required|string|max:255', 'icono' => 'required|string|max:255', 'imagen' => 'required|string|max:255', 'color' => 'required|string|max:255', 'orden' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

            Menus::create($request->all());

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
        $request->validate(['id_menu_principal' => 'required|string|max:255', 'nombre' => 'required|string|max:255', 'directorio' => 'required|string|max:255', 'icono' => 'required|string|max:255', 'imagen' => 'required|string|max:255', 'color' => 'required|string|max:255', 'orden' => 'required|string|max:255', 'estado' => 'required|string|max:255', ]);

        $menus = Menus::findOrFail($id);
        $menus->update($request->all());

        return response()->json(['success' => 'Registro actualizado correctamente.']);
    }

    /**
     * Obtener un registro para editar.
     */
    public function edit($id)
    {
        $menus = Menus::findOrFail($id);
        return response()->json($menus);
    }

    /**
     * Eliminar un registro.
     */
    public function destroy($id)
    {
        $menus = Menus::findOrFail($id);
        $menus->delete();
        return response()->json(['success' => 'Registro eliminado correctamente.']);
    }
}
