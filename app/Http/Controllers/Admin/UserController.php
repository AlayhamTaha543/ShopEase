<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\Request;

use App\Http\Requests\Admin\StoreUserRequest;
use App\Services\AdminServices\AdminService;

class UserController extends Controller
{
    const DIRECTORY = 'admin.users';
    protected $adminService;


    public function __construct(AdminService $adminService)

    {

        $this->adminService = $adminService;
        // $this->middleware('check_permission:add_user')->only(['create', 'store']);
        // $this->middleware('check_permission:show_user')->only(['show']);
        // $this->middleware('check_permission:edit_user')->only(['edit', 'update']);
        // $this->middleware('check_permission:delete_user')->only(['destroy']);

    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $data = $this->getData($request->all());
        return view(self::DIRECTORY . ".index", get_defined_vars())->with('directory', self::DIRECTORY);
    }
    public function getData($data)
    {
        $order       = $data['order'] ?? 'created_at';
        $sort        = $data['sort'] ?? 'desc';
        $perpage     = $data['perpage'] ?? \config('app.paginate');
        $start       = $data['start'] ?? null;
        $end         = $data['end'] ?? null;
        $word        = $data['word'] ?? null;
        $status      = $data['status'] ?? null;

        $data = User::when($status != null, function ($q) use ($status) {
            $q->where('status', $status);
        })
            ->when($word != null, function ($q) use ($word) {
                $q->where('name', 'like', '%' . $word . '%')
                    ->orWhere('email', 'like', '%' . $word . '%');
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
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Gate::forUser(Auth::guard('admin')->user())->authorize('add_user');
        // if (Auth::guard('admin')->user()->cannot('add_user')) {
        //     abort(403);
        // }
        return view(self::DIRECTORY . ".create", get_defined_vars())->with('directory', self::DIRECTORY);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRequest $request)
    {
        // Validate the request
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone_number' => 'required|string|max:15',
            'date_of_birth' => 'required|date',
            'status' => 'required|string|in:active,inactive',
            'profile_image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Call the service to create the account
        $result = $this->adminService->createAccount($validated, 'customer');
        // Redirect to users index page with success message
        return redirect()->route('admin.users.index')->with('success', __('lang.user_added_successfully'));
    }



    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return view(self::DIRECTORY . ".show", get_defined_vars())->with('directory', self::DIRECTORY);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        return view(self::DIRECTORY . ".edit", get_defined_vars())->with('directory', self::DIRECTORY);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserRequest $request, User $user)
    {
        $data = $request->validated();
        if ($data['password'] == null) unset($data['password']);
        $user->update($data);
        return response()->json(['success' => __('messages.updated')]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        $user->delete();
        return response()->json(['success' => __('messages.deleted')]);
    }
}
