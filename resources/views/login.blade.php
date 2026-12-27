<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin sign in</title>
<link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>
<body>
<main style="max-width:26rem">
<h2>Admin sign in</h2>
<form method="POST" action="{{ route('login') }}">
@csrf
@foreach ($errors->all() as $error)<p class="error">{{ $error}}</P>@endforeach
<label>Email<input type="email" name="email" value="{{ old('email') }}" autocomplete="username" required autofocus></label>
<button>Sign in</button>
</form>
</main>
</body>
</html>