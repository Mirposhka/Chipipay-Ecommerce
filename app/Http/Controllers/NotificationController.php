<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index()
    {
        return view('backend.notification.index');
    }

    public function show(Request $request)
    {
        $notification = auth()->user()->notifications()->where('id', $request->id)->first();
        if ($notification) {
            $notification->markAsRead();
            return redirect($notification->data['actionURL'] ?? route('admin'));
        }

        return redirect()->route('all.notification')->with('error', 'Notification not found.');
    }

    public function delete($id)
    {
        $notification = auth()->user()->notifications()->where('id', $id)->first();
        if (!$notification) {
            return back()->with('error', 'Notification not found.');
        }

        $status = $notification->delete();
        request()->session()->flash(
            $status ? 'success' : 'error',
            $status ? 'Notification deleted successfully.' : 'Error deleting notification. Please try again.'
        );

        return back();
    }
}
