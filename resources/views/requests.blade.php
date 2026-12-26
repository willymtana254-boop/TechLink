<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Requests</title>
<link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>
<body>
<main>
<h2>Requests</h2>
<div class="scroll">
<table>
<tr><th>Date</th><th>Specialist</th><th>Name</th><th>Contact</th><th>Need</th></tr>
@forelse ($requests as $r)
<tr><td>{{ $r->created_at->format('d M Y') }}</td><td>{{ $r->role }}</td><td>{{ $r->name }}</td><td>{{ $r->contact }}</td><td>{{ $r->need }}</td></tr>
@empty
<tr><td colspan="5">No requests yet.</td></tr>
@endforelse
</table>
</div>
{{ $requests->links('pagination::simple-default') }}
</main>
</body>
</html>