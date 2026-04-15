<?php

namespace App\Mail;

use App\Models\User;
use App\Models\Project;
use App\Models\Job;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CompanyAssignmentConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $company;
    public $candidate;
    public $project;
    public $job;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(User $company, User $candidate, Project $project, Job $job)
    {
        $this->company = $company;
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
        return $this->subject('Assignment Confirmation - Candidate Assigned Successfully')
                    ->view('emails.company-assignment-confirmation')
                    ->with([
                        'companyName' => $this->company->name,
                        'candidateName' => $this->candidate->name,
                        'candidateEmail' => $this->candidate->email,
                        'projectName' => $this->project->name,
                        'jobTitle' => $this->job->title,
                        'assignmentDate' => now()->format('F j, Y'),
                    ]);
    }
}
