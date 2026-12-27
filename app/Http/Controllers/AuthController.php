<?php
namespace App\Http\Controllers;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\LoginRequest;
use App\Models\User;
class AuthController extends Controller {
 public function register(RegisterRequest $request) {
  $user=User::create($request->safe()->only(['name','email','password']));
  return response()->json(['message'=>'User registered successfully','user'=>$user->fresh()],201);
 }
 public function login(LoginRequest $request) {
  if (!$token=auth('api')->attempt($request->validated())) return response()->json(['message'=>'Invalid email or password'],401);
  return response()->json(['message'=>'Login successfully','user'=>auth('api')->user(),'token'=>$token,'token_type'=>'bearer']);
 }
 public function me() { return response()->json(['user'=>auth('api')->user()]); }
 public function logout() { auth('api')->logout(); return response()->json(['message'=>'Successfully logged out']); }
}
