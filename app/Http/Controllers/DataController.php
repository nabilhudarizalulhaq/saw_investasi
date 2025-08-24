<?php

namespace App\Http\Controllers;

use App\Models\Data;
use App\Models\Input;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DataController extends Controller
{
    public function store(Request $request)
    {
        $form = $request->form;

        $alternativeId = $form['alternative_id'];
        unset($form['alternative_id']);

        $input = Input::create([
            'session_code' => uniqid('S_'),
            'alternative_id' => $alternativeId,
        ]);

        foreach ($form as $criteriaId => $value) {
            Data::create([
                'input_id' => $input->id,
                'criteria_id' => $criteriaId,
                'value' => $value,
            ]);
        }

        return redirect()->route('user.result');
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
}
