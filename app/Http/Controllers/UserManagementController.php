<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserManagementController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('user-management.index', compact('users'));
    }

    public function show($id)
    {
        $user = User::with(['role', 'permissions'])->where('id', $id)->first();
        return view('user-management.show', compact('user'));
    }
}
