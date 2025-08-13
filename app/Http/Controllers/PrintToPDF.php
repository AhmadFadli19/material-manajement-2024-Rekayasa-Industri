<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\PrintPDF;
use Illuminate\Http\Request;
use App\Models\Specification;
use App\Models\SpecificationBulkMaterial;

class PrintToPDF extends Controller
{
    public function indexthree($projectId)
    {
        // Get project-specific specifications
        $specification = Specification::where('project_id', $projectId)->get();

        // Calculate total price for project-specific specifications
        $totalPrice = $specification->sum(function ($item) {
            return $item->qty * $item->unit_price;
        });

        $printPDF = PrintPDF::first(); // Assuming you want to keep the PDF settings global
        $project = Project::findOrFail($projectId);

        // Get project-specific bulk materials through subsystem descriptions
        $specificationBulkMaterial = SpecificationBulkMaterial::whereHas('subSystemDescription', function ($query) use ($projectId) {
            $query->where('project_id', $projectId);
        })->get();

        return view('admin.project.printthree', compact(
            'specification',
            'totalPrice',
            'printPDF',
            'project',
            'projectId',
            'specificationBulkMaterial'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'img' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        // Update or create PrintPDF record
        $printPDF = PrintPDF::firstOrNew();

        if ($request->hasFile('img')) {
            $image = $request->file('img');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads/pdf-headers'), $imageName);
            $printPDF->img = 'uploads/pdf-headers/' . $imageName;
        }

        $printPDF->table_title1 = $request->table_title1;
        $printPDF->table_title2 = $request->table_title2;
        $printPDF->specification = $request->specification;
        $printPDF->table_title3 = $request->table_title3;
        $printPDF->description = $request->description;
        $printPDF->footer = $request->footer;
        $printPDF->save();

        return redirect()->route('admin.printthree', ['projectId' => $request->projectId]);
    }
}
