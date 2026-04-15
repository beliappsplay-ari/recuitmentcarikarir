<?php

namespace App\Notifications\Website\Candidate;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\AppliedJob;

class CandidateHiredNotification extends Notification
{
    use Queueable;

    public $appliedJob;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct(AppliedJob $appliedJob)
    {
        $this->appliedJob = $appliedJob;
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

        return (new MailMessage)
            ->subject("🎉 Congratulations! You've Been Hired - {$jobTitle}")
            ->view('emails.candidate.candidate-hired', [
                'candidate' => $notifiable,
                'job' => $this->appliedJob->job,
                'company' => $this->appliedJob->job->company,
                'applicationDate' => $this->appliedJob->created_at->format('M d, Y'),
                'hiredDate' => now()->format('M d, Y'),
                'actionUrl' => route('job.details', $this->appliedJob->job->slug),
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
            'title' => '🎉 Congratulations! You\'ve Been Hired!',
            'message' => "You have been hired for the position of {$this->appliedJob->job->title} at {$this->appliedJob->job->company->name}. Congratulations!",
            'url' => route('job.details', $this->appliedJob->job->slug),
            'job_id' => $this->appliedJob->job_id,
            'application_id' => $this->appliedJob->id,
            'status' => 'hired',
            'type' => 'hired',
        ];
    }
}
