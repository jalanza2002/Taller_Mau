<?php

namespace App\Http\Controllers\Business;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use App\Services\Business\UserService;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\User;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Throwable;

class UserController extends Controller
{
    public function __construct(
        protected UserService $userService
    ) {}

    /**
     * Display all users or search results.
     */
    public function index(Request $request)
    {
        /** @var User $currentUser */
        $currentUser = Auth::user();

        abort_unless(
            $currentUser->hasPermission('users.view'),
            403
        );

        try {
            $term = trim($request->query('search', ''));
            $users = $term !== ''
                ? $this->userService->search($term)
                : $this->userService->getAll();

            return view('business.users.index', compact('users'));
        } catch (Throwable $e) {
            Log::error('Error loading users: ' . $e->getMessage());

            return back()->with(
                'error',
                'No fue posible cargar los usuarios.'
            );
        }
    }

    /**
     * Show user creation form.
     */
    public function create()
    {
        /** @var User $currentUser */
        $currentUser = Auth::user();

        abort_unless(
            $currentUser->role === UserRole::SUPER_ADMIN,
            403
        );

        return view('business.users.create');
    }

    /**
     * Store a new user.
     */
    public function store(Request $request)
    {
        /** @var User $currentUser */
        $currentUser = Auth::user();

        abort_unless(
            $currentUser->role === UserRole::SUPER_ADMIN,
            403
        );

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email'
            ],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed'
            ],
            'role' => [
                'required',
                Rule::in([
                    UserRole::ADMIN->value,
                    UserRole::MECHANIC->value,
                ]),
            ],
        ]);

        $data['status'] = UserStatus::ACTIVE->value;

        try {
            $this->userService->create($data);

            return redirect()
                ->route('users.index')
                ->with('success', 'Usuario registrado correctamente.');
        } catch (Throwable $e) {
            Log::error('Error creating user: ' . $e->getMessage());

            return back()
                ->withInput()
                ->with('error', 'No fue posible registrar el usuario.');
        }
    }

    /**
     * Display a user.
     */
    public function show(string $id)
    {
        /** @var User $currentUser */
        $currentUser = Auth::user();
        $user = $this->userService->findById($id);

        abort_unless(
            $currentUser->user_id === $user->user_id ||
                $currentUser->hasPermission('users.view'),
            403
        );

        return view('business.users.show', compact('user'));
    }

    /**
     * Show user edit form.
     */
    public function edit(string $id)
    {
        /** @var User $currentUser */
        $currentUser = Auth::user();

        $user = $this->userService->findById($id);

        $isSuperAdmin = $currentUser->role === UserRole::SUPER_ADMIN;

        $canEditName = (
            $currentUser->user_id !== $user->user_id &&
            $currentUser->hasPermission('users.edit_name')
        );

        abort_unless(
            $isSuperAdmin || $canEditName,
            403
        );

        abort_if(
            $user->role === UserRole::SUPER_ADMIN && !$isSuperAdmin,
            403
        );

        return view('business.users.edit', compact('user'));
    }

    /**
     * Update a user.
     */
    public function update(Request $request, string $id)
    {
        /** @var User $currentUser */
        $currentUser = Auth::user();

        $user = $this->userService->findById($id);

        $isSuperAdmin = $currentUser->role === UserRole::SUPER_ADMIN;

        $canEditName = (
            $currentUser->user_id !== $user->user_id &&
            $currentUser->hasPermission('users.edit_name')
        );

        abort_unless(
            $isSuperAdmin || $canEditName,
            403
        );

        abort_if(
            $user->role === UserRole::SUPER_ADMIN && !$isSuperAdmin,
            403
        );

        $rules = [
            'name' => ['sometimes', 'required', 'string', 'max:255'],
        ];

        if ($isSuperAdmin) {
            $rules['email'] = [
                'sometimes',
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')
                    ->ignore($user->user_id, 'user_id'),
            ];
            $rules['status'] = [
                'sometimes',
                'required',
                Rule::in([
                    UserStatus::ACTIVE->value,
                    UserStatus::INACTIVE->value,
                ]),
            ];

            // Only the super admin can assign roles to other users.
            // A super admin cannot change their own role.
            if (
                $user->role !== UserRole::SUPER_ADMIN &&
                $currentUser->user_id !== $user->user_id
            ) {
                $rules['role'] = [
                    'sometimes',
                    'required',
                    Rule::in([
                        UserRole::ADMIN->value,
                        UserRole::MECHANIC->value,
                    ]),
                ];
            }
        }

        $data = $request->validate($rules);

        try {
            $this->userService->update($user->user_id, $data);

            return redirect()
                ->route('users.show', $user->user_id)
                ->with('success', 'Usuario actualizado correctamente.');
        } catch (Throwable $e) {
            Log::error('Error updating user: ' . $e->getMessage());

            return back()
                ->withInput()
                ->with('error', 'No fue posible actualizar el usuario.');
        }
    }

    /**
     * Activate or deactivate a user.
     */
    public function updateStatus(string $id)
    {
        /** @var User $currentUser */
        $currentUser = Auth::user();

        abort_unless(
            $currentUser->role === UserRole::SUPER_ADMIN,
            403
        );

        $user = $this->userService->findById($id);

        abort_if(
            $user->role === UserRole::SUPER_ADMIN,
            403,
            'No se puede modificar el estado de un superadministrador.'
        );

        try {
            $newStatus = $user->status === UserStatus::ACTIVE
                ? UserStatus::INACTIVE->value
                : UserStatus::ACTIVE->value;

            $this->userService->update($user->user_id, [
                'status' => $newStatus,
            ]);

            return redirect()
                ->route('users.index')
                ->with('success', 'Estado del usuario actualizado correctamente.');
        } catch (Throwable $e) {
            Log::error('Error updating user status: ' . $e->getMessage());

            return back()
                ->with('error', 'No fue posible actualizar el estado del usuario.');
        }
    }

    /**
     * Show permissions assigned to a user.
     */
    public function editPermissions(string $id)
    {
        $currentUser = Auth::user();

        abort_unless(
            $currentUser->role === UserRole::SUPER_ADMIN,
            403
        );

        $user = $this->userService->findById($id);

        abort_if(
            $user->role === UserRole::SUPER_ADMIN,
            403,
            'No se pueden modificar los permisos de un superadministrador.'
        );

        try {
            $permissions = $this->userService->getAllPermissions();

            $userPermissions = $this->userService
                ->getUserPermissions($user->user_id);

            return view('business.users.permissions', compact(
                'user',
                'permissions',
                'userPermissions'
            ));
        } catch (Throwable $e) {
            Log::error('Error loading user permissions: ' . $e->getMessage());

            return redirect()
                ->route('users.index')
                ->with('error', 'No fue posible cargar los permisos del usuario.');
        }
    }

    /**
     * Update permissions assigned to a user.
     */
    public function updatePermissions(Request $request, string $id)
    {
        $currentUser = Auth::user();

        abort_unless(
            $currentUser->role === UserRole::SUPER_ADMIN,
            403
        );

        $user = $this->userService->findById($id);

        abort_if(
            $user->role === UserRole::SUPER_ADMIN,
            403,
            'No se pueden modificar los permisos de un superadministrador.'
        );

        $data = $request->validate([
            'permission_ids' => ['nullable', 'array'],
            'permission_ids.*' => [
                'required',
                'uuid',
                'distinct',
                'exists:permissions,permission_id',
            ],
        ]);

        try {
            $this->userService->syncUserPermissions(
                $user->user_id,
                $data['permission_ids'] ?? []
            );

            return redirect()
                ->route('users.index')
                ->with('success', 'Permisos actualizados correctamente.');
        } catch (Throwable $e) {
            Log::error('Error updating user permissions: ' . $e->getMessage());

            return back()
                ->withInput()
                ->with('error', 'No fue posible actualizar los permisos.');
        }
    }
}
