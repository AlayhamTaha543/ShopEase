<?php

namespace App\Http\Controllers\Api\StoreOwner;

use App\Http\Controllers\Controller;
use App\Services\StoreOwnerServices\StoreService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class StoreController extends Controller
{
    private $storeService;

    public function __construct(StoreService $storeService)
    {
        $this->storeService = $storeService;
    }

    public function index(Request $request)
    {
        $user = $request->user();

        $storeAdmin = Auth::guard('store-admin')->user();



        if (!$user && !$storeAdmin) {

            return response()->json([

                'error' => 'Authentication failed',

                'details' => [

                    'request_user' => $request->user(),

                    'guard_user' => Auth::guard('store-admin')->user(),

                    'guards' => array_keys(Auth::guards())

                ]

            ], 401);
        }


        $authenticatedUser = $user ?? $storeAdmin;

        $stores = $this->storeService->getAllStores($storeAdmin);
        return response()->json($stores);
    }

    public function show(Request $request)
    {
        $id = $request->store_id;
        $storeAdmin = Auth::guard('store-admin')->user();

        $store = $this->storeService->getStoreById($storeAdmin, $id);
        return response()->json($store);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $data = $request->all();
        $store_admin_id = Auth::id();
        $store = $this->storeService->createStore($store_admin_id, $data);
        return response()->json($store, 201);
    }

    public function update(Request $request)
    {

        $storeId = $request->input('store_id');
        dd($storeId);
        $storeAdminId = Auth::guard('store-admin')->user()->id;

        $store = $this->storeService->updateStore($storeAdminId, $storeId, $request->all());
        return response()->json($store);
    }

    public function destroy(Request $request)
    {
        $adminId = Auth::id();
        $storeId = $request->input('store_id');
        $this->storeService->deleteStore($adminId, $storeId);
        return response()->json(null, 204);
    }

    public function search(Request $request)
    {
        $query = $request->input('query');
        $stores = $this->storeService->searchStores($query);
        return response()->json($stores);
    }

    public function autocomplete(Request $request)
    {
        $query = $request->input('query');
        $stores = $this->storeService->autocompleteStores($query);
        return response()->json($stores);
    }
}
