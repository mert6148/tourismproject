<?php

namespace App\Http\Controllers;

use App\Models\ContactInquiry;
use App\Models\Destination;
use App\Models\TourPackage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TourismController extends Controller
{
    public function home(): View
    {
        return view('tourism.home', [
            'destinations' => Destination::where('is_featured', true)->orderBy('sort_order')->take(3)->get(),
            'tours' => TourPackage::where('is_featured', true)->with('destination')->orderBy('sort_order')->take(3)->get(),
        ]);
    }

    public function about(): View
    {
        return view('tourism.about');
    }

    public function contact(): View
    {
        return view('tourism.contact');
    }

    public function submitContact(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:160'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactInquiry::create($validated);

        return redirect()->route('contact')->with('status', 'Thanks for reaching out. Our travel team will be in touch soon.');
    }

    public function destinations(): View
    {
        return view('tourism.destinations.index', [
            'destinations' => Destination::orderBy('sort_order')->orderBy('name')->paginate(9),
        ]);
    }

    public function destination(Destination $destination): View
    {
        return view('tourism.destinations.show', [
            'destination' => $destination,
            'tours' => $destination->tourPackages()->orderBy('sort_order')->get(),
        ]);
    }

    public function trips(): View
    {
        return view('tourism.trips.index', [
            'tours' => TourPackage::with('destination')->orderBy('sort_order')->orderBy('title')->paginate(9),
        ]);
    }

    public function trip(TourPackage $tourPackage): View
    {
        $tourPackage->load('destination');

        return view('tourism.trips.show', ['tour' => $tourPackage]);
    }
}
