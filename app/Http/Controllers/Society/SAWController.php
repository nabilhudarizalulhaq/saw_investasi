<?php

namespace App\Http\Controllers\Society;

use App\Http\Controllers\Controller;
use App\Models\Input;
use App\Models\Criteria;
use App\Models\Alternative;
use App\Models\Data;
use Inertia\Inertia;

class SAWController extends Controller
{
    public function __invoke()
    {
        $criterias = Criteria::all();
        $inputs = Input::with('data')->get();
        $alternatives = Alternative::with('criteriaValues')->get();

        $normalization = [];
        $scores = [];

        // Hitung normalisasi SAW per kriteria
        foreach ($criterias as $criteria) {
            $values = Data::where('criteria_id', $criteria->id)->pluck('value');
            $max = $values->max() ?: 1; // aman dari pembagian 0
            $min = $values->min() ?: 1;

            foreach ($inputs as $input) {
                $value = $input->data->firstWhere('criteria_id', $criteria->id)?->value ?? 0;

                $normalizedValue = ($value == 0)
                    ? 0
                    : ($criteria->type === 'benefit'
                        ? $value / $max
                        : $min / $value);

                $normalization[$input->id][$criteria->id] = $normalizedValue;
            }
        }

        foreach ($inputs as $input) {
            $total = 0;
            $inputValues = [];

            foreach ($criterias as $criteria) {
                $normalized = $normalization[$input->id][$criteria->id];
                $total += $normalized * $criteria->weight;

                $inputValues[$criteria->name] = $input->data->firstWhere('criteria_id', $criteria->id)?->value ?? '-';
            }

            $userValues = $input->data->pluck('value', 'criteria_id')->toArray();

            $matchingAlternatives = [];

            // Cari semua alternatif yang inputnya sesuai range tiap kriteria
            foreach ($alternatives as $alt) {
                $isMatch = true;

                foreach ($criterias as $criteria) {
                    $inputVal = $userValues[$criteria->id] ?? null;

                    $min = $alt->criteriaValues->firstWhere('criteria_id', $criteria->id)?->min ?? null;
                    $max = $alt->criteriaValues->firstWhere('criteria_id', $criteria->id)?->max ?? null;

                    if ($inputVal === null || $min === null || $max === null) {
                        $isMatch = false;
                        break;
                    }

                    if ($inputVal < $min || $inputVal > $max) {
                        $isMatch = false;
                        break;
                    }
                }

                if ($isMatch) {
                    $matchingAlternatives[] = $alt;
                }
            }

            // Hitung skor SAW tiap alternatif yang cocok
            $altScores = [];
            foreach ($matchingAlternatives as $alt) {
                $altScore = 0;
                foreach ($criterias as $criteria) {
                    $inputVal = $userValues[$criteria->id] ?? 0;
                    $maxVal = Data::where('criteria_id', $criteria->id)->max('value') ?: 1;
                    $minVal = Data::where('criteria_id', $criteria->id)->min('value') ?: 1;

                    $normalized = ($inputVal == 0)
                        ? 0
                        : ($criteria->type === 'benefit'
                            ? $inputVal / $maxVal
                            : $minVal / $inputVal);

                    $altScore += $normalized * $criteria->weight;
                }

                $altScores[$alt->name] = $altScore;
            }

            // Ambil semua alternatif dengan skor mendekati yang tertinggi
            $bestAlternatives = [];
            if (!empty($altScores)) {
                $highestScore = max($altScores);
                $tolerance = 0.01; // toleransi agar menampilkan lebih dari satu jika skor hampir sama

                foreach ($altScores as $altName => $altScore) {
                    if ($altScore >= $highestScore - $tolerance) {
                        $bestAlternatives[] = [
                            'name' => $altName,
                            'score' => round($altScore, 4)
                        ];
                    }
                }
            }

            $scores[] = [
                'session_code' => $input->session_code,
                'alternatives' => $bestAlternatives,
                'score' => round($total, 4),
                'inputs' => $inputValues
            ];
        }

        // Urutkan skor total descending
        usort($scores, fn($a, $b) => $b['score'] <=> $a['score']);

        return Inertia::render('Society/Home/Result', [
            'scores' => $scores,
            'criterias' => $criterias->pluck('name'),
        ]);
    }
}
