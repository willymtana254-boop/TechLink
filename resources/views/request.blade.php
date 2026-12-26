<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content=width=device-width,initial-scale=1">
<title>Request {{ $item->id }}</title>
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<main>
<p><a href="{{ url('/admin/requests') }}">All requests</a></p>
<h2>{{ $item->role }} for {{ $item->name }} </h2>
<p>{{ $item->contact }} </p>
<p>{{ $item->need }}</p>
<p><strong>Status:</strong>{{ str_replace('-','',$item->status) }}<br>
<strong>Assigned to:</strong>{{ $item->assigned_to ?? 'Nobody yet'}}

@foreach($errors->all() as $error)<p class="error">{{ $error }}</p>@endforeach

@if($item::TRANSACIONS[$items->status])
<form method="POST" action="{{ url('/admin/requests/'.$item->id) }}">
@csrf
@method('PATCH')
<label>New status<select name="status">
@foreach($item::TRANSACTIONS[$item->status] as $status)
<option value="{{ $status }}"> {{ str_replace('-','',$status) }}</option>
@endforeach
</select></label>
<label>Specialist's name<inpit name="assigned_to" value="{{ $item->assigned_to }}" maxlength="100"></label>
<button>Update</button>
</form>
@endif

<h2>History</h2>
<ol>
@foreach ($item->histories as $h)
<li>{{ $h->created_at->format('d M Y:i') }}: {{ str_replace('-','',$h->to_status) }} @if($h->assigned_to)({{ $h->assigned_to }})@endif, by {{ $h->changed_by ?? 'client' }}</li>
@endforeach
</ol>
</main>
</body>
</html>
