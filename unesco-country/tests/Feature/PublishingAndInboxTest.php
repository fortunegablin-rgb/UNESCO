<?php

namespace Tests\Feature;

use App\Filament\Resources\ContactMessageResource\Pages\EditContactMessage;
use App\Filament\Resources\ContactMessageResource\Pages\ListContactMessages;
use App\Filament\Resources\ProgrammeResource\Pages\CreateProgramme;
use App\Filament\Resources\ProgrammeResource\Pages\EditProgramme;
use App\Jobs\DeliverContactEnquiry;
use App\Mail\ContactEnquiryReceived;
use App\Models\ContactMessage;
use App\Models\Programme;
use App\Models\User;
use App\Services\ContactNotifications;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Livewire\Livewire;
use Tests\TestCase;

class PublishingAndInboxTest extends TestCase
{
    use RefreshDatabase;

    public function test_programme_created_in_admin_is_published_in_both_languages_and_search(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        Livewire::test(CreateProgramme::class)->fillForm([
            'title_en' => 'Physics outreach', 'title_fr' => 'Découverte de la physique',
            'description_en' => 'Hands-on physics for schools.', 'description_fr' => 'La physique à l’école.',
            'content_en' => '<p>Physics learning programme.</p>', 'content_fr' => '<p>Un programme de physique.</p>',
            'sector' => 'sciences', 'status' => 'active',
        ])->call('create')->assertHasNoFormErrors();
        $programme = Programme::sole();
        $this->get('/en/programmes/sciences')->assertOk()->assertSee('Physics outreach');
        $this->get('/en/programmes/sciences/'.$programme->slug)->assertOk()->assertSee('Physics learning programme.');
        $this->get('/fr/programmes/sciences/'.$programme->slug)->assertOk()->assertSee('Découverte de la physique')->assertSee('Un programme de physique.');
        $this->get('/en/search?q=physics')->assertOk()->assertSee('Physics outreach');
        Livewire::test(EditProgramme::class, ['record' => $programme->id])->fillForm(['title_en' => 'Updated physics outreach', 'sector' => 'education'])->call('save')->assertHasNoFormErrors();
        $this->get('/en/programmes/education/'.$programme->slug)->assertOk()->assertSee('Updated physics outreach');
        $this->get('/en/programmes/sciences/'.$programme->slug)->assertNotFound();
        $programme->update(['status' => 'archived']);
        $this->get('/en/programmes/education/'.$programme->slug)->assertNotFound();
        $this->get('/en/search?q=physics')->assertDontSee('Updated physics outreach');
    }

    public function test_contact_inbox_is_admin_only_and_original_submission_cannot_be_edited(): void
    {
        $message = ContactMessage::create(['name' => 'Enquirer', 'email' => 'sender@example.test', 'subject' => 'An enquiry', 'message' => 'Please tell me about education.', 'enquiry_area' => 'education']);
        $this->get('/admin/contact-messages')->assertRedirect('/admin/login');
        $this->actingAs(User::factory()->create(['is_admin' => false]))->get('/admin/contact-messages')->assertForbidden();
        $this->actingAs(User::factory()->create(['is_admin' => true]))->get('/admin/contact-messages')->assertOk()->assertSee('An enquiry');
        Livewire::test(EditContactMessage::class, ['record' => $message->id])->fillForm(['status' => 'replied', 'internal_notes' => 'Responded to sender.', 'message' => 'Tampered'])->call('save')->assertHasNoFormErrors();
        $this->assertSame('Please tell me about education.', $message->fresh()->message);
        $this->assertSame('replied', $message->fresh()->status);
    }

    public function test_enquiries_are_stored_and_notification_is_queued_for_the_configured_inbox(): void
    {
        Queue::fake();
        config(['mail.default' => 'smtp', 'contact.notification_email' => 'secretariat@example.test']);
        $this->post('/en/contact', ['name' => 'Enquirer', 'email' => 'sender@example.test', 'enquiry_area' => 'general', 'subject' => 'Education enquiry', 'message' => 'Please tell me about the education programmes.', 'consent' => '1'])->assertRedirect('/en/contact');
        $message = ContactMessage::sole();
        $this->assertSame('pending', $message->notification_status);
        Queue::assertPushed(DeliverContactEnquiry::class, fn ($job) => $job->messageId === $message->id && $job->recipient === 'secretariat@example.test');
        Mail::fake();
        (new DeliverContactEnquiry($message->id, 'secretariat@example.test'))->handle();
        Mail::assertSent(ContactEnquiryReceived::class, fn ($mail) => $mail->hasTo('secretariat@example.test') && $mail->envelope()->replyTo[0]->address === 'sender@example.test');
        $rendered = (new ContactEnquiryReceived($message))->render();
        $this->assertStringContainsString('/admin/contact-messages/'.$message->id.'/edit', $rendered);
        $this->assertSame('sent', $message->fresh()->notification_status);
        $this->assertNotNull($message->fresh()->notified_at);
        (new DeliverContactEnquiry($message->id, 'secretariat@example.test'))->handle();
        Mail::assertSentCount(1);
    }

    public function test_notification_configuration_and_delivery_failure_do_not_lose_enquiries(): void
    {
        $message = ContactMessage::create(['name' => 'Enquirer', 'email' => 'sender@example.test', 'subject' => 'An enquiry', 'message' => 'Please help.']);
        config(['contact.notification_email' => null, 'mail.default' => 'log']);
        $this->assertFalse(app(ContactNotifications::class)->dispatch($message));
        $this->assertSame('not_configured', $message->fresh()->notification_status);
        $job = new DeliverContactEnquiry($message->id, 'secretariat@example.test');
        Mail::shouldReceive('to')->once()->andThrow(new \RuntimeException('Transport unavailable'));
        try {
            $job->handle();
            $this->fail('Delivery should fail when the transport is unavailable.');
        } catch (\RuntimeException $exception) {
            $this->assertSame('Transport unavailable', $exception->getMessage());
        }
        $job->failed(new \RuntimeException('Transport unavailable'));
        $this->assertSame('failed', $message->fresh()->notification_status);
        $this->assertDatabaseCount('contact_messages', 1);
        config(['mail.default' => 'smtp', 'contact.notification_email' => 'secretariat@example.test']);
        Queue::fake();
        $this->assertTrue(app(ContactNotifications::class)->dispatch($message->fresh()));
        Queue::assertPushed(DeliverContactEnquiry::class);
    }

    public function test_admin_can_configure_the_notification_recipient_in_the_inbox(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        Livewire::test(ListContactMessages::class)->callAction('notificationInbox', data: ['email' => 'secretariat@example.test'])->assertHasNoActionErrors();
        $this->assertSame('secretariat@example.test', app(ContactNotifications::class)->recipient());
    }
}
