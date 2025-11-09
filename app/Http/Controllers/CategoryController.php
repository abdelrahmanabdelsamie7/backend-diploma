<?php
namespace App\Http\Controllers;
use Illuminate\Database\Eloquent\Collection;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $result = Category::paginate(5); // SELCET * FROM `categories`
        // return($reult);
        $i = 0;
        $count = Category::count(); // SELECT COUNT(*) FROM `categories`
        return view('category.index', compact(['result', 'count', 'i']));
    }
    public function create()
    {
        return view('category.create');
    }
    public function store(Request $request)
    {
        $category = new Category();
        $request->validate([
            'title' => 'required|min:3|max:255',
            'description' => 'nullable|string|min:3'
        ]);
        $category->title = $request->title;
        $category->description = $request->description;
        $category->save(); // INSERT INTO `categories` (`title`, `description`) VALUE ()

        return redirect()->route('categories.index')->with('success', 'Category created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $Category = Category::with(['products:id,title,price,category_id'])->find($id); // SELECT * FROM categories WHERE id = $id
        // return $Category;
        return view('category.show', compact('Category'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $Category = Category::find($id);
        return view('category.edit', compact('Category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $category = Category::find($id);
        $request->validate([
            'title' => 'sometimes|min:3|max:255',
            'description' => 'sometimes|string|min:3'
        ]);
        $category->title = $request->title;
        $category->description = $request->description;
        $category->save(); // INSERT INTO `categories` (`title`, `description`) VALUE ()

        return redirect()->route('categories.index')->with('success', 'Category edited successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $category = Category::find($id);
        $category->delete(); // DELET FROM categories WHERE id= $id
        return redirect()->route('categories.index')->with('success', 'Category deleted successfully');
    }
}
