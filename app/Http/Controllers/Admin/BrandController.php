<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BrandRequest;
use App\Models\Brand;
use App\Services\ActivityLogService;
use App\Services\FileUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BrandController extends Controller
{
    public function __construct(
        private readonly FileUploadService $fileUploadService,
        private readonly ActivityLogService $activityLogService
    ) {}

    public function index(): View
    {
        $brands = Brand::withCount('products')->latest()->paginate(15);
        return view('admin.brands.index', compact('brands'));
    }

    public function create(): View
    {
        return view('admin.brands.form', ['brand' => new Brand(['is_active' => true])]);
    }

    public function store(BrandRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['name']);
        $data['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('logo')) {
            $data['logo'] = $this->fileUploadService->uploadImage($request->file('logo'), 'brands');
        }

        $brand = Brand::create($data);

        $this->activityLogService->log('create', 'brands', "Menambahkan merek {$brand->name}.", $brand);

        return redirect()->route('admin.brands.index')
            ->with('success', 'Merek handphone berhasil ditambahkan.');
    }

    public function edit(Brand $brand): View
    {
        return view('admin.brands.form', compact('brand'));
    }

    public function update(BrandRequest $request, Brand $brand): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['name']);
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('logo')) {
            $newLogo = $this->fileUploadService->uploadImage($request->file('logo'), 'brands');
            $this->fileUploadService->deleteFile($brand->logo);
            $data['logo'] = $newLogo;
        }

        $brand->update($data);

        $this->activityLogService->log('update', 'brands', "Memperbarui merek {$brand->name}.", $brand);

        return redirect()->route('admin.brands.index')
            ->with('success', 'Merek berhasil diperbarui.');
    }

    public function destroy(Brand $brand): RedirectResponse
    {
        if ($brand->products()->exists()) {
            return back()->with('error', 'Merek tidak dapat dihapus karena masih memiliki produk terkait.');
        }

        $this->fileUploadService->deleteFile($brand->logo);
        $name = $brand->name;
        $brand->delete();

        $this->activityLogService->log('delete', 'brands', "Menghapus merek {$name}.");

        return back()->with('success', 'Merek berhasil dihapus.');
    }
}