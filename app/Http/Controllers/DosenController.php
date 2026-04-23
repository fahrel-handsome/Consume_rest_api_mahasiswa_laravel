<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use Illuminate\Http\Request;

class DosenController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $dosen = Dosen::all();
        return response()->json($dosen);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
    $dosen = Dosen::findOrFail($id);
    return response()->json($dosen);
    }
    /**
     * Update the specified resource in storage.
     */
   public function update(Request $request, $id)
    {
    $dosen = Dosen::findOrFail($id);
    $dosen->update($request->all());
    return response()->json($dosen);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
    Dosen::destroy($id);
    return response()->json(null, 204);
    }
}