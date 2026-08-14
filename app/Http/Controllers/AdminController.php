<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\User;

class AdminController extends Controller
{
    public function index()
    {
        $userCount = User::count();
        $serviceCount = Service::count();
        $pendingServices = Service::where('is_approved', false)->count();

        return view('admin.dashboard', compact('userCount', 'serviceCount', 'pendingServices'));
    }

    public function manageServices()
    {
        $services = Service::with('user')->latest()->get();
        return view('admin.services.index', compact('services'));
    }

    public function approve($id)
    {
        $service = Service::findOrFail($id);
        $service->is_approved = true;
        $service->save();

        return back()->with('success', 'Service approuvé.');
    }

    public function destroy($id)
    {
        $service = Service::findOrFail($id);
        $service->delete();
        return back()->with('success', 'Service supprimé.');
    }
    
}
