@extends('backend.layouts.app')
@section('content')

    <div class="row">
        <div class="col-md-12">
            <div class="card card-primary">
                <div class="card-header info">
                    <h3 class="card-title">Список наименований</h3>
                </div>
                <!-- /.card-header -->
                <div class="card-body">
                    <table id="example1" class="table table-bordered table-striped">
                        <thead>
                        <tr>
                            <th>ID</th>
                            <th>Название</th>
                            <th>Управление</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($property_list as $row)
                            <tr>
                                <td>{{ $row->id_characteristic }}</td>
                                <td>{{ $row->name_characteristic }}</td>
                                <td>
                                    @can('access.settings.properties_manage')
                                        <a href="{{ route('EditProperity', $row->id_characteristic) }}" class="btn btn-sm btn-info">Редактировать</a>
                                        <form action="{{ route('DeleteProperity', $row->id_characteristic) }}" method="POST" class="d-inline" onsubmit="return confirm('Удалить свойство?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Удалить</button>
                                        </form>
                                    @endcan
                                </td>
                            </tr>
                        @endforeach

                        </tbody>
                        <tfoot>
                        <tr>
                            <th>ID</th>
                            <th>Название</th>
                            <th>Управление</th>
                        </tr>
                        </tfoot>
                    </table>
                </div>
                <!-- /.card-body -->
            </div>
            <!-- /.card -->
        </div>
    </div>
@endsection
