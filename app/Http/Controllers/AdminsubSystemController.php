<?php

namespace App\Http\Controllers;
use App\Models\Project;
use App\Models\ManageDescription;
use Illuminate\Http\Request;
use App\Models\ManagesubSystem;

class AdminsubSystemController extends Controller
{

    public function adminManagesubSystemstore(Request $request)
    {
        $subSystem = new ManagesubSystem();
        $subSystem->name = $request->name;
        $subSystem->save();
        return redirect()->route('admin.project.managesubSystem');
    }

    public function adminDelete($id) {
        $subSystem = ManagesubSystem::find($id);
        $subSystem->delete();
        return redirect()->route('admin.project.managesubSystem', compact('subSystem'));
    }

    public function manageDescription() 
    {
        $project = Project::all();
        $managesubSystem = ManagesubSystem::all();
        $manageDescription = ManageDescription::all();
        return view('admin.project.manageDescription', compact('project', 'managesubSystem', 'manageDescription'));
    }

    public function manageDescriptionDelete($id)
    {
        $manageDescription = manageDescription::find($id);
        $manageDescription->delete();
        return redirect()->route('admin.project.manageDescription');
    }
}
