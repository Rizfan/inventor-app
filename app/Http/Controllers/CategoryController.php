<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Str;
use RealRashid\SweetAlert\Facades\Alert;

class CategoryController extends Controller
{
    use AuthorizesRequests;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $this->authorize('Manage Categories');
        $categories = Category::with('items')->get();
        $isOpen = 0;

        $title = 'Delete Data!';
        $text = "Are you sure you want to delete?";
        confirmDelete($title, $text);
        return view('pages.categories.index', compact('categories', 'isOpen'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $this->authorize('Create Category');
        return view('pages.categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCategoryRequest $request)
    {
        //
        $this->authorize('Create Category');
        $request->validated();
        $category = Category::create(
            [
                'name' => $request->name,
                'slug' => Str::slug($request->name),
                'description' => $request->description,
            ]
        );

        Alert::success('Success', 'Category Created Successfully');

        return redirect()->route('categories.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        //
        $this->authorize('Manage Categories');
        $audits = $category->audits()->get();
        return view('pages.categories.detail', compact('category', 'audits'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        //
        $this->authorize('Edit Category');
        return view('pages.categories.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCategoryRequest $request, Category $category)
    {
        //
        $this->authorize('Edit Category');
        $request->validated();
        $category->update($request->validated());
        $category->slug = Str::slug($request->name);
        $category->save();
        Alert::success('Success', 'Category Updated Successfully');
        return redirect()->route('categories.index')->with('success', 'Category updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        //
        $this->authorize('Delete Category');
        $category->delete();
        Alert::success('Success', 'Category Deleted Successfully');

        return redirect()->route('categories.index');
    }

    // Recycle Bin
    public function recycle()
    {
        //
        $this->authorize('Categories Restore');
        $categories = Category::onlyTrashed()->get();
        return view('pages.categories.recycle', compact('categories'));
    }
    public function restore($id)
    {
        $this->authorize('Categories Restore');
        //
        $category = Category::withTrashed()->findOrFail($id);
        $category->restore();
        Alert::success('Success', 'Category Restored Successfully');
        return redirect()->route('categories.index');
    }
}
