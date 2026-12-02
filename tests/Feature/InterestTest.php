<?php

namespace Tests\Feature;

use App\Mail\NewInquiry;
use App\Models\Inquiry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class InterestTest extends TestCase
{
    use RefreshDatabase;

    public function test_visitors_can_register_interest_in_a_gallery_item(): void
    {
        Mail::fake();

        $response = $this->from(route('gallery'))->post(route('interest.store'), [
            'email' => 'ada@example.com',
            'phone' => '0803 596 8421',
            'title' => 'Blast freezer commissioning',
            'category' => 'Cold Room Installations',
            'type' => 'image',
        ]);

        $response->assertRedirect(route('gallery').'#gallery');
        $response->assertSessionHas('interest_status');

        $this->assertDatabaseHas('inquiries', [
            'name' => 'Gallery interest',
            'email' => 'ada@example.com',
            'phone' => '0803 596 8421',
            'service' => 'Cold Room Installations',
        ]);

        $inquiry = Inquiry::sole();

        $this->assertStringContainsString('I am interested in this product or service.', $inquiry->message);
        $this->assertStringContainsString('Blast freezer commissioning', $inquiry->message);
        $this->assertStringContainsString('Cold Room Installations', $inquiry->message);

        Mail::assertSent(NewInquiry::class, fn (NewInquiry $mail) => $mail->inquiry->is($inquiry)
            && $mail->hasTo(config('site.primary_email')));
    }

    public function test_interest_submissions_require_an_email_and_phone_number(): void
    {
        $response = $this->post(route('interest.store'), [
            'email' => 'not-an-email',
            'phone' => '-------',
        ]);

        $response->assertSessionHasErrors(['email', 'phone']);
        $this->assertDatabaseCount('inquiries', 0);
    }

    public function test_honeypot_interest_submissions_are_discarded_silently(): void
    {
        Mail::fake();

        $response = $this->from(route('gallery'))->post(route('interest.store'), [
            'email' => 'bot@example.com',
            'phone' => '08030000000',
            'website' => 'https://spam.example',
        ]);

        $response->assertRedirect(route('gallery').'#gallery');
        $response->assertSessionMissing('interest_status');
        $this->assertDatabaseCount('inquiries', 0);
        Mail::assertNothingSent();
    }
}
