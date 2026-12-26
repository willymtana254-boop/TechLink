<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Requests — TechLink</title>
<link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>
<body class="admin-body">
<main class="admin-main">
<div class="admin-heading"><div><p class="eyebrow"><span></span> Admin</p><h1>Requests</h1></div><a class="text-link" href="{{ route('home') }}">View website</a></div>
<div class="scroll">
<table>
<thead><tr><th>Date</th><th>Specialist</th><th>Name</th><th>Contact</th><th>Need</th></tr></thead><tbody>
@forelse ($requests as $r)
<tr><td>{{ $r->created_at->format('d M Y') }}</td><td>{{ $r->role }}</td><td>{{ $r->name }}</td><td>{{ $r->contact }}</td><td>{{ $r->need }}</td></tr>
@empty
<tr><td colspan="5">No requests yet.</td></tr>
@endforelse
</tbody>
</table>
</div>
{{ $requests->links('pagination::simple-default') }}
</main>
</body>
</html>