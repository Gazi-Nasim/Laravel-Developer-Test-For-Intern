<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\State;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StateController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = DB::table('states')
            ->join('countries', 'states.country_id', '=', 'countries.id')
            ->select('states.name', 'states.id', 'countries.name as country_name', 'countries.id as country_id')
            ->orderBy('states.id', 'DESC')
            ->paginate(5);
        return response()->json($data);
        return view('state.index', compact('data'));
    }

    public function stateList()
    {
        $data = DB::table('states')
            ->join('countries', 'states.country_id', '=', 'countries.id')
            ->select('states.name', 'states.id', 'countries.name as country_name', 'countries.id as country_id')
            ->orderBy('states.id', 'DESC')
            ->paginate(5);
        return view('state.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $countries = Country::all();
        $data = DB::table('states')
            ->join('countries', 'states.country_id', '=', 'countries.id')
            ->select('states.name', 'states.id', 'countries.name as country_name', 'countries.id as country_id')
            ->orderBy('states.id', 'DESC')
            ->paginate(5);

        return view('state.create', compact('countries', 'data'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'country_id' => 'required',
        ]);
        $data = new State;
        $data->name = $request->name;
        $data->country_id = $request->country_id;
        $data->save();
        return response()->json([
            'message' => 'State Stored Successfully'
        ]);
        return redirect()->route('state.index')->with('success', 'State Stored Successfully');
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
        $countries = Country::get();
        $data = State::find($id);
        $data = DB::table('states')
            ->join('countries', 'states.country_id', '=', 'countries.id')
            ->select('states.name', 'states.id', 'countries.name as country_name', 'countries.id as country_id')
            ->orderBy('states.id', 'DESC')
            ->where('states.id', $id)
            ->where('countries.id', $request->country_id)
            ->get();
        return response()->json([
            'data' => $data
        ]);
        return view('state.edit', compact('data', 'countries'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required',
            'country_id' => 'required',
        ]);
        $data = State::find($id);
        $data->name = $request->name;
        $data->country_id = $request->country_id;
        $data->save();
        return response()->json([
            'message' => 'State Updated Successfully'
        ]);
        return redirect()->route('state.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $data = State::find($id);
        $data->delete();
        return response()->json([
            'message' => 'State Deleted Successfully'
        ]);
        return redirect()->route('state.index');
    }
}
