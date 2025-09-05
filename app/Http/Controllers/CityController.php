<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\State;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = DB::table('cities')
            ->join('states', 'cities.state_id', '=', 'states.id')
            ->join('countries', 'states.country_id', '=', 'countries.id')
            ->select('cities.*', 'states.name as state_name', 'states.id as state_id', 'countries.name as country_name', 'countries.id as country_id')
            ->orderBy('cities.id', 'desc')
            ->paginate(5);
        return response()->json($data);
        return view('city.index', compact('data'));
    }
    
    public function cityList()
    {
        $data = DB::table('cities')
            ->join('states', 'cities.state_id', '=', 'states.id')
            ->join('countries', 'states.country_id', '=', 'countries.id')
            ->select('cities.*', 'states.name as state_name', 'states.id as state_id', 'countries.name as country_name', 'countries.id as country_id')
            ->orderBy('cities.id', 'desc')
            ->paginate(5);
        return view('city.list', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data = DB::table('cities')
            ->join('states', 'cities.state_id', '=', 'states.id')
            ->join('countries', 'states.country_id', '=', 'countries.id')
            ->select('cities.*', 'states.name as state_name', 'states.id as state_id', 'countries.name as country_name', 'countries.id as country_id')
            ->orderBy('cities.id', 'desc')
            ->paginate(5);
        // ->get();
        // $countries = DB::table('countries')->get();
        $states = DB::table('states')->get();
        return view('city.create', compact('states', 'data'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
        ]);
        $data = new City();
        $data->name = $request->name;
        $data->state_id = $request->state_id;
        $data->save();
        return response()->json([
            'message' => 'City created successfully!',
        ]);
        return redirect()->route('city.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, string $id)
    {
        $data = DB::table('cities')
            ->join('states', 'cities.state_id', '=', 'states.id')
            ->join('countries', 'states.country_id', '=', 'countries.id')
            ->select('cities.*', 'states.name as state_name', 'states.id as state_id', 'countries.name as country_name', 'countries.id as country_id')
            ->where('cities.id', $id)
            ->where('states.id', $request->state_id)
            ->get();
        return response()->json($data);
        $data = City::find($id);
        return view('city.edit', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required',
        ]);
        $data = City::find($id);
        $data->name = $request->name;
        $data->state_id = $request->state_id;
        $data->save();
        return response()->json([
            'message' => 'City updated successfully!',
        ]);
        return redirect()->route('city.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $data = City::find($id);
        $data->delete();
        return response()->json([
            'message' => 'City deleted successfully!',
        ]);
        return redirect()->route('city.index');
    }
}
