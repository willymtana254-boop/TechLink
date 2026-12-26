<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>TechLink - find an IT specialist</title>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@500;800&family=Instrument+Sans:wght@400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/styles.css') }}">

</head>
<body>
<header><p class="logo">TechLink</p><a class="btn" href="#request">Request a specialist</a></header>
<main>
<h1>The right IT specialist for the job in front of you</h1>
<p>Tell us what you need built, secured or understood. We match you with someone who does that work.</p>

<h2>Who do you need?</h2>
<ul class="roles">
@foreach ($roles as $role => $description)
<li><div><h3>{{ $role }}</h3><p>{{ $description }}</p></div><button type="button" data-role="{{ $role }}">Choose</button></li>
@endforeach
</ul>

<h2>How it works</h2>
<ol>
<li>Choose a specialist and describe your problem.</li>
<li>We review it and pick a suitable person.</li>
<li>You agree on scope, price and timeline before work starts.</li>
</ol>

<h2 id="request">Request a specialist</h2>
<form method="POST" action="{{ route('requests.store') }}">
@csrf
@if (session('status'))<p id="msg" role="status">{{ session('status') }}</p>@endif
@foreach ($errors->all() as $error)<p class="error">{{ $error }}</p>@endforeach
<label>Specialist<select id="role" name="role" required>
@foreach ($roles as $role => $description)
<option @selected(old('role') === $role)>{{ $role }}</option>
@endforeach
</select></label>
<label>Your name<input id="name" name="name" value="{{ old('name') }}" maxlength="100" required></label>
<label>Phone or email<input name="contact" value="{{ old('contact') }}" maxlength="150" required></label>
<label>What do you need done?<textarea name="need" rows="4" maxlength="2000" required>{{ old('need') }}</textarea></label>
<button>Send request</button>
</form>
</main>
<footer>TechLink. Connecting clients with IT specialists.</footer>
<script src="{{ asset('js/script.js') }}"></script>

</body>
</html>