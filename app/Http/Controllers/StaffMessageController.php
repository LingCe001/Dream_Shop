<?php

namespace App\Http\Controllers;

use App\Models\StaffMessage;

/**
 * Inbox for sales / admin / manager (order pay status messages).
 */
class StaffMessageController extends Controller
{
    public function index()
    {
        $messages = StaffMessage::latest()->get();

        StaffMessage::where('IsRead', false)->update(['IsRead' => true]);

        return view('staff-messages.index', compact('messages'));
    }
}
