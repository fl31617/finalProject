<?php

namespace App\Http\Controllers;


use App\Models\Sightseeing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rules\In;

class SightseeingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $sightseeings = Sightseeing::all();

        return view('sightseeings.index', [
            'title' => 'All Sightseeing Places',
            'sightseeings' => $sightseeings,
        ]);
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        return view('sightseeings.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'entry_fee' => 'required|integer',
            'duration_hours' => 'required|integer',
            'category' => 'required|string|max:255',
            'best_season' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'organizer_name' => 'required|string|max:255',
            'contact_email' => 'required|email|max:255',
        ]);

        $validatedData['user_id']=1;

        Sightseeing::create($validatedData);


        return redirect()->route('sightseeings.index')->with('success', 'Sightseeing place created successfully.');

    }

    /**
     * Display the specified resource.
     */
    public function show(Sightseeing $sightseeing)
    {
        return view('sightseeings.show', compact('sightseeing'));
    }

    /**
     * Show the form for editing the specified resource.
     */

    public function edit(Sightseeing $sightseeing)
    {
        return view('sightseeings.edit', compact('sightseeing'));
    }



    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Sightseeing $sightseeing)
    {
        //
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'entry_fee' => 'required|integer',
            'duration_hours' => 'required|integer',
            'category' => 'required|string|max:255',
            'best_season' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'organizer_name' => 'required|string|max:255',
            'contact_email' => 'required|email|max:255',
        ]);

        $validatedData['user_id'] = 1;
        $sightseeing->update($validatedData);
        return redirect()->route('sightseeings.index')->with('success', 'Sightseeing place updated successfully.');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Sightseeing $sightseeing): RedirectResponse
    {
        $sightseeing->delete();

        return redirect()
            ->route('sightseeings.index')
            ->with('success', 'Sightseeing place deleted successfully!');
    }
}
