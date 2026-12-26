<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#f4f7f5">
<meta name="description" content="Tell us what you need, and TechLink will connect you with the right IT specialist.">
<title>TechLink — Find the right IT specialist</title>
<link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>
<body>
<header class="site-header">
    <a class="logo" href="{{ route('home') }}" aria-label="TechLink home">
        <span class="logo-mark" aria-hidden="true">T</span>
        <span>TechLink</span>
    </a>
    <nav aria-label="Primary navigation">
        <a href="#specialists">Specialists</a>
        <a href="#process">How it works</a>
        <button class="theme-toggle" type="button" data-theme-toggle aria-label="Switch to dark mode">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v2M12 19v2M3 12h2M19 12h2M5.64 5.64l1.42 1.42M16.94 16.94l1.42 1.42M18.36 5.64l-1.42 1.42M7.06 16.94l-1.42 1.42"/><circle cx="12" cy="12" r="4"/></svg>
        </button>
        <a class="header-cta" href="#request">Request help</a>
    </nav>
</header>

<main>
    <section class="hero">
        <div class="hero-copy">
            <p class="eyebrow"><span></span> IT help, matched to your need</p>
            <h1>The right specialist.<br><em>Without the search.</em></h1>
            <p class="hero-lede">Tell us what you’re trying to build, fix or secure. We’ll connect you with an experienced IT professional who understands the job.</p>
            <div class="hero-actions">
                <a class="button button-primary" href="#specialists">Find a specialist <span aria-hidden="true">→</span></a>
                <a class="text-link" href="#process">See how it works</a>
            </div>
            <div class="trust-row" aria-label="Service benefits">
                <span><svg viewBox="0 0 20 20" aria-hidden="true"><path d="M10 2l6 3v4c0 4.1-2.5 7-6 9-3.5-2-6-4.9-6-9V5l6-3z"/><path d="M7 10l2 2 4-4"/></svg> Human-matched</span>
                <span><svg viewBox="0 0 20 20" aria-hidden="true"><circle cx="10" cy="10" r="8"/><path d="M10 5v5l3 2"/></svg> Fast response</span>
                <span><svg viewBox="0 0 20 20" aria-hidden="true"><path d="M3 16l4-4 3 3 7-8"/><path d="M13 7h4v4"/></svg> Clear scope</span>
            </div>
        </div>
        <div class="hero-panel" aria-label="Example match">
            <div class="match-card">
                <div class="match-card-head">
                    <span>Specialist match</span>
                    <span class="status"><i></i> Available</span>
                </div>
                <div class="match-profile">
                    <div class="avatar" aria-hidden="true">
                        <svg viewBox="0 0 64 64"><circle cx="32" cy="24" r="10"/><path d="M13 58c1-13 8-20 19-20s18 7 19 20"/></svg>
                    </div>
                    <div><h2>IT specialist</h2><p>Matched to your project</p></div>
                </div>
                <div class="match-details">
                    <div><span>Best for</span><strong>Your exact need</strong></div>
                    <div><span>Next step</span><strong>Scope & timeline</strong></div>
                </div>
                <div class="match-footer"><span>Response expected</span><strong>Within 1 business day</strong></div>
            </div>
        </div>
    </section>

    <section class="specialists-section" id="specialists">
        <div class="section-heading">
            <div><p class="eyebrow"><span></span> Browse expertise</p><h2>Who do you need?</h2></div>
            <p>Choose a role to start a request. Not sure? Select the closest match and tell us more.</p>
        </div>
        <div class="roles">
            @foreach ($roles as $role => $description)
            <article class="role-card">
                <div class="role-icon" aria-hidden="true">
                    @if ($loop->first)
                    <svg viewBox="0 0 24 24"><path d="M8 9l-4 3 4 3M16 9l4 3-4 3M14 5l-4 14"/></svg>
                    @elseif ($loop->iteration === 2)
                    <svg viewBox="0 0 24 24"><path d="M12 3l8 3v5c0 5-3.1 8.2-8 10-4.9-1.8-8-5-8-10V6l8-3z"/><path d="M9 12l2 2 4-4"/></svg>
                    @elseif ($loop->iteration === 3)
                    <svg viewBox="0 0 24 24"><path d="M4 20V10M10 20V4M16 20v-7M22 20V7"/><path d="M2 20h22"/></svg>
                    @elseif ($loop->iteration === 4)
                    <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M12 2v4M12 18v4M2 12h4M18 12h4M5 5l3 3M16 16l3 3M19 5l-3 3M8 16l-3 3"/></svg>
                    @elseif ($loop->iteration === 5)
                    <svg viewBox="0 0 24 24"><path d="M4 7h16v10H4zM8 21h8M12 17v4"/><path d="M8 12l3 3 5-6"/></svg>
                    @else
                    <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="12" rx="2"/><path d="M8 20h8M12 16v4M7 12l2-2 2 2 4-4"/></svg>
                    @endif
                </div>
                <div class="role-copy"><h3>{{ $role }}</h3><p>{{ $description }}</p></div>
                <button type="button" data-role="{{ $role }}" aria-label="Choose {{ $role }}">Choose <span aria-hidden="true">→</span></button>
            </article>
            @endforeach
        </div>
    </section>

    <section class="process-section" id="process">
        <div class="section-heading">
            <div><p class="eyebrow"><span></span> Simple from the start</p><h2>From request to resolution</h2></div>
        </div>
        <ol class="steps">
            <li><span>01</span><div><h3>Tell us the need</h3><p>Choose a specialist type and give us a brief overview of the task.</p></div></li>
            <li><span>02</span><div><h3>We find the fit</h3><p>We review your request and match you with a suitable professional.</p></div></li>
            <li><span>03</span><div><h3>Agree before work</h3><p>Confirm scope, pricing and timeline before the project begins.</p></div></li>
        </ol>
    </section>

    <section class="request-section" id="request">
        <div class="request-intro">
            <p class="eyebrow light"><span></span> Start a request</p>
            <h2>Let’s get the right person on it.</h2>
            <p>Share a few details and we’ll take it from here.</p>
        </div>
        <form method="POST" action="{{ route('requests.store') }}">
            @csrf
            <input type="hidden" name="idempotency_key" value="{{ old('idempotency_key', (string) Str::uuid()) }}">
            @if (session('status'))<p id="msg" class="status-message" role="status">{{ session('status') }}</p>@endif
            @foreach ($errors->all() as $error)<p class="error">{{ $error }}</p>@endforeach
            <div class="form-grid">
                <label>Specialist
                    <select id="role" name="role" required>
                        <option value="">Choose a specialist</option>
                        @foreach ($roles as $role => $description)
                        <option value="{{ $role }}" @selected(old('role') === $role)>{{ $role }}</option>
                        @endforeach
                    </select>
                </label>
                <label>Your name
                    <input id="name" name="name" value="{{ old('name') }}" maxlength="100" autocomplete="name" placeholder="Full name" required>
                </label>
                <label class="full-width">Phone or email
                    <input name="contact" value="{{ old('contact') }}" maxlength="150" autocomplete="email" placeholder="How should we reach you?" required>
                </label>
                <label class="full-width">What do you need done?
                    <textarea name="need" rows="5" maxlength="2000" placeholder="Briefly describe the problem or project..." required>{{ old('need') }}</textarea>
                </label>
            </div>
            <button class="button button-submit" type="submit">Send request <span aria-hidden="true">→</span></button>
        </form>
    </section>
</main>

<footer>
    <a class="logo" href="{{ route('home') }}"><span class="logo-mark" aria-hidden="true">T</span><span>TechLink</span></a>
    <p>Connecting people with the right IT expertise.</p>
    <p>&copy; {{ date('Y') }} TechLink</p>
</footer>
<script src="{{ asset('js/script.js') }}"></script>
</body>
</html>