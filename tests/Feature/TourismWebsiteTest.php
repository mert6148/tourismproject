<?php

namespace Tests\Feature;

use App\Mail\ContactInquiryNotification;
use App\Mail\ReservationConfirmation;
use App\Mail\ReservationNotification;
use App\Models\ContactInquiry;
use App\Models\Reservation;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class TourismWebsiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['tourism.contact_email' => 'travel@example.test']);
        $this->seed(DatabaseSeeder::class);
    }

    public function test_homepage_shows_featured_destinations_and_trips(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Places with a pulse.')
            ->assertSee('Amalfi Coast')
            ->assertSee('The Amalfi slow road');
    }

    public function test_destination_and_trip_details_are_reachable_by_slug(): void
    {
        $this->get('/destinations/amalfi-coast')->assertOk()->assertSee('Italy');
        $this->get('/trips/amalfi-slow-road')->assertOk()->assertSee('7 days');
    }

    public function test_trip_catalog_can_filter_by_destination_and_price(): void
    {
        $this->get('/trips?destination=kyoto&min_price=2000')
            ->assertOk()
            ->assertSee('Kyoto, beyond the gates')
            ->assertDontSee('The Amalfi slow road');
    }

    public function test_contact_form_saves_a_valid_inquiry(): void
    {
        Mail::fake();

        $this->post('/contact', [
            'name' => 'Jordan Traveler',
            'email' => 'jordan@example.com',
            'subject' => 'A trip to Kyoto',
            'message' => 'I would love to learn more about the spring trip.',
        ])->assertRedirect('/contact');

        $this->assertDatabaseHas('contact_inquiries', [
            'email' => 'jordan@example.com',
            'subject' => 'A trip to Kyoto',
        ]);
        $this->assertSame(1, ContactInquiry::count());
        Mail::assertSent(ContactInquiryNotification::class, fn ($mail) => $mail->hasTo('travel@example.test') && $mail->render() !== '');
    }

    public function test_contact_form_requires_valid_contact_details(): void
    {
        $this->from('/contact')->post('/contact', [
            'name' => '',
            'email' => 'not-an-email',
            'subject' => '',
            'message' => '',
        ])->assertRedirect('/contact')->assertSessionHasErrors(['name', 'email', 'subject', 'message']);

        $this->assertDatabaseCount('contact_inquiries', 0);
    }

    public function test_contact_submission_is_saved_when_notification_address_is_not_configured(): void
    {
        config(['tourism.contact_email' => null]);
        Mail::fake();

        $this->post('/contact', [
            'name' => 'Jordan Traveler',
            'email' => 'jordan@example.com',
            'subject' => 'A trip to Kyoto',
            'message' => 'Please send me more information.',
        ])->assertRedirect('/contact')
            ->assertSessionHas('mail_warning');

        $this->assertDatabaseCount('contact_inquiries', 1);
        Mail::assertNothingSent();
    }

    public function test_guest_can_submit_a_trip_request_and_receive_both_emails(): void
    {
        Mail::fake();

        $preferredDate = now()->addWeeks(3)->toDateString();

        $this->get('/trips/amalfi-slow-road/reserve')
            ->assertOk()
            ->assertSee('Request a place');

        $this->post('/trips/amalfi-slow-road/reserve', [
            'customer_name' => 'Jordan Traveler',
            'email' => 'jordan@example.com',
            'phone' => '+1 555 0100',
            'guests' => 2,
            'preferred_departure_date' => $preferredDate,
            'note' => 'We are celebrating an anniversary.',
        ])->assertRedirect('/trips/amalfi-slow-road/reserve')
            ->assertSessionHas('status');

        $this->assertDatabaseHas('reservations', [
            'customer_name' => 'Jordan Traveler',
            'email' => 'jordan@example.com',
            'tour_package_id' => 1,
            'guests' => 2,
            'status' => 'pending',
        ]);
        $this->assertSame(1, Reservation::count());
        $this->assertSame($preferredDate, Reservation::firstOrFail()->preferred_departure_date->toDateString());
        Mail::assertSent(ReservationNotification::class, fn ($mail) => $mail->hasTo('travel@example.test') && $mail->render() !== '');
        Mail::assertSent(ReservationConfirmation::class, fn ($mail) => $mail->hasTo('jordan@example.com') && $mail->render() !== '');
    }

    public function test_trip_request_rejects_invalid_guest_count_and_past_date(): void
    {
        Mail::fake();

        $this->from('/trips/amalfi-slow-road/reserve')->post('/trips/amalfi-slow-road/reserve', [
            'customer_name' => 'Jordan Traveler',
            'email' => 'jordan@example.com',
            'guests' => 0,
            'preferred_departure_date' => now()->subDay()->toDateString(),
        ])->assertRedirect('/trips/amalfi-slow-road/reserve')
            ->assertSessionHasErrors(['guests', 'preferred_departure_date']);

        $this->assertDatabaseCount('reservations', 0);
        Mail::assertNothingSent();
    }
}
