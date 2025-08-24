<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Alternative;
use App\Models\Criteria;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function __invoke(Request $request)
    {
        $criterias = Criteria::get();
        $alternatives = Alternative::get();

        return inertia('User/Index', [
            'criterias' => $criterias,
            'alternatives' => $alternatives,
        ]);
    }
}
