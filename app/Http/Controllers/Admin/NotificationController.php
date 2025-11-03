<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    const DIRECTORY = 'admin.notifications';

    public function __construct()
    {
        $this->middleware('permission:view_notifications')->only('index');
        $this->middleware('permission:create_notifications')->only(['create', 'store']);
        $this->middleware('permission:edit_notifications')->only(['edit', 'update']);
        $this->middleware('permission:delete_notifications')->only('destroy');
    }

    public function index(Request $request)
    {
        $notifications = Notification::latest()->paginate(10);

        return view(self::DIRECTORY . '.index', compact('notifications'));
    }

    public function create()
    {
        return view(self::DIRECTORY . '.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'status' => 'nullable|in:active,inactive',
        ]);

        Notification::create($validatedData);

        return redirect()->route('admin.notifications.index')
            ->with('success', 'Notification created successfully');
    }

    public function show(Notification $notification)
    {
        return view(self::DIRECTORY . '.show', compact('notification'));
    }

    public function edit(Notification $notification)
    {
        return view(self::DIRECTORY . '.edit', compact('notification'));
    }

    public function update(Request $request, Notification $notification)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'status' => 'nullable|in:active,inactive',
        ]);

        $notification->update($validatedData);

        return redirect()->route('admin.notifications.index')
            ->with('success', 'Notification updated successfully');
    }

    public function destroy(Notification $notification)
    {
        $notification->delete();

        return redirect()->route('admin.notifications.index')
            ->with('success', 'Notification deleted successfully');
    }
}
