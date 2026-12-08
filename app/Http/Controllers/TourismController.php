<?php

namespace App\Http\Controllers;

use App\Mail\ContactInquiryNotification;
use App\Mail\ReservationConfirmation;
use App\Mail\ReservationNotification;
use App\Models\ContactInquiry;
use App\Models\Destination;
use App\Models\Reservation;
use App\Models\TourPackage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class TourismController extends BaseController
{
    public function home(): View
    {
        return view('index', [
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

    public function submitContact(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:160'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        $inquiry = ContactInquiry::create($validated);
        $mailDelivered = $this->sendMail(
            fn () => Mail::to(config('tourism.contact_email'))->send(new ContactInquiryNotification($inquiry)),
            'contact inquiry',
            $inquiry
        );

        if ($request->expectsJson()) {
            $response = ['message' => 'Thanks for reaching out. Your message has been saved.'];
            $response[$mailDelivered ? 'mail_status' : 'mail_warning'] = $mailDelivered
                ? 'Our travel team has been notified and will be in touch soon.'
                : 'Your message is saved, but its email notification could not be delivered. Please contact our travel team directly.';

            return response()->json($response, 201);
        }

        $redirect = redirect()->route('contact')->with('status', 'Thanks for reaching out. Your message has been saved.');

        return $mailDelivered
            ? $redirect->with('mail_status', 'Our travel team has been notified and will be in touch soon.')
            : $redirect->with('mail_warning', 'Your message is saved, but its email notification could not be delivered. Please contact our travel team directly.');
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

    public function trips(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'destination' => ['nullable', 'string', 'exists:destinations,slug'],
            'min_price' => ['nullable', 'numeric', 'min:0', 'max:1000000'],
            'max_price' => ['nullable', 'numeric', 'min:0', 'max:1000000'],
        ]);

        $search = trim($filters['q'] ?? '');
        $tours = TourPackage::with('destination')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('excerpt', 'like', "%{$search}%")
                        ->orWhereHas('destination', function ($query) use ($search): void {
                            $query->where('name', 'like', "%{$search}%")
                                ->orWhere('country', 'like', "%{$search}%");
                        });
                });
            })
            ->when($filters['destination'] ?? null, function ($query, $destination): void {
                $query->whereHas('destination', fn ($query) => $query->where('slug', $destination));
            })
            ->when(isset($filters['min_price']), fn ($query) => $query->where('price', '>=', $filters['min_price']))
            ->when(isset($filters['max_price']), fn ($query) => $query->where('price', '<=', $filters['max_price']))
            ->orderBy('sort_order')
            ->orderBy('title')
            ->paginate(9)
            ->withQueryString();

        return view('tourism.trips.index', [
            'tours' => $tours,
            'destinations' => Destination::orderBy('name')->get(['name', 'slug']),
        ]);
    }

    public function trip(TourPackage $tourPackage): View
    {
        $tourPackage->load('destination');

        return view('tourism.trips.show', ['tour' => $tourPackage]);
    }

    public function reservationForm(TourPackage $tourPackage): View
    {
        return view('tourism.reservations.create', ['tour' => $tourPackage->load('destination')]);
    }

    public function submitReservation(Request $request, TourPackage $tourPackage): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40'],
            'guests' => ['required', 'integer', 'min:1', 'max:12'],
            'preferred_departure_date' => ['nullable', 'date', 'after:today'],
            'note' => ['nullable', 'string', 'max:3000'],
        ]);

        $reservation = $tourPackage->reservations()->create($validated);
        $notificationDelivered = $this->sendMail(
            fn () => Mail::to(config('tourism.contact_email'))->send(new ReservationNotification($reservation)),
            'reservation notification',
            $reservation
        );
        $confirmationDelivered = $this->sendMail(
            fn () => Mail::to($reservation->email)->send(new ReservationConfirmation($reservation)),
            'reservation confirmation',
            $reservation
        );

        $redirect = redirect()->route('reservations.create', $tourPackage)
            ->with('status', 'Your trip request has been saved. This is not a confirmed booking; our team will contact you to discuss availability.');

        if ($request->expectsJson()) {
            $response = ['message' => 'Your trip request has been saved as pending. This is not a confirmed booking; our team will contact you to discuss availability.'];
            $response[$notificationDelivered && $confirmationDelivered ? 'mail_status' : 'mail_warning'] =
                $notificationDelivered && $confirmationDelivered
                    ? 'We have emailed a copy of your request to you and our travel team.'
                    : 'Your request is saved, but one or more emails could not be delivered. Please contact our travel team directly.';

            return response()->json($response, 201);
        }

        return $notificationDelivered && $confirmationDelivered
            ? $redirect->with('mail_status', 'We have emailed a copy of your request to you and our travel team.')
            : $redirect->with('mail_warning', 'Your request is saved, but one or more emails could not be delivered. Please contact our travel team directly.');
    }

    private function sendMail(callable $send, string $mailType, Model $record): bool
    {
        if (! filter_var(config('tourism.contact_email'), FILTER_VALIDATE_EMAIL)) {
            Log::warning('Tourism email recipient is missing or invalid.', [
                'mail_type' => $mailType,
                'record_id' => $record->getKey(),
            ]);

            return false;
        }

        try {
            $send();

            return true;
        } catch (TransportExceptionInterface $exception) {
            Log::error('Tourism email could not be delivered.', [
                'mail_type' => $mailType,
                'record_id' => $record->getKey(),
                'exception' => $exception->getMessage(),
            ]);

            return false;
        }
    }
}
