<?php
namespace App\\Http\\Controllers;
use App\\Models\\Application;use App\\Models\\Job;use Illuminate\\Http\\Request;
class ApplicationController extends Controller {
 public function store(Request $r,Job $job){$d=$r->validate(['applicant_name'=>'required|string|max:255','email'=>'required|email','resume'=>'nullable|file|mimes:pdf,doc,docx|max:5120']);$path=$r->file('resume')?->store('resumes','private');Application::create(['job_id'=>$job->id,'user_id'=>$r->user()?->id,'applicant_name'=>$d['applicant_name'],'email'=>$d['email'],'resume_path'=>$path]);return back()->with('status','Application submitted');}
}
