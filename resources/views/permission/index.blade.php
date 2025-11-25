@extends('layouts.app')
@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">
            Data Permission
        </div>
        <div class="card-body">
            <div class="d-flex justify-content-end">
                <a href="#" id="" class="btn btn-primary btn-sm">Permission Baru</a>
            </div>
            <table class="table mt-3 ">
                <thead>
                    <tr>
                        <th style="width: 30px" class="text-center">No</th>
                        <th>Permission name</th>
                        <th style="width: 50px" class="text-center">Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($permissions as $index => $permission)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>{{ $permission->name }}</td>
                        {{-- role option menu --}}
                        <td>
                            <div class="d-flex justify-content-center gap-1">
                                <button class="btn btn-warning btn-sm">Edit</button>
                                <button class="btn btn-danger btn-sm">Hapus</button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="text-center">Data Tidak Tersedia</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection