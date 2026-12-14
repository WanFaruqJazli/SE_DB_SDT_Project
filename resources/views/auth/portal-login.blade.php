<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>AWARE Login</title>
<style>body{font-family:Arial,sans-serif;background:#f7f5f0;color:#1e293b;margin:0;display:grid;place-items:center;min-height:100vh}main{width:min(360px,85vw);padding:32px;background:white;border:1px solid #d4dfe3;border-radius:14px}label,input,button{display:block;width:100%;box-sizing:border-box}label{margin:18px 0 6px}input{padding:12px;border:1px solid #bdc9ce;border-radius:7px}button{margin-top:22px;background:#2b7a96;color:white;padding:12px;border:0;border-radius:7px;cursor:pointer}p{font-size:14px}h1{color:#2b7a96}</style></head><body><main><h1>AWARE</h1><p>Sign in to your account</p>
<form method="POST" action="{{ route('login.store') }}">@csrf
<label for="username">Username</label><input id="username" name="username" value="{{ old('username') }}" required autocomplete="username">
<label for="password">Password</label><input id="password" type="password" name="password" required autocomplete="current-password">
@error('username')<p style="color:#b91c1c">{{ $message }}</p>@enderror
@error('password')<p style="color:#b91c1c">{{ $message }}</p>@enderror
<button>Sign in</button></form></main></body></html>
