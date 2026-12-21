<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ResolvesInstitution;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\Permission\Models\Role;

class UserManagementController extends Controller
{
    use ResolvesInstitution;

    public function index(Request $request): Response
    {
        $this->authorize('viewAny', User::class);
        $institution = $this->institution($request);

        return Inertia::render('users/Index', [
            'users' => User::query()
                ->where('institution_id', $institution->id)
                ->with(['unit:id,nama', 'roles:id,name'])
                ->orderBy('name')
                ->get(),
            'units' => Unit::query()->orderBy('nama')->get(['id', 'nama']),
            'roles' => Role::query()->orderBy('name')->pluck('name'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', User::class);
        $institution = $this->institution($request);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', Password::defaults()],
            'role' => ['required', Rule::exists('roles', 'name')],
            'unit_id' => ['nullable', Rule::exists('units', 'id')->where('institution_id', $institution->id)],
        ]);

        $user = User::query()->create([
            'institution_id' => $institution->id,
            'unit_id' => $data['unit_id'] ?? null,
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'email_verified_at' => now(),
        ]);

        $user->syncRoles([$data['role']]);

        return back()->with('success', 'Pengguna ditambahkan.');
    }

    public function destroy(User $user): RedirectResponse
    {
        $this->authorize('delete', $user);
        $user->delete();

        return back()->with('success', 'Pengguna dihapus.');
    }
}
