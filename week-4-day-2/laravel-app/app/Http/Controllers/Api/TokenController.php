<?php
namespace App\\Http\\Controllers\\Api;
use App\\Http\\Controllers\\Controller;
use Illuminate\\Http\\Request;
class TokenController extends Controller {
 public function store(Request $request) {
  $data=$request->validate(['email'=>'required|email','password'=>'required']);
  if (!\\Illuminate\\Support\\Facades\\Auth::attempt($data)) return response()->json(['message'=>'Invalid credentials'],401);
  $user=$request->user() ?? \\App\\Models\\User::where('email',$data['email'])->first();
  return response()->json(['token'=>$user->createToken('week4-api')->plainTextToken]);
 }
}
