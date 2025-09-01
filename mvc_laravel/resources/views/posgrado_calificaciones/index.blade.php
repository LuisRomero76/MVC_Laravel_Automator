<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Lista de Posgrado_calificaciones</title>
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
<a class="list-group-item active" href="{{ url('posgrado_calificaciones') }}">Posgrado_calificaciones</a>
<a class="list-group-item " href="{{ url('posgrado_asignaciones_horarios') }}">Posgrado_asignaciones_horarios</a>
<a class="list-group-item " href="{{ url('dias') }}">Dias</a>
<a class="list-group-item " href="{{ url('horas_clases') }}">Horas_clases</a>
<a class="list-group-item " href="{{ url('posgrado_clases_videos') }}">Posgrado_clases_videos</a>

        </div>
    </div>

    <div class="main-content">
        <div class="container mt-4">
            <h2 class="mb-4">Lista de Posgrado_calificaciones</h2>
            <button id="createNewRecord" class="mb-3 btn btn-primary">Crear Nuevo Posgrado_calificaciones</button>
            <table id="posgrado_calificacionesTable" class="table table-striped">
                <thead>
                    <tr>
                        <th>Id_postgrado_calificacion</th><th>Persona_alumno_posgrado</th><th>Posgrado_asignacion_docente</th><th>Tipo_programacion</th><th>Control_asistencia</th><th>Configuracion</th><th>Calificacion1</th><th>Calificacion2</th><th>Calificacion3</th><th>Calificacion4</th><th>Calificacion5</th><th>Calificacion6</th><th>Calificacion7</th><th>Calificacion8</th><th>Calificacion9</th><th>Calificacion10</th><th>Calificacion11</th><th>Calificacion12</th><th>Calificacion13</th><th>Calificacion14</th><th>Calificacion15</th><th>Calificacion16</th><th>Calificacion17</th><th>Calificacion18</th><th>Calificacion19</th><th>Calificacion20</th><th>Nota_final</th><th>Nota_2da_instancia</th><th>Nota_examen_mesa</th><th>Observacion</th><th>Tipo</th><th>Estado</th>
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
                            <input type="hidden" name="id_postgrado_calificacion" id="id_postgrado_calificacion">
                            
            <div class="mb-3">
                <label for="id_persona_alumno_posgrado" class="form-label">Persona_alumno_posgrado</label>
                <select class="form-control" id="id_persona_alumno_posgrado" name="id_persona_alumno_posgrado">
                    <option value="">Seleccione una opción</option>
                    @foreach($persona_alumno_posgrados as $persona_alumno_posgrado)
                        <option value="{{ $persona_alumno_posgrado->id_persona_alumno_posgrado }}">{{ $persona_alumno_posgrado->fecha }}</option>
                    @endforeach
                </select>
            </div>
            
            <div class="mb-3">
                <label for="id_posgrado_asignacion_docente" class="form-label">Posgrado_asignacion_docente</label>
                <select class="form-control" id="id_posgrado_asignacion_docente" name="id_posgrado_asignacion_docente">
                    <option value="">Seleccione una opción</option>
                    @foreach($posgrado_asignacion_docentes as $posgrado_asignacion_docente)
                        <option value="{{ $posgrado_asignacion_docente->id_posgrado_asignacion_docente }}">{{ $posgrado_asignacion_docente->id_gestion_periodo }}</option>
                    @endforeach
                </select>
            </div>
            
            <div class="mb-3">
                <label for="tipo_programacion" class="form-label">Tipo_programacion</label>
                <input type="number" class="form-control" id="tipo_programacion" name="tipo_programacion"  >
            </div>
            
            <div class="mb-3">
                <label for="control_asistencia" class="form-label">Control_asistencia</label>
                <input type="text" class="form-control" id="control_asistencia" name="control_asistencia"  >
            </div>
            
            <div class="mb-3">
                <label for="configuracion" class="form-label">Configuracion</label>
                <input type="text" class="form-control" id="configuracion" name="configuracion"  >
            </div>
            
            <div class="mb-3">
                <label for="calificacion1" class="form-label">Calificacion1</label>
                <input type="number" class="form-control" id="calificacion1" name="calificacion1" step='0.01' >
            </div>
            
            <div class="mb-3">
                <label for="calificacion2" class="form-label">Calificacion2</label>
                <input type="number" class="form-control" id="calificacion2" name="calificacion2" step='0.01' >
            </div>
            
            <div class="mb-3">
                <label for="calificacion3" class="form-label">Calificacion3</label>
                <input type="number" class="form-control" id="calificacion3" name="calificacion3" step='0.01' >
            </div>
            
            <div class="mb-3">
                <label for="calificacion4" class="form-label">Calificacion4</label>
                <input type="number" class="form-control" id="calificacion4" name="calificacion4" step='0.01' >
            </div>
            
            <div class="mb-3">
                <label for="calificacion5" class="form-label">Calificacion5</label>
                <input type="number" class="form-control" id="calificacion5" name="calificacion5" step='0.01' >
            </div>
            
            <div class="mb-3">
                <label for="calificacion6" class="form-label">Calificacion6</label>
                <input type="number" class="form-control" id="calificacion6" name="calificacion6" step='0.01' >
            </div>
            
            <div class="mb-3">
                <label for="calificacion7" class="form-label">Calificacion7</label>
                <input type="number" class="form-control" id="calificacion7" name="calificacion7" step='0.01' >
            </div>
            
            <div class="mb-3">
                <label for="calificacion8" class="form-label">Calificacion8</label>
                <input type="number" class="form-control" id="calificacion8" name="calificacion8" step='0.01' >
            </div>
            
            <div class="mb-3">
                <label for="calificacion9" class="form-label">Calificacion9</label>
                <input type="number" class="form-control" id="calificacion9" name="calificacion9" step='0.01' >
            </div>
            
            <div class="mb-3">
                <label for="calificacion10" class="form-label">Calificacion10</label>
                <input type="number" class="form-control" id="calificacion10" name="calificacion10" step='0.01' >
            </div>
            
            <div class="mb-3">
                <label for="calificacion11" class="form-label">Calificacion11</label>
                <input type="number" class="form-control" id="calificacion11" name="calificacion11" step='0.01' >
            </div>
            
            <div class="mb-3">
                <label for="calificacion12" class="form-label">Calificacion12</label>
                <input type="number" class="form-control" id="calificacion12" name="calificacion12" step='0.01' >
            </div>
            
            <div class="mb-3">
                <label for="calificacion13" class="form-label">Calificacion13</label>
                <input type="number" class="form-control" id="calificacion13" name="calificacion13" step='0.01' >
            </div>
            
            <div class="mb-3">
                <label for="calificacion14" class="form-label">Calificacion14</label>
                <input type="number" class="form-control" id="calificacion14" name="calificacion14" step='0.01' >
            </div>
            
            <div class="mb-3">
                <label for="calificacion15" class="form-label">Calificacion15</label>
                <input type="number" class="form-control" id="calificacion15" name="calificacion15" step='0.01' >
            </div>
            
            <div class="mb-3">
                <label for="calificacion16" class="form-label">Calificacion16</label>
                <input type="number" class="form-control" id="calificacion16" name="calificacion16" step='0.01' >
            </div>
            
            <div class="mb-3">
                <label for="calificacion17" class="form-label">Calificacion17</label>
                <input type="number" class="form-control" id="calificacion17" name="calificacion17" step='0.01' >
            </div>
            
            <div class="mb-3">
                <label for="calificacion18" class="form-label">Calificacion18</label>
                <input type="number" class="form-control" id="calificacion18" name="calificacion18" step='0.01' >
            </div>
            
            <div class="mb-3">
                <label for="calificacion19" class="form-label">Calificacion19</label>
                <input type="number" class="form-control" id="calificacion19" name="calificacion19" step='0.01' >
            </div>
            
            <div class="mb-3">
                <label for="calificacion20" class="form-label">Calificacion20</label>
                <input type="number" class="form-control" id="calificacion20" name="calificacion20" step='0.01' >
            </div>
            
            <div class="mb-3">
                <label for="nota_final" class="form-label">Nota_final</label>
                <input type="number" class="form-control" id="nota_final" name="nota_final" step='0.01' >
            </div>
            
            <div class="mb-3">
                <label for="nota_2da_instancia" class="form-label">Nota_2da_instancia</label>
                <input type="number" class="form-control" id="nota_2da_instancia" name="nota_2da_instancia" step='0.01' >
            </div>
            
            <div class="mb-3">
                <label for="nota_examen_mesa" class="form-label">Nota_examen_mesa</label>
                <input type="number" class="form-control" id="nota_examen_mesa" name="nota_examen_mesa" step='0.01' >
            </div>
            
            <div class="mb-3">
                <label for="observacion" class="form-label">Observacion</label>
                <input type="text" class="form-control" id="observacion" name="observacion"  maxlength='1'>
            </div>
            
            <div class="mb-3">
                <label for="tipo" class="form-label">Tipo</label>
                <input type="text" class="form-control" id="tipo" name="tipo"  maxlength='1'>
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
            url: "{{ route('posgrado_calificaciones.store') }}",
            editUrl: "{{ route('posgrado_calificaciones.edit', ['id' => ':id']) }}",
            deleteUrl: "{{ route('posgrado_calificaciones.delete', ['id' => ':id']) }}",
            updateUrl: "{{ route('posgrado_calificaciones.update', ['id' => ':id']) }}"
        };

        // Variable global para almacenar el ID del registro que se está editando
        let id_form_edit = null;
    </script>

    <!-- Carga crud.js después de definir tableConfig -->
    <script src="{{ asset('js/crud.js') }}"></script>

    <!-- Inicializa DataTables -->
    <script>
        $(document).ready(function () {
            $('#posgrado_calificacionesTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('posgrado_calificaciones.get') }}",
                columns: [
                    { data: 'id_postgrado_calificacion', name: 'id_postgrado_calificacion' },
                        { data: 'fecha_persona_alumno_posgrado', name: 'fecha_persona_alumno_posgrado' },
                        { data: 'id_gestion_periodo_posgrado_asignacion_docente', name: 'id_gestion_periodo_posgrado_asignacion_docente' },
                        { data: 'tipo_programacion', name: 'tipo_programacion' },
                        { data: 'control_asistencia', name: 'control_asistencia' },
                        { data: 'configuracion', name: 'configuracion' },
                        { data: 'calificacion1', name: 'calificacion1' },
                        { data: 'calificacion2', name: 'calificacion2' },
                        { data: 'calificacion3', name: 'calificacion3' },
                        { data: 'calificacion4', name: 'calificacion4' },
                        { data: 'calificacion5', name: 'calificacion5' },
                        { data: 'calificacion6', name: 'calificacion6' },
                        { data: 'calificacion7', name: 'calificacion7' },
                        { data: 'calificacion8', name: 'calificacion8' },
                        { data: 'calificacion9', name: 'calificacion9' },
                        { data: 'calificacion10', name: 'calificacion10' },
                        { data: 'calificacion11', name: 'calificacion11' },
                        { data: 'calificacion12', name: 'calificacion12' },
                        { data: 'calificacion13', name: 'calificacion13' },
                        { data: 'calificacion14', name: 'calificacion14' },
                        { data: 'calificacion15', name: 'calificacion15' },
                        { data: 'calificacion16', name: 'calificacion16' },
                        { data: 'calificacion17', name: 'calificacion17' },
                        { data: 'calificacion18', name: 'calificacion18' },
                        { data: 'calificacion19', name: 'calificacion19' },
                        { data: 'calificacion20', name: 'calificacion20' },
                        { data: 'nota_final', name: 'nota_final' },
                        { data: 'nota_2da_instancia', name: 'nota_2da_instancia' },
                        { data: 'nota_examen_mesa', name: 'nota_examen_mesa' },
                        { data: 'observacion', name: 'observacion' },
                        { data: 'tipo', name: 'tipo' },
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
