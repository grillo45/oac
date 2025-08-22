<!DOCTYPE html>
{{-- Extiende la plantilla base de AdminLTE --}}
@extends('adminlte::page')

{{-- Define el título de la página --}}
@section('title', 'Dashboard')

{{-- Define el contenido del encabezado de la página --}}
@section('content_header')
    <h1>Resumen del Sistema</h1>
@stop

{{-- Habilita plugins de AdminLTE que necesitas --}}
@section('plugins.select2', true)
@section('plugins.datatables', true)
@section('plugins.BootstrapSwitch', true)

{{-- Sección para estilos CSS adicionales --}}
@section('css')
    <link rel="stylesheet" href="/css/admin_custom.css"/>
    {{-- Livewire Styles (MUY IMPORTANTE para que los componentes Livewire funcionen correctamente) --}}
    @livewireStyles
@stop

{{-- Sección principal del contenido de la página --}}
@section('content')
    {{-- Esto es donde se inyectará el contenido de tus vistas Livewire --}}
    {{ $slot }}
    {{-- Modal global para Livewire UI Modals (si lo estás usando) --}}
    @livewire('livewire-ui-modal')
@stop

{{-- Sección para scripts JavaScript adicionales --}}
@section('js')
    {{--
        ORDEN DE CARGA:
        AdminLTE ya carga jQuery, Bootstrap JS, y los plugins (DataTables, Select2, BootstrapSwitch)
        automáticamente ANTES de este bloque @section('js').

        1. SweetAlert2 (independiente)
        2. Tus funciones personalizadas (funciones.js) - Asegúrate de que initializeMyJqueryPlugins sea GLOBAL.
        3. Bloque de script principal (que inicializa todo con un pequeño retraso y escucha eventos de Livewire)
    --}}

    {{-- 1. SweetAlert2: Sin dependencias de jQuery, puede ir temprano --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- 2. Tus Scripts Personalizados (funciones.js): Cárgalo aquí. Sus funciones se llamarán cuando sea seguro. --}}
    {{-- Asegúrate de que 'initializeMyJqueryPlugins' esté definida en 'funciones.js' como 'window.initializeMyJqueryPlugins = function() { ... }' --}}
    <script src="{{ asset('js/funciones.js') }}"></script>

    {{-- 3. Bloque de Script Principal: Aquí controlamos la ejecución de todo lo que depende de jQuery/plugins. --}}
    <script>
        // Función para inicializar todos los scripts personalizados y plugins de jQuery
        function initializeAllCustomJS() {
            // Verificar que jQuery esté definido. AdminLTE debería haberlo cargado ya.
            if (typeof jQuery === 'undefined' || typeof $.fn === 'undefined' || typeof $.fn.jquery === 'undefined') {
                console.error("initializeAllCustomJS: jQuery NO está completamente definido o cargado. Revisa la carga de AdminLTE.");
                return;
            }
            console.log("jQuery está definido. Versión:", $.fn.jquery);

            // Verificar que los plugins necesarios estén adjuntos a jQuery
            if (typeof $.fn.select2 === 'undefined') {
                console.warn("jQuery.select2 NO está definido. Los Select2 no funcionarán. (Cargado por AdminLTE)");
            }
            if (typeof $.fn.DataTable === 'undefined') { // Corregido a DataTable
                console.warn("jQuery.DataTable NO está definido. Los DataTables no funcionarán. (Cargado por AdminLTE)");
            }
            if (typeof $.fn.bootstrapSwitch === 'undefined') {
                console.warn("jQuery.bootstrapSwitch NO está definido. Los BootstrapSwitch no funcionarán. (Cargado por AdminLTE)");
            }

            // Llama a tu función que inicializa plugins de jQuery de funciones.js
            if (typeof window.initializeMyJqueryPlugins === 'function') {
                window.initializeMyJqueryPlugins();
                console.log("Se llamó a window.initializeMyJqueryPlugins.");
            } else {
                console.warn("initializeMyJqueryPlugins no es una función en window. Revisa funciones.js.");
            }

            // Inicialización de DataTable para la tabla #personas.
            // Solo inicializa si el elemento existe y DataTable está cargado
            if ($('#personas').length && typeof $.fn.DataTable !== 'undefined') {
                if ($.fn.DataTable.isDataTable('#personas')) {
                    $('#personas').DataTable().destroy();
                    console.log("Instancia de DataTable #personas existente destruida antes de re-inicializar.");
                }
                new DataTable('#personas', {
                    language: {
                        search: 'Buscar',
                        info: 'Mostrando páginas _PAGE_ de _PAGES_',
                        infoEmpty: 'No hay registros disponibles',
                        infoFiltered: '(Filtrando de un total de _MAX_ registros)',
                        lengthMenu: 'Mostrando _MENU_ registros por página',
                        zeroRecords: 'No hay registros coincidentes'
                    },
                });
                console.log("DataTable #personas inicializado.");
            } else {
                console.log("Elemento #personas no encontrado o plugin DataTable no cargado. Revisa la carga de AdminLTE.");
            }

            console.log("initializeAllCustomJS ha completado su ejecución.");
        }

        // --- Eventos de SweetAlert2 (independientes de jQuery) ---
        window.addEventListener('show-add-register', event => {
            Swal.fire({ position: "top-end", icon: "success", title: "El Registro ha sido guardado", showConfirmButton: false, timer: 1500 });
        });
        window.addEventListener('show-update-register', event => {
            Swal.fire({ title: "¿Desea Actualizar el Registro?", icon: "warning", showCancelButton: true, confirmButtonColor: "#3085d6", cancelButtonColor: "#d33", confirmButtonText: "Sí, Actualizar!" }).then((result) => { if (result.isConfirmed) { Livewire.dispatch('updateConfirmed'); } });
        });
        window.addEventListener('update-register', event => {
            Swal.fire({ title: "¡Actualizado!", text: "El registro ha sido actualizado.", icon: "success" });
        });
        window.addEventListener('show-delete-confirmation', event => {
            Swal.fire({ title: "¿Desea Eliminar el Registro?", text: "¡No podrá revertir esta operación!", icon: "warning", showCancelButton: true, confirmButtonColor: "#3085d6", cancelButtonColor: "#d33", confirmButtonText: "Sí, Eliminar!" }).then((result) => { if (result.isConfirmed) { Livewire.dispatch('deleteConfirmed'); } });
        });
        window.addEventListener('delete-register', event => {
            Swal.fire({ title: "¡Eliminado!", text: "El registro ha sido eliminado.", icon: "success", showConfirmButton: false });
        });
        window.addEventListener('register-not-found', event => {
            Swal.fire({ icon: "error", title: "No se encontraron coincidencias", text: "Verifique el número de Cédula" });
        });
        window.addEventListener('show-message', event => {
            Swal.fire({ title: "¡Asignado!", text: "El beneficio ha sido asignado.", icon: "success", showConfirmButton: true });
        });

        // Eventos específicos para la gestión de inventario de stock (¡CRUCIALES PARA LOS MODALES!)
        Livewire.on('show-add-stock-modal', () => {
            console.log('Evento Livewire: show-add-stock-modal recibido. Abriendo modalAddStock.');
            $('#modalAddStock').modal('show');
        });
        Livewire.on('hide-add-stock-modal', () => {
            console.log('Evento Livewire: hide-add-stock-modal recibido. Cerrando modalAddStock.');
            $('#modalAddStock').modal('hide');
        });
        Livewire.on('show-subtract-stock-modal', () => {
            console.log('Evento Livewire: show-subtract-stock-modal recibido. Abriendo modalSubtractStock.');
            $('#modalSubtractStock').modal('show');
        });
        Livewire.on('hide-subtract-stock-modal', () => {
            console.log('Evento Livewire: hide-subtract-stock-modal recibido. Cerrando modalSubtractStock.');
            $('#modalSubtractStock').modal('hide');
        });

        // Eventos de SweetAlert para operaciones de stock
        Livewire.on('stock-updated', (event) => {
            console.log('Evento Livewire: stock-updated recibido.', event);
            Swal.fire({ icon: 'success', title: '¡Stock Actualizado!', text: event.message, showConfirmButton: false, timer: 2000 });
        });
        Livewire.on('stock-error', (event) => {
            console.error('Evento Livewire: stock-error recibido.', event);
            Swal.fire({ icon: 'error', title: '¡Error de Stock!', text: event.message, showConfirmButton: true });
        });

        Livewire.hook('message.processed', (message, component) => {
            if (message.response.effects.errors && Object.keys(message.response.effects.errors).length > 0) {
                // No cerrar modales si hay errores de validación
            } else {
                if (component.name === 'gestionar-inventario-beneficios') {
                    if (message.updateQueue[0].method === 'addStock' || message.updateQueue[0].method === 'subtractStock') {
                        // No es necesario cerrar aquí, ya lo hacen los eventos 'hide-*-modal'
                    }
                }
            }
        });

        // --- Escuchadores de eventos para la inicialización controlada ---
        document.addEventListener('DOMContentLoaded', () => {
            console.log("DOMContentLoaded disparado. Esperando un momento para asegurar que AdminLTE haya cargado sus plugins.");
            setTimeout(() => {
                initializeAllCustomJS();
            }, 200);
        });

        document.addEventListener('livewire:navigated', () => {
            console.log("Evento 'livewire:navigated' disparado. Re-inicializando scripts con retraso.");
            setTimeout(() => {
                initializeAllCustomJS();
            }, 200);
        });

        document.addEventListener('livewire:initialized', () => {
            console.log("Evento 'livewire:initialized' disparado. Intentando initializeAllCustomJS con retraso.");
            setTimeout(() => {
                initializeAllCustomJS();
            }, 200);
        });

        // Función global para convertir a mayúsculas
        function mayus(e) {
            e.value = e.value.toUpperCase();
        }

        // ====================================================================
        // NUEVA LÓGICA PARA EL BOTÓN DE CAMBIO DE TEMA DE ADMINLTE
        // ====================================================================

        // Función para alternar el modo oscuro de AdminLTE
        function toggleAdminLTEDarkMode() {
            const body = document.body;
            const isDarkMode = body.classList.contains('dark-mode');

            if (isDarkMode) {
                body.classList.remove('dark-mode');
                localStorage.setItem('adminlte_theme', 'light');
                console.log('Cambiando a tema claro de AdminLTE.');
            } else {
                body.classList.add('dark-mode');
                localStorage.setItem('adminlte_theme', 'dark');
                console.log('Cambiando a tema oscuro de AdminLTE.');
            }
            // Disparar un evento para que Livewire pueda reaccionar si es necesario
            Livewire.dispatch('theme-changed');
        }

        // Aplicar el tema guardado al cargar la página
        document.addEventListener('DOMContentLoaded', () => {
            const savedTheme = localStorage.getItem('adminlte_theme');
            const body = document.body;

            if (savedTheme === 'dark') {
                body.classList.add('dark-mode');
            } else if (savedTheme === 'light') {
                body.classList.remove('dark-mode');
            } else {
                // Si no hay preferencia guardada, usa la configuración por defecto de AdminLTE
                // (que se controla desde config/adminlte.php)
                // Opcional: Si quieres que el tema por defecto sea el del sistema operativo
                // if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
                //     body.classList.add('dark-mode');
                // }
            }

            // Añadir el botón de toggle al navbar de AdminLTE
            // Busca el elemento donde quieres insertar el botón (ej. al lado de los iconos de fullscreen o notificaciones)
            const navbarRight = document.querySelector('.navbar-nav.ml-auto'); // Clases comunes para el lado derecho del navbar
            if (navbarRight) {
                const themeToggleButton = document.createElement('li');
                themeToggleButton.classList.add('nav-item');
                themeToggleButton.innerHTML = `
                    <a class="nav-link" href="#" onclick="toggleAdminLTEDarkMode()">
                        <i class="fas fa-adjust"></i> <!-- Icono de ajuste para alternar tema -->
                    </a>
                `;
                navbarRight.prepend(themeToggleButton); // Añadir al principio del lado derecho
            } else {
                console.warn("No se encontró el elemento '.navbar-nav.ml-auto' para insertar el botón de tema.");
            }
        });

    </script>
    {{-- Livewire Scripts (MUY IMPORTANTE) --}}
    @livewireScripts
@stop
