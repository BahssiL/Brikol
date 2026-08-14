<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;
use Illuminate\Support\Facades\Auth;

class WorkerServiceController extends Controller
{
    public function index()
    {
        $services = Service::where('user_id', Auth::id())->get();
        return view('worker.services.index', compact('services'));
    }

    public function create()
    {
        return view('worker.services.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'price' => 'required|numeric',
            'location' => 'required'
        ]);

        Service::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'description' => $request->description,
            'price' => $request->price,
            'location' => $request->location,
        ]);

        return redirect()->route('services.index')->with('success', 'Service ajouté.');
    }

    public function edit($id)
    {
        $service = Service::findOrFail($id);
        if ($service->user_id != Auth::id()) {
            abort(403);
        }
        return view('worker.services.edit', compact('service'));
    }

    public function update(Request $request, $id)
    {
        $service = Service::findOrFail($id);
        if ($service->user_id != Auth::id()) {
            abort(403);
        }

        $service->update($request->only('title', 'description', 'price', 'location'));
        return redirect()->route('services.index')->with('success', 'Service modifié.');
    }

    public function destroy($id)
    {
        $service = Service::findOrFail($id);
        if ($service->user_id != Auth::id()) {
            abort(403);
        }
        $service->delete();
        return redirect()->route('services.index')->with('success', 'Service supprimé.');
    }
}
