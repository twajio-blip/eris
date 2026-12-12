<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Job;
use Illuminate\Http\Request;

class AdminCategoryController extends Controller
{
    public function index(Request $request)
    {
        $this->ensureAdmin();

        $query = Category::query();

        if ($search = trim((string) $request->query('search'))) {
            $query->where('CATEGORY', 'like', "%{$search}%");
        }

        $categories = $query->orderBy('CATEGORY')->paginate(15)->withQueryString();

        // Count jobs per category name
        $jobCounts = Job::selectRaw('CATEGORY, COUNT(*) as total')
            ->groupBy('CATEGORY')
            ->pluck('total', 'CATEGORY');

        return view('admin.categories.index', compact('categories', 'jobCounts'));
    }

    public function store(Request $request)
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'CATEGORY' => 'required|string|max:250|unique:tblcategory,CATEGORY',
        ]);

        Category::create($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category added successfully.');
    }

    public function update(Request $request, Category $category)
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'CATEGORY' => 'required|string|max:250|unique:tblcategory,CATEGORY,' . $category->CATEGORYID . ',CATEGORYID',
        ]);

        $oldName = $category->CATEGORY;
        $newName = $validated['CATEGORY'];

        $category->update(['CATEGORY' => $newName]);

        if ($oldName !== $newName) {
            Job::where('CATEGORY', $oldName)->update(['CATEGORY' => $newName]);
        }

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category updated successfully.');
    }

    public function destroy(Category $category)
    {
        $this->ensureAdmin();

        $inUseCount = Job::where('CATEGORY', $category->CATEGORY)->count();

        if ($inUseCount > 0) {
            return redirect()->route('admin.categories.index')
                ->withErrors(['category' => "Cannot delete \"{$category->CATEGORY}\" because {$inUseCount} vacancy record(s) still use it."]);
        }

        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category deleted successfully.');
    }

    private function ensureAdmin(): void
    {
        if (session()->has('company_id')) {
            abort(403, 'Only administrators can manage job categories.');
        }
    }
}