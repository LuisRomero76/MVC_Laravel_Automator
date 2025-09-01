import sys
import os
import subprocess
import psycopg2
from PyQt6.QtWidgets import QDialog
from PyQt6.QtWidgets import (
    QApplication, QWidget, QLabel, QLineEdit, QPushButton, QVBoxLayout, QFormLayout, QMessageBox, QRadioButton, QCheckBox, QScrollArea, QGridLayout
)
from PyQt6.QtGui import QFont

LARAVEL_PATH = r'C:\xampp\htdocs\Laravel'

def get_display_column(cursor, table_name):
    # Obtener todas las columnas de la tabla
    cursor.execute(f"""
        SELECT column_name 
        FROM information_schema.columns 
        WHERE table_name = '{table_name}';
    """)
    columns = [row[0] for row in cursor.fetchall()]

    # Obtener la clave primaria (aunque se llame id_tabla)
    cursor.execute(f"""
        SELECT column_name
        FROM information_schema.key_column_usage
        WHERE table_name = '{table_name}' 
        AND table_schema = 'public'
        AND constraint_name LIKE 'pk_%';
    """)
    primary_key_result = cursor.fetchone()
    primary_key = primary_key_result[0] if primary_key_result else "id"

    # Identificar columnas foráneas (explícitas e implícitas)
    cursor.execute(f"""
        SELECT kcu.column_name
        FROM information_schema.key_column_usage AS kcu
        JOIN information_schema.constraint_column_usage AS ccu
        ON kcu.constraint_name = ccu.constraint_name
        WHERE kcu.table_name = '{table_name}'
        AND kcu.table_schema = 'public';
    """)
    foreign_keys = {row[0] for row in cursor.fetchall()}
    
    # Agregar columnas que empiezan con id_ como foráneas (excepto si es la PK)
    foreign_keys.update(
        col for col in columns 
        if col.startswith('id_') 
        and col != primary_key
    )

    # 1. Buscar primero columnas que comienzan con 'nombre'
    nombre_columns = [col for col in columns if col.startswith('nombre')]
    if nombre_columns:
        return nombre_columns[0]  # Devuelve la primera que encuentre

    # 2. Buscar cualquier columna que no sea foránea
    for column in columns:
        if column not in foreign_keys and column != primary_key:
            return column

    # 3. Si todo falla, usar la clave primaria
    return primary_key

class ColumnSelectionDialog(QDialog):  # Cambia QWidget por QDialog
    def __init__(self, table_name, columns):
        super().__init__()
        self.setWindowTitle(f"Seleccionar columna para {table_name}")
        self.setGeometry(200, 200, 400, 300)
        
        layout = QVBoxLayout()
        self.label = QLabel(f"Seleccione la columna a mostrar para la tabla {table_name}:")
        layout.addWidget(self.label)
        
        self.column_buttons = []
        for column in columns:
            btn = QRadioButton(column)
            self.column_buttons.append(btn)
            layout.addWidget(btn)
        
        if self.column_buttons:
            self.column_buttons[0].setChecked(True)
        
        self.ok_button = QPushButton("Aceptar")
        self.ok_button.clicked.connect(self.accept)
        layout.addWidget(self.ok_button)
        
        self.setLayout(layout)
        self.selected_column = None
    
    def accept(self):
        for btn in self.column_buttons:
            if btn.isChecked():
                self.selected_column = btn.text()
                break
        super().accept()
        
        
class LoginWindow(QWidget):
    def __init__(self):
        super().__init__()
        self.setWindowTitle("Login")
        self.setGeometry(100, 100, 350, 250)
        
        layout = QVBoxLayout()
        
        self.username_input = QLineEdit(self)
        self.password_input = QLineEdit(self)
        self.password_input.setEchoMode(QLineEdit.EchoMode.Password)
        self.login_button = QPushButton("Iniciar Sesión", self)
        self.login_button.clicked.connect(self.check_login)

        self.username_input.setPlaceholderText("Ingrese su usuario")
        self.password_input.setPlaceholderText("Ingrese su contraseña")
        
        layout.addWidget(QLabel("Usuario:"))
        layout.addWidget(self.username_input)
        layout.addWidget(QLabel("Contraseña:"))
        layout.addWidget(self.password_input)
        layout.addWidget(self.login_button)
        
        self.setStyleSheet("""
            QWidget {
                background-color: #f0f0f0;
                color: #333;
            }
            QLabel {
                font-size: 14px;
                color: #333;
            }
            QLineEdit {
                font-size: 14px;
                padding: 5px;
                color: #333;
            }
            QPushButton {
                font-size: 14px;
                background-color: #5cb85c;
                color: white;
                padding: 8px;
                border-radius: 5px;
                color: #333;
            }
            QPushButton:hover {
                background-color: #4cae4c;
            }
        """)

        self.setLayout(layout)

    def check_login(self):
        username = self.username_input.text()
        password = self.password_input.text()
        if username == "admin" and password == "1234":
            self.accept_login()
        else:
            QMessageBox.warning(self, "Error", "Usuario o contraseña incorrectos")
    
    def accept_login(self):
        self.close()
        self.dashboard = DashboardWindow()
        self.dashboard.show()

class DashboardWindow(QWidget):
    def __init__(self):
        super().__init__()
        self.setWindowTitle("Dashboard")
        self.setGeometry(100, 100, 550, 600)
        
        layout = QFormLayout()
        
        self.dbname_input = QLineEdit(self)
        self.user_input = QLineEdit(self)
        self.password_input = QLineEdit(self)
        self.password_input.setEchoMode(QLineEdit.EchoMode.Password)
        self.host_input = QLineEdit(self)
        self.port_input = QLineEdit(self)
        self.project_name_input = QLineEdit(self)
        
        self.connect_button = QPushButton("Conectar a PostgreSQL", self)
        self.connect_button.clicked.connect(self.connect_to_db)
        
        self.create_project_button = QPushButton("Crear Proyecto", self)
        self.create_project_button.clicked.connect(self.create_laravel_project)
        
        self.view_project_button = QPushButton("Ver Proyecto", self)
        self.view_project_button.clicked.connect(self.view_laravel_project)
        
        self.scroll = QScrollArea()
        self.tables_widget = QWidget()
        self.tables_layout = QGridLayout()
        self.tables_widget.setLayout(self.tables_layout)
        self.scroll.setWidget(self.tables_widget)
        self.scroll.setWidgetResizable(True)
        
        # Botones para seleccionar/deseleccionar todas las tablas
        self.select_all_button = QPushButton("Seleccionar todas", self)
        self.select_all_button.clicked.connect(self.select_all_tables)
        
        self.deselect_all_button = QPushButton("Deseleccionar todas", self)
        self.deselect_all_button.clicked.connect(self.deselect_all_tables)
        
        self.generate_mvc_button = QPushButton("Generar MVC para las tablas seleccionadas", self)
        self.generate_mvc_button.clicked.connect(self.generate_mvc)
        
        layout.addRow(QLabel("<b>Datos de la Base de Datos</b>"))
        layout.addRow("DB Name:", self.dbname_input)
        layout.addRow("Usuario:", self.user_input)
        layout.addRow("Contraseña:", self.password_input)
        layout.addRow("Host:", self.host_input)
        layout.addRow("Puerto:", self.port_input)
        layout.addRow(self.connect_button)
        layout.addRow(QLabel("<b>Proyecto Laravel</b>"))
        layout.addRow("Nombre Proyecto:", self.project_name_input)
        layout.addRow(self.create_project_button, self.view_project_button)
        layout.addRow(QLabel("<b>Tablas disponibles</b>"))
        layout.addRow(self.select_all_button, self.deselect_all_button)  # Nuevos botones
        layout.addRow(self.scroll)
        layout.addRow(self.generate_mvc_button)
        
        self.setStyleSheet("""
            QWidget {
                background-color: #ffffff;
                color: #333;
            }
            QLabel {
                font-size: 14px;
                color: #333;
            }
            QLineEdit {
                font-size: 14px;
                padding: 5px;
                border: 1px solid #ccc;
                border-radius: 4px;
                color: #333;
            }
            QPushButton {
                font-size: 14px;
                padding: 8px;
                border-radius: 5px;
                background-color: #0275d8;
                color: white;
            }
            QPushButton:hover {
                background-color: #025aa5;
            }
            QPushButton[text="Seleccionar todas"] {
                background-color: #5cb85c;
            }
            QPushButton[text="Seleccionar todas"]:hover {
                background-color: #4cae4c;
            }
            QPushButton[text="Deseleccionar todas"] {
                background-color: #d9534f;
            }
            QPushButton[text="Deseleccionar todas"]:hover {
                background-color: #c9302c;
            }
        """)

        self.setLayout(layout)
        self.table_checkboxes = {}
    
    def select_all_tables(self):
        """Selecciona todas las tablas mostradas en la interfaz"""
        for checkbox in self.table_checkboxes.values():
            checkbox.setChecked(True)
    
    def deselect_all_tables(self):
        """Deselecciona todas las tablas mostradas en la interfaz"""
        for checkbox in self.table_checkboxes.values():
            checkbox.setChecked(False)
    
    def connect_to_db(self):
        try:
            self.conn = psycopg2.connect(
                dbname=self.dbname_input.text(),
                user=self.user_input.text(),
                password=self.password_input.text(),
                host=self.host_input.text(),
                port=self.port_input.text()
            )
            QMessageBox.information(self, "Éxito", "Conexión a PostgreSQL exitosa")
        except Exception as e:
            QMessageBox.critical(self, "Error", f"Fallo en la conexión: {e}")
    
    def create_laravel_project(self):
        project_name = self.project_name_input.text().strip()
        if not project_name:
            QMessageBox.warning(self, "Error", "Debe ingresar un nombre para el proyecto.")
            return

        full_project_path = os.path.join(LARAVEL_PATH, project_name)
        if os.path.exists(full_project_path):
            QMessageBox.warning(self, "Error", f"El proyecto '{project_name}' ya existe.")
            return

        try:
            subprocess.run(f"composer create-project --prefer-dist laravel/laravel:11.x {full_project_path}", shell=True, check=True)

            # Cambiar al directorio del proyecto
            os.chdir(full_project_path)

            # Instalar DataTables para Laravel
            try: 
                subprocess.run("composer require yajra/laravel-datatables-oracle", shell=True, check=True, cwd=full_project_path)
                subprocess.run("php artisan vendor:publish --provider=\"Yajra\DataTables\DataTablesServiceProvider\"", shell=True, check=True, cwd=full_project_path)
            except subprocess.CalledProcessError as e:
                QMessageBox.warning(self, "Advertencia", f"No se pudo instalar DataTables: {e}")
            
            
            # Modificar archivo .env para configurar la base de datos
            env_path = os.path.join(full_project_path, '.env')
            with open(env_path, 'a') as env_file:
                env_file.write(f"\nDB_CONNECTION=pgsql\n")
                env_file.write(f"DB_HOST={self.host_input.text()}\n")
                env_file.write(f"DB_PORT={self.port_input.text()}\n")
                env_file.write(f"DB_DATABASE={self.dbname_input.text()}\n")
                env_file.write(f"DB_USERNAME={self.user_input.text()}\n")
                env_file.write(f"DB_PASSWORD={self.password_input.text()}\n")

            # Crear la carpeta public/js si no existe
            js_folder = os.path.join(full_project_path, "public", "js")
            os.makedirs(js_folder, exist_ok=True)

            # Ruta del archivo crud.js
            crud_js_path = os.path.join(js_folder, "crud.js")

            # Contenido del archivo crud.js
            crud_js_content = """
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
"""
            # Escribir el contenido en el archivo crud.js
            with open(crud_js_path, "w", encoding="utf-8") as js_file:
                js_file.write(crud_js_content)

            QMessageBox.information(self, "Éxito", f"Proyecto Laravel '{project_name}' creado y configurado con éxito")

            self.list_tables()
        except subprocess.CalledProcessError as e:
            QMessageBox.critical(self, "Error", f"Error al crear el proyecto: {e}")

    def view_laravel_project(self):
        project_name = self.project_name_input.text().strip()
        if not project_name:
            QMessageBox.warning(self, "Error", "Debe ingresar un nombre de proyecto existente.")
            return
        
        full_project_path = os.path.join(LARAVEL_PATH, project_name)
        if not os.path.exists(full_project_path):
            QMessageBox.warning(self, "Error", f"El proyecto '{project_name}' no existe.")
            return

        self.list_tables()
        QMessageBox.information(self, "Éxito", f"Tablas del proyecto '{project_name}' cargadas correctamente.")

    
    def list_tables(self):
        try:
            cursor = self.conn.cursor()
            cursor.execute("SELECT table_name FROM information_schema.tables WHERE table_schema = 'public'")
            tables = cursor.fetchall()
            for i, table in enumerate(tables):
                table_name = table[0]
                checkbox = QCheckBox(table_name)
                self.table_checkboxes[table_name] = checkbox
                self.tables_layout.addWidget(checkbox, i, 0)
        except Exception as e:
            QMessageBox.critical(self, "Error", f"Error al obtener tablas: {e}")
    

    def generate_view(self, table, column_names, primary_key, formatted_foreign_keys, full_project_path, display_columns, all_tables):
        
        # Obtener información detallada de las columnas (nombre, tipo y longitud)
        cursor = self.conn.cursor()
        cursor.execute(f"""
            SELECT column_name, data_type, character_maximum_length 
            FROM information_schema.columns 
            WHERE table_name = '{table}';
        """)
        columns_info = []
        for row in cursor.fetchall():
            col_info = {
                'name': row[0],
                'type': row[1],
                'max_length': row[2] if row[2] else None
            }
            columns_info.append(col_info)

        # Convertir a diccionario para fácil acceso
        columns_dict = {col['name']: col for col in columns_info}
        
        # Identificar las claves foráneas (columnas que empiezan con "id_")
        foreign_keys = [field for field in column_names if field.startswith("id_") and field != primary_key]

        # Excluir la clave primaria de los campos que se mostrarán en el formulario
        form_fields = [field for field in column_names if field != primary_key]

        # Generar los encabezados de la tabla
        table_headers = []
        for field in column_names:
            if field in foreign_keys:  # Si es una clave foránea, usar un nombre más descriptivo
                related_table = field.replace("id_", "")
                table_headers.append(f"<th>{related_table.capitalize()}</th>")
            else:
                table_headers.append(f"<th>{field.capitalize()}</th>")
        table_headers = "".join(table_headers)

        # Generar las columnas para DataTables
        columns = []
        for field in column_names:
            if field in foreign_keys:  # Si es una clave foránea, usar la columna relacionada
                related_table = field.replace("id_", "")
                display_col = display_columns[field]
                columns.append(f"{{ data: '{display_col}_{related_table}', name: '{display_col}_{related_table}' }}")
            else:
                columns.append(f"{{ data: '{field}', name: '{field}' }}")
        columns.append("{ data: 'action', name: 'action', orderable: false, searchable: false }")
        columns = ",\n                        ".join(columns)

        # Generar los campos del formulario
        form_inputs = ""
        for field in form_fields:
            col_info = columns_dict.get(field, {})
            field_type = col_info.get('type', 'text').lower()
            max_length = col_info.get('max_length')

            # Mantener el comportamiento actual para claves foráneas y campos de estado
            if field in formatted_foreign_keys:
                related_table = field.replace("id_", "")
                related_model = related_table.capitalize()
                display_col = display_columns[field]
                form_inputs += f"""
            <div class="mb-3">
                <label for="{field}" class="form-label">{related_table.capitalize()}</label>
                <select class="form-control" id="{field}" name="{field}">
                    <option value="">Seleccione una opción</option>
                    @foreach(${related_table}s as ${related_table})
                        <option value="{{{{ ${related_table}->{field} }}}}">{{{{ ${related_table}->{display_col} }}}}</option>
                    @endforeach
                </select>
            </div>
            """
            elif field.lower() == "estado" or field.endswith("_flag") or field.startswith("estado"):
                form_inputs += f"""
            <div class="mb-3">
                <label for="{field}" class="form-label">{field.capitalize()}</label>
                <select class="form-control" id="{field}" name="{field}">
                    <option value="1">Activo</option>
                    <option value="0">Inactivo</option>
                </select>
            </div>
            """
            elif 'bool' in field_type:
                # Campo booleano - mostramos select con Sí/No
                form_inputs += f"""
            <div class="mb-3">
                <label for="{field}" class="form-label">{field.capitalize()}</label>
                <select class="form-control" id="{field}" name="{field}">
                    <option value="true">Sí</option>
                    <option value="false">No</option>
                </select>
            </div>
            """
            
            else:
                # Generar input basado en el tipo de dato real
                input_type = "text"  # Valor por defecto
                step_attr = ""
                maxlength_attr = f"maxlength='{max_length}'" if max_length else ""

                # Mapear tipos de PostgreSQL a tipos de input HTML
                if 'int' in field_type or 'numeric' in field_type or 'decimal' in field_type or 'serial' in field_type:
                    input_type = "number"
                    maxlength_attr = ""  # No usar maxlength en campos numéricos
                elif 'date' in field_type or 'time' in field_type:
                    input_type = field_type  # Usaremos un tipo más específico después
                    maxlength_attr = ""  # No usar maxlength en campos de fecha/hora
                elif 'text' in field_type or 'varchar' in field_type or 'char' in field_type:
                    input_type = "text"
                elif 'float' in field_type or 'double' in field_type or 'real' in field_type:
                    input_type = "number"
                    step_attr = "step='0.01'"
                    maxlength_attr = ""  # No usar maxlength en campos decimales

                # Casos especiales por nombre de campo (sin importar el tipo)
                if field.endswith("_at") or field.startswith("fecha") or field.startswith("date"):
                    input_type = "date"
                    maxlength_attr = ""
                elif field.startswith("hora") or field.startswith("time"):
                    input_type = "time"
                    maxlength_attr = ""
                elif field.startswith("numero") or field.startswith("costo") or field.startswith("precio"):
                    input_type = "number"
                    maxlength_attr = ""
                elif field.endswith("email") or "@" in field:
                    input_type = "email"

                # Ajustar tipos específicos de fecha/hora
                if input_type == "date":
                    if 'time' in field_type or 'timestamp' in field_type:
                        input_type = "datetime-local"
                    elif 'date' in field_type:
                        input_type = "date"

                # Generar el input correspondiente
                form_inputs += f"""
            <div class="mb-3">
                <label for="{field}" class="form-label">{field.capitalize()}</label>
                <input type="{input_type}" class="form-control" id="{field}" name="{field}" {step_attr} {maxlength_attr}>
            </div>
            """

        # Generar el menú lateral con todas las tablas
        menu_items = ""
        for t in all_tables:
            active_class = "active" if t == table else ""
            # ...existing code...
            menu_items += f"""<a class="list-group-item {active_class}" href="{{{{ url('{t}') }}}}">{t.capitalize()}</a>\n"""
            # ...existing code...

        # Plantilla de la vista con menú incorporado
        view_template = f"""<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{{{ csrf_token() }}}}">
    <title>Lista de {table.capitalize()}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <style>
        body {{
            display: flex;
            min-height: 100vh;
        }}
        .sidebar {{
            width: 250px;
            background-color: #f8f9fa;
            padding: 20px;
            border-right: 1px solid #dee2e6;
        }}
        .main-content {{
            flex: 1;
            padding: 20px;
        }}
        .list-group-item {{
            margin-bottom: 5px;
            border-radius: 5px;
        }}
        .list-group-item.active {{
            background-color: #0d6efd;
            border-color: #0d6efd;
        }}
    </style>
</head>
<body>
    <div class="sidebar">
        <h4 class="mb-4">Menú</h4>
        <div class="list-group">
            {menu_items}
        </div>
    </div>

    <div class="main-content">
        <div class="container mt-4">
            <h2 class="mb-4">Lista de {table.capitalize()}</h2>
            <button id="createNewRecord" class="mb-3 btn btn-primary">Crear Nuevo {table.capitalize()}</button>
            <table id="{table}Table" class="table table-striped">
                <thead>
                    <tr>
                        {table_headers}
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
                            <input type="hidden" name="{primary_key}" id="{primary_key}">
                            {form_inputs}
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
        let tableConfig = {{
            url: "{{{{ route('{table}.store') }}}}",
            editUrl: "{{{{ route('{table}.edit', ['id' => ':id']) }}}}",
            deleteUrl: "{{{{ route('{table}.delete', ['id' => ':id']) }}}}",
            updateUrl: "{{{{ route('{table}.update', ['id' => ':id']) }}}}"
        }};

        // Variable global para almacenar el ID del registro que se está editando
        let id_form_edit = null;
    </script>

    <!-- Carga crud.js después de definir tableConfig -->
    <script src="{{{{ asset('js/crud.js') }}}}"></script>

    <!-- Inicializa DataTables -->
    <script>
        $(document).ready(function () {{
            $('#{table}Table').DataTable({{
                processing: true,
                serverSide: true,
                ajax: "{{{{ route('{table}.get') }}}}",
                columns: [
                    {columns}
                ]
            }});

            // Asignar el ID del registro al hacer clic en el botón "Editar"
            $(document).on('click', '.editRecord', function () {{
                id_form_edit = $(this).data('id'); // Guardar el ID en la variable global
            }});
        }});
    </script>
</body>
</html>
"""

        # Guardar la vista en la carpeta resources/views/{table}
        vista_folder_path = os.path.join(full_project_path, "resources", "views", table)
        os.makedirs(vista_folder_path, exist_ok=True)
        vista_file_path = os.path.join(vista_folder_path, "index.blade.php")
        with open(vista_file_path, "w", encoding="utf-8") as vista_file:
            vista_file.write(view_template)

    def generate_mvc(self):
        selected_tables = [table for table, checkbox in self.table_checkboxes.items() if checkbox.isChecked()]
        project_name = self.project_name_input.text().strip()

        if not selected_tables:
            QMessageBox.warning(self, "Error", "Debe seleccionar al menos una tabla.")
            return

        full_project_path = os.path.join(LARAVEL_PATH, project_name)

        for table in selected_tables:
            try:
                conn = psycopg2.connect(
                    dbname=self.dbname_input.text(),
                    user=self.user_input.text(),
                    password=self.password_input.text(),
                    host=self.host_input.text(),
                    port=self.port_input.text()
                )
                cursor = conn.cursor()

                # Obtener información de la tabla principal
                cursor.execute(f"""
                    SELECT column_name
                    FROM information_schema.columns
                    WHERE table_name = '{table}';
                """)
                column_names = [row[0] for row in cursor.fetchall()]

                # Obtener claves foráneas
                cursor.execute(f"""
                    SELECT kcu.column_name, ccu.table_name AS referenced_table
                    FROM information_schema.key_column_usage AS kcu
                    JOIN information_schema.constraint_column_usage AS ccu
                    ON kcu.constraint_name = ccu.constraint_name
                    WHERE kcu.table_name = '{table}' AND kcu.table_schema = 'public';
                """)
                foreign_keys = cursor.fetchall()

                # Obtener la llave primaria
                cursor.execute(f"""
                    SELECT column_name
                    FROM information_schema.key_column_usage
                    WHERE table_name = '{table}' AND table_schema = 'public'
                    AND constraint_name LIKE 'pk_%';
                """)
                primary_key_result = cursor.fetchone()
                primary_key = primary_key_result[0] if primary_key_result else "id"

                # Procesar claves foráneas
                formatted_foreign_keys = {}
                display_columns = {}

                for fk_column, fk_table in foreign_keys:
                    # Verificar que la columna foránea exista en la tabla
                    if fk_column not in column_names:
                        continue

                    formatted_fk_table = fk_table.replace("id_", "").capitalize()
                    formatted_foreign_keys[fk_column] = formatted_fk_table

                    # Obtener columnas de la tabla foránea
                    cursor.execute(f"""
                        SELECT column_name 
                        FROM information_schema.columns 
                        WHERE table_name = '{fk_table}';
                    """)
                    fk_columns = [row[0] for row in cursor.fetchall()]
                    
                    # Buscar columnas que empiecen con 'nombre'
                    nombre_columns = [col for col in fk_columns if col.startswith('nombre')]

                    if nombre_columns:
                        # Si tiene columna 'nombre', usar la primera encontrada
                        display_columns[fk_column] = nombre_columns[0]
                    else:
                        # Si NO tiene columna 'nombre', mostrar diálogo para selección
                        dialog = ColumnSelectionDialog(fk_table, fk_columns)
                        if dialog.exec() == QDialog.DialogCode.Accepted:
                            display_columns[fk_column] = dialog.selected_column
                        else:
                            # Si el usuario cancela, usar la primera columna que no sea clave primaria
                            cursor.execute(f"""
                                SELECT column_name
                                FROM information_schema.columns
                                WHERE table_name = '{fk_table}'
                                AND column_name NOT LIKE 'id%'
                                LIMIT 1;
                            """)
                            default_col = cursor.fetchone()
                            display_columns[fk_column] = default_col[0] if default_col else 'id'

                # Evitar incluir la tabla principal como llave foránea
                if table in formatted_foreign_keys:
                    del formatted_foreign_keys[table]
                    if table in display_columns:
                        del display_columns[table]

                 # Generar el modelo
                model_path = os.path.join(full_project_path, "app", "Models", f"{table.capitalize()}.php")
                try:
                    with open(model_path, "w", encoding="utf-8") as model_file:
                        model_file.write(f"""<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
""")

                        # Si hay claves foráneas, agregar las importaciones necesarias
                        if formatted_foreign_keys:
                            for _, formatted_fk in formatted_foreign_keys.items():
                                if formatted_fk != table.capitalize():  # Evitar duplicar la tabla principal
                                    model_file.write(f"use App\\Models\\{formatted_fk};\n")

                        model_file.write(f"""
class {table.capitalize()} extends Model
{{
    use HasFactory;

    protected $table = '{table}';
    public $timestamps = false;

    protected $primaryKey = '{primary_key}';

    protected $fillable = [
""")

                        # Agregar las columnas al $fillable, excluyendo la clave primaria si es autoincremental
                        for column_name in column_names:
                            if column_name != primary_key:  # Excluir la clave primaria si es autoincremental
                                model_file.write(f"        '{column_name}',\n")

                        model_file.write(f"""    ];
""")

                        # Si hay claves foráneas, agregar las relaciones
                        if formatted_foreign_keys:
                            for original_fk, formatted_fk in formatted_foreign_keys.items():
                                if formatted_fk != table.capitalize():  # Evitar duplicar la tabla principal
                                    model_file.write(f"""
                                                 
    // Relaciones
    
    public function {formatted_fk.lower()}()
    {{
        return $this->belongsTo({formatted_fk}::class, '{original_fk}');
    }}
""")

                        model_file.write("}\n")

                except Exception as e:
                    QMessageBox.critical(self, "Error", f"No se pudo generar el modelo para {table}: {e}")
                    continue

                if formatted_foreign_keys:
                    # Hay claves foráneas, genera el código con compact()
                    foreign_keys_code = ""
                    compact_vars = []
                    for fk_table, formatted_fk in formatted_foreign_keys.items():
                        if formatted_fk != table.capitalize():  # Evitar duplicar la tabla principal
                            foreign_keys_code += f"        ${fk_table.replace('id_', '')}s = {formatted_fk}::all();\n"
                            compact_vars.append(f"'{fk_table.replace('id_', '')}s'")
                    if compact_vars:
                        compact_code = f", compact({', '.join(compact_vars)})"
                    else:
                        compact_code = ""  # Asegurar que compact() no sea vacío
                    index_code = f"{foreign_keys_code}        return view('{table}.index'{compact_code});"
                else:
                    # No hay claves foráneas, genera el código sin compact()
                    index_code = f"        return view('{table}.index');"


                # Generar el controlador
                controller_path = os.path.join(full_project_path, "app", "Http", "Controllers", f"{table.capitalize()}Controller.php")
                subprocess.run(["php", "artisan", "make:controller", f"{table.capitalize()}Controller", "--resource"], 
                              check=True, cwd=full_project_path)


                # Modificar el controlador
                try:
                    with open(controller_path, "w", encoding="utf-8") as controller_file:
                        controller_file.write(f"""<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{table.capitalize()};""")

                        # Recorrer las claves foráneas y agregarlas dinámicamente con el formato correcto
                        unique_imports = set()
                        for original_fk, formatted_fk in formatted_foreign_keys.items():
                            if formatted_fk != table.capitalize():  # Evitar repetir la tabla principal
                                unique_imports.add(f"App\\Models\\{formatted_fk};")

                        # Escribir las importaciones sin duplicados
                        for import_line in sorted(unique_imports):
                            controller_file.write(f"\nuse {import_line}")

                        controller_file.write(f"""

class {table.capitalize()}Controller extends Controller
{{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {{
{index_code}       
    }}
""")
            
                        # Generar la función get{table} para DataTables
                        controller_file.write(f"""
    /**
     * Obtener los datos para DataTables.
     */
    public function get{table.capitalize()}(Request $request)
    {{
        $draw = $request->input('draw');
        $start = $request->input('start');
        $length = $request->input('length');
        $search = $request->input('search.value');
        $orderColumn = $request->input('order.0.column');
        $orderDir = $request->input('order.0.dir');

        // Columnas de la tabla
        $columns = [""")
            
                        # Agregar las columnas de la tabla
                        for column_name in column_names:
                            controller_file.write(f"'{table}.{column_name}', ")

                        # Si hay claves foráneas, agregar las columnas de las tablas foráneas
                        if formatted_foreign_keys:
                            for fk_column, fk_table in formatted_foreign_keys.items():
                                if fk_table != table.capitalize():
                                    display_col = display_columns[fk_column]
                                    controller_file.write(f"'{fk_table.lower()}.{display_col}', ")

                        controller_file.write(f"""];

        // Iniciar la consulta
        $query = {table.capitalize()}::query()""")
            
                        # Si hay claves foráneas, agregar los joins dinámicamente
                        if formatted_foreign_keys:
                            for fk_column, fk_table in formatted_foreign_keys.items():
                                if fk_table != table.capitalize():
                                    controller_file.write(f"\n            ->join('{fk_table.lower()}', '{table}.{fk_column}', '=', '{fk_table.lower()}.{fk_column}')")

                        controller_file.write(f"""->select('{table}.*'""")

                        # Si hay claves foráneas, agregar los selects dinámicamente
                        if formatted_foreign_keys:
                            for fk_column, fk_table in formatted_foreign_keys.items():
                                if fk_table != table.capitalize():
                                    display_col = display_columns[fk_column]
                                    controller_file.write(f", '{fk_table.lower()}.{display_col} as {display_col}_{fk_column.replace('id_', '').lower()}'")

                        controller_file.write(f""");

        // Búsqueda global
        if (!empty($search)) {{
            $query->where(function ($q) use ($search, $columns) {{
                foreach ($columns as $column) {{
                    $q->orWhere($column, 'like', '%' . $search . '%');
                }}
            }});
        }}

        // Ordenamiento
        if (isset($orderColumn)) {{
            $query->orderBy($columns[$orderColumn], $orderDir);
        }}

        // Contar registros totales y filtrados
        $recordsTotal = {table.capitalize()}::count();
        $recordsFiltered = $query->count();

        // Paginación
        $data = $query->offset($start)->limit($length)->get();

        // Formatear los datos para la respuesta JSON
        $formattedData = [];
        foreach ($data as $item) {{
            $row = [""")
            
                        # Agregar las columnas de la tabla
                        for column_name in column_names:
                            controller_file.write(f"'{column_name}' => $item->{column_name}, ")
    
                        # Si hay claves foráneas, agregar las columnas de las tablas foráneas
                        if formatted_foreign_keys:
                            for fk_column, fk_table in formatted_foreign_keys.items():
                                if fk_table != table.capitalize():
                                    display_col = display_columns[fk_column]
                                    controller_file.write(f"'{display_col}_{fk_column.replace('id_', '').lower()}' => $item->{display_col}_{fk_column.replace('id_', '').lower()}, ")
    
                        controller_file.write(f"""];
            $row['action'] = '
                <button class="btn btn-sm btn-primary editRecord" data-id="' . $item->{primary_key} . '">Editar</button>
                <button class="btn btn-sm btn-danger deleteRecord" data-id="' . $item->{primary_key} . '">Eliminar</button>
            ';
            $formattedData[] = $row;
        }}

        // Retornar la respuesta JSON
        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $formattedData,
        ]);
    }}

    /**
     * Almacenar un nuevo registro.
     */
    public function store(Request $request)
    {{
        try {{
            $request->validate([""")
            
                        # Agregar las validaciones dinámicamente, excluyendo la clave primaria
                        for column_name in column_names:
                            if column_name != primary_key:  # Excluir la clave primaria
                                controller_file.write(f"'{column_name}' => 'required|string|max:255', ")

                        controller_file.write(f"""]);

            {table.capitalize()}::create($request->all());

            return response()->json(['success' => 'Registro creado correctamente.']);
        }} catch (\Exception $e) {{
            return response()->json(['error' => $e->getMessage()], 500);
        }}
    }}

    /**
     * Actualizar un registro existente.
     */
    public function update(Request $request, $id)
    {{
        $request->validate([""")
            
                        # Agregar las validaciones dinámicamente, excluyendo la clave primaria
                        for column_name in column_names:
                            if column_name != primary_key:  # Excluir la clave primaria
                                controller_file.write(f"'{column_name}' => 'required|string|max:255', ")

                        controller_file.write(f"""]);

        ${table.lower()} = {table.capitalize()}::findOrFail($id);
        ${table.lower()}->update($request->all());

        return response()->json(['success' => 'Registro actualizado correctamente.']);
    }}

    /**
     * Obtener un registro para editar.
     */
    public function edit($id)
    {{
        ${table.lower()} = {table.capitalize()}::findOrFail($id);
        return response()->json(${table.lower()});
    }}

    /**
     * Eliminar un registro.
     */
    public function destroy($id)
    {{
        ${table.lower()} = {table.capitalize()}::findOrFail($id);
        ${table.lower()}->delete();
        return response()->json(['success' => 'Registro eliminado correctamente.']);
    }}
}}
""")

                except Exception as e:
                    QMessageBox.critical(self, "Error", f"No se pudo modificar el controlador para {table}: {e}")
                    continue

            except subprocess.CalledProcessError as e:
                QMessageBox.critical(self, "Error", f"No se pudo generar el controlador para {table}: {e}")
                continue

            # Generar la vista
            self.generate_view(table, column_names, primary_key, formatted_foreign_keys, full_project_path, display_columns, selected_tables)

            # Generar las rutas de manera personalizada
            rutas_php = f"""
Route::get('/{table}', [{table.capitalize()}Controller::class, 'index'])->name('{table}.index');
Route::get('/{table}/get', [{table.capitalize()}Controller::class, 'get{table.capitalize()}'])->name('{table}.get');
Route::post('/{table}/store', [{table.capitalize()}Controller::class, 'store'])->name('{table}.store');
Route::get('/{table}/edit/{{id}}', [{table.capitalize()}Controller::class, 'edit'])->name('{table}.edit');
Route::put('/{table}/update/{{id}}', [{table.capitalize()}Controller::class, 'update'])->name('{table}.update');
Route::delete('/{table}/delete/{{id}}', [{table.capitalize()}Controller::class, 'destroy'])->name('{table}.delete');
"""
            rutas_file_path = os.path.join(full_project_path, "routes", "web.php")

            try:
                # Leer el contenido actual del archivo web.php
                with open(rutas_file_path, "r", encoding="utf-8") as rutas_file:
                    rutas_lines = rutas_file.readlines()

                # Verificar si ya existe la línea de importación
                controller_import = f"use App\\Http\\Controllers\\{table.capitalize()}Controller;"
                if controller_import not in rutas_lines:
                    rutas_lines.insert(1, controller_import + "\n")  # Insertar después de `<?php`

                # Agregar la ruta si no existe
                if rutas_php not in rutas_lines:
                    rutas_lines.append(rutas_php + "\n")

                # Guardar las modificaciones en el archivo web.php
                with open(rutas_file_path, "w", encoding="utf-8") as rutas_file:
                    rutas_file.writelines(rutas_lines)

            except Exception as e:
                QMessageBox.critical(self, "Error", f"No se pudo modificar las rutas para {table}: {e}")
                continue

        QMessageBox.information(self, "Éxito", "Modelos, controladores, vistas y rutas generados correctamente.")




if __name__ == "__main__":
    app = QApplication(sys.argv)
    login = LoginWindow()
    login.show()
    sys.exit(app.exec())
