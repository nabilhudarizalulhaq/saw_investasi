<?php

namespace App\Http\Controllers\Society;

use App\Http\Controllers\Controller;
use App\Models\Society;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function index()
    {
        return inertia('Auth/Society/Register', []);
    }
    public function store(Request $request)
    {
        $request->validate([
            'name'          => 'required|string',
            'gender'        => 'required|string',
            'phone_number'  => 'nullable',
            'address'       => 'nullable',
            'email'         => 'required|unique:societies',
            'password'      => 'required|confirmed',
        ]);

        Society::create([
            'name'          => $request->name,
            'gender'        => $request->gender,
            'phone_number'  => $request->phone_number,
            'address'       => $request->address,
            'email'         => $request->email,
            'password'      => Hash::make($request->password),
        ]);

        return redirect()->route('society.home');
    }
}
