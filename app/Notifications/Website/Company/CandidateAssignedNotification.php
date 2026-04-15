<?php

namespace App\Notifications\Website\Company;

use App\Models\Candidate;
use App\Models\Job;
use App\Models\Project;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CandidateAssignedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $candidate;
    public $project;
    public $job;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct(Candidate $candidate, Project $project, Job $job)
    {
        $this->candidate = $candidate;
        $this->project = $project;
        $this->job = $job;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['database'];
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
            'title' => 'Candidate Assigned Successfully',
            'message' => "You have successfully assigned {$this->candidate->user->name} to project {$this->project->name} for job position {$this->job->title}.",
            'candidate_name' => $this->candidate->user->name,
            'candidate_email' => $this->candidate->user->email,
            'project_name' => $this->project->name,
            'job_title' => $this->job->title,
            'assignment_date' => now()->format('Y-m-d H:i:s'),
            'url' => route('company.hire'),
        ];
    }
}
