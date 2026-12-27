<?php

namespace App\Http\Controllers;

use App\Services\BranchContextService;
use App\Services\BranchService;
use App\Services\ImageUploadService;
use App\Services\StoreSettingService;
use App\Services\UserRbacService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;
use Throwable;

class StoreSettingController extends Controller
{
    public function __construct(
        private readonly StoreSettingService $settingService,
        private readonly ImageUploadService $imageUploadService,
        private readonly UserRbacService $rbacService,
        private readonly BranchService $branchService,
        private readonly BranchContextService $branchContext,
    ) {}

    public function index(Request $request): Response
    {
        $branchId = $this->resolveBranchId($request);
        $setting = $this->settingService->getOrCreateForBranch($branchId);

        return Inertia::render('Pengaturan', [
            'setting' => [
                'storeName' => $setting->store_name,
                'address' => $setting->address ?? '',
                'phone' => $setting->phone ?? '',
                'whatsapp' => $setting->whatsapp ?? '',
                'npwp' => $setting->npwp ?? '',
                'logoPath' => $setting->logo_path,
                'taxEnabled' => (bool) $setting->tax_enabled,
                'maxDiscountPercent' => (int) $setting->max_discount_percent,
                'priceRounding' => $setting->price_rounding,
                'invoiceFormat' => $setting->invoice_format,
                'sequenceReset' => $setting->sequence_reset,
                'paperSize' => $setting->paper_size,
                'printerMarginMm' => (int) $setting->printer_margin_mm,
                'autoPrint' => (bool) $setting->auto_print,
            ],
            'users' => $this->rbacService->listUsers(),
            'roles' => $this->rbacService->listRolesWithPermissions(),
            'permissions' => $this->rbacService->listPermissions(),
            'branches' => $this->branchService->listAll(),
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'storeName' => ['required', 'string', 'max:150'],
            'address' => ['required', 'string'],
            'phone' => ['required', 'string', 'max:30'],
            'whatsapp' => ['required', 'string', 'max:30'],
            'npwp' => ['nullable', 'string', 'max:50'],
            'logoPath' => ['nullable', 'string'],
        ]);

        $logoPath = $this->imageUploadService->storeBase64OrKeep($validated['logoPath'] ?? null, 'logos');

        return $this->runUpdate($request, [
            'store_name' => $validated['storeName'],
            'address' => $validated['address'],
            'phone' => $validated['phone'],
            'whatsapp' => $validated['whatsapp'],
            'npwp' => $validated['npwp'] ?: null,
            'logo_path' => $logoPath,
        ], 'Profil toko berhasil disimpan');
    }

    public function updateTax(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'taxEnabled' => ['required', 'boolean'],
            'maxDiscountPercent' => ['nullable', 'integer', 'min:0', 'max:100'],
            'priceRounding' => ['required', 'in:none,100,500,1000'],
        ]);

        return $this->runUpdate($request, [
            'tax_enabled' => $validated['taxEnabled'],
            'max_discount_percent' => $validated['maxDiscountPercent'] ?? 0,
            'price_rounding' => $validated['priceRounding'],
        ], 'Pengaturan pajak berhasil disimpan');
    }

    public function updateDocument(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'invoiceFormat' => ['required', 'string', 'max:50'],
            'sequenceReset' => ['required', 'in:daily,monthly,yearly,never'],
        ]);

        return $this->runUpdate($request, [
            'invoice_format' => $validated['invoiceFormat'],
            'sequence_reset' => $validated['sequenceReset'],
        ], 'Format nomor dokumen berhasil disimpan');
    }

    public function updatePrinter(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'paperSize' => ['required', 'in:58mm,88mm,a4'],
            'printerMarginMm' => ['nullable', 'integer', 'min:0', 'max:50'],
            'autoPrint' => ['required', 'boolean'],
        ]);

        return $this->runUpdate($request, [
            'paper_size' => $validated['paperSize'],
            'printer_margin_mm' => $validated['printerMarginMm'] ?? 5,
            'auto_print' => $validated['autoPrint'],
        ], 'Pengaturan printer berhasil disimpan');
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function runUpdate(Request $request, array $attributes, string $successMessage): RedirectResponse
    {
        $branchId = $this->resolveBranchId($request);

        DB::beginTransaction();

        try {
            $this->settingService->updateForBranch($branchId, $attributes);

            DB::commit();

            return back()->with('success', $successMessage);
        } catch (Throwable $e) {
            DB::rollBack();

            Log::error('StoreSettingController update failed', [
                'user_id' => $request->user()?->id,
                'branch_id' => $branchId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return back()->withErrors(['server' => 'Gagal menyimpan pengaturan toko.']);
        }
    }

    private function resolveBranchId(Request $request): ?int
    {
        return $this->branchContext->resolveActiveBranchId($request);
    }
}
