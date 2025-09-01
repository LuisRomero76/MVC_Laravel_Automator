
(function () {
    'use strict';

    // Verifica que tableConfig se esté recibiendo correctamente
    console.log("tableConfig recibido:", tableConfig);
            
    // Configuración de AJAX para incluir el token CSRF en todas las solicitudes
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    /**
     * Función para cargar la configuración de la tabla desde el servidor.
     * @param {string} tableName - Nombre de la tabla.
     */
    function loadTableConfig(tableName) {
        $.get(`/get-table-metadata/${tableName}`, function (response) {
            tableConfig = response; // Almacena la metadata de la tabla
            initializeDataTable(); // Inicializa DataTables
            generateDynamicForm(); // Genera el formulario dinámico
        });
    }

    /**
     * Función para inicializar DataTables.
     * Configura la tabla para cargar datos dinámicamente desde el servidor.
     */
    function initializeDataTable() {
        let columns = tableConfig.columns.map(col => ({ data: col.name, name: col.name }));
        columns.push({ data: 'action', name: 'action', orderable: false, searchable: false });

        $('.data-table').DataTable({
            processing: true,
            serverSide: true,
            destroy: true,
            ajax: {
                url: tableConfig.url, // URL para obtener los datos
                type: 'GET', // Método HTTP
                data: function (d) {
                    // Aquí puedes agregar parámetros adicionales si es necesario
                    d.custom_param = 'value'; // Ejemplo de parámetro adicional
                }
            },
            columns: columns,
            lengthMenu: [10, 25, 50, 100], // Opciones de paginación
            pageLength: 10, // Número de registros por página por defecto
            language: {
                search: "Buscar:", // Personaliza el texto de búsqueda
                paginate: {
                    next: "Siguiente", // Texto para el botón "Siguiente"
                    previous: "Anterior" // Texto para el botón "Anterior"
                }
            }
        });
    }

    /**
     * Función para generar un formulario dinámico basado en la metadata de la tabla.
     * Si una columna es una clave foránea, genera un select y carga las opciones.
     */
    function generateDynamicForm() {
        let formHtml = '';
        tableConfig.columns.forEach(col => {
            let inputType = 'text';
            if (col.type.includes('date')) inputType = 'date';
            if (col.type.includes('int')) inputType = 'number';
            if (col.type.includes('bool')) inputType = 'checkbox';

            if (col.is_foreign) {
                formHtml += `<label>${col.name}</label><select name="${col.name}" class="form-control"></select>`;
                loadForeignOptions(col.name, col.foreign_table);
            } else {
                formHtml += `<label>${col.name}</label><input type="${inputType}" name="${col.name}" class="form-control">`;
            }
        });
        $('#dynamicForm').html(formHtml);
    }

    /**
     * Función para cargar las opciones de un select con datos de una tabla foránea.
     * @param {string} fieldName - Nombre del campo foráneo.
     * @param {string} tableName - Nombre de la tabla relacionada.
     */
    function loadForeignOptions(fieldName, tableName) {
        $.get(`/get-foreign-data/${tableName}`, function (data) {
            let select = $(`select[name="${fieldName}"]`);
            select.html('<option value="">Seleccione</option>');
            data.forEach(item => {
                select.append(`<option value="${item.id}">${item.name}</option>`);
            });
        });
    }

    $(document).on('click', '#saveButton', function () {
        console.log("Botón de guardar clickeado"); // Verifica que el evento se dispare

        if ($('#form').valid()) { // Valida el formulario antes de enviar
            let method = "POST"; // Método por defecto para crear un nuevo registro
            let url = tableConfig.url; // URL por defecto para crear un nuevo registro

            // Si hay un ID en el formulario, es una actualización
            if (id_form_edit) {
                method = "PUT"; // Cambia el método a PUT para actualizar
                url = tableConfig.updateUrl.replace(':id', id_form_edit); // URL para actualizar
            }

            console.log("Enviando datos a:", url); // Verifica la URL
            console.log("Método:", method); // Verifica el método

            $.ajax({
                data: $('#form').serialize(), // Serializa los datos del formulario
                url: url, // URL para enviar los datos
                type: method, // Método HTTP (POST o PUT)
                dataType: 'json', // Tipo de datos esperado
                success: function () {
                    console.log("Registro guardado correctamente"); // Verifica el éxito
                    $('#form').trigger("reset"); // Limpia el formulario
                    $('#ajaxModel').modal('hide'); // Cierra el modal
                    toastr.success('Registro guardado correctamente.'); // Muestra un mensaje de éxito
                    $('.data-table').DataTable().draw(); // Recarga la tabla
                    location.reload(); // Recarga la página
                },
                error: function (data) {
                    console.log("Error al guardar el registro:", data); // Verifica el error
                    let errors = data.responseJSON.errors;
                    for (let field in errors) {
                        toastr.error(errors[field][0]); // Muestra el primer error de cada campo
                    }
                }
            });
        } else {
            toastr.error('Datos de formulario no válidos'); // Mensaje de error general
        }
    });

    // Evento para abrir el modal de creación de un nuevo registro
    $('#createNewRecord').on("click", function () {
        $('#form')[0].reset();
        $('.modal-title').html("Crear nuevo " + tableConfig.title);
        $('#ajaxModel').modal('show');
    });

    // Evento para abrir el modal de edición de un registro existente
    $('body').on('click', '.editRecord', function () {
        let id = $(this).data('id');
        let editUrl = tableConfig.editUrl.replace(':id', id); // Reemplaza :id con el ID real
        $.get(editUrl, function (data) {
            $('.modal-title').html("Editar " + tableConfig.title);
            $('#ajaxModel').modal('show');
            Object.keys(data).forEach(key => {
                $('[name="' + key + '"]').val(data[key]);
            });
        });
    });

    // Evento para eliminar un registro
    $('body').on('click', '.deleteRecord', function () {
        let id = $(this).data("id");
        let deleteUrl = tableConfig.deleteUrl.replace(':id', id); // Reemplaza :id con el ID real
        if (confirm("¿Confirma borrar el registro?")) {
            $.ajax({
                type: "DELETE",
                url: deleteUrl,
                success: function () {
                    toastr.success('Registro borrado correctamente.');
                    $('.data-table').DataTable().draw(); // Recarga la tabla
                    location.reload(); // Recarga la página
                },
                error: function (data) {
                    toastr.error('Ocurrió un error: ' + data.responseJSON.message);
                }
            });
        }
    });

    // Hace la función loadTableConfig accesible desde fuera del closure
    window.loadTableConfig = loadTableConfig;
})();
