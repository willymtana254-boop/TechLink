if (-not (Test-Path .\artisan)) { Write-Host "Run this from the folder that contains artisan."; exit 1 }
function Save($path, $text) {
  $full = Join-Path (Get-Location).Path $path
  New-Item -ItemType Directory -Force (Split-Path $full) | Out-Null
  [IO.File]::WriteAllText($full, $text)
  Write-Host "Wrote $path"
}
Get-ChildItem database\migrations\*_create_specialist_requests_table.php |
  Where-Object Name -ne "2026_12_25_000000_create_specialist_requests_table.php" |
  Rename-Item -NewName { $_.Name + ".bak" }

Save 'app/Http/Controllers/RequestController.php' @'
<?php

namespace App\Http\Controllers;

use App\Models\SpecialistRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RequestController extends Controller
{
    private const ROLES = [
        'Software developer' => 'Websites, mobile apps and business systems.',
        'Cyber security officer' => 'Security audits, incident response and staff training.',
        'Data scientist' => 'Reports, dashboards and forecasts from your data.',
        'Network engineer' => 'Office networks, Wi-Fi and connectivity.',
        'Cloud and DevOps engineer' => 'Hosting, deployment and backups.',
        'IT support technician' => 'Fixes for computers, printers and software.',
    ];

    public function home()
    {
        return view('home', ['roles' => self::ROLES]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'role' => ['required', Rule::in(array_keys(self::ROLES))],
            'name' => ['required', 'string', 'max:100'],
            'contact' => ['required', 'string', 'max:150'],
            'need' => ['required', 'string', 'max:2000'],
        ]);

        SpecialistRequest::create($data);

        return redirect()->to(route('home').'#request')->with('status', 'Request sent. We will contact you.');
    }

    public function index()
    {
        return view('requests', ['requests' => SpecialistRequest::latest()->paginate(20)]);
    }
}
'@

Save 'app/Models/SpecialistRequest.php' @'
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SpecialistRequest extends Model
{
    protected $fillable = ['role', 'name', 'contact', 'need'];
}
'@

Save 'database/migrations/2026_12_25_000000_create_specialist_requests_table.php' @'
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('specialist_requests', function (Blueprint $table) {
            $table->id();
            $table->string('role');
            $table->string('name', 100);
            $table->string('contact', 150);
            $table->text('need');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('specialist_requests');
    }
};
'@

Save 'public/css/styles.css' @'
:root{color-scheme:light;--bg:#f3f7f6;--card:#fff;--ink:#0d2b2e;--soft:#4a6366;--line:#c9d8d6;--brand:#0b6b63;--on:#fff;--hi:#ffd23f;--hiink:#0d2b2e;box-sizing:border-box;padding:env(safe-area-inset-top,0) 0 env(safe-area-inset-bottom,0)}
@media(prefers-color-scheme:dark){:root:not([data-theme="light"]){color-scheme:dark;--bg:#0c1f21;--card:#132d30;--ink:#e8f3f1;--soft:#a3bfbc;--line:#2b4c4f;--brand:#5fd0c2;--on:#06201e}}
:root[data-theme="dark"]{color-scheme:dark;--bg:#0c1f21;--card:#132d30;--ink:#e8f3f1;--soft:#a3bfbc;--line:#2b4c4f;--brand:#5fd0c2;--on:#06201e}
*{box-sizing:border-box}
html{scroll-behavior:smooth}
body{margin:0;background:var(--bg);color:var(--ink);font:16px/1.55 "Instrument Sans",system-ui,sans-serif}
main,header,footer{max-width:60rem;margin:auto;padding:1.25rem}
h1,h2,h3,.logo{font-family:"Bricolage Grotesque",system-ui,sans-serif;line-height:1.1;margin:0 0 .6rem}
h1{font-size:clamp(2.2rem,8vw,4rem);font-weight:800;max-width:15ch}
h2{font-size:1.7rem;margin-top:3rem}
header{display:flex;justify-content:space-between;align-items:center}
.logo{font-size:1.4rem;margin:0}
a{color:var(--brand)}
.btn,button{font:600 1rem "Instrument Sans",system-ui,sans-serif;background:var(--brand);color:var(--on);border:0;border-radius:6px;padding:.75rem 1.1rem;cursor:pointer;text-decoration:none;display:inline-block}
.roles{list-style:none;padding:0;margin:0;border-top:2px solid var(--ink)}
.roles li{display:flex;flex-wrap:wrap;gap:.75rem;justify-content:space-between;align-items:center;padding:1rem 0;border-bottom:1px solid var(--line)}
.roles h3{margin:0 0 .2rem;font-size:1.2rem}
.roles p{margin:0;color:var(--soft)}
.roles div{flex:1 1 16rem}
.roles button{background:var(--hi);color:var(--hiink)}
ol{padding-left:1.2rem}
form{display:grid;gap:.9rem;background:var(--card);border:1px solid var(--line);border-radius:10px;padding:1.25rem}
label{display:grid;gap:.3rem;font-weight:600}
input,select,textarea{font:inherit;color:var(--ink);background:var(--bg);border:1px solid var(--line);border-radius:6px;padding:.65rem;width:100%}
:focus-visible{outline:3px solid var(--hi);outline-offset:2px}
#msg{white-space:pre-line;font-weight:600}
footer{color:var(--soft);margin-top:2rem}
table{width:100%;border-collapse:collapse}td,th{border-bottom:1px solid var(--line);padding:.5rem;text-align:left;vertical-align:top}.scroll{overflow-x:auto}.error{color:#c0392b;margin:0}
'@

Save 'public/js/script.js' @'
document.querySelectorAll("[data-role]").forEach(button => {
  button.onclick = () => {
    document.getElementById("role").value = button.dataset.role;
    document.getElementById("request").scrollIntoView();
    document.getElementById("name").focus({ preventScroll: true });
  };
});
'@

Save 'resources/views/home.blade.php' @'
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
'@

Save 'resources/views/requests.blade.php' @'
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
'@

Save 'routes/web.php' @'
<?php

use App\Http\Controllers\RequestController;
use Illuminate\Support\Facades\Route;

Route::get('/', [RequestController::class, 'home'])->name('home');
Route::post('/requests', [RequestController::class, 'store'])->middleware('throttle:5,1')->name('requests.store');
Route::get('/admin/requests', [RequestController::class, 'index'])->middleware('auth.basic');
'@

php artisan optimize:clear
php artisan migrate --force
