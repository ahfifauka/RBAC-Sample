@extends('layouts.app')
@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">User Management Access</div>
        <div class="card-body">
            <div class="d-flex justify-content-end">
                <a href="#" class="btn btn-primary btn-sm mb-3">User Baru</a>
            </div>
            <table class="table">
                <thead>
                    <tr>
                        <th style="width: 15px" class="text-center">No</th>
                        <th>Email</th>
                        <th>Name</th>
                        <th class="text-center">Options</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $index => $user)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->name }}</td>
                        <td>
                            <div class="d-flex justify-content-center">
                                <a href="{{ route('user-management.show', $user->id) }}" class="btn btn-warning btn-sm">Kelola Akses</a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection