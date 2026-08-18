<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\JobType;
use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Crypt;

class JobController extends Controller
{
    public function index(){
        $categories = Category::where('status',1)->orderBy('name','ASC')->get();
        $jobtype = JobType::where('status',1)->orderBy('name','ASC')->get();
        
         return view('admin/job/add-job',['categories'=>$categories,'jobtype'=>$jobtype]);
    }
    public function saveJob(Request $request){
        
        $rules = [
            'title' => 'required|min:5|max:200',
            'category' => 'required',
            'jobType' => 'required',
            'vacancy' => 'required|integer',
            'location' => 'required|max:50',
            'description' => 'required',
            'experience' => 'required',
            'keywords' => 'required',
            'salary' => 'required',   

        ];
       $validator = Validator::make($request->all(),$rules);
       if ($validator->passes()) {
            $job = new Job();
            $job->title = $request->title;
            $job->category_id = $request->category;
            $job->job_type_id  = $request->jobType;
            $job->user_id = Auth::user()->id;
            $job->vacancy = $request->vacancy;
            $job->salary = $request->salary;
            $job->location = $request->location;
            $job->description = $request->description;
            $job->keywords = $request->keywords;
            $job->experience = $request->experience;
            $job->save();

            session()->flash('success','Job added successfully.');

            return response()->json([
                'status' => true,
                'errors' => []
            ]);
        }else{
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);
        }
    }
    public function myJob(){
        $id=Auth::user()->id;
        $jobList=Job::where('user_id',$id)
                    ->with('jobType:id,name')
                    ->with('category:id,name')
                    ->orderBy('id','ASC')
                    ->paginate(10);      
       //echo "<pre>"; print_r($jobList->toArray());die;
        return view('admin/job/job-list',['jobList'=>$jobList]);
    }
    public function editJob($id){
       try {
        $jobId = Crypt::decryptString($id);
        $categories = Category::where('status',1)->orderBy('name','ASC')->get();
        $jobtype = JobType::where('status',1)->orderBy('name','ASC')->get();

        $job = Job::findOrFail($jobId);

        return view('admin/job/edit-job', ['categories'=>$categories,'jobtype'=>$jobtype,'job'=>$job]);

    } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
        abort(404);
    } 
    }
    public function updateJob(Request $request,$id){
        $jobId = Crypt::decryptString($id);
         $rules = [
            'title' => 'required|min:5|max:200',
            'category' => 'required',
            'jobType' => 'required',
            'vacancy' => 'required|integer',
            'location' => 'required|max:50',
            'description' => 'required',
            'experience' => 'required',
            'keywords' => 'required',
            'salary' => 'required',   

        ];
       $validator = Validator::make($request->all(),$rules);
       if ($validator->passes()) {
            $job = Job::find($jobId);
            $job->title = $request->title;
            $job->category_id = $request->category;
            $job->job_type_id  = $request->jobType;
            $job->user_id = Auth::user()->id;
            $job->vacancy = $request->vacancy;
            $job->salary = $request->salary;
            $job->location = $request->location;
            $job->description = $request->description;
            $job->keywords = $request->keywords;
            $job->experience = $request->experience;
            $job->save();

            session()->flash('success','Job Updated successfully.');

            return response()->json([
                'status' => true,
                'errors' => []
            ]);
        }else{
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);
        }
    }
    public function deleteJob(Request $request){
        $sts=$request->status==1 ? 0 : 1;
        $job = Job::find($request->jobId);
        $job->status = $sts;
        $job->save();
        session()->flash('success','Changed Status successfully.');

            return response()->json([
                'status' => true,
                'errors' => []
            ]);
    }
}
