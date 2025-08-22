<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Title
    |--------------------------------------------------------------------------
    |
    | Here you can change the default title of your admin panel.
    |
    | For detailed instructions you can look the title section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Basic-Configuration
    |
    */

    'title' => 'MINPPAL',
    'title_prefix' => 'MINPPAL',
    'title_postfix' => '|OAC',

    /*
    |--------------------------------------------------------------------------
    | Favicon
    |--------------------------------------------------------------------------
    |
    | Here you can activate the favicon.
    |
    | For detailed instructions you can look the favicon section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Basic-Configuration
    |
    */

    'use_ico_only' => true,
    'use_full_favicon' => false,

    /*
    |--------------------------------------------------------------------------
    | Google Fonts
    |--------------------------------------------------------------------------
    |
    | Here you can allow or not the use of external google fonts. Disabling the
    | google fonts may be useful if your admin panel internet access is
    | restricted somehow.
    |
    | For detailed instructions you can look the google fonts section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Basic-Configuration
    |
    */

    'google_fonts' => [
        'allowed' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Admin Panel Logo
    |--------------------------------------------------------------------------
    |
    | Here you can change the logo of your admin panel.
    |
    | For detailed instructions you can look the logo section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Basic-Configuration
    |
    */

    'logo' => '<b>OAC</b>MINPPAL', //<b>OAC</b>CAD
    'logo_img' => 'assets/img/ministerio-alimentacion-logo.png',
    'logo_img_class' => 'brand-image img-circle elevation-3',
    'logo_img_xl' => null,
    'logo_img_xl_class' => 'brand-image-xs',
    'logo_img_alt' => 'MINPPAL Logo',

    /*
    |--------------------------------------------------------------------------
    | Authentication Logo
    |--------------------------------------------------------------------------
    |
    | Here you can setup an alternative logo to use on your login and register
    | screens. When disabled, the admin panel logo will be used instead.
    |
    | For detailed instructions you can look the auth logo section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Basic-Configuration
    |
    */

    'auth_logo' => [
        'enabled' => true,
        'img' => [
            'path' => 'assets/img/ministerio-alimentacion-logo.png',
            'alt' => 'MINPPAL Logo',
            'class' => '',
            'width' => 180,
            'height' => '',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Preloader Animation
    |--------------------------------------------------------------------------
    |
    | Here you can change the preloader animation configuration.
    |
    | For detailed instructions you can look the preloader section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Basic-Configuration
    |
    */

    'preloader' => [
        'enabled' => false,
        'img' => [
            'path' => 'vendor/adminlte/dist/img/AdminLTELogo.png',
            'alt' => 'AdminLTE Preloader Image',
            'effect' => 'animation__shake',
            'width' => 60,
            'height' => 60,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | User Menu
    |--------------------------------------------------------------------------
    |
    | Here you can activate and change the user menu.
    |
    | For detailed instructions you can look the user menu section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Basic-Configuration
    |
    */

    'usermenu_enabled' => true,
    'usermenu_header' => true,
    'usermenu_header_class' => 'bg-blue',
    'usermenu_image' => false,
    'usermenu_desc' => true,
    'usermenu_profile_url' => true,

    /*
    |--------------------------------------------------------------------------
    | Layout
    |--------------------------------------------------------------------------
    |
    | Here we change the layout of your admin panel.
    |
    | For detailed instructions you can look the layout section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Layout-and-Styling-Configuration
    |
    */

    'layout_topnav' => null,
    'layout_boxed' => null,
    'layout_fixed_sidebar' => true,
    'layout_fixed_navbar' => true,
    'layout_fixed_footer' => null,
    'layout_dark_mode' => true,

    /*
    |--------------------------------------------------------------------------
    | Authentication Views Classes
    |--------------------------------------------------------------------------
    |
    | Here you can change the look and behavior of the authentication views.
    |
    | For detailed instructions you can look the auth classes section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Layout-and-Styling-Configuration
    |
    */

    'classes_auth_card' => 'bg-gradient-dark',
    'classes_auth_header' => '',
    'classes_auth_body' => 'bg-gradient-dark',
    'classes_auth_footer' => 'd-none',
    'classes_auth_icon' => '',
    'classes_auth_btn' => 'btn-flat btn-light',

    /*
    |--------------------------------------------------------------------------
    | Admin Panel Classes
    |--------------------------------------------------------------------------
    |
    | Here you can change the look and behavior of the admin panel.
    |
    | For detailed instructions you can look the admin panel classes here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Layout-and-Styling-Configuration
    |
    */

    'classes_body' => '',
    'classes_brand' => 'bg-blue',
    'classes_brand_text' => '',
    'classes_content_wrapper' => '',
    'classes_content_header' => '',
    'classes_content' => '',
    'classes_sidebar' => '',
    'classes_sidebar_nav' => '',
    'classes_topnav' => 'navbar-info navbar-light',
    'classes_topnav_nav' => 'navbar-expand',
    'classes_topnav_container' => 'container',

    /*
    |--------------------------------------------------------------------------
    | Sidebar
    |--------------------------------------------------------------------------
    |
    | Here we can modify the sidebar of the admin panel.
    |
    | For detailed instructions you can look the sidebar section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Layout-and-Styling-Configuration
    |
    */

    'sidebar_mini' => 'lg',
    'sidebar_collapse' => false,
    'sidebar_collapse_auto_size' => false,
    'sidebar_collapse_remember' => false,
    'sidebar_collapse_remember_no_transition' => true,
    'sidebar_scrollbar_theme' => 'os-theme-light',
    'sidebar_scrollbar_auto_hide' => 'l',
    'sidebar_nav_accordion' => true,
    'sidebar_nav_animation_speed' => 300,

    /*
    |--------------------------------------------------------------------------
    | Control Sidebar (Right Sidebar)
    |--------------------------------------------------------------------------
    |
    | Here we can modify the right sidebar aka control sidebar of the admin panel.
    |
    | For detailed instructions you can look the right sidebar section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Layout-and-Styling-Configuration
    |
    */

    'right_sidebar' => false,
    'right_sidebar_icon' => 'fas fa-cogs',
    'right_sidebar_theme' => 'dark',
    'right_sidebar_slide' => true,
    'right_sidebar_push' => false,
    'right_sidebar_scrollbar_theme' => 'os-theme-light',
    'right_sidebar_scrollbar_auto_hide' => 'l',

    /*
    |--------------------------------------------------------------------------
    | URLs
    |--------------------------------------------------------------------------
    |
    | Here we can modify the url settings of the admin panel.
    |
    | For detailed instructions you can look the urls section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Basic-Configuration
    |
    */

    'use_route_url' => false,
    'dashboard_url' => '/',
    'logout_url' => 'logout',
    'login_url' => 'login',
    'register_url' => 'false',
    'password_reset_url' => 'password/reset',
    'password_email_url' => 'password/email',
    'profile_url' => false,

    /*
    |--------------------------------------------------------------------------
    | Laravel Mix
    |--------------------------------------------------------------------------
    |
    | Here we can enable the Laravel Mix option for the admin panel.
    |
    | For detailed instructions you can look the laravel mix section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Other-Configuration
    |
    */

    'enabled_laravel_mix' => false,
    'laravel_mix_css_path' => 'css/app.css',
    'laravel_mix_js_path' => 'js/app.js',

    /*
    |--------------------------------------------------------------------------
    | Menu Items
    |--------------------------------------------------------------------------
    |
    | Here we can modify the sidebar/top navigation of the admin panel.
    |
    | For detailed instructions you can look here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Menu-Configuration
    |
    */

    'menu' => [
        // Navbar items:
        [
            'type'         => 'fullscreen-widget',
            'topnav_right' => true,
        ],
        [
            'text'         => 'INICIO',
            'route'        => 'personas.index',
            'icon'         => 'fas fa-fw fa-home',
            'icon_color'   => 'blue',
            'can'          => 'admin.home',
        ],


        [   'text' => 'REGISTRAR',
            'icon' => 'fa fa-star',
            'icon_color' => 'yellow',

            'submenu'=>[
                [   'text'         => 'REGISTRAR PERSONA',
                    'route'        => 'personas.create',
                    'icon'         => 'fas fa-fw fa-user-plus',
                    'icon_color' => 'blue',
                    'label_color' => 'success',
                    'can'          => 'personas.create',
                ],

                [
                    'text'         => 'LISTA DE PERSONAS',
                    'route'        => 'personas.index',
                    'icon'         => 'fas fa-fw fa-users',
                    'icon_color' => 'blue',
                    'label_color' => 'success',
                    'can'          => 'personas.index',
                ]
            ]
        ],

        [   'text' => 'GESTION BENEFICIOS',
            'icon' => 'fa fa-star',
            'icon_color' => 'yellow',

            'submenu'=>[
                [   'text'         => 'GESTIONAR BENEFICIOS',
                    'route'        => 'beneficios.create',
                    'icon'         => 'fa fa-check-square',
                    'icon_color' => 'blue',
                    'label_color' => 'success',
                    'can'          => 'beneficios.create',
                ],
                // ¡NUEVA ENTRADA PARA LA GESTIÓN DE INVENTARIO!
                [
                    'text'         => 'GESTIÓN DE INVENTARIO',
                    'route'        => 'inventario.beneficios',
                    'icon'         => 'fas fa-fw fa-boxes',
                    'icon_color'   => 'green',
                    'can'          => 'inventario.beneficios',
                ],
            ]
        ],

        [
            'text'         => 'ASIGNAR BENEFICIOS',
            'route'        => 'beneficios.assignment',
            'icon'         => 'fa fa-check-square',
            'icon_color' => 'blue',
            'label_color' => 'success',
            'can'          => 'beneficios.assignment',
        ],

        ['header'       => 'CONSULTAS'],
        [
            'text'         => 'HISTORICO',
            'route'        => 'historico.index',
            'icon'         => 'fa fa-fw fa-history',
            'icon_color' => 'blue',
            'label_color' => 'success',
            'can'          => 'historico.index',
        ],


        [
            'text'         => 'CONSULTA',
            'icon'         => 'fa fa-fw fa-search',
            'icon_color' => 'blue',
            'label_color' => 'success',
            'submenu'      => [

                [
                    'text'  => 'CONSULTA POR BENEFICIO',
                    'route' => 'consulta.beneficio',
                    'icon'  => 'fas fa-fw fa-file',
                    'icon_color' => 'blue',
                    'can'   => 'consulta.beneficio',
                ],

                [
                    'text'  => 'CONSULTA GENERAL',
                    'route' => 'consulta.general',
                    'icon'  => 'fas fa-fw fa-file',
                    'icon_color' => 'blue',
                    'can'   => 'consulta.general',
                ],
                [
                    'text'  => 'CONSULTA POR PERSONA',
                    'route' => 'consultas.persona',
                    'icon'  => 'fas fa-fw fa-user-check',
                    'icon_color' => 'teal',
                    'can'   => 'consulta.persona',
                ],
                [ // ¡NUEVO ELEMENTO DE MENÚ: Movimientos de Stock!
                    'text' => 'Movimientos de Stock',
                    'route' => 'reportes.movimientos_stock', // Usando 'route' para mayor robustez
                    'icon' => 'fas fa-fw fa-exchange-alt', // Un icono de intercambio o movimiento
                    'icon_color' => 'purple', // Un color diferente para distinguirlo
                    'can' => 'reportes.movimientos_stock', // Asumiendo que tendrás un permiso para esto
                ],
            ],
        ],

        // --- INICIO DE LAS NUEVAS RUTAS DE COMUNICACIONES INTERNAS ---
        ['header' => 'COMUNICACIONES INTERNAS'],

        [
            'text'     => 'Comunicaciones Internas',
            'icon'     => 'fas fa-fw fa-envelope',
            'icon_color' => 'orange',
            'submenu' => [
                [
                    'text'         => 'Gestión de Memos',
                    'route'        => 'memos.index',
                    'icon'         => 'fas fa-fw fa-sticky-note',
                    'icon_color' => 'blue',
                    'can'          => 'memos.view',
                ],
                [
                    'text'         => 'Gestión de Oficios',
                    'route'        => 'oficios.index',
                    'icon'         => 'fas fa-fw fa-file-contract',
                    'icon_color' => 'green',
                    'can'          => 'oficios.view',
                ],
                [
                    'text'         => 'Notas de Entrega',
                    'route'        => 'notas_entrega.index',
                    'icon'         => 'fas fa-fw fa-truck-loading',
                    'icon_color' => 'purple',
                    'can'          => 'notas_entrega.view',
                ],
                [
                    'text'         => 'Notas de Retiro',
                    'route'        => 'notas_retiro.index',
                    'icon'         => 'fas fa-fw fa-box-open',
                    'icon_color' => 'red',
                    'can'          => 'notas_retiro.view',
                ],
            ],
        ],
        // --- FIN DE LAS NUEVAS RUTAS DE COMUNICACIONES INTERNAS ---


        ['header'       => 'CONFIGURAR USUARIOS'],

        [
            'text'  => 'CONFIGURACION',
            'icon'  => 'fas fa-fw fa-cog',
            'can'   => 'admin.users.index',
            'submenu'    => [
                [
                    'text'  => 'USUARIOS',
                    'route' => 'admin.users.index',
                    'icon'  => 'fas fa-fw fa-user',
                    'can'   => 'admin.users.index',
                ],
                [
                    'text'  => 'ROLES',
                    'route' => 'admin.roles.index',
                    'icon'  => 'fas fa-fw fa-users-cog',
                    'can'   => 'admin.roles.index',
                ],
                [
                    'text'  => 'PERMISOS',
                    'route' => 'admin.permissions.index',
                    'icon'  => 'fas fa-fw fa-lock',
                    'can'   => 'admin.permissions.index',
                ]
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Menu Filters
    |--------------------------------------------------------------------------
    |
    | Here we can modify the menu filters of the admin panel.
    |
    | For detailed instructions you can look the menu filters section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Menu-Configuration
    |
    */

    'filters' => [
        JeroenNoten\LaravelAdminLte\Menu\Filters\GateFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\HrefFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\SearchFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\ActiveFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\ClassesFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\LangFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\DataFilter::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Plugins Initialization
    |--------------------------------------------------------------------------
    |
    | Here we can modify the plugins used inside the admin panel.
    |
    | For detailed instructions you can look the plugins section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Plugins-Configuration
    |
    */

    'plugins' => [
        'Datatables' => [
            'active' => true,
            'files' => [
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js',
                ],
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdn.datatables.net/1.10.19/js/dataTables.bootstrap4.min.js',
                ],
                [
                    'type' => 'css',
                    'asset' => false,
                    'location' => '//cdn.datatables.net/1.10.19/css/dataTables.bootstrap4.min.css',
                ],
            ],
        ],
        'Select2' => [
            'active' => true, // ¡CAMBIADO A TRUE!
            'files' => [
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js',
                ],
                [
                    'type' => 'css',
                    'asset' => false,
                    'location' => '//cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css',
                ],
            ],
        ],
        'Chartjs' => [
            'active' => true,
            'files' => [
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js',
                ],
            ],
        ],
        'Sweetalert2' => [
            'active' => false, // Lo mantenemos en false porque lo cargas manualmente en app.blade.php
            'files' => [
                // Archivos eliminados de aquí, ya se carga en app.blade.php
            ],
        ],
        'Pace' => [
            'active' => false,
            'files' => [
                [
                    'type' => 'css',
                    'asset' => false,
                    'location' => '//cdnjs.cloudflare.com/ajax/libs/pace/1.0.2/themes/blue/pace-theme-center-radar.min.css',
                ],
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdnjs.cloudflare.com/ajax/libs/pace/1.0.2/pace.min.js',
                ],
            ],
        ],
        'toastr' => [
            'active' => true,
            'files' => [
                [
                    'type' => 'css',
                    'asset' => false,
                    'location' => '//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css',
                ],
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js',
                ],
            ],
        ],

        'bootstrap-switch' => [
            'active' => true,
            'files' => [
                [
                    'type' => 'js',
                    'asset' => true,
                    'location' => 'vendor/bootstrap-switch/js/bootstrap-switch.min.js',
                ],
            ],
        ],
        'Funciones' => [
            'active' => true,
            'files' => [
                [
                    'type' => 'js',
                    'asset' => true,
                    'location' => 'js/funciones.js',
                ],
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | IFrame
    |--------------------------------------------------------------------------
    |
    | Here we change the IFrame mode configuration. Note these changes will
    | only apply to the view that extends and enable the IFrame mode.
    |
    | For detailed instructions you can look the iframe mode section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/IFrame-Mode-Configuration
    |
    */

    'iframe' => [
        'default_tab' => [
            'url' => null,
            'title' => null,
        ],
        'buttons' => [
            'close' => true,
            'close_all' => true,
            'close_all_other' => true,
            'scroll_left' => true,
            'scroll_right' => true,
            'fullscreen' => true,
        ],
        'options' => [
            'loading_screen' => 1000,
            'auto_show_new_tab' => true,
            'use_navbar_items' => true,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Livewire
    |--------------------------------------------------------------------------
    |
    | Here we can enable the Livewire support.
    |
    | For detailed instructions you can look the livewire here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Other-Configuration
    |
    */

    'livewire' => true, // ¡CAMBIADO A TRUE!
];