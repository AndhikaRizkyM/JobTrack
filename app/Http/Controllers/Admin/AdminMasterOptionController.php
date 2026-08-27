<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MasterOption;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminMasterOptionController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->query('category', 'status');

        // Fetch options for the selected category sorted by sort_order ascending
        $options = MasterOption::where('category', $category)
            ->orderBy('sort_order', 'asc')
            ->orderBy('name', 'asc')
            ->get();

        // Calculate count for ALL categories so tab badges display accurate numbers
        $categoryCounts = MasterOption::selectRaw('category, count(*) as total')
            ->groupBy('category')
            ->pluck('total', 'category')
            ->toArray();

        $categories = [
            'status' => 'Status Lamaran (Wishlist, Applied, Interview, dll)',
            'source' => 'Sumber Lamaran (LinkedIn, Glints, Jobstreet, dll)',
            'job_type' => 'Tipe Pekerjaan (Full-time, Contract, Internship, dll)',
            'work_type' => 'Mode Kerja (On-site, Hybrid, Remote)',
            'priority' => 'Prioritas (High, Medium, Low)',
        ];

        return view('admin.master_options.index', compact('options', 'categories', 'category', 'categoryCounts'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category' => 'required|string',
            'name' => 'required|string|max:255',
            'sort_order' => 'nullable|integer|min:1',
        ]);

        DB::transaction(function () use ($validated) {
            $category = $validated['category'];
            $maxSort = MasterOption::where('category', $category)->max('sort_order') ?? 0;
            $targetSort = isset($validated['sort_order']) ? (int) $validated['sort_order'] : ($maxSort + 1);

            // Shift existing options with sort_order >= targetSort down (+1) to make room
            MasterOption::where('category', $category)
                ->where('sort_order', '>=', $targetSort)
                ->increment('sort_order');

            MasterOption::create([
                'category' => $category,
                'name' => trim($validated['name']),
                'sort_order' => $targetSort,
                'is_active' => true,
            ]);
        });

        return redirect()->route('admin.master-options.index', ['category' => $validated['category']])
            ->with('success', 'Pilihan dropdown baru berhasil ditambahkan!');
    }

    public function update(Request $request, MasterOption $masterOption)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sort_order' => 'required|integer|min:1',
            'is_active' => 'nullable',
        ]);

        DB::transaction(function () use ($request, $validated, $masterOption) {
            $category = $masterOption->category;
            $oldSort = (int) $masterOption->sort_order;
            $newSort = (int) $validated['sort_order'];

            if ($newSort !== $oldSort) {
                if ($newSort < $oldSort) {
                    // Moving up in ranking (e.g. 5 -> 4): options in range [newSort, oldSort - 1] shift down (+1)
                    MasterOption::where('category', $category)
                        ->where('id', '!=', $masterOption->id)
                        ->whereBetween('sort_order', [$newSort, $oldSort - 1])
                        ->increment('sort_order');
                } else {
                    // Moving down in ranking (e.g. 2 -> 4): options in range [oldSort + 1, newSort] shift up (-1)
                    MasterOption::where('category', $category)
                        ->where('id', '!=', $masterOption->id)
                        ->whereBetween('sort_order', [$oldSort + 1, $newSort])
                        ->decrement('sort_order');
                }
            }

            $masterOption->update([
                'name' => trim($validated['name']),
                'sort_order' => $newSort,
                'is_active' => $request->has('is_active'),
            ]);
        });

        return redirect()->route('admin.master-options.index', ['category' => $masterOption->category])
            ->with('success', 'Pilihan dropdown berhasil diperbarui!');
    }

    public function moveOrder(MasterOption $masterOption, string $direction)
    {
        $category = $masterOption->category;
        $currentSort = $masterOption->sort_order;

        if ($direction === 'up') {
            $neighbor = MasterOption::where('category', $category)
                ->where('sort_order', '<', $currentSort)
                ->orderBy('sort_order', 'desc')
                ->first();
        } else {
            $neighbor = MasterOption::where('category', $category)
                ->where('sort_order', '>', $currentSort)
                ->orderBy('sort_order', 'asc')
                ->first();
        }

        if ($neighbor) {
            // Swap sort orders
            $masterOption->update(['sort_order' => $neighbor->sort_order]);
            $neighbor->update(['sort_order' => $currentSort]);
        }

        return redirect()->route('admin.master-options.index', ['category' => $category])
            ->with('success', 'Urutan berhasil dipindahkan!');
    }

    public function destroy(MasterOption $masterOption)
    {
        $category = $masterOption->category;
        $deletedSort = $masterOption->sort_order;

        DB::transaction(function () use ($masterOption, $category, $deletedSort) {
            $masterOption->delete();

            // Shift subsequent options up (-1) to close any gaps
            MasterOption::where('category', $category)
                ->where('sort_order', '>', $deletedSort)
                ->decrement('sort_order');
        });

        return redirect()->route('admin.master-options.index', ['category' => $category])
            ->with('success', 'Pilihan dropdown berhasil dihapus!');
    }
}
