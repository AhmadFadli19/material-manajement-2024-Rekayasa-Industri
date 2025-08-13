<?php

namespace App\Http\Controllers;

use App\Models\subSystem;
use App\Models\subSystemDescription;
use App\Models\Specification;
use App\Models\SpecificationBulkMaterial;
use App\Models\PrintPDF;
use Illuminate\Http\Request;
use Codedge\Fpdf\Fpdf\Fpdf;

class CustomPDFController extends Fpdf
{
    public function Header()
    {
        $tablePdf = PrintPDF::first();
        $this->SetFont("Arial", "", 12);

        if ($tablePdf && !empty($tablePdf->img)) {
            $imagePath = public_path($tablePdf->img);

            if (file_exists($imagePath)) {
                // Get image dimensions
                list($width, $height) = getimagesize($imagePath);

                // Calculate aspect ratio
                $ratio = $width / $height;

                // Set desired width
                $desiredWidth = 190;

                // Calculate height based on aspect ratio
                $desiredHeight = $desiredWidth / $ratio;

                // Add image to PDF
                $this->Image($imagePath, 10, 10, $desiredWidth, $desiredHeight);

                // Move cursor below the image
                $this->Ln($desiredHeight + 10);
            } else {
                $this->Cell(0, 10, 'Header image not found', 0, 1, 'C');
                $this->Ln(10);
            }
        }
    }

    public function Footer()
    {
        $tablePdf = PrintPDF::first();
        $this->SetY(-15);
        $this->SetFont("Arial", "", 10);
        $this->Cell(0, 10, $tablePdf->footer ?? '', 0, 0, "C");
    }
}
class PrintPDFController extends Controller
{
    public static function print(Request $request, $projectId)
    {
        $tablePdf = PrintPDF::first();

        // Get project-specific data
        $subSystemDescription = subSystemDescription::where('project_id', $projectId)->get();
        $specification = Specification::where('project_id', $projectId)->get();

        // Get bulk materials for the project
        $specificationBulkMaterial = SpecificationBulkMaterial::whereHas('subSystemDescription', function ($query) use ($projectId) {
            $query->where('project_id', $projectId);
        })->get();

        $fpdf = new CustomPDFController('P', 'mm', 'A4');
        $fpdf->AddPage();
        $fpdf->setTitle("Budgeting Report");
        $fpdf->SetFont('Arial', 'B', 13);
        $tableSpacing = 10;

        // ===================================
        // Table Heading 1
        // ===================================
        $initialY = 38;
        $fpdf->SetY($initialY - 6);

        $fpdf->SetX(9);
        $fpdf->Cell(5, 6, "5.", 0, 0, 'L');
        $fpdf->Cell(0, 6, $tablePdf->table_title1, 0, 1, 'L');
        $fpdf->SetY($initialY);

        $fpdf->Cell(15, 6, "NO.", '1', 0, 'C');
        $fpdf->Cell(25, 6, "CODE", '1', 0, 'C');
        $fpdf->Cell(60, 6, "DESCRIPTION", '1', 0, 'C');
        $fpdf->Cell(50, 6, "TYPE", '1', 0, 'C');
        $fpdf->Cell(20, 6, "UNIT", '1', 0, 'C');
        $fpdf->Cell(20, 6, "QTY", '1', 0, 'C');
        $fpdf->Ln();

        // Data Table 1
        $fpdf->SetFont('Arial', '', 11);

        foreach ($specificationBulkMaterial as $index => $item) {
            $x = $fpdf->GetX();
            $y = $fpdf->GetY();
            $colWidths = [15, 25, 60, 50, 20, 20];

            $fpdf->SetXY($x + $colWidths[0] + $colWidths[1], $y);
            $fpdf->MultiCell($colWidths[2], 6, $item->subSystemDescription->Description_name, 0, 'L');
            $newYDescription = $fpdf->GetY();

            $fpdf->SetXY($x + $colWidths[0] + $colWidths[1] + $colWidths[2], $y);
            $fpdf->MultiCell($colWidths[3], 6, $item->material_type, 0, 'L');
            $newYType = $fpdf->GetY();

            $cellHeight = max($newYDescription, $newYType) - $y;
            $fpdf->SetXY($x, $y);

            $fpdf->Cell($colWidths[0], $cellHeight, $index + 1, '1', 0, 'C');
            $fpdf->Cell($colWidths[1], $cellHeight, "Code", '1', 0, 'C');

            // Border Description
            $fpdf->SetXY($x + $colWidths[0] + $colWidths[1], $y);
            $fpdf->Cell($colWidths[2], $cellHeight, '', '1');

            // Border Type
            $fpdf->SetXY($x + $colWidths[0] + $colWidths[1] + $colWidths[2], $y);
            $fpdf->Cell($colWidths[3], $cellHeight, '', '1');

            $fpdf->SetXY($x + $colWidths[0] + $colWidths[1] + $colWidths[2] + $colWidths[3], $y);
            $fpdf->Cell($colWidths[4], $cellHeight, $item->unit, '1', 0, 'C');
            $fpdf->Cell($colWidths[5], $cellHeight, $item->total_material, '1', 0, 'C');
            $fpdf->Ln();
        }

        // ===================================
        // Table Heading 2
        // ===================================
        $fpdf->SetY($fpdf->GetY() + $tableSpacing);
        $fpdf->SetFont('Arial', 'B', 13);
        $fpdf->SetX(9);
        $fpdf->Cell(5, 6, "6.", 0, 0, 'L');
        $fpdf->Cell(0, 6, $tablePdf->table_title2, 0, 1, 'L');

        $fpdf->Cell(15, 6, "NO.", '1', 0, 'C');
        $fpdf->Cell(75, 6, "SPECIFICATION", '1', 0, 'C');
        $fpdf->Cell(60, 6, "SIZE", '1', 0, 'C');
        $fpdf->Cell(20, 6, "UNIT", '1', 0, 'C');
        $fpdf->Cell(20, 6, "QTY", '1', 0, 'C');
        $fpdf->Ln();

        $fpdf->Cell(15, 6, "A.", '1', 0, 'L');
        $fpdf->Cell(75, 6, $tablePdf->specification, 'TB', 0, 'L');
        $fpdf->Cell(60, 6, "", 'TB', 0, 'C');
        $fpdf->Cell(20, 6, "", 'TB', 0, 'C');
        $fpdf->Cell(20, 6, "", 'R', 0, 'C');
        $fpdf->Ln();

        // Data Table 2
        $fpdf->SetFont('Arial', '', 11);
        foreach ($specification as $index => $item) {
            $x = $fpdf->GetX();
            $y = $fpdf->GetY();
            $colWidths = [15, 75, 60, 20, 20];

            $fpdf->SetXY($x + $colWidths[0], $y);
            $fpdf->MultiCell($colWidths[1], 6, $item->specification, 0, 'L');
            $newY1 = $fpdf->GetY();

            $fpdf->SetXY($x + $colWidths[0] + $colWidths[1], $y);
            $fpdf->MultiCell($colWidths[2], 6, "Size", 0, 'L');
            $newY2 = $fpdf->GetY();

            $cellHeightTable2 = max($newY1, $newY2) - $y;

            $fpdf->SetXY($x, $y);
            $fpdf->Cell($colWidths[0], $cellHeightTable2, $index + 1, '1', 0, 'C');

            $fpdf->SetXY($x + $colWidths[0], $y);
            $fpdf->Cell($colWidths[1], $cellHeightTable2, '', '1');

            $fpdf->SetXY($x + $colWidths[0] + $colWidths[1], $y);
            $fpdf->Cell($colWidths[2], $cellHeightTable2, '', '1');

            $fpdf->SetXY($x + $colWidths[0] + $colWidths[1] + $colWidths[2], $y);
            $fpdf->Cell($colWidths[3], $cellHeightTable2, $item->unit, '1', 0, 'C');
            $fpdf->Cell($colWidths[4], $cellHeightTable2, $item->qty, '1', 0, 'C');
            $fpdf->Ln();
        }

        // ===================================
        // Table Heading 3
        // ===================================
        $fpdf->SetY($fpdf->GetY() + $tableSpacing);
        $fpdf->SetFont('Arial', 'B', 13);
        $fpdf->SetX(9);
        $fpdf->Cell(5, 6, "7.", 0, 0, 'L');
        $fpdf->Cell(0, 6, $tablePdf->table_title3, 0, 1, 'L');
        $x = $fpdf->GetX();
        $y = $fpdf->GetY();

        $fpdf->MultiCell(15, 6, "ITEM NO.", '1', 'C');
        $newYHeader = $fpdf->GetY();
        $cellHeightHeader = $newYHeader - $y;

        $fpdf->SetXY($x + 15, $y);
        $fpdf->Cell(17, $cellHeightHeader, "ID NO.", '1', 0, 'C');
        $fpdf->Cell(118, $cellHeightHeader, "DESCRIPTION", '1', 0, 'C');
        $fpdf->Cell(20, $cellHeightHeader, "UNIT", '1', 0, 'C');
        $fpdf->Cell(20, $cellHeightHeader, "QTY", '1', 0, 'C');
        $fpdf->Ln();

        $fpdf->Cell(15, 6, "", '1', 0, 'C');
        $fpdf->Cell(17, 6, "", '1', 0, 'C');
        $fpdf->Cell(118, 6, $tablePdf->description, '1', 0, 'L');
        $fpdf->Cell(20, 6, "", '1', 0, 'C');
        $fpdf->Cell(20, 6, "", '1', 0, 'C');
        $fpdf->Ln();

        // Data Table 3
        $fpdf->SetFont('Arial', '', 11);
        foreach ($specification as $index => $item) {
            $x = $fpdf->GetX();
            $y = $fpdf->GetY();
            $colWidths = [15, 17, 118, 20, 20];

            $fpdf->SetXY($x + $colWidths[0] + $colWidths[1], $y);
            $fpdf->MultiCell($colWidths[2], 6, $item->subSystemDescription->Description_name, '1', 'L');
            $newY = $fpdf->GetY();
            $cellHeight = $newY - $y;

            $fpdf->SetXY($x, $y);
            $fpdf->Cell($colWidths[0], $cellHeight, $index + 1 . ".", '1', 0, 'C');
            $fpdf->Cell($colWidths[1], $cellHeight, $item->id_no, '1', 0, 'C');

            $fpdf->SetXY($x + $colWidths[0] + $colWidths[1] + $colWidths[2], $y);
            $fpdf->Cell($colWidths[3], $cellHeight, $item->unit, '1', 0, 'C');
            $fpdf->Cell($colWidths[4], $cellHeight, $item->qty, '1', 0, 'C');
            $fpdf->Ln();
        }

        $fpdf->Output();
        exit;
    }
}
