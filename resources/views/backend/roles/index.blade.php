@extends('backend.layouts.app')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Роли и доступы</h3>
            <div class="card-tools">
                <a href="{{ route('admin.roles.create') }}" class="btn btn-sm btn-primary">Создать роль</a>
                <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-primary">Назначить пользователям</a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead><tr><th>Роль</th><th>Доступы</th><th></th></tr></thead>
                    <tbody>
                        @forelse ($roles as $role)
                            <tr>
                                <td>{{ $role->name }}</td>
                                <td>{{ $role->name === 'admin' ? 'Полный доступ' : $role->permissions_count }}</td>
                                <td>
                                    @if ($role->name !== 'admin')
                                        <a href="{{ route('admin.roles.edit', $role) }}" class="btn btn-sm btn-primary">Изменить доступы</a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3">Ролей пока нет.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
