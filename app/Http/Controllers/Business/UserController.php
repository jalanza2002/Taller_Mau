<?php

namespace App\Http\Controllers\Business;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use App\Services\Business\UserService;
use App\Enums\UserRole;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function __construct(
        protected UserService $userService
    ) {}

    public function index()
    {
        $users = $this->userService->getAll();

        return view('business.users.index', compact('users'));
    }

    public function create()
    {
        return view('business.users.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::enum(UserRole::class)],
        ]);

        $this->userService->create($data);

        return redirect()
            ->route('users.index')
            ->with('success', 'Usuario registrado correctamente.');
    }

    public function show(string $id)
    {
        $user = $this->userService->findById($id);

        return view('business.users.show', compact('user'));
    }

    public function edit(string $id)
    {
        $user = $this->userService->findById($id);

        return view('business.users.edit', compact('user'));
    }

    public function update(Request $request, string $id)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($id, 'user_id'),
            ],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::enum(UserRole::class)],
        ]);

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $this->userService->update($id, $data);

        return redirect()
            ->route('users.index')
            ->with('success', 'Usuario actualizado correctamente.');
    }

    public function destroy(string $id)
    {
        $this->userService->delete($id);

        return redirect()
            ->route('users.index')
            ->with('success', 'Usuario eliminado correctamente.');
    }
}
