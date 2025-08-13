<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use Illuminate\Http\Request;

class AdminUnitController extends Controller
{
    public function index()
    {
        $unit = Unit::all();
        return view('admin.project.manageUnit', compact('unit'));
    }

    public function store(Request $request)
    {
        $unit = new Unit();
        $unit->name = $request->name;
        $unit->save();

        return redirect()->route('admin.manageUnit');
    }

    public function delete($id)
    {
        $manageUnit = Unit::find($id);
        $manageUnit->delete();

        return redirect()->route('admin.manageUnit');
    }
}
