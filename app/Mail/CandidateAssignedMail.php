<?php

namespace App\Mail;

use App\Models\User;
use App\Models\Project;
use App\Models\Job;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CandidateAssignedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $candidate;
    public $project;
    public $job;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(User $candidate, Project $project, Job $job)
    {
        $this->candidate = $candidate;
        $this->project = $project;
        $this->job = $job;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('Congratulations! You have been assigned to a project')
                    ->view('emails.candidate-assigned')
                    ->with([
                        'candidateName' => $this->candidate->name,
                        'projectName' => $this->project->name,
                        'jobTitle' => $this->job->title,
                        'companyName' => $this->job->company->name ?? 'Company',
                        'assignmentDate' => now()->format('F j, Y'),
                    ]);
    }
}
