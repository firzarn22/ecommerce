<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class UsersController extends Controller
{
    public function index(Request $request)
    {
        $q    = $request->string('q')->toString();
        $role = $request->string('role')->toString();

        $users = User::query()
            ->when($q, function($qq) use ($q){
                $qq->where(function($w) use ($q){
                    $w->where('name','like',"%{$q}%")
                      ->orWhere('email','like',"%{$q}%");
                });
            })
            ->when(in_array($role, ['user','admin'], true), fn($qq) => $qq->where('role',$role))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.users.index', compact('users','q','role'));
    }
}