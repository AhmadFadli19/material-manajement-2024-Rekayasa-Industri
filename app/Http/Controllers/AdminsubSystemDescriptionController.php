<?php

namespace App\Http\Controllers;

use App\Models\ManageDescription;
use App\Models\subSystemDescription;
use Illuminate\Http\Request;

class AdminsubSystemDescriptionController extends Controller
{
    public function store(Request $request)
    {
        $subSystemDescription = new ManageDescription();
        $subSystemDescription->name = $request->name;
        $subSystemDescription->Description_name = $request->Description_name;
        $subSystemDescription->save();

        return redirect()->route('admin.project.manageDescription');
    }
}
