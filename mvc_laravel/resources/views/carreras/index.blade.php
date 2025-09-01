<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Lista de Carreras</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <style>
        body {
            display: flex;
            min-height: 100vh;
        }
        .sidebar {
            width: 250px;
            background-color: #f8f9fa;
            padding: 20px;
            border-right: 1px solid #dee2e6;
        }
        .main-content {
            flex: 1;
            padding: 20px;
        }
        .list-group-item {
            margin-bottom: 5px;
            border-radius: 5px;
        }
        .list-group-item.active {
            background-color: #0d6efd;
            border-color: #0d6efd;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h4 class="mb-4">Menú</h4>
        <div class="list-group">
            <a class="list-group-item " href="{{ url('universidades') }}">Universidades</a>
<a class="list-group-item " href="{{ url('configuraciones') }}">Configuraciones</a>
<a class="list-group-item " href="{{ url('areas') }}">Areas</a>
<a class="list-group-item " href="{{ url('facultades') }}">Facultades</a>
<a class="list-group-item " href="{{ url('modulos') }}">Modulos</a>
<a class="list-group-item " href="{{ url('menus_principales') }}">Menus_principales</a>
<a class="list-group-item " href="{{ url('menus') }}">Menus</a>
<a class="list-group-item " href="{{ url('roles') }}">Roles</a>
<a class="list-group-item " href="{{ url('roles_menus_principales') }}">Roles_menus_principales</a>
<a class="list-group-item " href="{{ url('campus') }}">Campus</a>
<a class="list-group-item " href="{{ url('edificios') }}">Edificios</a>
<a class="list-group-item " href="{{ url('facultades_edificios') }}">Facultades_edificios</a>
<a class="list-group-item " href="{{ url('bloques') }}">Bloques</a>
<a class="list-group-item " href="{{ url('pisos_bloques') }}">Pisos_bloques</a>
<a class="list-group-item " href="{{ url('pisos') }}">Pisos</a>
<a class="list-group-item " href="{{ url('ambientes') }}">Ambientes</a>
<a class="list-group-item " href="{{ url('tipos_ambientes') }}">Tipos_ambientes</a>
<a class="list-group-item " href="{{ url('paises') }}">Paises</a>
<a class="list-group-item " href="{{ url('departamentos') }}">Departamentos</a>
<a class="list-group-item " href="{{ url('provincias') }}">Provincias</a>
<a class="list-group-item " href="{{ url('localidades') }}">Localidades</a>
<a class="list-group-item " href="{{ url('personas') }}">Personas</a>
<a class="list-group-item " href="{{ url('sexos') }}">Sexos</a>
<a class="list-group-item " href="{{ url('grupos_sanguineos') }}">Grupos_sanguineos</a>
<a class="list-group-item " href="{{ url('estados_civiles') }}">Estados_civiles</a>
<a class="list-group-item " href="{{ url('emision_cedulas') }}">Emision_cedulas</a>
<a class="list-group-item " href="{{ url('usuarios') }}">Usuarios</a>
<a class="list-group-item active" href="{{ url('carreras') }}">Carreras</a>
<a class="list-group-item " href="{{ url('carreras_niveles_academicos') }}">Carreras_niveles_academicos</a>
<a class="list-group-item " href="{{ url('sedes') }}">Sedes</a>
<a class="list-group-item " href="{{ url('modalidades') }}">Modalidades</a>
<a class="list-group-item " href="{{ url('tipos_personas') }}">Tipos_personas</a>
<a class="list-group-item " href="{{ url('personas_alumnos') }}">Personas_alumnos</a>
<a class="list-group-item " href="{{ url('personas_docentes') }}">Personas_docentes</a>
<a class="list-group-item " href="{{ url('personas_administrativos') }}">Personas_administrativos</a>
<a class="list-group-item " href="{{ url('personas_directores_carreras') }}">Personas_directores_carreras</a>
<a class="list-group-item " href="{{ url('personas_decanos') }}">Personas_decanos</a>
<a class="list-group-item " href="{{ url('tipos_evaluaciones_notas') }}">Tipos_evaluaciones_notas</a>
<a class="list-group-item " href="{{ url('personas_directores_posgrados') }}">Personas_directores_posgrados</a>
<a class="list-group-item " href="{{ url('personas_facultades_administradores') }}">Personas_facultades_administradores</a>
<a class="list-group-item " href="{{ url('personas_roles') }}">Personas_roles</a>
<a class="list-group-item " href="{{ url('niveles_academicos') }}">Niveles_academicos</a>
<a class="list-group-item " href="{{ url('posgrados_programas') }}">Posgrados_programas</a>
<a class="list-group-item " href="{{ url('personas_alumnos_posgrados') }}">Personas_alumnos_posgrados</a>
<a class="list-group-item " href="{{ url('cuentas_cargos_posgrados') }}">Cuentas_cargos_posgrados</a>
<a class="list-group-item " href="{{ url('cuentas_cargos_posgrados_conceptos') }}">Cuentas_cargos_posgrados_conceptos</a>
<a class="list-group-item " href="{{ url('cuentas_conceptos') }}">Cuentas_conceptos</a>
<a class="list-group-item " href="{{ url('cuentas_cargos_conceptos_posgrados') }}">Cuentas_cargos_conceptos_posgrados</a>
<a class="list-group-item " href="{{ url('posgrados_contratos') }}">Posgrados_contratos</a>
<a class="list-group-item " href="{{ url('posgrados_contratos_detalles') }}">Posgrados_contratos_detalles</a>
<a class="list-group-item " href="{{ url('posgrados_contratos_detalles_desglose') }}">Posgrados_contratos_detalles_desglose</a>
<a class="list-group-item " href="{{ url('posgrados_transacciones') }}">Posgrados_transacciones</a>
<a class="list-group-item " href="{{ url('posgrados_transacciones_detalles') }}">Posgrados_transacciones_detalles</a>
<a class="list-group-item " href="{{ url('posgrados_transacciones_detalles_desglose') }}">Posgrados_transacciones_detalles_desglose</a>
<a class="list-group-item " href="{{ url('montos_excedentes') }}">Montos_excedentes</a>
<a class="list-group-item " href="{{ url('niveles_academicos_tramites_documentos') }}">Niveles_academicos_tramites_documentos</a>
<a class="list-group-item " href="{{ url('tramites_documentos') }}">Tramites_documentos</a>
<a class="list-group-item " href="{{ url('posgrado_alumnos_documentos') }}">Posgrado_alumnos_documentos</a>
<a class="list-group-item " href="{{ url('extractos_bancarios') }}">Extractos_bancarios</a>
<a class="list-group-item " href="{{ url('posgrado_materias') }}">Posgrado_materias</a>
<a class="list-group-item " href="{{ url('posgrado_niveles') }}">Posgrado_niveles</a>
<a class="list-group-item " href="{{ url('posgrado_asignaciones_docentes') }}">Posgrado_asignaciones_docentes</a>
<a class="list-group-item " href="{{ url('posgrado_tipos_evaluaciones_notas') }}">Posgrado_tipos_evaluaciones_notas</a>
<a class="list-group-item " href="{{ url('gestiones_periodos') }}">Gestiones_periodos</a>
<a class="list-group-item " href="{{ url('posgrado_calificaciones') }}">Posgrado_calificaciones</a>
<a class="list-group-item " href="{{ url('posgrado_asignaciones_horarios') }}">Posgrado_asignaciones_horarios</a>
<a class="list-group-item " href="{{ url('dias') }}">Dias</a>
<a class="list-group-item " href="{{ url('horas_clases') }}">Horas_clases</a>
<a class="list-group-item " href="{{ url('posgrado_clases_videos') }}">Posgrado_clases_videos</a>

        </div>
    </div>

    <div class="main-content">
        <div class="container mt-4">
            <h2 class="mb-4">Lista de Carreras</h2>
            <button id="createNewRecord" class="mb-3 btn btn-primary">Crear Nuevo Carreras</button>
            <table id="carrerasTable" class="table table-striped">
                <thead>
                    <tr>
                        <th>Id_carrera</th><th>Facultad</th><th>Modalidad</th><th>Carrera_nivel_academico</th><th>Sede</th><th>Nombre</th><th>Nombre_abreviado</th><th>Fecha_aprobacion_curriculo</th><th>Fecha_creacion</th><th>Resolucion</th><th>Direccion</th><th>Latitud</th><th>Longitud</th><th>Fax</th><th>Telefono</th><th>Telefono_interno</th><th>Casilla</th><th>Email</th><th>Sitio_web</th><th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Los datos se cargarán dinámicamente con DataTables -->
                </tbody>
            </table>
        </div>

        <!-- Modal para crear/editar registros -->
        <div class="modal fade" id="ajaxModel" tabindex="-1" aria-labelledby="modalTitle" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalTitle"></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form id="form">
                            <input type="hidden" name="id_carrera" id="id_carrera">
                            
            <div class="mb-3">
                <label for="id_facultad" class="form-label">Facultad</label>
                <select class="form-control" id="id_facultad" name="id_facultad">
                    <option value="">Seleccione una opción</option>
                    @foreach($facultads as $facultad)
                        <option value="{{ $facultad->id_facultad }}">{{ $facultad->nombre }}</option>
                    @endforeach
                </select>
            </div>
            
            <div class="mb-3">
                <label for="id_modalidad" class="form-label">Modalidad</label>
                <select class="form-control" id="id_modalidad" name="id_modalidad">
                    <option value="">Seleccione una opción</option>
                    @foreach($modalidads as $modalidad)
                        <option value="{{ $modalidad->id_modalidad }}">{{ $modalidad->nombre }}</option>
                    @endforeach
                </select>
            </div>
            
            <div class="mb-3">
                <label for="id_carrera_nivel_academico" class="form-label">Carrera_nivel_academico</label>
                <select class="form-control" id="id_carrera_nivel_academico" name="id_carrera_nivel_academico">
                    <option value="">Seleccione una opción</option>
                    @foreach($carrera_nivel_academicos as $carrera_nivel_academico)
                        <option value="{{ $carrera_nivel_academico->id_carrera_nivel_academico }}">{{ $carrera_nivel_academico->nombre }}</option>
                    @endforeach
                </select>
            </div>
            
            <div class="mb-3">
                <label for="id_sede" class="form-label">Sede</label>
                <select class="form-control" id="id_sede" name="id_sede">
                    <option value="">Seleccione una opción</option>
                    @foreach($sedes as $sede)
                        <option value="{{ $sede->id_sede }}">{{ $sede->nombre }}</option>
                    @endforeach
                </select>
            </div>
            
            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre</label>
                <input type="text" class="form-control" id="nombre" name="nombre"  maxlength='50'>
            </div>
            
            <div class="mb-3">
                <label for="nombre_abreviado" class="form-label">Nombre_abreviado</label>
                <input type="text" class="form-control" id="nombre_abreviado" name="nombre_abreviado"  maxlength='50'>
            </div>
            
            <div class="mb-3">
                <label for="fecha_aprobacion_curriculo" class="form-label">Fecha_aprobacion_curriculo</label>
                <input type="date" class="form-control" id="fecha_aprobacion_curriculo" name="fecha_aprobacion_curriculo"  >
            </div>
            
            <div class="mb-3">
                <label for="fecha_creacion" class="form-label">Fecha_creacion</label>
                <input type="date" class="form-control" id="fecha_creacion" name="fecha_creacion"  >
            </div>
            
            <div class="mb-3">
                <label for="resolucion" class="form-label">Resolucion</label>
                <input type="text" class="form-control" id="resolucion" name="resolucion"  maxlength='255'>
            </div>
            
            <div class="mb-3">
                <label for="direccion" class="form-label">Direccion</label>
                <input type="text" class="form-control" id="direccion" name="direccion"  maxlength='150'>
            </div>
            
            <div class="mb-3">
                <label for="latitud" class="form-label">Latitud</label>
                <input type="text" class="form-control" id="latitud" name="latitud"  maxlength='50'>
            </div>
            
            <div class="mb-3">
                <label for="longitud" class="form-label">Longitud</label>
                <input type="text" class="form-control" id="longitud" name="longitud"  maxlength='50'>
            </div>
            
            <div class="mb-3">
                <label for="fax" class="form-label">Fax</label>
                <input type="text" class="form-control" id="fax" name="fax"  maxlength='20'>
            </div>
            
            <div class="mb-3">
                <label for="telefono" class="form-label">Telefono</label>
                <input type="text" class="form-control" id="telefono" name="telefono"  maxlength='20'>
            </div>
            
            <div class="mb-3">
                <label for="telefono_interno" class="form-label">Telefono_interno</label>
                <input type="text" class="form-control" id="telefono_interno" name="telefono_interno"  maxlength='100'>
            </div>
            
            <div class="mb-3">
                <label for="casilla" class="form-label">Casilla</label>
                <input type="text" class="form-control" id="casilla" name="casilla"  maxlength='12'>
            </div>
            
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email"  maxlength='30'>
            </div>
            
            <div class="mb-3">
                <label for="sitio_web" class="form-label">Sitio_web</label>
                <input type="text" class="form-control" id="sitio_web" name="sitio_web"  maxlength='50'>
            </div>
            
            <div class="mb-3">
                <label for="estado" class="form-label">Estado</label>
                <select class="form-control" id="estado" name="estado">
                    <option value="1">Activo</option>
                    <option value="0">Inactivo</option>
                </select>
            </div>
            
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="button" class="btn btn-primary" id="saveButton">Guardar</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <!-- Define tableConfig en el ámbito global -->
    <script>
        let tableConfig = {
            url: "{{ route('carreras.store') }}",
            editUrl: "{{ route('carreras.edit', ['id' => ':id']) }}",
            deleteUrl: "{{ route('carreras.delete', ['id' => ':id']) }}",
            updateUrl: "{{ route('carreras.update', ['id' => ':id']) }}"
        };

        // Variable global para almacenar el ID del registro que se está editando
        let id_form_edit = null;
    </script>

    <!-- Carga crud.js después de definir tableConfig -->
    <script src="{{ asset('js/crud.js') }}"></script>

    <!-- Inicializa DataTables -->
    <script>
        $(document).ready(function () {
            $('#carrerasTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('carreras.get') }}",
                columns: [
                    { data: 'id_carrera', name: 'id_carrera' },
                        { data: 'nombre_facultad', name: 'nombre_facultad' },
                        { data: 'nombre_modalidad', name: 'nombre_modalidad' },
                        { data: 'nombre_carrera_nivel_academico', name: 'nombre_carrera_nivel_academico' },
                        { data: 'nombre_sede', name: 'nombre_sede' },
                        { data: 'nombre', name: 'nombre' },
                        { data: 'nombre_abreviado', name: 'nombre_abreviado' },
                        { data: 'fecha_aprobacion_curriculo', name: 'fecha_aprobacion_curriculo' },
                        { data: 'fecha_creacion', name: 'fecha_creacion' },
                        { data: 'resolucion', name: 'resolucion' },
                        { data: 'direccion', name: 'direccion' },
                        { data: 'latitud', name: 'latitud' },
                        { data: 'longitud', name: 'longitud' },
                        { data: 'fax', name: 'fax' },
                        { data: 'telefono', name: 'telefono' },
                        { data: 'telefono_interno', name: 'telefono_interno' },
                        { data: 'casilla', name: 'casilla' },
                        { data: 'email', name: 'email' },
                        { data: 'sitio_web', name: 'sitio_web' },
                        { data: 'estado', name: 'estado' },
                        { data: 'action', name: 'action', orderable: false, searchable: false }
                ]
            });

            // Asignar el ID del registro al hacer clic en el botón "Editar"
            $(document).on('click', '.editRecord', function () {
                id_form_edit = $(this).data('id'); // Guardar el ID en la variable global
            });
        });
    </script>
</body>
</html>
