<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Lista de Personas_alumnos_posgrados</title>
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
<a class="list-group-item " href="{{ url('carreras') }}">Carreras</a>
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
<a class="list-group-item active" href="{{ url('personas_alumnos_posgrados') }}">Personas_alumnos_posgrados</a>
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
            <h2 class="mb-4">Lista de Personas_alumnos_posgrados</h2>
            <button id="createNewRecord" class="mb-3 btn btn-primary">Crear Nuevo Personas_alumnos_posgrados</button>
            <table id="personas_alumnos_posgradosTable" class="table table-striped">
                <thead>
                    <tr>
                        <th>Id_persona_alumno_posgrado</th><th>Persona</th><th>Posgrado_programa</th><th>Fecha</th><th>Inscrito</th><th>Estado</th>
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
                            <input type="hidden" name="id_persona_alumno_posgrado" id="id_persona_alumno_posgrado">
                            
            <div class="mb-3">
                <label for="id_persona" class="form-label">Persona</label>
                <select class="form-control" id="id_persona" name="id_persona">
                    <option value="">Seleccione una opción</option>
                    @foreach($personas as $persona)
                        <option value="{{ $persona->id_persona }}">{{ $persona->nombres }}</option>
                    @endforeach
                </select>
            </div>
            
            <div class="mb-3">
                <label for="id_posgrado_programa" class="form-label">Posgrado_programa</label>
                <select class="form-control" id="id_posgrado_programa" name="id_posgrado_programa">
                    <option value="">Seleccione una opción</option>
                    @foreach($posgrado_programas as $posgrado_programa)
                        <option value="{{ $posgrado_programa->id_posgrado_programa }}">{{ $posgrado_programa->nombre }}</option>
                    @endforeach
                </select>
            </div>
            
            <div class="mb-3">
                <label for="fecha" class="form-label">Fecha</label>
                <input type="date" class="form-control" id="fecha" name="fecha"  >
            </div>
            
            <div class="mb-3">
                <label for="inscrito" class="form-label">Inscrito</label>
                <input type="text" class="form-control" id="inscrito" name="inscrito"  maxlength='1'>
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
            url: "{{ route('personas_alumnos_posgrados.store') }}",
            editUrl: "{{ route('personas_alumnos_posgrados.edit', ['id' => ':id']) }}",
            deleteUrl: "{{ route('personas_alumnos_posgrados.delete', ['id' => ':id']) }}",
            updateUrl: "{{ route('personas_alumnos_posgrados.update', ['id' => ':id']) }}"
        };

        // Variable global para almacenar el ID del registro que se está editando
        let id_form_edit = null;
    </script>

    <!-- Carga crud.js después de definir tableConfig -->
    <script src="{{ asset('js/crud.js') }}"></script>

    <!-- Inicializa DataTables -->
    <script>
        $(document).ready(function () {
            $('#personas_alumnos_posgradosTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('personas_alumnos_posgrados.get') }}",
                columns: [
                    { data: 'id_persona_alumno_posgrado', name: 'id_persona_alumno_posgrado' },
                        { data: 'nombres_persona', name: 'nombres_persona' },
                        { data: 'nombre_posgrado_programa', name: 'nombre_posgrado_programa' },
                        { data: 'fecha', name: 'fecha' },
                        { data: 'inscrito', name: 'inscrito' },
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
