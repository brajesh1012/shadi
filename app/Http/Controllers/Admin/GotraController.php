<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gotra;
use Illuminate\Http\Request;

class GotraController extends Controller
{
    public function index(Request $request)
	{
		$query = Gotra::query();

		if ($request->filled('search')) {
			$search = $request->search;

			$query->where(function ($q) use ($search) {
				$q->where('name_en', 'like', "%{$search}%")
				  ->orWhere('name_hi', 'like', "%{$search}%");
			});
		}

		$gotras = $query->latest()->paginate(10)->withQueryString();

		return view('admin.gotra.index', compact('gotras'));
	}

    public function create()
    {
        return view('admin.gotra.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name_en' => 'required|unique:gotras,name_en',
            'name_hi' => 'required',
        ]);

        Gotra::create($request->all());

        return redirect()->route('admin.gotra.index')
            ->with('success', 'Gotra created successfully');
    }

    public function edit(Gotra $gotra)
    {
        return view('admin.gotra.edit', compact('gotra'));
    }

    public function update(Request $request, Gotra $gotra)
    {
        $request->validate([
            'name_en' => 'required|unique:gotras,name_en,' . $gotra->id,
            'name_hi' => 'required',
        ]);

        $gotra->update($request->all());

        return redirect()->route('admin.gotra.index')
            ->with('success', 'Gotra updated successfully');
    }

    public function destroy(Gotra $gotra)
    {
        $gotra->delete();

        return back()->with('success', 'Gotra deleted successfully');
    }
}
