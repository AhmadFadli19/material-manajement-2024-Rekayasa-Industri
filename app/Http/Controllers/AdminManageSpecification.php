<?php

namespace App\Http\Controllers;

use App\Models\subSystem;
use App\Models\ManageDescription;
use Illuminate\Http\Request;
use App\Models\ManagesubSystem;
use App\Models\ManageSpecification;

class AdminManageSpecification extends Controller
{
    public function index()
    {
        $manageSpecification = ManageSpecification::all();
        $managesubSystem = ManagesubSystem::all();
        // Kita tidak perlu load semua Description di awal
        $manageDescription = ManageDescription::all();
        $subSystem = subSystem::all();

        return view('admin.project.manageSpecification', compact(
            'manageSpecification',
            'managesubSystem',
            'manageDescription',
            'subSystem'
        ));
    }

    // Tambah method baru untuk AJAX
    public function getDescriptions($subSystemName)
    {
        $Descriptions = ManageDescription::where('name', $subSystemName)->get();
        return response()->json($Descriptions);
    }

    public function store(Request $request)
    {
        $specification = new ManageSpecification();
        $specification->name = $request->name;
        $specification->specification_name = $request->specification_name;
        $specification->Description_name    = $request->Description_name;
        $specification->save();

        return redirect()->route('admin.manageSpecification.index');
    }

    public function delete($id) 
    {
        $manageSpecification = ManageSpecification::find($id);
        $manageSpecification->delete();
        return redirect()->route('admin.manageSpecification.index');
    }
}
