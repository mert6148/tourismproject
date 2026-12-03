<?php

namespace Tests\Feature;

use App\Models\ContactInquiry;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TourismWebsiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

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

    public function test_contact_form_saves_a_valid_inquiry(): void
    {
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
}
