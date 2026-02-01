<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index()
    {

        $users = User::query()->get();
        return view('users.index', [
            'users' => $users,
        ]);
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $user = $request->validate([
            'name' => ['required', 'min:3', 'max:255', 'string'],
            'email' => ['required', 'email', 'string'],
            'password' => ['required', 'min:8', 'max:8', 'string'],
        ]);
        User::create($user);


        return redirect('/users');
    }

    public function show(User $user)
    {
        return  view('users/show', [
            'user' => $user,
        ]);
    }

    public function edit(User $user)
    {
        return view('users.edit', [
            'user' => $user,
        ]);
    }

    public function update(Request $request, User $user)
    {
        dd('update');
    }
}




// User::create($request->only('name', 'email', 'password'));
