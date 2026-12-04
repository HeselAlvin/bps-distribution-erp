<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateCompanySettingRequest;
use App\Models\CompanySetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CompanySettingController extends Controller
{
    public function edit(): View
    {
        $company = CompanySetting::firstOrCreate(
            ['id' => 1],
            ['name' => 'UD. BINTANG PUTRA SELATAN']
        );

        return view('company-settings.edit', compact('company'));
    }

    public function update(UpdateCompanySettingRequest $request): RedirectResponse
    {
        $company = CompanySetting::firstOrCreate(['id' => 1]);
        $company->update($request->validated());

        return redirect()
            ->route('company-settings.edit')
            ->with('success', 'Pengaturan perusahaan berhasil disimpan.');
    }
}
