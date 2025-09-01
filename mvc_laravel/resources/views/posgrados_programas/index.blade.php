<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Lista de Posgrados_programas</title>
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
<a class="list-group-item active" href="{{ url('posgrados_programas') }}">Posgrados_programas</a>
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
            <h2 class="mb-4">Lista de Posgrados_programas</h2>
            <button id="createNewRecord" class="mb-3 btn btn-primary">Crear Nuevo Posgrados_programas</button>
            <table id="posgrados_programasTable" class="table table-striped">
                <thead>
                    <tr>
                        <th>Id_posgrado_programa</th><th>Nivel_academico</th><th>Carrera</th><th>Gestion</th><th>Nombre</th><th>Modalidad</th><th>Fecha_inicio</th><th>Fecha_fin</th><th>Fecha_inicio_inscrito</th><th>Fecha_fin_inscrito</th><th>Numero_max_cuotas</th><th>Documento</th><th>Costo_total</th><th>Formato_contrato</th><th>Formato_contrato_docente</th><th>Estado</th>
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
                            <input type="hidden" name="id_posgrado_programa" id="id_posgrado_programa">
                            
            <div class="mb-3">
                <label for="id_nivel_academico" class="form-label">Nivel_academico</label>
                <select class="form-control" id="id_nivel_academico" name="id_nivel_academico">
                    <option value="">Seleccione una opción</option>
                    @foreach($nivel_academicos as $nivel_academico)
                        <option value="{{ $nivel_academico->id_nivel_academico }}">{{ $nivel_academico->nombre }}</option>
                    @endforeach
                </select>
            </div>
            
            <div class="mb-3">
                <label for="id_carrera" class="form-label">Carrera</label>
                <select class="form-control" id="id_carrera" name="id_carrera">
                    <option value="">Seleccione una opción</option>
                    @foreach($carreras as $carrera)
                        <option value="{{ $carrera->id_carrera }}">{{ $carrera->nombre }}</option>
                    @endforeach
                </select>
            </div>
            
            <div class="mb-3">
                <label for="gestion" class="form-label">Gestion</label>
                <input type="number" class="form-control" id="gestion" name="gestion"  >
            </div>
            
            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre</label>
                <input type="text" class="form-control" id="nombre" name="nombre"  maxlength='100'>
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
                <label for="fecha_inicio" class="form-label">Fecha_inicio</label>
                <input type="date" class="form-control" id="fecha_inicio" name="fecha_inicio"  >
            </div>
            
            <div class="mb-3">
                <label for="fecha_fin" class="form-label">Fecha_fin</label>
                <input type="date" class="form-control" id="fecha_fin" name="fecha_fin"  >
            </div>
            
            <div class="mb-3">
                <label for="fecha_inicio_inscrito" class="form-label">Fecha_inicio_inscrito</label>
                <input type="date" class="form-control" id="fecha_inicio_inscrito" name="fecha_inicio_inscrito"  >
            </div>
            
            <div class="mb-3">
                <label for="fecha_fin_inscrito" class="form-label">Fecha_fin_inscrito</label>
                <input type="date" class="form-control" id="fecha_fin_inscrito" name="fecha_fin_inscrito"  >
            </div>
            
            <div class="mb-3">
                <label for="numero_max_cuotas" class="form-label">Numero_max_cuotas</label>
                <input type="number" class="form-control" id="numero_max_cuotas" name="numero_max_cuotas"  >
            </div>
            
            <div class="mb-3">
                <label for="documento" class="form-label">Documento</label>
                <input type="text" class="form-control" id="documento" name="documento"  maxlength='500'>
            </div>
            
            <div class="mb-3">
                <label for="costo_total" class="form-label">Costo_total</label>
                <input type="number" class="form-control" id="costo_total" name="costo_total" step='0.01' >
            </div>
            
            <div class="mb-3">
                <label for="formato_contrato" class="form-label">Formato_contrato</label>
                <input type="text" class="form-control" id="formato_contrato" name="formato_contrato"  >
            </div>
            
            <div class="mb-3">
                <label for="formato_contrato_docente" class="form-label">Formato_contrato_docente</label>
                <input type="text" class="form-control" id="formato_contrato_docente" name="formato_contrato_docente"  >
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
            url: "{{ route('posgrados_programas.store') }}",
            editUrl: "{{ route('posgrados_programas.edit', ['id' => ':id']) }}",
            deleteUrl: "{{ route('posgrados_programas.delete', ['id' => ':id']) }}",
            updateUrl: "{{ route('posgrados_programas.update', ['id' => ':id']) }}"
        };

        // Variable global para almacenar el ID del registro que se está editando
        let id_form_edit = null;
    </script>

    <!-- Carga crud.js después de definir tableConfig -->
    <script src="{{ asset('js/crud.js') }}"></script>

    <!-- Inicializa DataTables -->
    <script>
        $(document).ready(function () {
            $('#posgrados_programasTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('posgrados_programas.get') }}",
                columns: [
                    { data: 'id_posgrado_programa', name: 'id_posgrado_programa' },
                        { data: 'nombre_nivel_academico', name: 'nombre_nivel_academico' },
                        { data: 'nombre_carrera', name: 'nombre_carrera' },
                        { data: 'gestion', name: 'gestion' },
                        { data: 'nombre', name: 'nombre' },
                        { data: 'nombre_modalidad', name: 'nombre_modalidad' },
                        { data: 'fecha_inicio', name: 'fecha_inicio' },
                        { data: 'fecha_fin', name: 'fecha_fin' },
                        { data: 'fecha_inicio_inscrito', name: 'fecha_inicio_inscrito' },
                        { data: 'fecha_fin_inscrito', name: 'fecha_fin_inscrito' },
                        { data: 'numero_max_cuotas', name: 'numero_max_cuotas' },
                        { data: 'documento', name: 'documento' },
                        { data: 'costo_total', name: 'costo_total' },
                        { data: 'formato_contrato', name: 'formato_contrato' },
                        { data: 'formato_contrato_docente', name: 'formato_contrato_docente' },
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
