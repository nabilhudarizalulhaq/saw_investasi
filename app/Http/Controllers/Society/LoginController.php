<?php

namespace App\Http\Controllers\Society;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Society;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function __invoke(Request $request)
    {
        $request->validate([
            'email'     => 'required',
            'password'  => 'required',
        ]);

        $society = Society::where('email', $request->email)->first();

        if (!$society || !Hash::check($request->password, $society->password)) {
            return redirect()->back()->with('error', 'Email atau kata sandi salah');
        }

        auth()->guard('society')->login($society);

        return redirect()->route('society.home');
    }
}
