<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use App\Http\Controllers\Controller;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash; // Se mantiene por si se usa en otros métodos, aunque no para el hashing en store/update
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class UserController extends Controller
{
    /**
     * Muestra una lista de usuarios.
     *
     * @return View
     */
    public function index(): View
    {
        $users = User::get();
        return view('admin.users.index', compact('users'));
    }

    /**
     * Muestra el formulario para crear un nuevo usuario.
     *
     * @return View
     */
    public function create(): View
    {
        $roles = Role::all();
        return view('admin.users.create', compact('roles'));
    }

    /**
     * Almacena un nuevo usuario en la base de datos.
     *
     * @param Request $request
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        // Validar los datos de entrada para la creación de un nuevo usuario
        $this->validate($request, [
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|same:confirm-password',
            'roles' => 'required'
        ]);

        // Obtener todos los datos de la solicitud
        $input = $request->all();
        
        // ¡IMPORTANTE! Eliminamos el hashing explícito aquí.
        // El mutador setPasswordAttribute en el modelo User se encargará
        // automáticamente de hashear la contraseña cuando se use User::create().
        // Esto previene el doble hashing en la creación.
        // $input['password'] = Hash::make($input['password']); // <-- ¡Esta línea ha sido ELIMINADA!

        // Crear el nuevo usuario
        $user = User::create($input);
        
        // Asignar los roles al usuario
        $user->assignRole($request->input('roles'));

        // Redirigir a la lista de usuarios con un mensaje de éxito
        return redirect()->route('admin.users.index')
            ->with('info', __('Add successfully'));
    }

    /**
     * Muestra los detalles de un usuario específico.
     *
     * @param User $user
     * @return View
     */
    public function show(User $user): View
    {
        return view('admin.users.show', compact('user'));
    }

    /**
     * Muestra el formulario para editar un usuario existente.
     *
     * @param User $user
     * @return View
     */
    public function edit(User $user): View
    {
        $roles = Role::get();
        $userRole = $user->roles->pluck('id')->toArray();

        return view('admin.users.edit', compact('user', 'roles', 'userRole'));
    }

    /**
     * Muestra el formulario para asignar roles a un usuario.
     * (Este método parece ser una alternativa o complemento a 'edit' para roles)
     *
     * @param User $user
     * @return View
     */
    public function asignar(User $user): View
    {
        $roles = Role::all();
        return view('admin.users.asignar', compact('user', 'roles'));
    }

    /**
     * Actualiza un usuario existente en la base de datos.
     *
     * @param Request $request
     * @param User $user
     * @return RedirectResponse
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        // Reglas de validación para la actualización del usuario.
        // 'password' es 'nullable' porque no es obligatorio cambiarla en cada actualización.
        // 'same:confirm-password' asegura que si se proporciona, coincida con la confirmación.
        $this->validate($request, [
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $user->id, // Usa $user->id para la validación unique
            'password' => 'nullable|same:confirm-password', // La contraseña es opcional al actualizar
            'roles' => 'required'
        ]);

        // Obtener todos los datos de la solicitud excepto los campos que no deben guardarse directamente en la DB.
        // 'confirm-password' es el campo de confirmación y no debe ser parte de los datos a guardar.
        // '_token' y '_method' son campos internos de Laravel para seguridad.
        $input = $request->except(['_token', '_method', 'confirm-password']);

        // Lógica para el manejo de la contraseña:
        // Si el campo 'password' NO está vacío en la solicitud (es decir, el usuario quiere cambiar la contraseña):
        if (!empty($request->password)) {
            // Asignamos la contraseña directamente al array $input.
            // El mutador setPasswordAttribute en el modelo User (que usa bcrypt())
            // se encargará AUTOMÁTICAMENTE de hashearla antes de guardarla en la base de datos.
            // ¡Hemos ELIMINADO el Hash::make() explícito aquí para evitar el doble hashing!
            $input['password'] = $request->password;
        } else {
            // Si el campo 'password' está vacío en la solicitud,
            // eliminamos la clave 'password' del array $input.
            // Esto asegura que la contraseña existente del usuario NO sea sobrescrita con un valor vacío.
            unset($input['password']);
        }

        // Actualizar los datos del usuario en la base de datos.
        // Si $input contiene una clave 'password', el mutador del modelo se activará y hasheará el valor.
        $user->update($input);

        // Sincronizar los roles del usuario.
        // Esto elimina los roles antiguos y asigna los nuevos seleccionados.
        $user->roles()->sync($request->roles);

        // Redirigir de vuelta a la lista de usuarios con un mensaje de éxito.
        return to_route('admin.users.index')
            ->with('info', __('Modificacion Exitosa'));
    }

    /**
     * Actualiza los roles de un usuario (método específico para asignación de roles).
     *
     * @param Request $request
     * @param User $user
     * @return RedirectResponse
     */
    public function asignarUpdate(Request $request, User $user): RedirectResponse
    {
        // Sincroniza los roles del usuario con los roles proporcionados en la solicitud.
        $user->roles()->sync($request->roles);
        
        // Redirige a la lista de usuarios con un mensaje de éxito.
        return redirect()->route('admin.users.index')
            ->with('info', __('Asignación Exitosa'));
    }

    /**
     * Elimina un usuario de la base de datos.
     *
     * @param User $user
     * @return RedirectResponse
     */
    public function destroy(User $user): RedirectResponse
    {
        // Elimina el usuario.
        $user->delete();

        // Redirige a la lista de usuarios con un mensaje de éxito.
        return redirect()->route('admin.users.index')
            ->with('info', __('Eliminación Exitosa'));
    }
}