<?php

namespace App\Http\Controllers;

use App\Models\State;
use Illuminate\Http\Request;

class StateController extends Controller
{
    public function index()
    {
        $states = State::all();
        return view('dd_menu.state', compact('states'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'state_name' => 'required|string',
            'state_gst' => 'required|digits_between:1,2',
            'location' => 'required|string',
            'remarks' => 'nullable|string',
        ]);

        State::create($request->all());
        return redirect()->back()->with('success', 'State added successfully');
    }

    public function update(Request $request, $id)
    {
        $state = State::findOrFail($id);
        $state->update($request->all());
        return response()->json(['success' => true]);
    }

    public function destroy($id)
    {
        State::destroy($id);
        return redirect()->back()->with('success', 'State deleted successfully');
    }
}

