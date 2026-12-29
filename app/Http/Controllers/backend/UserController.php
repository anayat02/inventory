<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate(['q' => ['nullable', 'string', 'max:100']]);
        $search = trim($validated['q'] ?? '');

        $users = User::query()
            ->whereNotNull('TutorID')
            ->select(['TutorID', 'Login', 'name'])
            ->with(['roles' => fn ($query) => $query->where('guard_name', 'web')->orderBy('name')])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('Login', 'like', '%' . $search . '%')
                        ->orWhere('name', 'like', '%' . $search . '%');

                    if (ctype_digit($search)) {
                        $query->orWhere('TutorID', $search);
                    }
                });
            })
            ->orderBy('Login')
            ->orderBy('TutorID')
            ->paginate(25)
            ->withQueryString();

        return view('backend.user.index', compact('users', 'search'));
    }

    public function edit(Request $request, User $user)
    {
        $roles = Role::where('guard_name', 'web')->orderBy('name')->get();
        $user->load('roles');
        $isSelf = $request->user()->is($user);

        return view('backend.user.edit', compact('user', 'roles', 'isSelf'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'roles' => ['sometimes', 'array'],
            'roles.*' => ['required', 'integer', 'distinct', Rule::exists('roles', 'id')->where('guard_name', 'web')],
        ]);

        $roles = Role::where('guard_name', 'web')
            ->whereIn('id', $validated['roles'] ?? [])
            ->get();

        if ($request->user()->is($user) && !$roles->contains('name', 'admin')) {
            return back()->withErrors(['roles' => 'Нельзя снять роль admin у своего аккаунта.'])->withInput();
        }

        DB::transaction(function () use ($user, $roles) {
            $currentRoles = $user->roles()->where('guard_name', 'web')->get();
            foreach ($currentRoles as $role) {
                if (!$roles->contains('id', $role->id)) {
                    $user->removeRole($role);
                }
            }

            if ($roles->isNotEmpty()) {
                $user->assignRole($roles);
            }
        });

        return redirect()->route('admin.users.index')->with('success', 'Роли пользователя сохранены.');
    }

    public function import(Request $request)
    {
        $validated = $request->validate(['identifier' => ['required', 'string', 'max:255']]);
        $identifier = trim($validated['identifier']);

        try {
            $matches = DB::connection('mysql_platonus')->table('tutors')
                ->whereNotNull('TutorID')
                ->where(function ($query) use ($identifier) {
                    $query->where('Login', $identifier);
                    if (ctype_digit($identifier)) {
                        $query->orWhere('TutorID', $identifier);
                    }
                })
                ->select('TutorID', 'Login', 'lastname', 'firstname')
                ->limit(2)
                ->get();
        } catch (QueryException $exception) {
            report($exception);

            return back()->withErrors(['identifier' => 'Не удалось обратиться к Платонусу. Попробуйте позже.'])->withInput();
        }

        if ($matches->count() !== 1) {
            $message = $matches->isEmpty()
                ? 'Пользователь с таким логином или TutorID не найден в Платонусе.'
                : 'Найдено несколько пользователей. Укажите однозначный логин или TutorID.';

            return back()->withErrors(['identifier' => $message])->withInput();
        }

        $tutor = $matches->first();
        $name = trim(($tutor->lastname ?? '') . ' ' . ($tutor->firstname ?? ''));
        $user = User::firstOrCreate(
            ['TutorID' => $tutor->TutorID],
            ['Login' => $tutor->Login, 'name' => $name !== '' ? $name : $tutor->Login]
        );

        return redirect()->route('admin.users.edit', $user)
            ->with('info', 'Выберите роли пользователя и сохраните изменения.');
    }
}
