<?php

namespace App\Http\Controllers;
use App\Models\Job;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $latestJobs=Job::where('status',1)->with('jobType:id,name')->get();
      //  echo "<pre>"; print_r($job->toArray());

        return view('front/home',['latestJobs'=>$latestJobs]);
    }
    public function jobDetail(){
        
    }
}
