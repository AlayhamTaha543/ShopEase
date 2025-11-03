<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StoreAdmin;
use App\Services\AdminServices\AdminService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StoreAdminController extends Controller
{
    const DIRECTORY = 'admin.store-owners';

    protected $adminService;


    public function __construct(AdminService $adminService)

    {

        $this->adminService = $adminService;
    }

    public function index(Request $request)

    {

        $storeOwners = $this->getData($request->all());

        return view(self::DIRECTORY . '.index', compact('storeOwners'))

            ->with('directory', self::DIRECTORY);
    }


    public function getData($data)

    {

        $query = StoreAdmin::query();


        // Apply filters

        if (!empty($data['word'])) {

            $query->where(function ($q) use ($data) {

                $q->where('first_name', 'like', '%' . $data['word'] . '%')

                    ->orWhere('last_name', 'like', '%' . $data['word'] . '%')

                    ->orWhere('email', 'like', '%' . $data['word'] . '%');
            });
        }


        if (!empty($data['start'])) {

            $query->whereDate('created_at', '>=', $data['start']);
        }


        if (!empty($data['end'])) {

            $query->whereDate('created_at', '<=', $data['end']);
        }


        if (!empty($data['status'])) {

            $query->where('status', $data['status']);
        }


        // Sort and paginate

        return $query->orderBy(

            $data['order'] ?? 'created_at',

            $data['sort'] ?? 'desc'

        )->paginate($data['perpage'] ?? config('app.paginate'));
    }


    public function create()
    {
        return view(self::DIRECTORY . '.create')
            ->with('directory', self::DIRECTORY);
    }

    public function show($id)

    {

        // Find the StoreAdmin by ID

        $storeAdmin = StoreAdmin::findOrFail($id);



        return view(self::DIRECTORY . '.show', compact('storeAdmin'))

            ->with('directory', self::DIRECTORY);
    }


    public function edit($id)

    {

        // Find the StoreAdmin by ID

        $storeAdmin = StoreAdmin::findOrFail($id);



        return view(self::DIRECTORY . '.edit', compact('storeAdmin'))

            ->with('directory', self::DIRECTORY);
    }
    public function store(Request $request)

    {



        $validatedData = $request->validate([

            'first_name' => 'required|string|max:255',

            'last_name' => 'required|string|max:255',

            'email' => 'required|email|unique:store_admins,email',

            'password' => 'required|min:8|confirmed',

            'phone_number' => 'nullable|string|max:20',

            'status' => 'nullable|in:active,inactive'

        ]);


        // Use AdminService to create store owner account

        $result = $this->adminService->createAccount($validatedData, 'store_owner');

        return redirect()->route('admin.store-owners.index')->with('success', 'Owner created successfully');
    }


    public function update(Request $request, $id)

    {



        $validatedData = $request->validate([

            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:store_admins,email,' . $id,
            'phone_number' => 'required|string|max:15',
            'password' => 'nullable|string|min:8|confirmed',
            'status' => 'required|in:active,inactive',

        ]);


        // Remove password if not provided

        if (empty($validatedData['password'])) {

            unset($validatedData['password']);
        }


        // Use AdminService to modify store owner account

        $result = $this->adminService->modifyAccount($id, $validatedData, 'store_owner');


        return redirect()->route('admin.store-owners.index')->with('success', __('Store owner updated successfully.'));
    }


    public function destroy(StoreAdmin $storeAdmin)
    {
        // Optional: Add logic for checking if deletion is allowed, such as verifying if the store owner exists, etc.

        // Delete the store owner
        $storeAdmin->delete();

        // Redirect with success message
        return redirect()->route('admin.store-owners.index')->with('success', __('lang.store_owner_deleted'));
    }
}
