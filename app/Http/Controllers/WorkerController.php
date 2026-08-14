<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;
use Illuminate\Support\Facades\Auth;

class WorkerController extends Controller
{
    public function dashboard()
    {
        $services = Service::where('user_id', Auth::id())->get();
        return view('worker.dashboard', compact('services'));
    }

    public function bookings()
    {
        $bookings = \App\Models\Booking::whereHas('service', function ($q) {
            $q->where('user_id', Auth::id());
        })->with('service')->get();

        return view('worker.services.bookings', compact('bookings'));
    }
}

