@extends('backend.layouts.app')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">{{ $role->exists ? 'Доступы роли ' . $role->name : 'Создание роли' }}</h3>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ $role->exists ? route('admin.roles.update', $role) : route('admin.roles.store') }}">
                @csrf
                @if ($role->exists)
                    @method('PUT')
                @else
                    <div class="form-group">
                        <label for="role-name">Название роли</label>
                        <input id="role-name" name="name" class="form-control" value="{{ old('name') }}" maxlength="80" required
                               placeholder="Например, Смотритель">
                    </div>
                @endif
                <input type="hidden" name="permissions_form" value="1">
                @php
                    $checked = old('permissions_form') ? (array) old('permissions', []) : $selected;
                    $groups = config('role_access.groups', []);
                    $grouped = collect($groups)->pluck('permissions')->flatten()->all();
                    $remaining = array_diff_key($catalog, array_flip($grouped));
                    if ($remaining) {
                        $groups[] = [
                            'title' => 'Другие доступы',
                            'description' => '',
                            'permissions' => array_keys($remaining),
                        ];
                    }
                @endphp
                <h5>Доступные разделы и действия</h5>
                <p class="text-muted">Отметьте разделы и действия, которые будут доступны пользователям с этой ролью.</p>
                @foreach ($groups as $group)
                    <fieldset class="border rounded px-3 pb-2 mb-3">
                        <legend class="w-auto float-none h5 px-2 mb-0">{{ $loop->iteration }}. {{ $group['title'] }}</legend>
                        @if ($group['description'] !== '')
                            <p class="text-muted small">{{ $group['description'] }}</p>
                        @endif
                        <div class="row">
                            @foreach ($group['permissions'] as $permission)
                                @if (isset($catalog[$permission]))
                                    @php
                                        $definition = $catalog[$permission];
                                        $inputId = 'permission-' . str_replace('.', '-', $permission);
                                    @endphp
                                    <div class="col-md-6">
                                        <div class="form-check mb-3">
                                            <input class="form-check-input" type="checkbox" name="permissions[]" id="{{ $inputId }}"
                                                   value="{{ $permission }}" {{ in_array($permission, $checked, true) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="{{ $inputId }}">{{ $definition['label'] }}</label>
                                            @if (!empty($definition['description']))
                                                <small class="form-text text-muted">{{ $definition['description'] }}</small>
                                            @endif
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </fieldset>
                @endforeach
                <button type="submit" class="btn btn-primary mt-3">Сохранить роль</button>
                <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary mt-3">Назад</a>
            </form>
        </div>
    </div>
@endsection
