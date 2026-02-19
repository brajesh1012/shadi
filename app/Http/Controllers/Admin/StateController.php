<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\State;
use Illuminate\Http\Request;

class StateController extends Controller
{

    public function index(Request $request)
    {

        $query = State::query();

        if ($request->filled('search')) {

            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->where('name_en','like',"%{$search}%")
                  ->orWhere('name_hi','like',"%{$search}%");

            });
        }

        $states = $query->latest()
                        ->paginate(10)
                        ->withQueryString();

        return view('admin.state.index',compact('states'));

    }


    public function create()
    {
        return view('admin.state.create');
    }


    public function store(Request $request)
    {

        $request->validate([

            'name_en'=>'required|unique:states,name_en',
            'name_hi'=>'required'

        ]);

        State::create($request->all());

        return redirect()->route('admin.state.index')
        ->with('success','State created successfully');

    }


    public function edit(State $state)
    {

        return view('admin.state.edit',compact('state'));

    }


    public function update(Request $request,State $state)
    {

        $request->validate([

            'name_en'=>'required|unique:states,name_en,'.$state->id,
            'name_hi'=>'required'

        ]);

        $state->update($request->all());

        return redirect()->route('admin.state.index')
        ->with('success','State updated successfully');

    }


    public function destroy(State $state)
    {

        $state->delete();

        return back()->with('success','State deleted successfully');

    }

}
