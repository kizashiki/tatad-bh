<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\HouseRule;
use Illuminate\Http\Request;

class HouseRuleController extends Controller
{
    public function index()
    {
        return view('owner.rules.index', ['rules' => HouseRule::orderBy('sort_order')->orderBy('id')->get()]);
    }

    public function create()
    {
        return view('owner.rules.form', ['rule' => new HouseRule(['sort_order' => (HouseRule::max('sort_order') ?? 0) + 1])]);
    }

    public function store(Request $request)
    {
        HouseRule::create($this->validated($request));

        return redirect()->route('owner.rules.index')->with('success', 'House rule added.');
    }

    public function edit(HouseRule $rule)
    {
        return view('owner.rules.form', compact('rule'));
    }

    public function update(Request $request, HouseRule $rule)
    {
        $rule->update($this->validated($request));

        return redirect()->route('owner.rules.index')->with('success', 'House rule updated.');
    }

    public function destroy(HouseRule $rule)
    {
        $rule->delete();

        return redirect()->route('owner.rules.index')->with('success', 'House rule deleted.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'body' => ['required', 'string', 'max:2000'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
        ]);
    }
}
