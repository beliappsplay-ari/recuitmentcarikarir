<?php

namespace App\Notifications\Website\Candidate;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Job;

class CandidateHiredFormNotification extends Notification
{
    use Queueable;

    public $job;

    /**
     * Create a new notification instance.
     */
    public function __construct(Job $job)
    {
        $this->job = $job;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Congratulations! You Have Been Hired')
            ->greeting('Hello ' . ($notifiable->name ?? 'Candidate') . ',')
            ->line("Congratulations! You have been hired for the position: {$this->job->title}")
            ->line("Company: " . ($this->job->company->name ?? 'Company'))
            ->line('To complete your onboarding process, please fill out the employee form and upload required documents.')
            ->action('Complete Employee Form', route('candidate.employeedetails'))
            ->line('Please complete this as soon as possible to proceed with your assignment.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'hired_form_required',
            'message' => "You have been hired for {$this->job->title}. Please complete employee form and upload documents.",
            'job_id' => $this->job->id,
            'job_title' => $this->job->title,
            'company_name' => $this->job->company->name ?? 'Company',
            'action_url' => route('candidate.employeedetails'),
        ];
    }
}
