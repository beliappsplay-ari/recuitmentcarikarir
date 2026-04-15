<?php

namespace App\Notifications\Website\Candidate;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\AppliedJob;
use App\Models\ApplicationGroup;

class ApplicationStatusChangedNotification extends Notification
{
    use Queueable;

    public $appliedJob;
    public $newStatus;
    public $oldStatus;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct(AppliedJob $appliedJob, ApplicationGroup $newStatus, ApplicationGroup $oldStatus = null)
    {
        $this->appliedJob = $appliedJob;
        $this->newStatus = $newStatus;
        $this->oldStatus = $oldStatus;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['database', 'mail'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        $jobTitle = $this->appliedJob->job->title;
        $companyName = $this->appliedJob->job->company->name;
        $statusName = $this->newStatus->name;

        return (new MailMessage)
            ->greeting('Dear ' . $notifiable->name)
            ->subject("Application Status Update - {$jobTitle}")
            ->view('emails.candidate.application-status-changed', [
                'candidate' => $notifiable,
                'job' => $this->appliedJob->job,
                'company' => $this->appliedJob->job->company,
                'status' => $statusName,
                'actionUrl' => route('candidate.dashboard'),
            ]);
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            'title' => 'Application Status Updated',
            'message' => "Your application for {$this->appliedJob->job->title} at {$this->appliedJob->job->company->name} has been updated to: {$this->newStatus->name}",
            'url' => route('candidate.dashboard'),
            'job_id' => $this->appliedJob->job_id,
            'application_id' => $this->appliedJob->id,
            'status' => $this->newStatus->name,
        ];
    }
}
