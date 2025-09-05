<?php

namespace App\Http\Controllers;

use App\Models\Country;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CountryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = DB::table('countries')->orderBy('id', 'DESC')->paginate(5);
        return response()->json($data);
        return view('country.list', compact('data'));
    }
    public function countryList()
    {
        $data = DB::table('countries')->orderBy('id', 'DESC')->paginate(5);
        return view('country.list', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data = Country::orderBy('id', 'DESC')->paginate(5);
        return view('country.create', compact('data'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
        ]);
        $data = new Country();
        $data->name = $request->name;
        $data->save();
        // return redirect()->route('country.index')->with('success', 'Country Added Successfully');
        return response()->json([
            'message' => 'Country Added Successfully'
        ]);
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
    public function edit(string $id)
    {
        $data = Country::find($id);
        return response()->json($data);
        return view('country.edit', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required',
        ]);
        $data = Country::find($id);
        $data->name = $request->name;
        $data->save();
        return response()->json([
            'message' => 'Country Updated Successfully'
        ]);
        return redirect()->route('country.index')->with('success', 'Country Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $data = Country::find($id);
        $data->delete();
        session()->flash('success', 'Country Deleted Successfully');
        return response()->json([
            'message' => 'Country Deleted Successfully'
        ]);
        return redirect()->route('country.index')->with('success', 'Country Deleted Successfully');
    }

    public function getCountry()
    {
        $data = Country::all();
        return response()->json($data);
    }
}
