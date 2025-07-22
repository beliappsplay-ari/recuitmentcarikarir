<?php

namespace App\View\Components\Website\Candidate;

use Illuminate\View\Component;
use App\Models\AppliedJob;
use Illuminate\Support\Facades\Auth;

class Sidebar extends Component
{
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        $userCandidateId = Auth::user()->candidate->id;
        $hasGroup5 = AppliedJob::where('candidate_id', $userCandidateId) // or another foreign key
        ->where('application_group_id', 5)
        ->exists();
        return view('components.website.candidate.sidebar', compact('hasGroup5'));
    }
}
