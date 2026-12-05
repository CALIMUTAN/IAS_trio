<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        Gate::authorize('viewAny', Category::class);

        $categories = Category::withCount('items')
            ->orderBy('name')
            ->get();

        return view('categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        Gate::authorize('create', Category::class);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:categories,name'],
        ]);

        $category = Category::create($data);

        ActivityLog::record("Created category: {$category->name}");

        return back()->with('ok', 'Category created successfully.');
    }

    public function update(Request $request, Category $category)
    {
        Gate::authorize('update', $category);

        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categories', 'name')->ignore($category->id),
            ],
        ]);

        $oldName = $category->name;
        $category->update($data);

        ActivityLog::record("Renamed category: {$oldName} to {$category->name}");

        return back()->with('ok', 'Category updated successfully.');
    }

    public function destroy(Category $category)
    {
        Gate::authorize('delete', $category);

        if ($category->items()->exists()) {
            return back()->withErrors([
                'category' => 'Cannot delete a category that is assigned to items.',
            ]);
        }

        $name = $category->name;
        $category->delete();

        ActivityLog::record("Deleted category: {$name}");

        return back()->with('ok', 'Category deleted successfully.');
    }
}
