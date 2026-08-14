<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\Booking;
use App\Models\Review;
use Illuminate\Support\Facades\Auth;

class ClientController extends Controller
{
    public function dashboard()
    {
        $bookings = Booking::where('client_id', Auth::id())->with(['service.user'])->get();
        return view('client.dashboard', compact('bookings'));
    }
     public function index()
    {
        return view('client.browse');
    }

    public function browse()
    {
        $services = Service::where('is_approved', true)->with('user')->get();
        return view('client.browse', compact('services'));
    }

    public function book(Request $request, $id)
    {
        $request->validate([
            'booking_date' => 'required|date',
        ]);

        Booking::create([
            'service_id' => $id,
            'client_id' => Auth::id(),
            'booking_date' => $request->booking_date,
            'message' => $request->message,
        ]);

        return back()->with('success', 'Réservation envoyée.');
    }

    public function review(Request $request, $id)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required',
        ]);

        Review::create([
            'service_id' => $id,
            'client_id' => Auth::id(),
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return back()->with('success', 'Avis ajouté.');
    }
}
