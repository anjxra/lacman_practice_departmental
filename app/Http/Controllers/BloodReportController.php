<?php

namespace App\Http\Controllers;

use App\Models\BloodDonation;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class BloodReportController extends Controller
{
    /**
     * Display blood report summary.
     */
    public function index()
    {
        $totalRecords   = BloodDonation::count();
        $totalAvailable = BloodDonation::where('status', 'available')->sum('bags_count');
        $totalUsed      = BloodDonation::where('status', 'used')->sum('bags_count');
        $totalExpired   = BloodDonation::where('status', 'expired')->sum('bags_count');
        $totalBags      = BloodDonation::sum('bags_count');

        $bloodTypes = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];

        $bloodTypeSummary = [];
        foreach ($bloodTypes as $type) {
            $bloodTypeSummary[$type] = [
                'total'     => BloodDonation::where('blood_type', $type)->sum('bags_count'),
                'available' => BloodDonation::where('blood_type', $type)->where('status', 'available')->sum('bags_count'),
                'used'      => BloodDonation::where('blood_type', $type)->where('status', 'used')->sum('bags_count'),
                'expired'   => BloodDonation::where('blood_type', $type)->where('status', 'expired')->sum('bags_count'),
            ];
        }

        $donations = BloodDonation::latest()->get();

        return view('blood-reports.index', compact(
            'totalRecords', 'totalAvailable', 'totalUsed', 'totalExpired',
            'totalBags', 'bloodTypeSummary', 'donations'
        ));
    }

    /**
     * Export PDF report.
     */
    public function exportPdf()
    {
        $totalRecords   = BloodDonation::count();
        $totalAvailable = BloodDonation::where('status', 'available')->sum('bags_count');
        $totalUsed      = BloodDonation::where('status', 'used')->sum('bags_count');
        $totalExpired   = BloodDonation::where('status', 'expired')->sum('bags_count');
        $totalBags      = BloodDonation::sum('bags_count');

        $bloodTypes = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];

        $bloodTypeSummary = [];
        foreach ($bloodTypes as $type) {
            $bloodTypeSummary[$type] = [
                'total'     => BloodDonation::where('blood_type', $type)->sum('bags_count'),
                'available' => BloodDonation::where('blood_type', $type)->where('status', 'available')->sum('bags_count'),
                'used'      => BloodDonation::where('blood_type', $type)->where('status', 'used')->sum('bags_count'),
                'expired'   => BloodDonation::where('blood_type', $type)->where('status', 'expired')->sum('bags_count'),
            ];
        }

        $donations   = BloodDonation::latest()->get();
        $dateGenerated = now()->format('F d, Y h:i A');

        $pdf = Pdf::loadView('blood-reports.pdf', compact(
            'totalRecords', 'totalAvailable', 'totalUsed', 'totalExpired',
            'totalBags', 'bloodTypeSummary', 'donations', 'dateGenerated'
        ))->setPaper('a4', 'landscape');

        return $pdf->download('blood-donation-report-' . now()->format('Y-m-d') . '.pdf');
    }

    /**
     * Export Excel report.
     */
    public function exportExcel()
    {
        $donations = BloodDonation::latest()->get();
        $filename  = 'blood-donation-report-' . now()->format('Y-m-d') . '.xlsx';

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Title
        $sheet->setCellValue('A1', 'Blood Donation Report');
        $sheet->setCellValue('A2', 'Date Generated: ' . now()->format('F d, Y'));
        $sheet->mergeCells('A1:G1');
        $sheet->mergeCells('A2:G2');

        // Header row
        $headers = ['#', 'Donor Name', 'Blood Type', 'Bags', 'Status', 'Donation Date', 'Notes'];
        foreach ($headers as $col => $header) {
            $sheet->setCellValueByColumnAndRow($col + 1, 4, $header);
        }

        // Data rows
        foreach ($donations as $i => $d) {
            $row = $i + 5;
            $sheet->setCellValueByColumnAndRow(1, $row, $i + 1);
            $sheet->setCellValueByColumnAndRow(2, $row, $d->donor_name);
            $sheet->setCellValueByColumnAndRow(3, $row, $d->blood_type);
            $sheet->setCellValueByColumnAndRow(4, $row, $d->bags_count);
            $sheet->setCellValueByColumnAndRow(5, $row, ucfirst($d->status));
            $sheet->setCellValueByColumnAndRow(6, $row, $d->donation_date->format('Y-m-d'));
            $sheet->setCellValueByColumnAndRow(7, $row, $d->notes ?? '');
        }

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}
