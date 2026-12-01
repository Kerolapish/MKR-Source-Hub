<?php

namespace App\Http\Controllers;

use App\Models\Contractor;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ContractorController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $minRating = (float) $request->query('min_rating', 0);

        $contractorsQuery = Contractor::query()->withCount('projects as linked_jobs');

        if ($search !== '') {
            $contractorsQuery->where(function ($query) use ($search) {
                $query->where('company_name', 'like', '%'.$search.'%')
                    ->orWhere('registration_no', 'like', '%'.$search.'%')
                    ->orWhere('contact_person', 'like', '%'.$search.'%')
                    ->orWhere('email', 'like', '%'.$search.'%');
            });
        }

        if ($minRating > 0) {
            $contractorsQuery->where('performance_rating', '>=', $minRating);
        } else {
            $minRating = 0;
        }

        $contractors = $contractorsQuery
            ->orderByDesc('performance_rating')
            ->orderByDesc('id')
            ->get();

        $historyId = max(0, (int) $request->query('history_id', 0));
        $historyContractor = $historyId > 0 ? Contractor::find($historyId) : null;
        $projectHistory = $historyContractor
            ? $historyContractor->projects()
                ->orderByDesc('projects.start_date')
                ->orderByDesc('projects.id')
                ->get()
            : collect();

        $editingContractor = $request->old('contractor_id')
            ? Contractor::find($request->old('contractor_id'))
            : null;

        return view('contractors.index', compact(
            'contractors',
            'search',
            'minRating',
            'historyId',
            'historyContractor',
            'projectHistory',
            'editingContractor'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->validationRules());
        $data['phone_number'] = $data['phone_number'] ?? '';
        $data['address'] = $data['address'] ?? '';

        Contractor::create($data);

        return redirect()->route('contractors.index')->with('success', 'Contractor registered successfully.');
    }

    public function update(Request $request, Contractor $contractor): RedirectResponse
    {
        $data = $request->validate($this->validationRules($contractor));
        $data['phone_number'] = $data['phone_number'] ?? '';
        $data['address'] = $data['address'] ?? '';

        $contractor->update($data);

        return redirect()->route('contractors.index')->with('success', 'Contractor updated successfully.');
    }

    public function destroy(Contractor $contractor): RedirectResponse
    {
        if ($contractor->projects()->exists()) {
            return redirect()->route('contractors.index')
                ->with('error', 'Cannot delete a contractor with linked project history.');
        }

        try {
            $contractor->delete();
        } catch (QueryException $exception) {
            report($exception);

            return redirect()->route('contractors.index')
                ->with('error', 'The contractor could not be deleted because related records still exist.');
        }

        return redirect()->route('contractors.index')->with('success', 'Contractor deleted successfully.');
    }

    private function validationRules(?Contractor $contractor = null): array
    {
        return [
            'company_name' => ['required', 'string', 'max:200'],
            'registration_no' => [
                'required',
                'string',
                'max:100',
                Rule::unique('contractors', 'registration_no')->ignore($contractor?->getKey()),
            ],
            'contact_person' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:191'],
            'phone_number' => ['required', 'string', 'max:30'],
            'address' => ['nullable', 'string'],
            'performance_rating' => ['required', 'numeric', 'between:1,5'],
        ];
    }
}
