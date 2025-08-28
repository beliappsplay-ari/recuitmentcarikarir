<?php

namespace App\Notifications\Website\Candidate;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Project;
use App\Models\Job;

class ProjectAssignedNotification extends Notification
{
    use Queueable;

    public $project;
    public $job;

    /**
     * Create a new notification instance.
     */
    public function __construct(Project $project, Job $job)
    {
        $this->project = $project;
        $this->job = $job;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'project_assigned',
            'message' => "You have been assigned to project: {$this->project->name}",
            'project_id' => $this->project->id,
            'project_name' => $this->project->name,
            'job_id' => $this->job->id,
            'job_title' => $this->job->title,
            'company_name' => $this->job->company->name ?? 'Company',
        ];
    }
}
