<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Occupation;
use Illuminate\Http\Request;

class OccupationController extends Controller
{
    public function index(Request $request)
    {
        $query = Occupation::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name_en', 'like', "%{$search}%")
                  ->orWhere('name_hi', 'like', "%{$search}%");
            });
        }

        $occupations = $query->latest()->paginate(10)->withQueryString();

        return view('admin.occupation.index', compact('occupations'));
    }

    public function create()
    {
        return view('admin.occupation.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name_en' => 'required|unique:occupations,name_en',
            'name_hi' => 'required',
        ]);

        Occupation::create($request->all());

        return redirect()->route('admin.occupation.index')
            ->with('success', 'Occupation created successfully');
    }

    public function edit(Occupation $occupation)
    {
        return view('admin.occupation.edit', compact('occupation'));
    }

    public function update(Request $request, Occupation $occupation)
    {
        $request->validate([
            'name_en' => 'required|unique:occupations,name_en,' . $occupation->id,
            'name_hi' => 'required',
        ]);

        $occupation->update($request->all());

        return redirect()->route('admin.occupation.index')
            ->with('success', 'Occupation updated successfully');
    }

    public function destroy(Occupation $occupation)
    {
        $occupation->delete();

        return back()->with('success', 'Occupation deleted successfully');
    }
}
