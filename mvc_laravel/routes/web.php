<?php
use App\Http\Controllers\Posgrado_clases_videosController;
use App\Http\Controllers\Horas_clasesController;
use App\Http\Controllers\DiasController;
use App\Http\Controllers\Posgrado_asignaciones_horariosController;
use App\Http\Controllers\Posgrado_calificacionesController;
use App\Http\Controllers\Gestiones_periodosController;
use App\Http\Controllers\Posgrado_tipos_evaluaciones_notasController;
use App\Http\Controllers\Posgrado_asignaciones_docentesController;
use App\Http\Controllers\Posgrado_nivelesController;
use App\Http\Controllers\Posgrado_materiasController;
use App\Http\Controllers\Extractos_bancariosController;
use App\Http\Controllers\Posgrado_alumnos_documentosController;
use App\Http\Controllers\Tramites_documentosController;
use App\Http\Controllers\Niveles_academicos_tramites_documentosController;
use App\Http\Controllers\Montos_excedentesController;
use App\Http\Controllers\Posgrados_transacciones_detalles_desgloseController;
use App\Http\Controllers\Posgrados_transacciones_detallesController;
use App\Http\Controllers\Posgrados_transaccionesController;
use App\Http\Controllers\Posgrados_contratos_detalles_desgloseController;
use App\Http\Controllers\Posgrados_contratos_detallesController;
use App\Http\Controllers\Posgrados_contratosController;
use App\Http\Controllers\Cuentas_cargos_conceptos_posgradosController;
use App\Http\Controllers\Cuentas_conceptosController;
use App\Http\Controllers\Cuentas_cargos_posgrados_conceptosController;
use App\Http\Controllers\Cuentas_cargos_posgradosController;
use App\Http\Controllers\Personas_alumnos_posgradosController;
use App\Http\Controllers\Posgrados_programasController;
use App\Http\Controllers\Niveles_academicosController;
use App\Http\Controllers\Personas_rolesController;
use App\Http\Controllers\Personas_facultades_administradoresController;
use App\Http\Controllers\Personas_directores_posgradosController;
use App\Http\Controllers\Tipos_evaluaciones_notasController;
use App\Http\Controllers\Personas_decanosController;
use App\Http\Controllers\Personas_directores_carrerasController;
use App\Http\Controllers\Personas_administrativosController;
use App\Http\Controllers\Personas_docentesController;
use App\Http\Controllers\Personas_alumnosController;
use App\Http\Controllers\Tipos_personasController;
use App\Http\Controllers\ModalidadesController;
use App\Http\Controllers\SedesController;
use App\Http\Controllers\Carreras_niveles_academicosController;
use App\Http\Controllers\CarrerasController;
use App\Http\Controllers\UsuariosController;
use App\Http\Controllers\Emision_cedulasController;
use App\Http\Controllers\Estados_civilesController;
use App\Http\Controllers\Grupos_sanguineosController;
use App\Http\Controllers\SexosController;
use App\Http\Controllers\PersonasController;
use App\Http\Controllers\LocalidadesController;
use App\Http\Controllers\ProvinciasController;
use App\Http\Controllers\DepartamentosController;
use App\Http\Controllers\PaisesController;
use App\Http\Controllers\Tipos_ambientesController;
use App\Http\Controllers\AmbientesController;
use App\Http\Controllers\PisosController;
use App\Http\Controllers\Pisos_bloquesController;
use App\Http\Controllers\BloquesController;
use App\Http\Controllers\Facultades_edificiosController;
use App\Http\Controllers\EdificiosController;
use App\Http\Controllers\CampusController;
use App\Http\Controllers\Roles_menus_principalesController;
use App\Http\Controllers\RolesController;
use App\Http\Controllers\MenusController;
use App\Http\Controllers\Menus_principalesController;
use App\Http\Controllers\ModulosController;
use App\Http\Controllers\FacultadesController;
use App\Http\Controllers\AreasController;
use App\Http\Controllers\ConfiguracionesController;
use App\Http\Controllers\UniversidadesController;

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/universidades', [UniversidadesController::class, 'index'])->name('universidades.index');
Route::get('/universidades/get', [UniversidadesController::class, 'getUniversidades'])->name('universidades.get');
Route::post('/universidades/store', [UniversidadesController::class, 'store'])->name('universidades.store');
Route::get('/universidades/edit/{id}', [UniversidadesController::class, 'edit'])->name('universidades.edit');
Route::put('/universidades/update/{id}', [UniversidadesController::class, 'update'])->name('universidades.update');
Route::delete('/universidades/delete/{id}', [UniversidadesController::class, 'destroy'])->name('universidades.delete');


Route::get('/configuraciones', [ConfiguracionesController::class, 'index'])->name('configuraciones.index');
Route::get('/configuraciones/get', [ConfiguracionesController::class, 'getConfiguraciones'])->name('configuraciones.get');
Route::post('/configuraciones/store', [ConfiguracionesController::class, 'store'])->name('configuraciones.store');
Route::get('/configuraciones/edit/{id}', [ConfiguracionesController::class, 'edit'])->name('configuraciones.edit');
Route::put('/configuraciones/update/{id}', [ConfiguracionesController::class, 'update'])->name('configuraciones.update');
Route::delete('/configuraciones/delete/{id}', [ConfiguracionesController::class, 'destroy'])->name('configuraciones.delete');


Route::get('/areas', [AreasController::class, 'index'])->name('areas.index');
Route::get('/areas/get', [AreasController::class, 'getAreas'])->name('areas.get');
Route::post('/areas/store', [AreasController::class, 'store'])->name('areas.store');
Route::get('/areas/edit/{id}', [AreasController::class, 'edit'])->name('areas.edit');
Route::put('/areas/update/{id}', [AreasController::class, 'update'])->name('areas.update');
Route::delete('/areas/delete/{id}', [AreasController::class, 'destroy'])->name('areas.delete');


Route::get('/facultades', [FacultadesController::class, 'index'])->name('facultades.index');
Route::get('/facultades/get', [FacultadesController::class, 'getFacultades'])->name('facultades.get');
Route::post('/facultades/store', [FacultadesController::class, 'store'])->name('facultades.store');
Route::get('/facultades/edit/{id}', [FacultadesController::class, 'edit'])->name('facultades.edit');
Route::put('/facultades/update/{id}', [FacultadesController::class, 'update'])->name('facultades.update');
Route::delete('/facultades/delete/{id}', [FacultadesController::class, 'destroy'])->name('facultades.delete');


Route::get('/modulos', [ModulosController::class, 'index'])->name('modulos.index');
Route::get('/modulos/get', [ModulosController::class, 'getModulos'])->name('modulos.get');
Route::post('/modulos/store', [ModulosController::class, 'store'])->name('modulos.store');
Route::get('/modulos/edit/{id}', [ModulosController::class, 'edit'])->name('modulos.edit');
Route::put('/modulos/update/{id}', [ModulosController::class, 'update'])->name('modulos.update');
Route::delete('/modulos/delete/{id}', [ModulosController::class, 'destroy'])->name('modulos.delete');


Route::get('/menus_principales', [Menus_principalesController::class, 'index'])->name('menus_principales.index');
Route::get('/menus_principales/get', [Menus_principalesController::class, 'getMenus_principales'])->name('menus_principales.get');
Route::post('/menus_principales/store', [Menus_principalesController::class, 'store'])->name('menus_principales.store');
Route::get('/menus_principales/edit/{id}', [Menus_principalesController::class, 'edit'])->name('menus_principales.edit');
Route::put('/menus_principales/update/{id}', [Menus_principalesController::class, 'update'])->name('menus_principales.update');
Route::delete('/menus_principales/delete/{id}', [Menus_principalesController::class, 'destroy'])->name('menus_principales.delete');


Route::get('/menus', [MenusController::class, 'index'])->name('menus.index');
Route::get('/menus/get', [MenusController::class, 'getMenus'])->name('menus.get');
Route::post('/menus/store', [MenusController::class, 'store'])->name('menus.store');
Route::get('/menus/edit/{id}', [MenusController::class, 'edit'])->name('menus.edit');
Route::put('/menus/update/{id}', [MenusController::class, 'update'])->name('menus.update');
Route::delete('/menus/delete/{id}', [MenusController::class, 'destroy'])->name('menus.delete');


Route::get('/roles', [RolesController::class, 'index'])->name('roles.index');
Route::get('/roles/get', [RolesController::class, 'getRoles'])->name('roles.get');
Route::post('/roles/store', [RolesController::class, 'store'])->name('roles.store');
Route::get('/roles/edit/{id}', [RolesController::class, 'edit'])->name('roles.edit');
Route::put('/roles/update/{id}', [RolesController::class, 'update'])->name('roles.update');
Route::delete('/roles/delete/{id}', [RolesController::class, 'destroy'])->name('roles.delete');


Route::get('/roles_menus_principales', [Roles_menus_principalesController::class, 'index'])->name('roles_menus_principales.index');
Route::get('/roles_menus_principales/get', [Roles_menus_principalesController::class, 'getRoles_menus_principales'])->name('roles_menus_principales.get');
Route::post('/roles_menus_principales/store', [Roles_menus_principalesController::class, 'store'])->name('roles_menus_principales.store');
Route::get('/roles_menus_principales/edit/{id}', [Roles_menus_principalesController::class, 'edit'])->name('roles_menus_principales.edit');
Route::put('/roles_menus_principales/update/{id}', [Roles_menus_principalesController::class, 'update'])->name('roles_menus_principales.update');
Route::delete('/roles_menus_principales/delete/{id}', [Roles_menus_principalesController::class, 'destroy'])->name('roles_menus_principales.delete');


Route::get('/campus', [CampusController::class, 'index'])->name('campus.index');
Route::get('/campus/get', [CampusController::class, 'getCampus'])->name('campus.get');
Route::post('/campus/store', [CampusController::class, 'store'])->name('campus.store');
Route::get('/campus/edit/{id}', [CampusController::class, 'edit'])->name('campus.edit');
Route::put('/campus/update/{id}', [CampusController::class, 'update'])->name('campus.update');
Route::delete('/campus/delete/{id}', [CampusController::class, 'destroy'])->name('campus.delete');


Route::get('/edificios', [EdificiosController::class, 'index'])->name('edificios.index');
Route::get('/edificios/get', [EdificiosController::class, 'getEdificios'])->name('edificios.get');
Route::post('/edificios/store', [EdificiosController::class, 'store'])->name('edificios.store');
Route::get('/edificios/edit/{id}', [EdificiosController::class, 'edit'])->name('edificios.edit');
Route::put('/edificios/update/{id}', [EdificiosController::class, 'update'])->name('edificios.update');
Route::delete('/edificios/delete/{id}', [EdificiosController::class, 'destroy'])->name('edificios.delete');


Route::get('/facultades_edificios', [Facultades_edificiosController::class, 'index'])->name('facultades_edificios.index');
Route::get('/facultades_edificios/get', [Facultades_edificiosController::class, 'getFacultades_edificios'])->name('facultades_edificios.get');
Route::post('/facultades_edificios/store', [Facultades_edificiosController::class, 'store'])->name('facultades_edificios.store');
Route::get('/facultades_edificios/edit/{id}', [Facultades_edificiosController::class, 'edit'])->name('facultades_edificios.edit');
Route::put('/facultades_edificios/update/{id}', [Facultades_edificiosController::class, 'update'])->name('facultades_edificios.update');
Route::delete('/facultades_edificios/delete/{id}', [Facultades_edificiosController::class, 'destroy'])->name('facultades_edificios.delete');


Route::get('/bloques', [BloquesController::class, 'index'])->name('bloques.index');
Route::get('/bloques/get', [BloquesController::class, 'getBloques'])->name('bloques.get');
Route::post('/bloques/store', [BloquesController::class, 'store'])->name('bloques.store');
Route::get('/bloques/edit/{id}', [BloquesController::class, 'edit'])->name('bloques.edit');
Route::put('/bloques/update/{id}', [BloquesController::class, 'update'])->name('bloques.update');
Route::delete('/bloques/delete/{id}', [BloquesController::class, 'destroy'])->name('bloques.delete');


Route::get('/pisos_bloques', [Pisos_bloquesController::class, 'index'])->name('pisos_bloques.index');
Route::get('/pisos_bloques/get', [Pisos_bloquesController::class, 'getPisos_bloques'])->name('pisos_bloques.get');
Route::post('/pisos_bloques/store', [Pisos_bloquesController::class, 'store'])->name('pisos_bloques.store');
Route::get('/pisos_bloques/edit/{id}', [Pisos_bloquesController::class, 'edit'])->name('pisos_bloques.edit');
Route::put('/pisos_bloques/update/{id}', [Pisos_bloquesController::class, 'update'])->name('pisos_bloques.update');
Route::delete('/pisos_bloques/delete/{id}', [Pisos_bloquesController::class, 'destroy'])->name('pisos_bloques.delete');


Route::get('/pisos', [PisosController::class, 'index'])->name('pisos.index');
Route::get('/pisos/get', [PisosController::class, 'getPisos'])->name('pisos.get');
Route::post('/pisos/store', [PisosController::class, 'store'])->name('pisos.store');
Route::get('/pisos/edit/{id}', [PisosController::class, 'edit'])->name('pisos.edit');
Route::put('/pisos/update/{id}', [PisosController::class, 'update'])->name('pisos.update');
Route::delete('/pisos/delete/{id}', [PisosController::class, 'destroy'])->name('pisos.delete');


Route::get('/ambientes', [AmbientesController::class, 'index'])->name('ambientes.index');
Route::get('/ambientes/get', [AmbientesController::class, 'getAmbientes'])->name('ambientes.get');
Route::post('/ambientes/store', [AmbientesController::class, 'store'])->name('ambientes.store');
Route::get('/ambientes/edit/{id}', [AmbientesController::class, 'edit'])->name('ambientes.edit');
Route::put('/ambientes/update/{id}', [AmbientesController::class, 'update'])->name('ambientes.update');
Route::delete('/ambientes/delete/{id}', [AmbientesController::class, 'destroy'])->name('ambientes.delete');


Route::get('/tipos_ambientes', [Tipos_ambientesController::class, 'index'])->name('tipos_ambientes.index');
Route::get('/tipos_ambientes/get', [Tipos_ambientesController::class, 'getTipos_ambientes'])->name('tipos_ambientes.get');
Route::post('/tipos_ambientes/store', [Tipos_ambientesController::class, 'store'])->name('tipos_ambientes.store');
Route::get('/tipos_ambientes/edit/{id}', [Tipos_ambientesController::class, 'edit'])->name('tipos_ambientes.edit');
Route::put('/tipos_ambientes/update/{id}', [Tipos_ambientesController::class, 'update'])->name('tipos_ambientes.update');
Route::delete('/tipos_ambientes/delete/{id}', [Tipos_ambientesController::class, 'destroy'])->name('tipos_ambientes.delete');


Route::get('/paises', [PaisesController::class, 'index'])->name('paises.index');
Route::get('/paises/get', [PaisesController::class, 'getPaises'])->name('paises.get');
Route::post('/paises/store', [PaisesController::class, 'store'])->name('paises.store');
Route::get('/paises/edit/{id}', [PaisesController::class, 'edit'])->name('paises.edit');
Route::put('/paises/update/{id}', [PaisesController::class, 'update'])->name('paises.update');
Route::delete('/paises/delete/{id}', [PaisesController::class, 'destroy'])->name('paises.delete');


Route::get('/departamentos', [DepartamentosController::class, 'index'])->name('departamentos.index');
Route::get('/departamentos/get', [DepartamentosController::class, 'getDepartamentos'])->name('departamentos.get');
Route::post('/departamentos/store', [DepartamentosController::class, 'store'])->name('departamentos.store');
Route::get('/departamentos/edit/{id}', [DepartamentosController::class, 'edit'])->name('departamentos.edit');
Route::put('/departamentos/update/{id}', [DepartamentosController::class, 'update'])->name('departamentos.update');
Route::delete('/departamentos/delete/{id}', [DepartamentosController::class, 'destroy'])->name('departamentos.delete');


Route::get('/provincias', [ProvinciasController::class, 'index'])->name('provincias.index');
Route::get('/provincias/get', [ProvinciasController::class, 'getProvincias'])->name('provincias.get');
Route::post('/provincias/store', [ProvinciasController::class, 'store'])->name('provincias.store');
Route::get('/provincias/edit/{id}', [ProvinciasController::class, 'edit'])->name('provincias.edit');
Route::put('/provincias/update/{id}', [ProvinciasController::class, 'update'])->name('provincias.update');
Route::delete('/provincias/delete/{id}', [ProvinciasController::class, 'destroy'])->name('provincias.delete');


Route::get('/localidades', [LocalidadesController::class, 'index'])->name('localidades.index');
Route::get('/localidades/get', [LocalidadesController::class, 'getLocalidades'])->name('localidades.get');
Route::post('/localidades/store', [LocalidadesController::class, 'store'])->name('localidades.store');
Route::get('/localidades/edit/{id}', [LocalidadesController::class, 'edit'])->name('localidades.edit');
Route::put('/localidades/update/{id}', [LocalidadesController::class, 'update'])->name('localidades.update');
Route::delete('/localidades/delete/{id}', [LocalidadesController::class, 'destroy'])->name('localidades.delete');


Route::get('/personas', [PersonasController::class, 'index'])->name('personas.index');
Route::get('/personas/get', [PersonasController::class, 'getPersonas'])->name('personas.get');
Route::post('/personas/store', [PersonasController::class, 'store'])->name('personas.store');
Route::get('/personas/edit/{id}', [PersonasController::class, 'edit'])->name('personas.edit');
Route::put('/personas/update/{id}', [PersonasController::class, 'update'])->name('personas.update');
Route::delete('/personas/delete/{id}', [PersonasController::class, 'destroy'])->name('personas.delete');


Route::get('/sexos', [SexosController::class, 'index'])->name('sexos.index');
Route::get('/sexos/get', [SexosController::class, 'getSexos'])->name('sexos.get');
Route::post('/sexos/store', [SexosController::class, 'store'])->name('sexos.store');
Route::get('/sexos/edit/{id}', [SexosController::class, 'edit'])->name('sexos.edit');
Route::put('/sexos/update/{id}', [SexosController::class, 'update'])->name('sexos.update');
Route::delete('/sexos/delete/{id}', [SexosController::class, 'destroy'])->name('sexos.delete');


Route::get('/grupos_sanguineos', [Grupos_sanguineosController::class, 'index'])->name('grupos_sanguineos.index');
Route::get('/grupos_sanguineos/get', [Grupos_sanguineosController::class, 'getGrupos_sanguineos'])->name('grupos_sanguineos.get');
Route::post('/grupos_sanguineos/store', [Grupos_sanguineosController::class, 'store'])->name('grupos_sanguineos.store');
Route::get('/grupos_sanguineos/edit/{id}', [Grupos_sanguineosController::class, 'edit'])->name('grupos_sanguineos.edit');
Route::put('/grupos_sanguineos/update/{id}', [Grupos_sanguineosController::class, 'update'])->name('grupos_sanguineos.update');
Route::delete('/grupos_sanguineos/delete/{id}', [Grupos_sanguineosController::class, 'destroy'])->name('grupos_sanguineos.delete');


Route::get('/estados_civiles', [Estados_civilesController::class, 'index'])->name('estados_civiles.index');
Route::get('/estados_civiles/get', [Estados_civilesController::class, 'getEstados_civiles'])->name('estados_civiles.get');
Route::post('/estados_civiles/store', [Estados_civilesController::class, 'store'])->name('estados_civiles.store');
Route::get('/estados_civiles/edit/{id}', [Estados_civilesController::class, 'edit'])->name('estados_civiles.edit');
Route::put('/estados_civiles/update/{id}', [Estados_civilesController::class, 'update'])->name('estados_civiles.update');
Route::delete('/estados_civiles/delete/{id}', [Estados_civilesController::class, 'destroy'])->name('estados_civiles.delete');


Route::get('/emision_cedulas', [Emision_cedulasController::class, 'index'])->name('emision_cedulas.index');
Route::get('/emision_cedulas/get', [Emision_cedulasController::class, 'getEmision_cedulas'])->name('emision_cedulas.get');
Route::post('/emision_cedulas/store', [Emision_cedulasController::class, 'store'])->name('emision_cedulas.store');
Route::get('/emision_cedulas/edit/{id}', [Emision_cedulasController::class, 'edit'])->name('emision_cedulas.edit');
Route::put('/emision_cedulas/update/{id}', [Emision_cedulasController::class, 'update'])->name('emision_cedulas.update');
Route::delete('/emision_cedulas/delete/{id}', [Emision_cedulasController::class, 'destroy'])->name('emision_cedulas.delete');


Route::get('/usuarios', [UsuariosController::class, 'index'])->name('usuarios.index');
Route::get('/usuarios/get', [UsuariosController::class, 'getUsuarios'])->name('usuarios.get');
Route::post('/usuarios/store', [UsuariosController::class, 'store'])->name('usuarios.store');
Route::get('/usuarios/edit/{id}', [UsuariosController::class, 'edit'])->name('usuarios.edit');
Route::put('/usuarios/update/{id}', [UsuariosController::class, 'update'])->name('usuarios.update');
Route::delete('/usuarios/delete/{id}', [UsuariosController::class, 'destroy'])->name('usuarios.delete');


Route::get('/carreras', [CarrerasController::class, 'index'])->name('carreras.index');
Route::get('/carreras/get', [CarrerasController::class, 'getCarreras'])->name('carreras.get');
Route::post('/carreras/store', [CarrerasController::class, 'store'])->name('carreras.store');
Route::get('/carreras/edit/{id}', [CarrerasController::class, 'edit'])->name('carreras.edit');
Route::put('/carreras/update/{id}', [CarrerasController::class, 'update'])->name('carreras.update');
Route::delete('/carreras/delete/{id}', [CarrerasController::class, 'destroy'])->name('carreras.delete');


Route::get('/carreras_niveles_academicos', [Carreras_niveles_academicosController::class, 'index'])->name('carreras_niveles_academicos.index');
Route::get('/carreras_niveles_academicos/get', [Carreras_niveles_academicosController::class, 'getCarreras_niveles_academicos'])->name('carreras_niveles_academicos.get');
Route::post('/carreras_niveles_academicos/store', [Carreras_niveles_academicosController::class, 'store'])->name('carreras_niveles_academicos.store');
Route::get('/carreras_niveles_academicos/edit/{id}', [Carreras_niveles_academicosController::class, 'edit'])->name('carreras_niveles_academicos.edit');
Route::put('/carreras_niveles_academicos/update/{id}', [Carreras_niveles_academicosController::class, 'update'])->name('carreras_niveles_academicos.update');
Route::delete('/carreras_niveles_academicos/delete/{id}', [Carreras_niveles_academicosController::class, 'destroy'])->name('carreras_niveles_academicos.delete');


Route::get('/sedes', [SedesController::class, 'index'])->name('sedes.index');
Route::get('/sedes/get', [SedesController::class, 'getSedes'])->name('sedes.get');
Route::post('/sedes/store', [SedesController::class, 'store'])->name('sedes.store');
Route::get('/sedes/edit/{id}', [SedesController::class, 'edit'])->name('sedes.edit');
Route::put('/sedes/update/{id}', [SedesController::class, 'update'])->name('sedes.update');
Route::delete('/sedes/delete/{id}', [SedesController::class, 'destroy'])->name('sedes.delete');


Route::get('/modalidades', [ModalidadesController::class, 'index'])->name('modalidades.index');
Route::get('/modalidades/get', [ModalidadesController::class, 'getModalidades'])->name('modalidades.get');
Route::post('/modalidades/store', [ModalidadesController::class, 'store'])->name('modalidades.store');
Route::get('/modalidades/edit/{id}', [ModalidadesController::class, 'edit'])->name('modalidades.edit');
Route::put('/modalidades/update/{id}', [ModalidadesController::class, 'update'])->name('modalidades.update');
Route::delete('/modalidades/delete/{id}', [ModalidadesController::class, 'destroy'])->name('modalidades.delete');


Route::get('/tipos_personas', [Tipos_personasController::class, 'index'])->name('tipos_personas.index');
Route::get('/tipos_personas/get', [Tipos_personasController::class, 'getTipos_personas'])->name('tipos_personas.get');
Route::post('/tipos_personas/store', [Tipos_personasController::class, 'store'])->name('tipos_personas.store');
Route::get('/tipos_personas/edit/{id}', [Tipos_personasController::class, 'edit'])->name('tipos_personas.edit');
Route::put('/tipos_personas/update/{id}', [Tipos_personasController::class, 'update'])->name('tipos_personas.update');
Route::delete('/tipos_personas/delete/{id}', [Tipos_personasController::class, 'destroy'])->name('tipos_personas.delete');


Route::get('/personas_alumnos', [Personas_alumnosController::class, 'index'])->name('personas_alumnos.index');
Route::get('/personas_alumnos/get', [Personas_alumnosController::class, 'getPersonas_alumnos'])->name('personas_alumnos.get');
Route::post('/personas_alumnos/store', [Personas_alumnosController::class, 'store'])->name('personas_alumnos.store');
Route::get('/personas_alumnos/edit/{id}', [Personas_alumnosController::class, 'edit'])->name('personas_alumnos.edit');
Route::put('/personas_alumnos/update/{id}', [Personas_alumnosController::class, 'update'])->name('personas_alumnos.update');
Route::delete('/personas_alumnos/delete/{id}', [Personas_alumnosController::class, 'destroy'])->name('personas_alumnos.delete');


Route::get('/personas_docentes', [Personas_docentesController::class, 'index'])->name('personas_docentes.index');
Route::get('/personas_docentes/get', [Personas_docentesController::class, 'getPersonas_docentes'])->name('personas_docentes.get');
Route::post('/personas_docentes/store', [Personas_docentesController::class, 'store'])->name('personas_docentes.store');
Route::get('/personas_docentes/edit/{id}', [Personas_docentesController::class, 'edit'])->name('personas_docentes.edit');
Route::put('/personas_docentes/update/{id}', [Personas_docentesController::class, 'update'])->name('personas_docentes.update');
Route::delete('/personas_docentes/delete/{id}', [Personas_docentesController::class, 'destroy'])->name('personas_docentes.delete');


Route::get('/personas_administrativos', [Personas_administrativosController::class, 'index'])->name('personas_administrativos.index');
Route::get('/personas_administrativos/get', [Personas_administrativosController::class, 'getPersonas_administrativos'])->name('personas_administrativos.get');
Route::post('/personas_administrativos/store', [Personas_administrativosController::class, 'store'])->name('personas_administrativos.store');
Route::get('/personas_administrativos/edit/{id}', [Personas_administrativosController::class, 'edit'])->name('personas_administrativos.edit');
Route::put('/personas_administrativos/update/{id}', [Personas_administrativosController::class, 'update'])->name('personas_administrativos.update');
Route::delete('/personas_administrativos/delete/{id}', [Personas_administrativosController::class, 'destroy'])->name('personas_administrativos.delete');


Route::get('/personas_directores_carreras', [Personas_directores_carrerasController::class, 'index'])->name('personas_directores_carreras.index');
Route::get('/personas_directores_carreras/get', [Personas_directores_carrerasController::class, 'getPersonas_directores_carreras'])->name('personas_directores_carreras.get');
Route::post('/personas_directores_carreras/store', [Personas_directores_carrerasController::class, 'store'])->name('personas_directores_carreras.store');
Route::get('/personas_directores_carreras/edit/{id}', [Personas_directores_carrerasController::class, 'edit'])->name('personas_directores_carreras.edit');
Route::put('/personas_directores_carreras/update/{id}', [Personas_directores_carrerasController::class, 'update'])->name('personas_directores_carreras.update');
Route::delete('/personas_directores_carreras/delete/{id}', [Personas_directores_carrerasController::class, 'destroy'])->name('personas_directores_carreras.delete');


Route::get('/personas_decanos', [Personas_decanosController::class, 'index'])->name('personas_decanos.index');
Route::get('/personas_decanos/get', [Personas_decanosController::class, 'getPersonas_decanos'])->name('personas_decanos.get');
Route::post('/personas_decanos/store', [Personas_decanosController::class, 'store'])->name('personas_decanos.store');
Route::get('/personas_decanos/edit/{id}', [Personas_decanosController::class, 'edit'])->name('personas_decanos.edit');
Route::put('/personas_decanos/update/{id}', [Personas_decanosController::class, 'update'])->name('personas_decanos.update');
Route::delete('/personas_decanos/delete/{id}', [Personas_decanosController::class, 'destroy'])->name('personas_decanos.delete');


Route::get('/tipos_evaluaciones_notas', [Tipos_evaluaciones_notasController::class, 'index'])->name('tipos_evaluaciones_notas.index');
Route::get('/tipos_evaluaciones_notas/get', [Tipos_evaluaciones_notasController::class, 'getTipos_evaluaciones_notas'])->name('tipos_evaluaciones_notas.get');
Route::post('/tipos_evaluaciones_notas/store', [Tipos_evaluaciones_notasController::class, 'store'])->name('tipos_evaluaciones_notas.store');
Route::get('/tipos_evaluaciones_notas/edit/{id}', [Tipos_evaluaciones_notasController::class, 'edit'])->name('tipos_evaluaciones_notas.edit');
Route::put('/tipos_evaluaciones_notas/update/{id}', [Tipos_evaluaciones_notasController::class, 'update'])->name('tipos_evaluaciones_notas.update');
Route::delete('/tipos_evaluaciones_notas/delete/{id}', [Tipos_evaluaciones_notasController::class, 'destroy'])->name('tipos_evaluaciones_notas.delete');


Route::get('/personas_directores_posgrados', [Personas_directores_posgradosController::class, 'index'])->name('personas_directores_posgrados.index');
Route::get('/personas_directores_posgrados/get', [Personas_directores_posgradosController::class, 'getPersonas_directores_posgrados'])->name('personas_directores_posgrados.get');
Route::post('/personas_directores_posgrados/store', [Personas_directores_posgradosController::class, 'store'])->name('personas_directores_posgrados.store');
Route::get('/personas_directores_posgrados/edit/{id}', [Personas_directores_posgradosController::class, 'edit'])->name('personas_directores_posgrados.edit');
Route::put('/personas_directores_posgrados/update/{id}', [Personas_directores_posgradosController::class, 'update'])->name('personas_directores_posgrados.update');
Route::delete('/personas_directores_posgrados/delete/{id}', [Personas_directores_posgradosController::class, 'destroy'])->name('personas_directores_posgrados.delete');


Route::get('/personas_facultades_administradores', [Personas_facultades_administradoresController::class, 'index'])->name('personas_facultades_administradores.index');
Route::get('/personas_facultades_administradores/get', [Personas_facultades_administradoresController::class, 'getPersonas_facultades_administradores'])->name('personas_facultades_administradores.get');
Route::post('/personas_facultades_administradores/store', [Personas_facultades_administradoresController::class, 'store'])->name('personas_facultades_administradores.store');
Route::get('/personas_facultades_administradores/edit/{id}', [Personas_facultades_administradoresController::class, 'edit'])->name('personas_facultades_administradores.edit');
Route::put('/personas_facultades_administradores/update/{id}', [Personas_facultades_administradoresController::class, 'update'])->name('personas_facultades_administradores.update');
Route::delete('/personas_facultades_administradores/delete/{id}', [Personas_facultades_administradoresController::class, 'destroy'])->name('personas_facultades_administradores.delete');


Route::get('/personas_roles', [Personas_rolesController::class, 'index'])->name('personas_roles.index');
Route::get('/personas_roles/get', [Personas_rolesController::class, 'getPersonas_roles'])->name('personas_roles.get');
Route::post('/personas_roles/store', [Personas_rolesController::class, 'store'])->name('personas_roles.store');
Route::get('/personas_roles/edit/{id}', [Personas_rolesController::class, 'edit'])->name('personas_roles.edit');
Route::put('/personas_roles/update/{id}', [Personas_rolesController::class, 'update'])->name('personas_roles.update');
Route::delete('/personas_roles/delete/{id}', [Personas_rolesController::class, 'destroy'])->name('personas_roles.delete');


Route::get('/niveles_academicos', [Niveles_academicosController::class, 'index'])->name('niveles_academicos.index');
Route::get('/niveles_academicos/get', [Niveles_academicosController::class, 'getNiveles_academicos'])->name('niveles_academicos.get');
Route::post('/niveles_academicos/store', [Niveles_academicosController::class, 'store'])->name('niveles_academicos.store');
Route::get('/niveles_academicos/edit/{id}', [Niveles_academicosController::class, 'edit'])->name('niveles_academicos.edit');
Route::put('/niveles_academicos/update/{id}', [Niveles_academicosController::class, 'update'])->name('niveles_academicos.update');
Route::delete('/niveles_academicos/delete/{id}', [Niveles_academicosController::class, 'destroy'])->name('niveles_academicos.delete');


Route::get('/posgrados_programas', [Posgrados_programasController::class, 'index'])->name('posgrados_programas.index');
Route::get('/posgrados_programas/get', [Posgrados_programasController::class, 'getPosgrados_programas'])->name('posgrados_programas.get');
Route::post('/posgrados_programas/store', [Posgrados_programasController::class, 'store'])->name('posgrados_programas.store');
Route::get('/posgrados_programas/edit/{id}', [Posgrados_programasController::class, 'edit'])->name('posgrados_programas.edit');
Route::put('/posgrados_programas/update/{id}', [Posgrados_programasController::class, 'update'])->name('posgrados_programas.update');
Route::delete('/posgrados_programas/delete/{id}', [Posgrados_programasController::class, 'destroy'])->name('posgrados_programas.delete');


Route::get('/personas_alumnos_posgrados', [Personas_alumnos_posgradosController::class, 'index'])->name('personas_alumnos_posgrados.index');
Route::get('/personas_alumnos_posgrados/get', [Personas_alumnos_posgradosController::class, 'getPersonas_alumnos_posgrados'])->name('personas_alumnos_posgrados.get');
Route::post('/personas_alumnos_posgrados/store', [Personas_alumnos_posgradosController::class, 'store'])->name('personas_alumnos_posgrados.store');
Route::get('/personas_alumnos_posgrados/edit/{id}', [Personas_alumnos_posgradosController::class, 'edit'])->name('personas_alumnos_posgrados.edit');
Route::put('/personas_alumnos_posgrados/update/{id}', [Personas_alumnos_posgradosController::class, 'update'])->name('personas_alumnos_posgrados.update');
Route::delete('/personas_alumnos_posgrados/delete/{id}', [Personas_alumnos_posgradosController::class, 'destroy'])->name('personas_alumnos_posgrados.delete');


Route::get('/cuentas_cargos_posgrados', [Cuentas_cargos_posgradosController::class, 'index'])->name('cuentas_cargos_posgrados.index');
Route::get('/cuentas_cargos_posgrados/get', [Cuentas_cargos_posgradosController::class, 'getCuentas_cargos_posgrados'])->name('cuentas_cargos_posgrados.get');
Route::post('/cuentas_cargos_posgrados/store', [Cuentas_cargos_posgradosController::class, 'store'])->name('cuentas_cargos_posgrados.store');
Route::get('/cuentas_cargos_posgrados/edit/{id}', [Cuentas_cargos_posgradosController::class, 'edit'])->name('cuentas_cargos_posgrados.edit');
Route::put('/cuentas_cargos_posgrados/update/{id}', [Cuentas_cargos_posgradosController::class, 'update'])->name('cuentas_cargos_posgrados.update');
Route::delete('/cuentas_cargos_posgrados/delete/{id}', [Cuentas_cargos_posgradosController::class, 'destroy'])->name('cuentas_cargos_posgrados.delete');


Route::get('/cuentas_cargos_posgrados_conceptos', [Cuentas_cargos_posgrados_conceptosController::class, 'index'])->name('cuentas_cargos_posgrados_conceptos.index');
Route::get('/cuentas_cargos_posgrados_conceptos/get', [Cuentas_cargos_posgrados_conceptosController::class, 'getCuentas_cargos_posgrados_conceptos'])->name('cuentas_cargos_posgrados_conceptos.get');
Route::post('/cuentas_cargos_posgrados_conceptos/store', [Cuentas_cargos_posgrados_conceptosController::class, 'store'])->name('cuentas_cargos_posgrados_conceptos.store');
Route::get('/cuentas_cargos_posgrados_conceptos/edit/{id}', [Cuentas_cargos_posgrados_conceptosController::class, 'edit'])->name('cuentas_cargos_posgrados_conceptos.edit');
Route::put('/cuentas_cargos_posgrados_conceptos/update/{id}', [Cuentas_cargos_posgrados_conceptosController::class, 'update'])->name('cuentas_cargos_posgrados_conceptos.update');
Route::delete('/cuentas_cargos_posgrados_conceptos/delete/{id}', [Cuentas_cargos_posgrados_conceptosController::class, 'destroy'])->name('cuentas_cargos_posgrados_conceptos.delete');


Route::get('/cuentas_conceptos', [Cuentas_conceptosController::class, 'index'])->name('cuentas_conceptos.index');
Route::get('/cuentas_conceptos/get', [Cuentas_conceptosController::class, 'getCuentas_conceptos'])->name('cuentas_conceptos.get');
Route::post('/cuentas_conceptos/store', [Cuentas_conceptosController::class, 'store'])->name('cuentas_conceptos.store');
Route::get('/cuentas_conceptos/edit/{id}', [Cuentas_conceptosController::class, 'edit'])->name('cuentas_conceptos.edit');
Route::put('/cuentas_conceptos/update/{id}', [Cuentas_conceptosController::class, 'update'])->name('cuentas_conceptos.update');
Route::delete('/cuentas_conceptos/delete/{id}', [Cuentas_conceptosController::class, 'destroy'])->name('cuentas_conceptos.delete');


Route::get('/cuentas_cargos_conceptos_posgrados', [Cuentas_cargos_conceptos_posgradosController::class, 'index'])->name('cuentas_cargos_conceptos_posgrados.index');
Route::get('/cuentas_cargos_conceptos_posgrados/get', [Cuentas_cargos_conceptos_posgradosController::class, 'getCuentas_cargos_conceptos_posgrados'])->name('cuentas_cargos_conceptos_posgrados.get');
Route::post('/cuentas_cargos_conceptos_posgrados/store', [Cuentas_cargos_conceptos_posgradosController::class, 'store'])->name('cuentas_cargos_conceptos_posgrados.store');
Route::get('/cuentas_cargos_conceptos_posgrados/edit/{id}', [Cuentas_cargos_conceptos_posgradosController::class, 'edit'])->name('cuentas_cargos_conceptos_posgrados.edit');
Route::put('/cuentas_cargos_conceptos_posgrados/update/{id}', [Cuentas_cargos_conceptos_posgradosController::class, 'update'])->name('cuentas_cargos_conceptos_posgrados.update');
Route::delete('/cuentas_cargos_conceptos_posgrados/delete/{id}', [Cuentas_cargos_conceptos_posgradosController::class, 'destroy'])->name('cuentas_cargos_conceptos_posgrados.delete');


Route::get('/posgrados_contratos', [Posgrados_contratosController::class, 'index'])->name('posgrados_contratos.index');
Route::get('/posgrados_contratos/get', [Posgrados_contratosController::class, 'getPosgrados_contratos'])->name('posgrados_contratos.get');
Route::post('/posgrados_contratos/store', [Posgrados_contratosController::class, 'store'])->name('posgrados_contratos.store');
Route::get('/posgrados_contratos/edit/{id}', [Posgrados_contratosController::class, 'edit'])->name('posgrados_contratos.edit');
Route::put('/posgrados_contratos/update/{id}', [Posgrados_contratosController::class, 'update'])->name('posgrados_contratos.update');
Route::delete('/posgrados_contratos/delete/{id}', [Posgrados_contratosController::class, 'destroy'])->name('posgrados_contratos.delete');


Route::get('/posgrados_contratos_detalles', [Posgrados_contratos_detallesController::class, 'index'])->name('posgrados_contratos_detalles.index');
Route::get('/posgrados_contratos_detalles/get', [Posgrados_contratos_detallesController::class, 'getPosgrados_contratos_detalles'])->name('posgrados_contratos_detalles.get');
Route::post('/posgrados_contratos_detalles/store', [Posgrados_contratos_detallesController::class, 'store'])->name('posgrados_contratos_detalles.store');
Route::get('/posgrados_contratos_detalles/edit/{id}', [Posgrados_contratos_detallesController::class, 'edit'])->name('posgrados_contratos_detalles.edit');
Route::put('/posgrados_contratos_detalles/update/{id}', [Posgrados_contratos_detallesController::class, 'update'])->name('posgrados_contratos_detalles.update');
Route::delete('/posgrados_contratos_detalles/delete/{id}', [Posgrados_contratos_detallesController::class, 'destroy'])->name('posgrados_contratos_detalles.delete');


Route::get('/posgrados_contratos_detalles_desglose', [Posgrados_contratos_detalles_desgloseController::class, 'index'])->name('posgrados_contratos_detalles_desglose.index');
Route::get('/posgrados_contratos_detalles_desglose/get', [Posgrados_contratos_detalles_desgloseController::class, 'getPosgrados_contratos_detalles_desglose'])->name('posgrados_contratos_detalles_desglose.get');
Route::post('/posgrados_contratos_detalles_desglose/store', [Posgrados_contratos_detalles_desgloseController::class, 'store'])->name('posgrados_contratos_detalles_desglose.store');
Route::get('/posgrados_contratos_detalles_desglose/edit/{id}', [Posgrados_contratos_detalles_desgloseController::class, 'edit'])->name('posgrados_contratos_detalles_desglose.edit');
Route::put('/posgrados_contratos_detalles_desglose/update/{id}', [Posgrados_contratos_detalles_desgloseController::class, 'update'])->name('posgrados_contratos_detalles_desglose.update');
Route::delete('/posgrados_contratos_detalles_desglose/delete/{id}', [Posgrados_contratos_detalles_desgloseController::class, 'destroy'])->name('posgrados_contratos_detalles_desglose.delete');


Route::get('/posgrados_transacciones', [Posgrados_transaccionesController::class, 'index'])->name('posgrados_transacciones.index');
Route::get('/posgrados_transacciones/get', [Posgrados_transaccionesController::class, 'getPosgrados_transacciones'])->name('posgrados_transacciones.get');
Route::post('/posgrados_transacciones/store', [Posgrados_transaccionesController::class, 'store'])->name('posgrados_transacciones.store');
Route::get('/posgrados_transacciones/edit/{id}', [Posgrados_transaccionesController::class, 'edit'])->name('posgrados_transacciones.edit');
Route::put('/posgrados_transacciones/update/{id}', [Posgrados_transaccionesController::class, 'update'])->name('posgrados_transacciones.update');
Route::delete('/posgrados_transacciones/delete/{id}', [Posgrados_transaccionesController::class, 'destroy'])->name('posgrados_transacciones.delete');


Route::get('/posgrados_transacciones_detalles', [Posgrados_transacciones_detallesController::class, 'index'])->name('posgrados_transacciones_detalles.index');
Route::get('/posgrados_transacciones_detalles/get', [Posgrados_transacciones_detallesController::class, 'getPosgrados_transacciones_detalles'])->name('posgrados_transacciones_detalles.get');
Route::post('/posgrados_transacciones_detalles/store', [Posgrados_transacciones_detallesController::class, 'store'])->name('posgrados_transacciones_detalles.store');
Route::get('/posgrados_transacciones_detalles/edit/{id}', [Posgrados_transacciones_detallesController::class, 'edit'])->name('posgrados_transacciones_detalles.edit');
Route::put('/posgrados_transacciones_detalles/update/{id}', [Posgrados_transacciones_detallesController::class, 'update'])->name('posgrados_transacciones_detalles.update');
Route::delete('/posgrados_transacciones_detalles/delete/{id}', [Posgrados_transacciones_detallesController::class, 'destroy'])->name('posgrados_transacciones_detalles.delete');


Route::get('/posgrados_transacciones_detalles_desglose', [Posgrados_transacciones_detalles_desgloseController::class, 'index'])->name('posgrados_transacciones_detalles_desglose.index');
Route::get('/posgrados_transacciones_detalles_desglose/get', [Posgrados_transacciones_detalles_desgloseController::class, 'getPosgrados_transacciones_detalles_desglose'])->name('posgrados_transacciones_detalles_desglose.get');
Route::post('/posgrados_transacciones_detalles_desglose/store', [Posgrados_transacciones_detalles_desgloseController::class, 'store'])->name('posgrados_transacciones_detalles_desglose.store');
Route::get('/posgrados_transacciones_detalles_desglose/edit/{id}', [Posgrados_transacciones_detalles_desgloseController::class, 'edit'])->name('posgrados_transacciones_detalles_desglose.edit');
Route::put('/posgrados_transacciones_detalles_desglose/update/{id}', [Posgrados_transacciones_detalles_desgloseController::class, 'update'])->name('posgrados_transacciones_detalles_desglose.update');
Route::delete('/posgrados_transacciones_detalles_desglose/delete/{id}', [Posgrados_transacciones_detalles_desgloseController::class, 'destroy'])->name('posgrados_transacciones_detalles_desglose.delete');


Route::get('/montos_excedentes', [Montos_excedentesController::class, 'index'])->name('montos_excedentes.index');
Route::get('/montos_excedentes/get', [Montos_excedentesController::class, 'getMontos_excedentes'])->name('montos_excedentes.get');
Route::post('/montos_excedentes/store', [Montos_excedentesController::class, 'store'])->name('montos_excedentes.store');
Route::get('/montos_excedentes/edit/{id}', [Montos_excedentesController::class, 'edit'])->name('montos_excedentes.edit');
Route::put('/montos_excedentes/update/{id}', [Montos_excedentesController::class, 'update'])->name('montos_excedentes.update');
Route::delete('/montos_excedentes/delete/{id}', [Montos_excedentesController::class, 'destroy'])->name('montos_excedentes.delete');


Route::get('/niveles_academicos_tramites_documentos', [Niveles_academicos_tramites_documentosController::class, 'index'])->name('niveles_academicos_tramites_documentos.index');
Route::get('/niveles_academicos_tramites_documentos/get', [Niveles_academicos_tramites_documentosController::class, 'getNiveles_academicos_tramites_documentos'])->name('niveles_academicos_tramites_documentos.get');
Route::post('/niveles_academicos_tramites_documentos/store', [Niveles_academicos_tramites_documentosController::class, 'store'])->name('niveles_academicos_tramites_documentos.store');
Route::get('/niveles_academicos_tramites_documentos/edit/{id}', [Niveles_academicos_tramites_documentosController::class, 'edit'])->name('niveles_academicos_tramites_documentos.edit');
Route::put('/niveles_academicos_tramites_documentos/update/{id}', [Niveles_academicos_tramites_documentosController::class, 'update'])->name('niveles_academicos_tramites_documentos.update');
Route::delete('/niveles_academicos_tramites_documentos/delete/{id}', [Niveles_academicos_tramites_documentosController::class, 'destroy'])->name('niveles_academicos_tramites_documentos.delete');


Route::get('/tramites_documentos', [Tramites_documentosController::class, 'index'])->name('tramites_documentos.index');
Route::get('/tramites_documentos/get', [Tramites_documentosController::class, 'getTramites_documentos'])->name('tramites_documentos.get');
Route::post('/tramites_documentos/store', [Tramites_documentosController::class, 'store'])->name('tramites_documentos.store');
Route::get('/tramites_documentos/edit/{id}', [Tramites_documentosController::class, 'edit'])->name('tramites_documentos.edit');
Route::put('/tramites_documentos/update/{id}', [Tramites_documentosController::class, 'update'])->name('tramites_documentos.update');
Route::delete('/tramites_documentos/delete/{id}', [Tramites_documentosController::class, 'destroy'])->name('tramites_documentos.delete');


Route::get('/posgrado_alumnos_documentos', [Posgrado_alumnos_documentosController::class, 'index'])->name('posgrado_alumnos_documentos.index');
Route::get('/posgrado_alumnos_documentos/get', [Posgrado_alumnos_documentosController::class, 'getPosgrado_alumnos_documentos'])->name('posgrado_alumnos_documentos.get');
Route::post('/posgrado_alumnos_documentos/store', [Posgrado_alumnos_documentosController::class, 'store'])->name('posgrado_alumnos_documentos.store');
Route::get('/posgrado_alumnos_documentos/edit/{id}', [Posgrado_alumnos_documentosController::class, 'edit'])->name('posgrado_alumnos_documentos.edit');
Route::put('/posgrado_alumnos_documentos/update/{id}', [Posgrado_alumnos_documentosController::class, 'update'])->name('posgrado_alumnos_documentos.update');
Route::delete('/posgrado_alumnos_documentos/delete/{id}', [Posgrado_alumnos_documentosController::class, 'destroy'])->name('posgrado_alumnos_documentos.delete');


Route::get('/extractos_bancarios', [Extractos_bancariosController::class, 'index'])->name('extractos_bancarios.index');
Route::get('/extractos_bancarios/get', [Extractos_bancariosController::class, 'getExtractos_bancarios'])->name('extractos_bancarios.get');
Route::post('/extractos_bancarios/store', [Extractos_bancariosController::class, 'store'])->name('extractos_bancarios.store');
Route::get('/extractos_bancarios/edit/{id}', [Extractos_bancariosController::class, 'edit'])->name('extractos_bancarios.edit');
Route::put('/extractos_bancarios/update/{id}', [Extractos_bancariosController::class, 'update'])->name('extractos_bancarios.update');
Route::delete('/extractos_bancarios/delete/{id}', [Extractos_bancariosController::class, 'destroy'])->name('extractos_bancarios.delete');


Route::get('/posgrado_materias', [Posgrado_materiasController::class, 'index'])->name('posgrado_materias.index');
Route::get('/posgrado_materias/get', [Posgrado_materiasController::class, 'getPosgrado_materias'])->name('posgrado_materias.get');
Route::post('/posgrado_materias/store', [Posgrado_materiasController::class, 'store'])->name('posgrado_materias.store');
Route::get('/posgrado_materias/edit/{id}', [Posgrado_materiasController::class, 'edit'])->name('posgrado_materias.edit');
Route::put('/posgrado_materias/update/{id}', [Posgrado_materiasController::class, 'update'])->name('posgrado_materias.update');
Route::delete('/posgrado_materias/delete/{id}', [Posgrado_materiasController::class, 'destroy'])->name('posgrado_materias.delete');


Route::get('/posgrado_niveles', [Posgrado_nivelesController::class, 'index'])->name('posgrado_niveles.index');
Route::get('/posgrado_niveles/get', [Posgrado_nivelesController::class, 'getPosgrado_niveles'])->name('posgrado_niveles.get');
Route::post('/posgrado_niveles/store', [Posgrado_nivelesController::class, 'store'])->name('posgrado_niveles.store');
Route::get('/posgrado_niveles/edit/{id}', [Posgrado_nivelesController::class, 'edit'])->name('posgrado_niveles.edit');
Route::put('/posgrado_niveles/update/{id}', [Posgrado_nivelesController::class, 'update'])->name('posgrado_niveles.update');
Route::delete('/posgrado_niveles/delete/{id}', [Posgrado_nivelesController::class, 'destroy'])->name('posgrado_niveles.delete');


Route::get('/posgrado_asignaciones_docentes', [Posgrado_asignaciones_docentesController::class, 'index'])->name('posgrado_asignaciones_docentes.index');
Route::get('/posgrado_asignaciones_docentes/get', [Posgrado_asignaciones_docentesController::class, 'getPosgrado_asignaciones_docentes'])->name('posgrado_asignaciones_docentes.get');
Route::post('/posgrado_asignaciones_docentes/store', [Posgrado_asignaciones_docentesController::class, 'store'])->name('posgrado_asignaciones_docentes.store');
Route::get('/posgrado_asignaciones_docentes/edit/{id}', [Posgrado_asignaciones_docentesController::class, 'edit'])->name('posgrado_asignaciones_docentes.edit');
Route::put('/posgrado_asignaciones_docentes/update/{id}', [Posgrado_asignaciones_docentesController::class, 'update'])->name('posgrado_asignaciones_docentes.update');
Route::delete('/posgrado_asignaciones_docentes/delete/{id}', [Posgrado_asignaciones_docentesController::class, 'destroy'])->name('posgrado_asignaciones_docentes.delete');


Route::get('/posgrado_tipos_evaluaciones_notas', [Posgrado_tipos_evaluaciones_notasController::class, 'index'])->name('posgrado_tipos_evaluaciones_notas.index');
Route::get('/posgrado_tipos_evaluaciones_notas/get', [Posgrado_tipos_evaluaciones_notasController::class, 'getPosgrado_tipos_evaluaciones_notas'])->name('posgrado_tipos_evaluaciones_notas.get');
Route::post('/posgrado_tipos_evaluaciones_notas/store', [Posgrado_tipos_evaluaciones_notasController::class, 'store'])->name('posgrado_tipos_evaluaciones_notas.store');
Route::get('/posgrado_tipos_evaluaciones_notas/edit/{id}', [Posgrado_tipos_evaluaciones_notasController::class, 'edit'])->name('posgrado_tipos_evaluaciones_notas.edit');
Route::put('/posgrado_tipos_evaluaciones_notas/update/{id}', [Posgrado_tipos_evaluaciones_notasController::class, 'update'])->name('posgrado_tipos_evaluaciones_notas.update');
Route::delete('/posgrado_tipos_evaluaciones_notas/delete/{id}', [Posgrado_tipos_evaluaciones_notasController::class, 'destroy'])->name('posgrado_tipos_evaluaciones_notas.delete');


Route::get('/gestiones_periodos', [Gestiones_periodosController::class, 'index'])->name('gestiones_periodos.index');
Route::get('/gestiones_periodos/get', [Gestiones_periodosController::class, 'getGestiones_periodos'])->name('gestiones_periodos.get');
Route::post('/gestiones_periodos/store', [Gestiones_periodosController::class, 'store'])->name('gestiones_periodos.store');
Route::get('/gestiones_periodos/edit/{id}', [Gestiones_periodosController::class, 'edit'])->name('gestiones_periodos.edit');
Route::put('/gestiones_periodos/update/{id}', [Gestiones_periodosController::class, 'update'])->name('gestiones_periodos.update');
Route::delete('/gestiones_periodos/delete/{id}', [Gestiones_periodosController::class, 'destroy'])->name('gestiones_periodos.delete');


Route::get('/posgrado_calificaciones', [Posgrado_calificacionesController::class, 'index'])->name('posgrado_calificaciones.index');
Route::get('/posgrado_calificaciones/get', [Posgrado_calificacionesController::class, 'getPosgrado_calificaciones'])->name('posgrado_calificaciones.get');
Route::post('/posgrado_calificaciones/store', [Posgrado_calificacionesController::class, 'store'])->name('posgrado_calificaciones.store');
Route::get('/posgrado_calificaciones/edit/{id}', [Posgrado_calificacionesController::class, 'edit'])->name('posgrado_calificaciones.edit');
Route::put('/posgrado_calificaciones/update/{id}', [Posgrado_calificacionesController::class, 'update'])->name('posgrado_calificaciones.update');
Route::delete('/posgrado_calificaciones/delete/{id}', [Posgrado_calificacionesController::class, 'destroy'])->name('posgrado_calificaciones.delete');


Route::get('/posgrado_asignaciones_horarios', [Posgrado_asignaciones_horariosController::class, 'index'])->name('posgrado_asignaciones_horarios.index');
Route::get('/posgrado_asignaciones_horarios/get', [Posgrado_asignaciones_horariosController::class, 'getPosgrado_asignaciones_horarios'])->name('posgrado_asignaciones_horarios.get');
Route::post('/posgrado_asignaciones_horarios/store', [Posgrado_asignaciones_horariosController::class, 'store'])->name('posgrado_asignaciones_horarios.store');
Route::get('/posgrado_asignaciones_horarios/edit/{id}', [Posgrado_asignaciones_horariosController::class, 'edit'])->name('posgrado_asignaciones_horarios.edit');
Route::put('/posgrado_asignaciones_horarios/update/{id}', [Posgrado_asignaciones_horariosController::class, 'update'])->name('posgrado_asignaciones_horarios.update');
Route::delete('/posgrado_asignaciones_horarios/delete/{id}', [Posgrado_asignaciones_horariosController::class, 'destroy'])->name('posgrado_asignaciones_horarios.delete');


Route::get('/dias', [DiasController::class, 'index'])->name('dias.index');
Route::get('/dias/get', [DiasController::class, 'getDias'])->name('dias.get');
Route::post('/dias/store', [DiasController::class, 'store'])->name('dias.store');
Route::get('/dias/edit/{id}', [DiasController::class, 'edit'])->name('dias.edit');
Route::put('/dias/update/{id}', [DiasController::class, 'update'])->name('dias.update');
Route::delete('/dias/delete/{id}', [DiasController::class, 'destroy'])->name('dias.delete');


Route::get('/horas_clases', [Horas_clasesController::class, 'index'])->name('horas_clases.index');
Route::get('/horas_clases/get', [Horas_clasesController::class, 'getHoras_clases'])->name('horas_clases.get');
Route::post('/horas_clases/store', [Horas_clasesController::class, 'store'])->name('horas_clases.store');
Route::get('/horas_clases/edit/{id}', [Horas_clasesController::class, 'edit'])->name('horas_clases.edit');
Route::put('/horas_clases/update/{id}', [Horas_clasesController::class, 'update'])->name('horas_clases.update');
Route::delete('/horas_clases/delete/{id}', [Horas_clasesController::class, 'destroy'])->name('horas_clases.delete');


Route::get('/posgrado_clases_videos', [Posgrado_clases_videosController::class, 'index'])->name('posgrado_clases_videos.index');
Route::get('/posgrado_clases_videos/get', [Posgrado_clases_videosController::class, 'getPosgrado_clases_videos'])->name('posgrado_clases_videos.get');
Route::post('/posgrado_clases_videos/store', [Posgrado_clases_videosController::class, 'store'])->name('posgrado_clases_videos.store');
Route::get('/posgrado_clases_videos/edit/{id}', [Posgrado_clases_videosController::class, 'edit'])->name('posgrado_clases_videos.edit');
Route::put('/posgrado_clases_videos/update/{id}', [Posgrado_clases_videosController::class, 'update'])->name('posgrado_clases_videos.update');
Route::delete('/posgrado_clases_videos/delete/{id}', [Posgrado_clases_videosController::class, 'destroy'])->name('posgrado_clases_videos.delete');

