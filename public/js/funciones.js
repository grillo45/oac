/* FUNCIONES GLOBALES JS PERSONALIZADAS DEL SISTEMA */

// Define una función para inicializar todos tus plugins de jQuery.
// Esto permite que el código sea llamado de forma controlada una vez que jQuery esté listo.
window.initializeMyJqueryPlugins = function() {
    console.log("Ejecutando initializeMyJqueryPlugins desde funciones.js...");

    // Activa los tooltips de Bootstrap
    // No suelen requerir "destrucción" explícita, pero verificamos que el plugin exista.
    if (typeof $.fn.tooltip !== 'undefined') {
        $('[data-toggle="tooltip"]').tooltip();
        console.log("Tooltips de Bootstrap inicializados.");
    } else {
        console.warn("Plugin jQuery.tooltip (Bootstrap JS) no disponible.");
    }

    // Activa el Switch de Bootstrap
    // Es crucial evitar re-inicializar Bootstrap Switch en el mismo elemento.
    // Usamos un atributo de datos para marcar los elementos ya inicializados y evitar el error "Component already initialized".
    if (typeof $.fn.bootstrapSwitch !== 'undefined') {
        $("[name='roles[]']").each(function() {
            if (!$(this).data('bootstrap-switch-initialized')) {
                $(this).bootstrapSwitch();
                $(this).data('bootstrap-switch-initialized', true); // Marca como inicializado
                console.log("Bootstrap Switch inicializado para:", this);
            } else {
                console.log("Bootstrap Switch ya estaba inicializado para:", this);
            }
        });
    } else {
        console.warn("Plugin jQuery.bootstrapSwitch no disponible.");
    }

    // Activa el select2 global
    // Para Select2, si Livewire re-renderiza el elemento, la instancia anterior
    // DEBE ser destruida antes de re-inicializar para evitar errores como "Cannot read properties of undefined".
    // Esto es una limpieza necesaria para el plugin, no una "destrucción" de tu aplicación.
    if (typeof $.fn.select2 !== 'undefined') {
        $('select').each(function() {
            // Verifica si Select2 ya está inicializado en este elemento
            if ($(this).data('select2')) {
                $(this).select2('destroy'); // Limpia la instancia existente
                console.log("Select2 existente limpiado para:", this);
            }
            $(this).select2(); // Re-inicializa Select2
            console.log("Select2 inicializado para:", this);
        });
    } else {
        console.warn("Plugin jQuery.select2 no disponible.");
    }

    console.log("Funciones de jQuery personalizadas completadas desde funciones.js.");
};

// **IMPORTANTE:** No hay llamadas a $(function(){}) ni a la función directamente aquí.
// El control de cuándo se ejecuta esta función se hará desde app.blade.php.