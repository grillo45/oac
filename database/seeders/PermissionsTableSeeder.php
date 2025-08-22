<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class PermissionsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        //Permissions
        $permission = Permission::create(['name' => 'admin.home', 'description' => 'Dashboard']);

        $permission = Permission::create(['name' => 'admin.users.index', 'description' => 'Listar Usuarios']);
        $permission = Permission::create(['name' => 'admin.users.create', 'description' => 'Crear Usuario']);
        $permission = Permission::create(['name' => 'admin.users.edit', 'description' => 'Editar Usuario']);
        $permission = Permission::create(['name' => 'admin.users.destroy', 'description' => 'Eliminar Usuario']);

        $permission = Permission::create(['name' => 'admin.roles.index', 'description' => 'Listar Roles']);
        $permission = Permission::create(['name' => 'admin.roles.create', 'description' => 'Crear Rol']);
        $permission = Permission::create(['name' => 'admin.roles.edit', 'description' => 'Editar Rol']);
        $permission = Permission::create(['name' => 'admin.roles.destroy', 'description' => 'Eliminar Rol']);

        $permission = Permission::create(['name' => 'admin.permissions.index', 'description' => 'Listar Permisos']);
        $permission = Permission::create(['name' => 'admin.permissions.create', 'description' => 'Crear Permiso']);
        $permission = Permission::create(['name' => 'admin.permissions.edit', 'description' => 'Editar Permiso']);
        $permission = Permission::create(['name' => 'admin.permissions.destroy', 'description' => 'Eliminar Permiso']);

        $permission = Permission::create(['name' => 'personas.index', 'description' =>  'Listar Personas']);
        $permission = Permission::create(['name' => 'personas.create', 'description' => 'Crear  Personas']);
        $permission = Permission::create(['name' => 'personas.edit', 'description' =>   'Editar Personas']);
        $permission = Permission::create(['name' => 'personas.detail', 'description' => 'Detalle Personas']);
        $permission = Permission::create(['name' => 'personas.destroy', 'description' => 'Eliminar Personas']);
        $permission = Permission::create(['name' => 'beneficios.create', 'description' => 'Crear Beneficios']);
        $permission = Permission::create(['name' => 'beneficios.edit', 'description' => 'Editar Beneficios']);
        $permission = Permission::create(['name' => 'beneficios.destroy', 'description' => 'Eliminar Beneficios']);
        $permission = Permission::create(['name' => 'beneficios.assignment', 'description' => 'Asignar Nuevo Beneficios']);
        $permission = Permission::create(['name' => 'beneficios.persona', 'description' => 'Resignar Beneficios']);
        $permission = Permission::create(['name' => 'consulta.historico', 'description' => 'Consultar Historico']);

        $permission = Permission::create(['name' => 'consulta.general', 'description' => 'Consulta General']);
        $permission = Permission::create(['name' => 'consulta.beneficio', 'description' => 'Consulta por Beneficio']);

        //Roles
        $superAdmin = Role::create(['name' => 'Super Admin']);
        $admin = Role::create(['name' => 'Admin']);
        $usuario = Role::create(['name' => 'Usuario']);

        $superAdmin->givePermissionTo([
            'admin.home',
            'admin.users.index',
            'admin.users.create',
            'admin.users.edit',
            'admin.users.destroy',
            'admin.roles.index',
            'admin.roles.create',
            'admin.roles.edit',
            'admin.roles.destroy',
            'admin.permissions.index',
            'admin.permissions.create',
            'admin.permissions.edit',
            'admin.permissions.destroy',

            'personas.index',
            'personas.create',
            'personas.edit',
            'personas.detail',
            'personas.destroy',
            'beneficios.create',
            'beneficios.edit',
            'beneficios.destroy',
            'beneficios.assignment',
            'beneficios.persona',
            'consulta.historico',

            'consulta.general',
            'consulta.beneficio',
        ]);
        
        $admin->givePermissionTo([
            'admin.home',
            'admin.users.index',
            'admin.users.create',
            'admin.users.edit',
            'admin.roles.index',
            'admin.permissions.index'
        ]);
        $usuario->givePermissionTo([
            'admin.home'
        ]);
    }
}
