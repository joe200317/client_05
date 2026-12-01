<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\Program;
use App\Models\SessionBooking;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactAndBookingIntegrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_form_stores_message_for_admin(): void
    {
        $this->post(route('contact.store'), [
            'name' => 'Riya Shah',
            'email' => 'riya@example.com',
            'phone' => '9876543210',
            'city' => 'Pune',
            'interest' => 'Personal consultations',
            'preferred_mode' => 'Online consultation',
            'message' => 'I would like to learn more about life transformation guidance.',
        ])->assertRedirect(route('contact'));

        $this->assertDatabaseHas('contact_messages', [
            'email' => 'riya@example.com',
            'city' => 'Pune',
            'topic' => 'Personal consultations',
            'preferred_mode' => 'Online consultation',
            'is_read' => 0,
        ]);

        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => 'password',
            'role' => 'admin',
        ]);

        $message = ContactMessage::query()->firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.messages.show', $message))
            ->assertOk()
            ->assertSee('Riya Shah')
            ->assertSee('Pune')
            ->assertSee('I would like to learn more about life transformation guidance.');

        $this->assertTrue($message->fresh()->is_read);
    }

    public function test_session_booking_is_saved_and_visible_in_admin(): void
    {
        Program::create([
            'category' => 'Mindfulness',
            'type' => 'Program',
            'title' => 'Mindfulness and Conscious Living',
            'slug' => 'mindfulness-and-conscious-living',
            'description' => 'A practical mindfulness program.',
            'is_visible' => true,
            'display_order' => 1,
        ]);

        $this->postJson(route('session-bookings.store'), [
            'name' => 'Aman Verma',
            'email' => 'aman@example.com',
            'phone' => '9876543210',
            'program' => 'Life Transformation Consultation',
            'preferred_date' => now()->addDay()->toDateString(),
            'timing' => 'Morning (8:00 AM – 11:00 AM IST)',
            'consultation_mode' => 'Online consultation',
            'message' => 'Looking for a morning slot.',
        ])->assertCreated();

        $this->assertDatabaseHas('session_bookings', [
            'email' => 'aman@example.com',
            'program' => 'Life Transformation Consultation',
            'consultation_mode' => 'Online consultation',
            'status' => 'new',
        ]);

        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => 'password',
            'role' => 'admin',
        ]);

        $booking = SessionBooking::query()->firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.bookings.show', $booking))
            ->assertOk()
            ->assertSee('Aman Verma')
            ->assertSee('Life Transformation Consultation')
            ->assertSee('Looking for a morning slot.');
    }

    public function test_programs_page_lists_visible_programs(): void
    {
        Program::create([
            'category' => 'Mindfulness',
            'type' => 'Program',
            'title' => 'Only Program',
            'slug' => 'only-program',
            'description' => 'Single visible program.',
            'is_visible' => true,
            'display_order' => 1,
        ]);

        $this->get(route('programs'))
            ->assertOk()
            ->assertSee('Only Program')
            ->assertSee('Understand Yourself. Unlock Your Potential.');
    }
}
