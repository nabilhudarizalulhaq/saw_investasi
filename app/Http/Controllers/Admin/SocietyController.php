<?php

namespace App\Http\Controllers\Admin;

use App\Models\Society;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;

class SocietyController extends Controller
{
    public function index()
    {
        $societies = Society::when(request()->q, function ($societies) {
            $societies = $societies->where('name', 'like', '%' . request()->q . '%');
        })->latest()->paginate(10);

        $societies->appends(['q' => request()->q]);

        return inertia('Admin/Societies/Index', [
            'societies' => $societies,
        ]);
    }

    public function create()
    {
        return inertia('Admin/Societies/Create', []);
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

        return redirect()->route('admin.societies.index');
    }

    public function edit($id)
    {
        $society = Society::findOrFail($id);

        return inertia('Admin/Societies/Edit', [
            'society' => $society,
        ]);
    }

    public function update(Request $request, Society $society)
    {
        $request->validate([
            'name'          => 'required|string',
            'gender'        => 'required|string',
            'phone_number'  => 'nullable',
            'address'       => 'nullable',
            'email'         => 'required|unique:societies,email,' . $society->id,
            'password'      => 'nullable|confirmed',
        ]);

        $data = [
            'name'          => $request->name,
            'gender'        => $request->gender,
            'phone_number'  => $request->phone_number,
            'address'       => $request->address,
            'email'         => $request->email,
        ];

        if (!empty($request->password)) {
            $data['password'] = Hash::make($request->password);
        }

        $society->update($data);

        return redirect()->route('admin.societies.index');
    }

    public function destroy($id)
    {
        $society = Society::findOrFail($id);
        $society->delete();

        return redirect()->route('admin.societies.index');
    }
}
