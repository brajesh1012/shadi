<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\State;
use Illuminate\Http\Request;

class CityController extends Controller
{

    public function index(Request $request)
    {

        $query = City::with('state');

        if ($request->filled('search')) {

            $search = $request->search;

            $query->where(function($q) use ($search){

                $q->where('name_en','like',"%{$search}%")
                  ->orWhere('name_hi','like',"%{$search}%");

            });

        }

        $cities = $query->latest()
                        ->paginate(10)
                        ->withQueryString();

        return view('admin.city.index',compact('cities'));

    }


    public function create()
    {

        $states = State::get()
			->mapWithKeys(function($state){

			return [

			$state->id =>
			$state->name_en.' ('.$state->name_hi.')'

			];

			});

			return view('admin.city.create',compact('states'));

    }


    public function store(Request $request)
    {

        $request->validate([

            'state_id'=>'required',
            'name_en'=>'required',
            'name_hi'=>'required'

        ]);

        City::create($request->all());

        return redirect()->route('admin.city.index')
        ->with('success','City created successfully');

    }


    public function edit(City $city)
    {

        $states = State::get()
			->mapWithKeys(function($state){

			return [

			$state->id =>
			$state->name_en.' ('.$state->name_hi.')'

			];

			});

			return view('admin.city.edit',
			compact('city','states'));


    }


    public function update(Request $request,City $city)
    {

        $request->validate([

            'state_id'=>'required',
            'name_en'=>'required',
            'name_hi'=>'required'

        ]);

        $city->update($request->all());

        return redirect()->route('admin.city.index')
        ->with('success','City updated successfully');

    }


    public function destroy(City $city)
    {

        $city->delete();

        return back()->with('success','City deleted successfully');

    }

}
