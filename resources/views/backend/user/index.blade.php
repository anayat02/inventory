@extends('backend.layouts.app')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Пользователи и роли</h3>
            <div class="card-tools">
                <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.roles.index') }}">Роли и доступы</a>
            </div>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.users.index') }}" class="form-inline mb-3">
                <label for="user-search" class="mr-2">Поиск</label>
                <input id="user-search" name="q" class="form-control mr-2" value="{{ $search }}" maxlength="100"
                       placeholder="ФИО, логин или TutorID">
                <button type="submit" class="btn btn-primary">Найти</button>
                @if ($search !== '')
                    <a href="{{ route('admin.users.index') }}" class="btn btn-link">Сбросить</a>
                @endif
            </form>

            <form method="POST" action="{{ route('admin.users.import') }}" class="border rounded p-3 mb-3">
                @csrf
                <label for="tutor-identifier">Добавить пользователя из Платонуса</label>
                <div class="input-group">
                    <input id="tutor-identifier" name="identifier" class="form-control" required maxlength="255"
                           value="{{ old('identifier') }}" placeholder="Точный логин или TutorID">
                    <div class="input-group-append">
                        <button type="submit" class="btn btn-outline-primary">Добавить и выбрать роли</button>
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>TutorID</th>
                            <th>ФИО</th>
                            <th>Логин</th>
                            <th>Роли</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            <tr>
                                <td>{{ $user->TutorID }}</td>
                                <td>{{ $user->name ?: '—' }}</td>
                                <td>{{ $user->Login ?: '—' }}</td>
                                <td>
                                    @forelse ($user->roles as $role)
                                        <span class="badge badge-secondary">{{ $role->name }}</span>
                                    @empty
                                        <span class="text-muted">Нет ролей</span>
                                    @endforelse
                                </td>
                                <td>
                                    <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-primary">Изменить роли</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-muted">Пользователи не найдены.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $users->links('pagination::bootstrap-4') }}
        </div>
    </div>
@endsection
