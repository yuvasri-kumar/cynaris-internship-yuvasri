<?php
namespace App\\Http\\Controllers;
use App\\Models\\Job;use Illuminate\\Http\\Request;
class JobController extends Controller {
 public function index(){ $jobs=Job::where('status','published')->latest()->paginate(10);return view('jobs.index',compact('jobs')); }
 public function create(){return view('jobs.create');}
 public function store(Request $r){$d=$r->validate(['title'=>'required|max:255','company'=>'required|max:255','location'=>'required|max:255','description'=>'required|string']);Job::create($d+['user_id'=>$r->user()->id]);return redirect()->route('jobs.index')->with('status','Job created');}
 public function show(Job $job){return view('jobs.show',compact('job'));}
 public function edit(Job $job){abort_unless($job->user_id===auth()->id(),403);return view('jobs.edit',compact('job'));}
 public function update(Request $r,Job $job){abort_unless($job->user_id===$r->user()->id,403);$d=$r->validate(['title'=>'required|max:255','company'=>'required|max:255','location'=>'required|max:255','description'=>'required|string']);$job->update($d);return redirect()->route('jobs.show',$job);}
 public function destroy(Job $job){abort_unless($job->user_id===auth()->id(),403);$job->delete();return redirect()->route('jobs.index');}
}
