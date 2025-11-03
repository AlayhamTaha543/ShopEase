<?php

namespace App\Services\AdminServices;

use App\Models\Order;
use App\Models\User;
use App\Models\StoreAdmin;
use App\Models\Driver;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AdminService
{
    // Create a new account (driver, customer, store owner, etc.)
    public function createAccount(array $data, string $accountType)
    {
        $this->validateAccountData($data, $accountType);

        switch ($accountType) {
            case 'customer':
                $user = User::create([
                    'first_name' => $data['first_name'],
                    'last_name' => $data['last_name'],
                    'email' => $data['email'],
                    'password' => Hash::make($data['password']),
                    'phone_number' => $data['phone_number'],
                    'date_of_birth' => $data['date_of_birth'],
                    'status' => $data['status'],
                ]);

                // Handle profile image upload
                if (isset($data['profile_image'])) {
                    $user->addMedia($data['profile_image'])->toMediaCollection('profile_images');
                }

                break;

            case 'store_owner':

                $storeOwner = StoreAdmin::create([
                    'first_name' => $data['first_name'],
                    'last_name' => $data['last_name'],
                    'email' => $data['email'],
                    'phone_number' => $data['phone_number'],
                    'password' => bcrypt($data['password']),
                    'status' => $data['status'],
                ]);
                break;

            case 'driver':
                $driver = Driver::create([
                    'email' => $data['email'],
                    'password' => Hash::make($data['password']),
                    'license_number' => $data['license_number'],
                ]);
                break;

            default:
                throw new \Exception('Unsupported account type');
        }

        return response()->json(['message' => ucfirst($accountType) . ' created successfully']);
    }

    // Modify an existing account
    public function modifyAccount(int $id, array $data, string $accountType)
    {
        $this->validateAccountData($data, $accountType);

        switch ($accountType) {
            case 'customer':
                $user = User::findOrFail($id);
                $user->update($data);
                break;

            case 'store_owner':
                $storeOwner = StoreAdmin::findOrFail($id);
                $storeOwner->update([
                    'first_name' => $data['first_name'],
                    'last_name' => $data['last_name'],
                    'email' => $data['email'],
                    'phone_number' => $data['phone_number'],
                    'status' => $data['status'],
                    'password' => $data['password'] ? bcrypt($data['password']) : $storeOwner->password,
                ]);
                break;

            case 'driver':
                $driver = Driver::findOrFail($id);
                $driver->update($data);
                break;

            default:
                throw new \Exception('Unsupported account type');
        }

        return response()->json(['message' => ucfirst($accountType) . ' updated successfully']);
    }

    // Delete an account
    public function deleteAccount(int $id, string $accountType)
    {
        switch ($accountType) {
            case 'customer':
                User::destroy($id);
                break;

            case 'store_owner':
                StoreAdmin::destroy($id);
                break;

            case 'driver':
                Driver::destroy($id);
                break;

            default:
                throw new \Exception('Unsupported account type');
        }

        return response()->json(['message' => ucfirst($accountType) . ' deleted successfully']);
    }

    // View all orders across the app
    public function viewAllOrders()
    {
        return Order::with(['orderItems', 'user', 'storeAdmin'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    // Validate account data before creating or modifying
    protected function validateAccountData(array $data, string $accountType)
    {
        switch ($accountType) {
            case 'customer':
                // Validate customer-specific fields
                Validator::make($data, [
                    'first_name' => 'required|string|max:255',
                    'last_name' => 'required|string|max:255',
                    'email' => 'required|email|unique:users,email',
                    'password' => 'required|min:8',
                ])->validate();
                break;

            case 'store_owner':
                // Validate store owner-specific fields
                Validator::make($data, [
                    'first_name' => 'required|string|max:255',
                    'last_name' => 'required|string|max:255',
                    'email' => 'required|email|unique:store_admins,email',
                    'password' => 'required|min:8',
                ])->validate();
                break;

            case 'driver':
                // Validate driver-specific fields
                Validator::make($data, [
                    'first_name' => 'required|string|max:255',
                    'last_name' => 'required|string|max:255',
                    'email' => 'required|email|unique:drivers,email',
                    'password' => 'required|min:8',
                    'license_number' => 'required|string|max:255',
                ])->validate();
                break;

            default:
                throw new \Exception('Unsupported account type');
        }
    }
}
