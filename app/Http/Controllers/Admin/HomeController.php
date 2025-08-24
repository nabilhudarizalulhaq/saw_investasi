<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Alternative;
use App\Models\Criteria;

class HomeController extends Controller
{
    public function __invoke(Request $request)
    {
        $criterias = Criteria::count();
        $alternatives = Alternative::count();

        return inertia('Admin/Home/Index', [
            'criterias'      => $criterias,
            'alternatives'    => $alternatives,
        ]);
    }
}
