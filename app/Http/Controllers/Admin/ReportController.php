<?php

namespace App\Http\Controllers\Admin;

use App\Exports\SalesReportExport;
use App\Exports\StockReportExport;
use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\PaymentMethod;
use App\Models\Product;
use App\Models\User;
use App\Services\ReportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function __construct(
        private readonly ReportService $reportService
    ) {}

    public function sales(Request $request): View
    {
        $filters = $request->all();
        $summary = $this->reportService->getSalesSummary($filters);
        $orders = $this->reportService->buildSalesQuery($filters)->paginate(20)->withQueryString();

        $categories = Category::orderBy('name')->get();
        $products = Product::orderBy('name')->get();
        $customers = User::where('role', 'customer')->orderBy('name')->get();
        $paymentMethods = PaymentMethod::orderBy('name')->get();

        return view('admin.reports.sales', compact(
            'summary',
            'orders',
            'filters',
            'categories',
            'products',
            'customers',
            'paymentMethods'
        ));
    }

    public function exportSalesPdf(Request $request)
    {
        $filters = $request->all();
        $summary = $this->reportService->getSalesSummary($filters);
        $orders = $this->reportService->buildSalesQuery($filters)->get();

        $pdf = Pdf::loadView('admin.reports.pdf-sales', compact('summary', 'orders', 'filters'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-penjualan-' . now()->format('Ymd-His') . '.pdf');
    }

    public function exportSalesExcel(Request $request)
    {
        $orders = $this->reportService->buildSalesQuery($request->all())->get();
        return Excel::download(
            new SalesReportExport($orders),
            'laporan-penjualan-' . now()->format('Ymd-His') . '.xlsx'
        );
    }

    public function stocks(Request $request): View
    {
        $filters = $request->all();
        $variants = $this->reportService->buildStockQuery($filters)->paginate(25)->withQueryString();
        $categories = Category::orderBy('name')->get();
        $brands = Brand::orderBy('name')->get();

        return view('admin.reports.stocks', compact('variants', 'filters', 'categories', 'brands'));
    }

    public function exportStocksPdf(Request $request)
    {
        $filters = $request->all();
        $variants = $this->reportService->buildStockQuery($filters)->get();

        $pdf = Pdf::loadView('admin.reports.pdf-stocks', compact('variants', 'filters'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-stok-' . now()->format('Ymd-His') . '.pdf');
    }

    public function exportStocksExcel(Request $request)
    {
        $variants = $this->reportService->buildStockQuery($request->all())->get();
        return Excel::download(
            new StockReportExport($variants),
            'laporan-stok-' . now()->format('Ymd-His') . '.xlsx'
        );
    }
}