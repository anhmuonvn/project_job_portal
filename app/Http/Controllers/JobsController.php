<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\JobType;
use App\Models\Job;
use Illuminate\Http\Request;

class JobsController extends Controller
{
    //
    public function index(Request $request)
    {
        $categories = Category::where("status",1)->get();
        $jobTypes = JobType::where("status",1)->get();
        $jobs = Job::where('status', 1);
        //search keyword
        if(!empty($request->keyword))
        {
            $jobs = $jobs->where(function($query) use ($request) {
                    $query->orWhere('title','like','%'. $request->keyword .'%');
                    $query->orWhere('keywords','like','%'. $request->keyword .'%');
            });
        }    
        if(!empty($request->location))
        {
            $jobs = $jobs->where('location',$request->location);
        }  
        if(!empty($request->category))
        {
            $jobs = $jobs->where('category_id',$request->category);
        }
        if(!empty($request->jobType))
        {
            $jobs = $jobs->where('category_id',$request->jobType);
        }    
        $jobs = $jobs->with(['jobType','category'])
        ->orderBy('created_at', 'desc')
        ->paginate(9);

        return view("front.jobs",
        ["categories"=> $categories,
                "jobTypes"=> $jobTypes,'jobs'=>$jobs]);
    }
    public function detail($id)
    {
        echo $id;
    }
}
