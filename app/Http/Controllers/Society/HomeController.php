<?php

namespace App\Http\Controllers\Society;

use App\Http\Controllers\Controller;
use App\Models\Alternative;
use App\Models\Criteria;
use App\Models\Data;
use App\Models\Input;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function home()
    {
        return inertia('Society/Home/Home');
    }

    public function __invoke(Request $request)
    {
        $criterias = Criteria::get();
        $alternatives = Alternative::get();

        return inertia('Society/Home/Index', [
            'criterias' => $criterias,
            'alternatives' => $alternatives,
        ]);
    }

    public function store(Request $request)
    {
        $form = $request->form;

        // $alternativeId = $form['alternative_id'];
        // unset($form['alternative_id']);

        $input = Input::create([
            'session_code' => uniqid('S_'),
            'alternative_id' => null,
        ]);

        foreach ($form as $criteriaId => $value) {
            Data::create([
                'input_id' => $input->id,
                'criteria_id' => $criteriaId,
                'value' => $value,
            ]);
        }

        return redirect()->route('society.result');
    }

    public function destroy($session_code)
    {
        DB::transaction(function () use ($session_code) {
            $inputs = Input::where('session_code', $session_code)->get();

            foreach ($inputs as $input) {
                $input->data()->delete();
                $input->delete();
            }
        });

        return back()->with('message', 'Data berhasil dihapus.');
    }

    public function table()
    {
        return inertia('Society/Home/Table');
    }
}
