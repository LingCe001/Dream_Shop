<?php

namespace App\Http\Controllers;

use App\Models\CustomerMessage;
use Illuminate\Support\Facades\Auth;

class CustomerMessageController extends Controller
{
    public function index()
    {
        $messages = CustomerMessage::where('UserID', Auth::id())
            ->latest()
            ->get();

        // Mark all as read when opening inbox
        CustomerMessage::where('UserID', Auth::id())
            ->where('IsRead', false)
            ->update(['IsRead' => true]);

        return view('messages.index', compact('messages'));
    }
}
