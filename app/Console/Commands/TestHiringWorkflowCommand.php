<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\AppliedJob;
use App\Models\ApplicationGroup;
use App\Notifications\Website\Candidate\CandidateHiredFormNotification;
use App\Events\ApplicationStatusChanged;

class TestHiringWorkflowCommand extends Command
{
    protected $signature = 'test:hiring-workflow {user_email?}';
    protected $description = 'Test the new hiring workflow with form completion and document uploads';

    public function handle()
    {
        $email = $this->argument('user_email') ?? 'test@example.com';
        
        $this->info("Testing Hiring Workflow for user: {$email}");
        $this->info("===========================================");
        
        // 1. Find user
        $user = User::where('email', $email)->first();
        if (!$user) {
            $this->error("User with email {$email} not found!");
            return 1;
        }
        
        $this->info("✓ User found: {$user->name}");
        
        // 2. Check if user has applied jobs
        $appliedJobs = AppliedJob::whereHas('candidate', function($q) use ($user) {
            $q->where('user_id', $user->id);
        })->with(['job', 'applicationGroup'])->get();
        
        if ($appliedJobs->isEmpty()) {
            $this->error("User has no applied jobs!");
            return 1;
        }
        
        $this->info("✓ Found {$appliedJobs->count()} applied jobs");
        
        // 3. Test changing status to hired (application_group_id = 5)
        $appliedJob = $appliedJobs->first();
        $this->info("Testing with job: {$appliedJob->job->title}");
        
        // Get hired status (application_group_id = 5)
        $hiredStatus = ApplicationGroup::find(5);
        if (!$hiredStatus) {
            $this->error("Hired status (application_group_id = 5) not found!");
            return 1;
        }
        
        $oldStatus = $appliedJob->applicationGroup;
        
        // 4. Update status to hired
        $appliedJob->update(['application_group_id' => 5]);
        $this->info("✓ Updated application status to: {$hiredStatus->name}");
        
        // 5. Fire event (this should trigger notifications)
        event(new ApplicationStatusChanged($appliedJob, $hiredStatus, $oldStatus));
        $this->info("✓ Fired ApplicationStatusChanged event");
        
        // 6. Test direct notification
        $user->notify(new CandidateHiredFormNotification($appliedJob->job));
        $this->info("✓ Sent CandidateHiredFormNotification directly");
        
        // 7. Check user's current form status
        $this->info("\nCurrent User Status:");
        $this->info("- Employee Form Completed: " . ($user->employee_form_completed ? 'Yes' : 'No'));
        $this->info("- Documents Uploaded: " . ($user->documents_uploaded ? 'Yes' : 'No'));
        $this->info("- Ready for Assignment: " . ($user->ready_for_assignment ? 'Yes' : 'No'));
        
        // 8. Simulate form completion
        if ($this->confirm('Do you want to simulate form completion?')) {
            $user->update([
                'employee_form_completed' => true,
                'employee_form_completed_at' => now(),
                'documents_uploaded' => true,
                'uploaded_documents' => json_encode([
                    'ktp_file' => 'employee_documents/test_ktp.jpg',
                    'photo_file' => 'employee_documents/test_photo.jpg',
                    'diploma_file' => 'employee_documents/test_diploma.pdf',
                    'transcript_file' => 'employee_documents/test_transcript.pdf'
                ]),
                'ready_for_assignment' => true
            ]);
            
            $this->info("✓ Simulated form completion and document upload");
        }
        
        // 9. Check notifications
        $notifications = $user->notifications()->latest()->take(5)->get();
        $this->info("\nRecent Notifications ({$notifications->count()}):");
        foreach ($notifications as $notification) {
            $this->info("- {$notification->data['title']} ({$notification->created_at->diffForHumans()})");
        }
        
        $this->info("\n===========================================");
        $this->info("✓ Hiring workflow test completed successfully!");
        
        return 0;
    }
}
