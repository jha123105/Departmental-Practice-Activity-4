<?php
namespace App\Http\Controllers;
use App\Models\MuralInspection;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller {
    // Shared filter logic
    private function getFilteredData(Request $request) {
        $query = MuralInspection::query();
        
        if ($request->filled('site_type')) { $query->where('site_type', $request->site_type); }
        if ($request->filled('priority')) { $query->where('follow_up_priority', $request->priority); }
        if ($request->filled('mural_code')) { $query->where('mural_code', $request->mural_code); }
        
        return $query->orderBy('inspection_date', 'desc')->get();
    }

    public function index(Request $request) {
        $inspections = $this->getFilteredData($request);
        return view('reports.index', compact('inspections'));
    }

    public function exportPdf(Request $request) {
        $inspections = $this->getFilteredData($request);
        $pdf = Pdf::loadView('reports.pdf', compact('inspections'))->setPaper('a4', 'landscape');
        return $pdf->download('mural_inspection_report.pdf');
    }

    public function exportExcel(Request $request) {
        $inspections = $this->getFilteredData($request);
        return response()->streamDownload(function () use ($inspections) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Mural Code', 'Mural Name', 'Site Type', 'Inspection Date', 'Condition', 'Affected Area (%)', 'Priority']);
            foreach ($inspections as $i) {
                fputcsv($file, [$i->mural_code, $i->mural_name, $i->site_type, $i->inspection_date, $i->condition, $i->affected_area_percent, $i->follow_up_priority]);
            }
            fclose($file);
        }, 'mural_inspection_report.csv', ['Content-Type' => 'text/csv']);
    }
}
