<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>HireHub Jobs</title></head><body><h1>Available jobs</h1>@auth<a href="{{ route('jobs.create') }}">Post a job</a>@else<a href="/login">Login</a>@endauth
@if(session('status'))<p>{{ session('status') }}</p>@endif
@forelse($jobs as $job)<article><h2><a href="{{ route('jobs.show',$job) }}">{{ $job->title }}</a></h2><p>{{ $job->company }} — {{ $job->location }}</p></article>@empty<p>No jobs published yet.</p>@endforelse
{{ $jobs->links() }}</body></html>