@extends('layouts.app')
@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">
            Data Role
        </div>
        <div class="card-body">
            <div class="d-flex justify-content-end">
                <a href="#" id="" class="btn btn-primary btn-sm">Role Baru</a>
            </div>
            <table class="table mt-3 ">
                <thead>
                    <tr>
                        <th style="width: 30px" class="text-center">No</th>
                        <th>Role name</th>
                        <th style="width: 50px" class="tetx-center">Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($roles as $index => $role)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>{{ $role->name }}</td>
                        {{-- role option menu --}}
                        <td></td>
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