@extends('backend.layouts.app')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Роли пользователя</h3>
        </div>
        <div class="card-body">
            <p class="mb-1"><strong>{{ $user->name ?: $user->Login }}</strong></p>
            <p class="text-muted">Логин {{ $user->Login ?: '—' }}, TutorID {{ $user->TutorID }}</p>

            @php
                $selectedRoles = old('roles_form') ? (array) old('roles', []) : $user->roles->pluck('id')->all();
            @endphp
            <form method="POST" action="{{ route('admin.users.update', $user) }}">
                @csrf
                @method('PUT')
                <input type="hidden" name="roles_form" value="1">

                @forelse ($roles as $role)
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="roles[]" id="role-{{ $role->id }}"
                               value="{{ $role->id }}" {{ in_array($role->id, $selectedRoles) ? 'checked' : '' }}
                               {{ $isSelf && $role->name === 'admin' ? 'disabled' : '' }}>
                        @if ($isSelf && $role->name === 'admin')
                            <input type="hidden" name="roles[]" value="{{ $role->id }}">
                        @endif
                        <label class="form-check-label" for="role-{{ $role->id }}">{{ $role->name }}</label>
                    </div>
                @empty
                    <p class="text-muted">Роли для веб-входа ещё не созданы.</p>
                @endforelse

                @if ($isSelf)
                    <p class="text-muted mt-3">Роль admin у своего аккаунта снять нельзя.</p>
                @endif
                <p class="text-muted">Роли суммируют доступы. Для ограниченного доступа снимите user и выберите нужную роль. Если ролей нет, при входе будет назначена user.</p>
                <button type="submit" class="btn btn-primary">Сохранить роли</button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Назад</a>
            </form>
        </div>
    </div>
@endsection
