<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function services(Request $request): View
    {
        $category = $request->query('category');

        return view('admin.reports.services', [
            'services'   => $this->query($category)->get(),
            'categories' => Service::select('category')->distinct()->orderBy('category')->pluck('category'),
            'category'   => $category,
        ]);
    }

    public function servicesPdf(Request $request)
    {
        $category = $request->query('category');

        $pdf = Pdf::loadView('admin.reports.services-pdf', [
            'services' => $this->query($category)->get(),
            'category' => $category,
            'printedAt' => now()->format('d-m-Y H:i'),
        ])->setPaper('a4', 'portrait');

        return $pdf->download('laporan-layanan.pdf');
    }

    private function query(?string $category)
    {
        return Service::query()
            ->when($category, fn ($q) => $q->where('category', $category))
            ->orderBy('id');
    }
}
