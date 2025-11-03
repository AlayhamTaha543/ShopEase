<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Services\AdminServices\AdminService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    const DIRECTORY = 'admin.products';

    protected $adminService;


    public function __construct(AdminService $adminService)

    {

        $this->adminService = $adminService;


        // $this->middleware('permission:view_products')->only('index');
        // $this->middleware('permission:create_products')->only(['create', 'store']);
        // $this->middleware('permission:edit_products')->only(['edit', 'update']);
        // $this->middleware('permission:delete_products')->only('destroy');
    }

    public function index(Request $request)

    {

        $data = $this->getData($request->all());

        return view(self::DIRECTORY . ".index", \get_defined_vars())->with('directory', self::DIRECTORY);
    }


    public function getData($data)

    {

        $order   = $data['order'] ?? 'created_at';

        $sort    = $data['sort'] ?? 'desc';

        $perpage = $data['perpage'] ?? \config('app.paginate');

        $start   = $data['start'] ?? null;

        $end     = $data['end'] ?? null;

        $word    = $data['word'] ?? null;

        $status  = $data['status'] ?? null;


        $data = Product::when($word != null, function ($q) use ($word) {

            $q->where('name', 'like', '%' . $word . '%')

                ->orWhere('description', 'like', '%' . $word . '%');
        })

            ->when($status != null, function ($q) use ($status) {

                $q->where('status', $status);
            })

            ->when($start != null, function ($q) use ($start) {

                $q->whereDate('created_at', '>=', $start);
            })

            ->when($end != null, function ($q) use ($end) {

                $q->whereDate('created_at', '<=', $end);
            })

            ->orderby($order, $sort)->paginate($perpage);


        return \get_defined_vars();
    }

    public function create()
    {
        // Fetch all categories to display in the dropdown
        $categories = Category::all();
        return view(self::DIRECTORY . ".create", compact('categories'))->with('directory', self::DIRECTORY);
    }

    public function store(Request $request)
    {
        // Validate the incoming data: product name and category ID are required
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id', // Ensure category exists
        ]);

        // Create the product with the validated data
        Product::create([
            'name' => $validatedData['name'],
            'category_id' => $validatedData['category_id'],
        ]);

        // Redirect to the products list with a success message
        return redirect()->route('admin.products.index')->with('success', 'Product created successfully');
    }


    public function show(Product $product)

    {

        return view(self::DIRECTORY . ".show", \get_defined_vars())->with('directory', self::DIRECTORY);
    }


    public function edit(Product $product)
    {
        // Assuming you have a Category model to fetch the categories
        $categories = Category::all();

        return view(self::DIRECTORY . ".edit", [
            'product' => $product,
            'categories' => $categories
        ])->with('directory', self::DIRECTORY);
    }


    public function update(Request $request, Product $product)
    {
        // Validation for name and category_id fields only
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id', // Validating that the category exists
        ]);

        // Update only the validated fields
        $product->update($validatedData);

        // Respond with success
        return redirect()->route('admin.products.index')
            ->with('success', 'Product updated successfully');
    }


    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Product deleted successfully');
    }
}