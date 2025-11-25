@extends('layouts.app')
@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">Manage Access</div>
        <div class="card-body">
            <h6>User : {{ $user->name }}</h6>
            <h6>Email : {{ $user->email }}</h6>
            <h6>Current Role : {{ $user->role->name }}</h6>
            <div>
                <div class="d-flex justify-content-end">
                    <button class="btn btn-primary btn-sm">Tambah Permission</button>
                </div>
                <table class="table mt-2">
                    <thead>
                        <tr>
                            <th style="width: 25px" class="text-center">No</th>
                            <th>Permission</th>
                            <th style="width: 100px" class="text-center">Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($user->permissions as $index => $permission)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $permission->name }}</td>
                            <td>
                                <div class="d-flex justify-content-center">
                                    <button class="btn btn-danger btn-sm">Hapus</button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection