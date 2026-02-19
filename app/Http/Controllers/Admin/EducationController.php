<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Education;
use Illuminate\Http\Request;

class EducationController extends Controller
{
    public function index(Request $request)
    {
        $query = Education::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name_en', 'like', "%{$search}%")
                  ->orWhere('name_hi', 'like', "%{$search}%");
            });
        }

        $educations = $query->latest()->paginate(10)->withQueryString();

        return view('admin.education.index', compact('educations'));
    }

    public function create()
    {
        return view('admin.education.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name_en' => 'required|unique:educations,name_en',
            'name_hi' => 'required',
        ]);

        Education::create($request->all());

        return redirect()->route('admin.education.index')
            ->with('success', 'Education created successfully');
    }

    public function edit(Education $education)
    {
        return view('admin.education.edit', compact('education'));
    }

    public function update(Request $request, Education $education)
    {
        $request->validate([
            'name_en' => 'required|unique:educations,name_en,' . $education->id,
            'name_hi' => 'required',
        ]);

        $education->update($request->all());

        return redirect()->route('admin.education.index')
            ->with('success', 'Education updated successfully');
    }

    public function destroy(Education $education)
    {
        $education->delete();

        return back()->with('success', 'Education deleted successfully');
    }
}
