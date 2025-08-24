<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Criteria;
use Illuminate\Http\Request;

class CriteriaController extends Controller
{
    public function index()
    {
        $criterias = Criteria::when(request()->q, function ($criterias) {
            $criterias = $criterias->where('name', 'like', '%' . request()->q . '%');
        })->latest()->paginate(10);

        $criterias->appends(['q' => request()->q]);

        return inertia('Admin/Criterias/Index', [
            'criterias' => $criterias,
        ]);
    }

    public function create()
    {
        return inertia('Admin/Criterias/Create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'   => 'required|string',
            'type'   => 'required|string',
            'weight' => 'required|numeric|min:0|max:1',
        ]);

        Criteria::create([
            'name'   => $request->name,
            'type'   => $request->type,
            'weight' => $request->weight,
        ]);

        return redirect()->route('admin.criterias.index');
    }

    public function edit($id)
    {
        $criteria = Criteria::findOrFail($id);

        return inertia('Admin/Criterias/Edit', [
            'criteria' => $criteria,
        ]);
    }

    public function update(Request $request, Criteria $criteria)
    {
        $request->validate([
            'name'   => 'required|string',
            'type'   => 'required|string',
            'weight' => 'required|numeric|min:0|max:1',
        ]);

        $criteria->update([
            'name'   => $request->name,
            'type'   => $request->type,
            'weight' => $request->weight,
        ]);

        return redirect()->route('admin.criterias.index');
    }

    public function destroy($id)
    {
        $criteria = Criteria::findOrFail($id);
        $criteria->delete();

        return redirect()->route('admin.criterias.index');
    }
}
