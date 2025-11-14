<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function edit()
    {
        $this->authorize('manage-company');
        $company = auth()->user()->company ?? Company::first();
        return view('company.edit', compact('company'));
    }

    public function update(Request $request)
    {
        $this->authorize('manage-company');
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
            'signature' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
            'stamp' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
        ]);

        $company = auth()->user()->company ?? Company::firstOrCreate(['id' => 1], ['name' => $validated['name']]);

        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('company_logos', $filename, 'public');
            $company->logo_path = 'company_logos/' . $filename;
        }

        if ($request->hasFile('signature')) {
            $file = $request->file('signature');
            $filename = time() . '_signature_' . $file->getClientOriginalName();
            $file->storeAs('company_signatures', $filename, 'public');
            $company->signature_path = 'company_signatures/' . $filename;
        }

        if ($request->hasFile('stamp')) {
            $file = $request->file('stamp');
            $filename = time() . '_stamp_' . $file->getClientOriginalName();
            $file->storeAs('company_stamps', $filename, 'public');
            $company->stamp_path = 'company_stamps/' . $filename;
        }

        $company->name = $validated['name'];
        $company->save();

        return redirect()->route('company.edit')->with('success', 'Pengaturan perusahaan tersimpan');
    }
}


