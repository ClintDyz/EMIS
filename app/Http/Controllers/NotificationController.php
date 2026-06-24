<?php
namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = Notification::with('equipment')->paginate(15);
        return view('notifications.index', compact('notifications'));
    }

    public function show(string $id)
    {
        $notification = Notification::with('equipment')->findOrFail($id);
        return view('notifications.show', compact('notification'));
    }
}
