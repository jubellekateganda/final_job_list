<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ListJobs;

class JobController extends Controller
{
    
    public function index()
    {
        $jobs = ListJobs::all();
        return view('jobs.index', compact('jobs'));
    }

    
    public function show($id)
    {
        $job = ListJobs::findOrFail($id);
        
        
        return view('jobs.index', [
            'jobs' => ListJobs::all(),
            'singleJob' => $job
        ]);
    }
}