<?php

namespace App\Http\Controllers\Setting;

use App\Http\Controllers\Controller;
use App\Services\SettingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SettingController extends Controller
{
    public function __construct(
        protected SettingService $settingService
    ) {}

    public function index(): Response
    {
        $settings = $this->settingService->getAll();

        return Inertia::render('settings/pages/Settings', [
            'settings' => $settings,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'company_name'     => 'required|string|max:150',
            'company_address'  => 'required|string',
            'company_phone'    => 'required|string|max:50',
            'late_fee_per_day' => 'required|numeric|min:0',
            'dp_percentage'    => 'required|numeric|min:0|max:100',
            'company_logo'     => 'nullable|file|mimes:jpg,jpeg,png|max:5120',
        ]);

        $this->settingService->update($data, auth()->id());

        if ($request->hasFile('company_logo')) {
            $this->settingService->uploadLogo($request->file('company_logo'), auth()->id());
        }

        return back()->with('success', 'Pengaturan sistem berhasil disimpan.');
    }
}
