<?php

namespace Tests\Feature;

use App\Mail\NewInquiry;
use App\Models\Inquiry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactTest extends TestCase
{
    use RefreshDatabase;

    public function test_visitors_can_submit_an_enquiry(): void
    {
        Mail::fake();

        $response = $this->post('/contact', [
            'name' => 'Ada Obi',
            'phone' => '0803 657 2584',
            'email' => 'ada@example.com',
            'service' => 'Cold Room Installation',
            'message' => 'We would like a quote for a 20 tonne cold room in Lagos.',
        ]);

        $response->assertRedirect(route('contact').'#enquiry-form');
        $response->assertSessionHas('status');

        $this->assertDatabaseHas('inquiries', [
            'name' => 'Ada Obi',
            'phone' => '0803 657 2584',
            'email' => 'ada@example.com',
            'service' => 'Cold Room Installation',
        ]);

        $inquiry = Inquiry::sole();

        Mail::assertSent(NewInquiry::class, fn (NewInquiry $mail) => $mail->inquiry->is($inquiry)
            && $mail->hasTo(config('site.primary_email')));
    }

    public function test_the_enquiry_email_contains_the_project_details(): void
    {
        $inquiry = Inquiry::create([
            'name' => 'Ada Obi',
            'phone' => '0803 657 2584',
            'email' => 'ada@example.com',
            'service' => 'Cold Room Installation',
            'message' => 'Please quote a walk-in freezer for our Lagos site.',
        ]);

        $html = (new NewInquiry($inquiry))->render();

        $this->assertStringContainsString('Cold Room Installation', $html);
        $this->assertStringContainsString('Ada Obi', $html);
        $this->assertStringContainsString('walk-in freezer for our Lagos site', $html);
        $this->assertStringContainsString('BN 2527854', $html);
    }

    public function test_enquiries_require_valid_contact_details(): void
    {
        $response = $this->post('/contact', [
            'name' => '',
            'phone' => '-------',
            'email' => 'not-an-email',
            'service' => '',
            'message' => 'Too short',
        ]);

        $response->assertSessionHasErrors(['name', 'phone', 'email', 'service', 'message']);
        $this->assertDatabaseCount('inquiries', 0);
    }

    public function test_honeypot_submissions_are_discarded_silently(): void
    {
        Mail::fake();

        $response = $this->post('/contact', [
            'name' => 'Spam Bot',
            'phone' => '08030000000',
            'service' => 'Cold Room Installation',
            'message' => 'This message should never reach the database.',
            'website' => 'https://spam.example',
        ]);

        $response->assertRedirect(route('contact').'#enquiry-form');
        $response->assertSessionMissing('status');
        $this->assertDatabaseCount('inquiries', 0);
        Mail::assertNothingSent();
    }
}
