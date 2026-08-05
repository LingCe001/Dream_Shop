<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('products')->orderBy('Name')->get();

        return view('category.index', compact('categories'));
    }

    public function create()
    {
        return view('category.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'Name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('tblCategory', 'Name'),
            ],
            'Description' => 'nullable|string',
        ], [
            'Name.unique' => 'This category name already exists. Each category must have a unique name.',
        ]);

        // Case-insensitive duplicate check (e.g. Shirt vs shirt)
        $exists = Category::whereRaw('LOWER(Name) = ?', [strtolower($validated['Name'])])->exists();
        if ($exists) {
            return back()
                ->withInput()
                ->withErrors(['Name' => 'This category name already exists. Each category must have a unique name.']);
        }

        $folder = public_path('img/'.$validated['Name']);
        if (! is_dir($folder)) {
            mkdir($folder, 0755, true);
        }

        Category::create($validated);

        return redirect()->route('category.index')
            ->with('success', 'Category created successfully.');
    }

    public function show(Category $category)
    {
        $category->load('products');

        return view('category.show', compact('category'));
    }

    public function edit(Category $category)
    {
        return view('category.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'Name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('tblCategory', 'Name')->ignore($category->ID, 'ID'),
            ],
            'Description' => 'nullable|string',
        ], [
            'Name.unique' => 'This category name already exists. Each category must have a unique name.',
        ]);

        // Case-insensitive duplicate (ignore current row)
        $exists = Category::whereRaw('LOWER(Name) = ?', [strtolower($validated['Name'])])
            ->where('ID', '!=', $category->ID)
            ->exists();

        if ($exists) {
            return back()
                ->withInput()
                ->withErrors(['Name' => 'This category name already exists. Each category must have a unique name.']);
        }

        $oldName = $category->Name;
        $category->update($validated);

        if ($oldName !== $validated['Name']) {
            $oldPath = public_path('img/'.$oldName);
            $newPath = public_path('img/'.$validated['Name']);
            if (is_dir($oldPath) && ! is_dir($newPath)) {
                rename($oldPath, $newPath);
            } elseif (! is_dir($newPath)) {
                mkdir($newPath, 0755, true);
            }
        }

        return redirect()->route('category.index')
            ->with('success', 'Category updated successfully.');
    }

    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()->route('category.index')
            ->with('success', 'Category deleted successfully.');
    }
}
