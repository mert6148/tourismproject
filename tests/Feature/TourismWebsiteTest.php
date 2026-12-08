<?php

namespace Tests\Feature;

use App\Mail\ContactInquiryNotification;
use App\Mail\ReservationConfirmation;
use App\Mail\ReservationNotification;
use App\Models\ContactInquiry;
use App\Models\Destination;
use App\Models\Reservation;
use App\Models\TourPackage;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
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
        $this->get('/trips/amalfi-slow-road')
            ->assertOk()
            ->assertSee('7 days')
            ->assertSee('data-reservation-chatbot', false);
    }

    public function test_chatbot_can_create_a_pending_reservation_after_confirmation(): void
    {
        Mail::fake();

        $this->postJson('/trips/amalfi-slow-road/reserve', [
            'customer_name' => 'Chat Traveler',
            'email' => 'chat@example.com',
            'phone' => '+1 555 0100',
            'guests' => 2,
            'preferred_departure_date' => now()->addWeeks(4)->toDateString(),
            'note' => 'Please share accessibility details.',
        ])->assertCreated()
            ->assertJsonPath('message', 'Your trip request has been saved as pending. This is not a confirmed booking; our team will contact you to discuss availability.')
            ->assertJsonPath('mail_status', 'We have emailed a copy of your request to you and our travel team.');

        $this->assertDatabaseHas('reservations', [
            'customer_name' => 'Chat Traveler',
            'email' => 'chat@example.com',
            'tour_package_id' => 1,
            'guests' => 2,
            'status' => 'pending',
        ]);
        Mail::assertSent(ReservationNotification::class);
        Mail::assertSent(ReservationConfirmation::class);
    }

    public function test_destination_seeder_stores_country_and_coordinates(): void
    {
        $destination = Destination::where('slug', 'amalfi-coast')->firstOrFail();

        $this->assertSame('Italy', $destination->country);
        $this->assertSame('40.6281000', $destination->latitude);
        $this->assertSame('14.4846000', $destination->longitude);
    }

    public function test_app_status_command_reports_health_without_exposing_secrets(): void
    {
        $this->artisan('app:status')
            ->expectsOutputToContain('Application: Laravel')
            ->expectsOutputToContain('Database connection: OK')
            ->expectsOutputToContain('Application key: configured')
            ->doesntExpectOutputToContain('DB_PASSWORD')
            ->assertExitCode(0);
    }

    public function test_admin_api_requires_configured_admin_credentials_and_token(): void
    {
        config(['admin.email' => 'admin@example.test']);
        User::factory()->create([
            'email' => 'admin@example.test',
            'password' => Hash::make('a-strong-test-password'),
        ]);

        $this->getJson('/api/admin/destinations')->assertUnauthorized();

        $token = $this->postJson('/api/admin/login', [
            'email' => 'admin@example.test',
            'password' => 'a-strong-test-password',
        ])->assertOk()->json('token');

        $this->withToken($token)
            ->postJson('/api/admin/destinations', [
                'name' => 'Istanbul',
                'slug' => 'istanbul',
                'country' => 'Türkiye',
                'region' => 'Marmara',
                'latitude' => 41.0082,
                'longitude' => 28.9784,
                'excerpt' => 'A city connecting two continents.',
                'description' => 'Historic neighborhoods, waterfront views and a rich food culture.',
                'image_url' => 'https://example.test/istanbul.jpg',
                'is_featured' => false,
                'sort_order' => 7,
            ])
            ->assertCreated()
            ->assertJsonPath('slug', 'istanbul');

        $this->withToken($token)
            ->patchJson('/api/admin/destinations/istanbul', ['name' => 'Istanbul City'])
            ->assertOk()
            ->assertJsonPath('name', 'Istanbul City');

        $this->assertDatabaseHas('destinations', [
            'slug' => 'istanbul',
            'name' => 'Istanbul City',
            'country' => 'Türkiye',
            'latitude' => 41.0082,
            'longitude' => 28.9784,
        ]);

        $tour = $this->withToken($token)
            ->postJson('/api/admin/tours', [
                'destination_id' => Destination::where('slug', 'istanbul')->value('id'),
                'title' => 'Istanbul city walk',
                'slug' => 'istanbul-city-walk',
                'excerpt' => 'A guided walk through historic neighborhoods.',
                'description' => 'Explore the old city with a local guide.',
                'image_url' => 'https://example.test/istanbul-tour.jpg',
                'duration_days' => 2,
                'price' => 350,
                'is_featured' => false,
                'sort_order' => 1,
            ])
            ->assertCreated()
            ->json();

        $this->withToken($token)
            ->patchJson('/api/admin/tours/istanbul-city-walk', ['title' => 'Istanbul heritage walk'])
            ->assertOk()
            ->assertJsonPath('title', 'Istanbul heritage walk');

        $tourPackage = TourPackage::findOrFail($tour['id']);
        $reservation = $tourPackage->reservations()->create([
            'customer_name' => 'Test Visitor',
            'email' => 'visitor@example.test',
            'guests' => 2,
        ]);
        $inquiry = ContactInquiry::create([
            'name' => 'Test Visitor',
            'email' => 'visitor@example.test',
            'subject' => 'Trip question',
            'message' => 'Please send details.',
        ]);

        $this->withToken($token)
            ->getJson('/api/admin/reservations')
            ->assertOk()
            ->assertJsonPath('data.0.id', $reservation->id);
        $this->withToken($token)
            ->patchJson("/api/admin/reservations/{$reservation->id}", ['status' => 'confirmed'])
            ->assertOk()
            ->assertJsonPath('status', 'confirmed');
        $this->withToken($token)
            ->getJson('/api/admin/inquiries')
            ->assertOk()
            ->assertJsonPath('data.0.subject', 'Trip question');
        $this->withToken($token)
            ->deleteJson("/api/admin/inquiries/{$inquiry->id}")
            ->assertOk();

        $this->assertDatabaseMissing('contact_inquiries', ['id' => $inquiry->id]);
    }

    public function test_non_admin_user_cannot_sign_in_to_admin_api(): void
    {
        config(['admin.email' => 'admin@example.test']);
        User::factory()->create([
            'email' => 'visitor@example.test',
            'password' => Hash::make('visitor-password'),
        ]);

        $this->postJson('/api/admin/login', [
            'email' => 'visitor@example.test',
            'password' => 'visitor-password',
        ])->assertUnauthorized();
    }

    public function test_trip_catalog_can_filter_by_destination_and_price(): void
    {
        $this->get('/trips?destination=kyoto&min_price=2000')
            ->assertOk()
            ->assertSee('Kyoto, beyond the gates')
            ->assertDontSee('The Amalfi slow road');
    }

    public function test_database_cache_store_can_save_and_retrieve_values(): void
    {
        Cache::store('database')->put('tourism.cache-check', 'ready', now()->addMinute());

        $this->assertSame('ready', Cache::store('database')->get('tourism.cache-check'));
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

    public function test_ajax_contact_submission_returns_json_and_saves_the_inquiry(): void
    {
        Mail::fake();

        $this->postJson('/contact', [
            'name' => 'Jordan Traveler',
            'email' => 'jordan@example.com',
            'subject' => 'A trip to Kyoto',
            'message' => 'Please send me more information.',
        ])->assertCreated()
            ->assertJsonPath('message', 'Thanks for reaching out. Your message has been saved.')
            ->assertJsonPath('mail_status', 'Our travel team has been notified and will be in touch soon.');

        $this->assertDatabaseHas('contact_inquiries', [
            'email' => 'jordan@example.com',
            'subject' => 'A trip to Kyoto',
        ]);
        Mail::assertSent(ContactInquiryNotification::class);
    }

    public function test_ajax_contact_submission_returns_validation_errors_as_json(): void
    {
        $this->postJson('/contact', [
            'name' => '',
            'email' => 'invalid',
            'subject' => '',
            'message' => '',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'email', 'subject', 'message']);

        $this->assertDatabaseCount('contact_inquiries', 0);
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
