<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CompanyController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $industry = $request->query('industry');

        $query = Company::where('user_id', Auth::id())
            ->withCount('jobApplications');

        if ($search) {
            $query->where('name', 'like', "%{$search}%");
        }

        if ($industry) {
            $query->where('industry', 'like', "%{$industry}%");
        }

        $companies = $query->orderBy('name', 'asc')->paginate(12)->withQueryString();

        $industries = Company::where('user_id', Auth::id())
            ->whereNotNull('industry')
            ->distinct()
            ->pluck('industry');

        return view('companies.index', compact('companies', 'industries', 'search', 'industry'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'industry' => 'nullable|string|max:255',
            'website' => 'nullable|url|max:255',
            'address' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $company = Company::create(array_merge($validated, [
            'user_id' => Auth::id(),
        ]));

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'company' => $company]);
        }

        return redirect()->route('companies.index')->with('success', 'Perusahaan berhasil ditambahkan!');
    }

    public function show(Company $company)
    {
        if ($company->user_id !== Auth::id()) {
            abort(403);
        }

        $company->load([
            'jobApplications' => function ($q) {
                $q->with(['timelines', 'interviews', 'attachments'])->orderBy('created_at', 'desc');
            }
        ]);

        return view('companies.show', compact('company'));
    }

    public function update(Request $request, Company $company)
    {
        if ($company->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'industry' => 'nullable|string|max:255',
            'website' => 'nullable|url|max:255',
            'address' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $company->update($validated);

        return redirect()->back()->with('success', 'Informasi perusahaan berhasil diperbarui!');
    }

    public function destroy(Company $company)
    {
        if ($company->user_id !== Auth::id()) {
            abort(403);
        }

        $company->delete();

        return redirect()->route('companies.index')->with('success', 'Perusahaan berhasil dihapus!');
    }
}
