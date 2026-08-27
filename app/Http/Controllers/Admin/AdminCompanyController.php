<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\User;
use Illuminate\Http\Request;

class AdminCompanyController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $query = Company::with(['user'])->withCount('jobApplications');

        if ($search) {
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('industry', 'like', "%{$search}%");
        }

        $companies = $query->orderBy('name', 'asc')->paginate(15)->withQueryString();
        $users = User::orderBy('name')->get();

        return view('admin.companies.index', compact('companies', 'users', 'search'));
    }

    public function update(Request $request, Company $company)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'name' => 'required|string|max:255',
            'industry' => 'nullable|string|max:255',
            'website' => 'nullable|url',
            'address' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $company->update($validated);

        return redirect()->back()->with('success', 'Data perusahaan berhasil diperbarui oleh Admin!');
    }

    public function destroy(Company $company)
    {
        $company->delete();

        return redirect()->back()->with('success', 'Perusahaan berhasil dihapus oleh Admin.');
    }
}
