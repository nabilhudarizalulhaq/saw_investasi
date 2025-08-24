<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alternative;
use Illuminate\Http\Request;

class AlternativeController extends Controller
{
    public function index()
    {
        $alternatives = Alternative::when(request()->q, function ($alternatives) {
            $alternatives = $alternatives->where('name', 'like', '%' . request()->q . '%');
        })->latest()->paginate(10);

        $alternatives->appends(['q' => request()->q]);

        return inertia('Admin/Alternatives/Index', [
            'alternatives' => $alternatives,
        ]);
    }

    public function create()
    {
        return inertia('Admin/Alternatives/Create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string',
            'description' => 'required|string',
        ]);

        Alternative::create([
            'name'        => $request->name,
            'description' => $request->description,
        ]);

        return redirect()->route('admin.alternatives.index');
    }

    public function edit($id)
    {
        $alternative = Alternative::findOrFail($id);

        return inertia('Admin/Alternatives/Edit', [
            'alternative' => $alternative,
        ]);
    }

    public function update(Request $request, Alternative $alternative)
    {
        $request->validate([
            'name'        => 'required|string',
            'description' => 'required|string',
        ]);

        $alternative->update([
            'name'        => $request->name,
            'description' => $request->description,
        ]);

        return redirect()->route('admin.alternatives.index');
    }

    public function destroy($id)
    {
        $alternative = Alternative::findOrFail($id);
        $alternative->delete();

        return redirect()->route('admin.alternatives.index');
    }
}
