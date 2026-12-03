<?php

namespace App\Http\Controllers;

use App\Models\GradingPeriod;
use App\Models\GradeComponent;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GradeComponentController extends Controller
{
    public function index(GradingPeriod $gradingPeriod)
    {
        $components = GradeComponent::where(
            'grading_period_id',
            $gradingPeriod->id
        )->orderBy('id')->get();

        $totalWeight = $components->sum('weight');

        return view('grade-components.index', compact(
            'gradingPeriod',
            'components',
            'totalWeight'
        ));
    }

    public function store(Request $request, GradingPeriod $gradingPeriod)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('grade_components', 'name')
                    ->where('grading_period_id', $gradingPeriod->id),
            ],
            'weight' => ['required', 'numeric', 'gt:0', 'lte:100'],
        ]);

        GradeComponent::create([
            'academic_year_id' => $gradingPeriod->academic_year_id,
            'grading_period_id' => $gradingPeriod->id,
            'name' => $validated['name'],
            'weight' => $validated['weight'],
            'is_active' => true,
        ]);

        return redirect()
            ->route('grade-components.index', $gradingPeriod)
            ->with('success', 'Grading component added successfully.');
    }

    public function update(Request $request, GradingPeriod $gradingPeriod, GradeComponent $gradeComponent)
    {
        abort_unless(
            $gradeComponent->grading_period_id == $gradingPeriod->id,
            404
        );

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('grade_components', 'name')
                    ->where('grading_period_id', $gradingPeriod->id)
                    ->ignore($gradeComponent->id),
            ],
            'weight' => ['required', 'numeric', 'gt:0', 'lte:100'],
        ]);

        $gradeComponent->update($validated);

        return redirect()
            ->route('grade-components.index', $gradingPeriod)
            ->with('success', 'Grading component updated successfully.');
    }

    public function destroy(GradingPeriod $gradingPeriod, GradeComponent $gradeComponent)
    {
        abort_unless(
            $gradeComponent->grading_period_id == $gradingPeriod->id,
            404
        );

        $gradeComponent->delete();

        return redirect()
            ->route('grade-components.index', $gradingPeriod)
            ->with('success', 'Grading component deleted successfully.');
    }
}
