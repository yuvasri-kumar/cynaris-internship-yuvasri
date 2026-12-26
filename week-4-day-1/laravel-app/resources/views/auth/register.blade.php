<!doctype html><html><head><meta charset="utf-8"><title>Register</title></head><body><h1>Create account</h1>
@if ($errors->any())<ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>@endif
<form method="POST" action="{{ route('register') }}">@csrf
<label>Name <input name="name" value="{{ old('name') }}" required></label>
<label>Email <input type="email" name="email" value="{{ old('email') }}" required></label>
<label>Phone <input name="phone" value="{{ old('phone') }}" required></label>
<label>Password <input type="password" name="password" required></label>
<label>Confirm password <input type="password" name="password_confirmation" required></label>
<button type="submit">Register</button></form></body></html>