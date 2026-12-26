<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Request {{ $item->id }}</title>
<link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>
<body class="admin-body">
<main class="admin-main">
<div class="admin-heading">
    <div><p class="eyebrow"><span></span> Admin</p><h1>{{ $item->role }} request</h1></div>
    <a class="text-link" href="{{ route('admin.requests.index') }}">All requests</a>
</div>
<section class="request-details">
    <p><strong>From:</strong> {{ $item->name }}</p>
    <p><strong>Contact:</strong> {{ $item->contact }}</p>
    <p><strong>Need:</strong> {{ $item->need }}</p>
    <p><strong>Status:</strong> {{ str_replace('_', ' ', $item->status) }}</p>
    <p><strong>Assigned to:</strong> {{ $item->assigned_to ?? 'Nobody yet' }}</p>
</section>

@if (session('status'))<p class="status-message" role="status">{{ session('status') }}</p>@endif
@foreach($errors->all() as $error)<p class="error">{{ $error }}</p>@endforeach

@if ($item::TRANSITIONS[$item->status])
<form method="POST" action="{{ route('admin.requests.update', $item) }}">
@csrf
@method('PATCH')
<label for="status">New status
    <select id="status" name="status" required>
@foreach($item::TRANSITIONS[$item->status] as $status)
<option value="{{ $status }}">{{ str_replace('_', ' ', $status) }}</option>
@endforeach
</select>
</label>
<label for="assigned_to">Specialist's name
    <input id="assigned_to" name="assigned_to" value="{{ old('assigned_to', $item->assigned_to) }}" maxlength="100">
</label>
<button type="submit">Update status</button>
</form>
@endif

<h2>Status history</h2>
<ol>
@foreach ($item->histories as $h)
<li>{{ $h->created_at->format('d M Y H:i') }}: {{ str_replace('_', ' ', $h->to_status) }} @if($h->assigned_to)({{ $h->assigned_to }})@endif, by {{ $h->changed_by ?? 'client' }}</li>
@endforeach
</ol>
</main>
</body>
</html>
