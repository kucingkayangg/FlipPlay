<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
class CheckOwner {
 public function handle(Request $request, Closure $next) {
  $target = $request->route('user');
  $id = $target instanceof \App\Models\User ? $target->id : $target;
  if ((string) auth('api')->id() !== (string) $id) return response()->json(['message'=>'Forbidden'],403);
  return $next($request);
 }
}
