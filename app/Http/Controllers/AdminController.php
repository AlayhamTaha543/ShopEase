<?php

namespace App\Http\Controllers;

use App\Services\AdminServices\AdminService;
use Illuminate\Http\Request;
use Spatie\Permission\Exceptions\UnauthorizedException;

class AdminController extends Controller
{
    protected $adminService;

    public function __construct(AdminService $adminService)
    {
        $this->adminService = $adminService;
    }

    // Create a new account
    public function createAccount(Request $request, string $accountType)
    {

        $this->validateRequest($request, $accountType);
        return $this->adminService->createAccount($request->all(), $accountType);
    }

    // Modify an existing account
    public function modifyAccount(Request $request, int $id, string $accountType)
    {
        $this->validateRequest($request, $accountType);

        return $this->adminService->modifyAccount($id, $request->all(), $accountType);
    }

    // Delete an account
    public function deleteAccount(int $id, string $accountType)
    {
        return $this->adminService->deleteAccount($id, $accountType);
    }

    // View all orders across the app
    public function viewAllOrders()
    {
        return $this->adminService->viewAllOrders();
    }

    // Validate request data
    protected function validateRequest(Request $request, string $accountType)
    {
        // if (!$request->user()->hasRole('admin')) {
        //     throw new UnauthorizedException('401', 'no admin');
        // }
        switch ($accountType) {
            case 'customer':
                $request->validate([
                    'first_name' => 'required|string|max:255',
                    'last_name' => 'required|string|max:255',
                    'email' => 'required|email|unique:users,email',
                    'password' => 'required|min:8',
                ]);
                break;

            case 'store_owner':
                $request->validate([
                    'first_name' => 'required|string|max:255',
                    'last_name' => 'required|string|max:255',
                    'email' => 'required|email|unique:store_admins,email',
                    'password' => 'required|min:8',
                ]);
                break;

            case 'driver':
                $request->validate([
                    'first_name' => 'required|string|max:255',
                    'last_name' => 'required|string|max:255',
                    'email' => 'required|email|unique:drivers,email',
                    'password' => 'required|min:8',
                    'license_number' => 'required|string|max:255',
                ]);
                break;

            default:
                throw new \Exception('Unsupported account type');
        }
    }
}