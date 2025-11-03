<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Store;
use App\Models\StoreAdmin;
use App\Services\AdminServices\AdminService;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    const DIRECTORY = 'admin.stores';
    protected $adminService;


    public function __construct(AdminService $adminService)

    {

        $this->adminService = $adminService;
        // $this->middleware('permission:view_stores')->only('index');
        // $this->middleware('permission:create_stores')->only(['create', 'store']);
        // $this->middleware('permission:edit_stores')->only(['edit', 'update']);
        // $this->middleware('permission:delete_stores')->only('destroy');

    }


    public function index()
    {
        // Fetch stores with related products and their categories (or any other related models)
        $stores = Store::with(['products', 'admin'])->paginate(10);
        foreach ($stores as $store) {
            $store->storeadmin = StoreAdmin::where('id', $store->store_admin_id)
                ->select('first_name', 'last_name')
                ->first();
        }
        return view(self::DIRECTORY . '.index', compact('stores'))->with('directory', self::DIRECTORY);
    }

    public function store(Request $request)
    {
        // Validate the incoming data
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'address' => 'required|string|max:255',
            'status' => 'nullable|in:active,inactive',
        ]);

        // Lookup the store admin by the provided email
        $storeAdmin = StoreAdmin::where('email', $validatedData['email'])->first();

        if (!$storeAdmin) {
            return redirect()->back()->withErrors(['email' => 'Store admin not found with this email']);
        }

        // Create the store with the related store_admin_id
        Store::create([
            'name' => $validatedData['name'],
            'address' => $validatedData['address'],
            'status' => $validatedData['status'] ?? 'active',
            'store_admin_id' => $storeAdmin->id,
        ]);

        return redirect()->route('admin.stores.index')
            ->with('success', 'Store created successfully');
    }


    public function create()
    {
        return view(self::DIRECTORY . '.create')->with('directory', self::DIRECTORY);
    }

    public function edit(Store $store)
    {
        // Get the current store admin
        $storeAdmin = StoreAdmin::where('id', $store->store_admin_id)->first();

        return view(self::DIRECTORY . '.edit', compact('store', 'storeAdmin'))->with('directory', self::DIRECTORY);
    }

    public function update(Request $request, Store $store)
    {
        // Validate the incoming data
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'email' => 'required|email|max:255',
        ]);

        // Lookup the new store admin by the provided email
        $storeAdmin = StoreAdmin::where('email', $validatedData['email'])->first();

        if (!$storeAdmin) {
            return redirect()->back()->withErrors(['email' => 'Store admin not found with this email']);
        }

        // Update the store's details
        $store->update([
            'name' => $validatedData['name'],
            'description' => $validatedData['description'],
            'store_admin_id' => $storeAdmin->id, // Assign the new store admin
        ]);

        return redirect()->route('admin.stores.index')
            ->with('success', 'Store updated successfully');
    }

    public function show($id)
    {
        $store = Store::with(['products', 'admin'])->findOrFail($id);
        return view(self::DIRECTORY . '.show', compact('store'))->with('directory', self::DIRECTORY);
    }


    public function destroy(Store $store)
    {
        $store->delete();

        return redirect()->route('admin.stores.index')
            ->with('success', 'Store deleted successfully');
    }
}
