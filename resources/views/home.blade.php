@extends('layouts.app')

@section('content')
<header class="nav" id="top">
    <div class="wrap nav-inner">
        <a href="#top" class="brand"><span class="logo">VK</span> {{ $p['name'] }}</a>
        <nav class="nav-links" id="nav-links">
            <a href="#services">Services</a>
            <a href="#work">Work</a>
            <a href="#experience">Experience</a>
            <a href="#process">Process</a>
            <a href="#contact" class="btn btn-sm btn-primary">Hire me</a>
        </nav>
        <div class="nav-tools">
            <button class="icon-btn" id="theme-toggle" aria-label="Toggle dark mode">
                @include('partials.icon', ['name' => 'moon', 'class' => 'i-moon'])
                @include('partials.icon', ['name' => 'sun', 'class' => 'i-sun'])
            </button>
            <button class="icon-btn menu-btn" id="menu-btn" aria-label="Open menu" aria-expanded="false" aria-controls="nav-links">
                @include('partials.icon', ['name' => 'menu'])
            </button>
        </div>
    </div>
</header>

<main>
    {{-- HERO --}}
    <section class="hero">
        <div class="wrap hero-grid">
            <div>
                @if($p['available'])
                    <span class="pill"><span class="dot"></span>{{ $p['availability_text'] }}</span>
                @endif
                <h1>Hi, I'm {{ explode(' ', $p['name'])[0] }}.<br><span class="grad">{{ $p['tagline'] }}</span></h1>
                <p class="lead">{{ $p['intro'] }}</p>
                <div class="cta-row">
                    <a href="#contact" class="btn btn-primary">Start a project @include('partials.icon', ['name' => 'arrow'])</a>
                    <a href="https://wa.me/{{ $p['whatsapp'] }}?text={{ rawurlencode('Hi Varshil, I found your portfolio and have a project in mind.') }}" target="_blank" rel="noopener" class="btn btn-ghost">@include('partials.icon', ['name' => 'chat']) WhatsApp</a>
                    @if(file_exists(public_path(ltrim($p['resume'], '/'))))
                        <a href="{{ $p['resume'] }}" class="btn btn-ghost" download>@include('partials.icon', ['name' => 'download']) Résumé</a>
                    @endif
                </div>
                <p class="muted small">{{ $p['location'] }}</p>
            </div>
            <div class="hero-photo">
                <div class="photo-frame">
                    <img src="{{ asset($p['photo']) }}" alt="Portrait of {{ $p['name'] }}" width="840" height="1067" fetchpriority="high">
                </div>
                <div class="float-chip chip-a">@include('partials.icon', ['name' => 'server']) Laravel · PHP</div>
                <div class="float-chip chip-b">@include('partials.icon', ['name' => 'phone']) React Native · iOS &amp; Android</div>
            </div>
        </div>
        <div class="wrap stats">
            @foreach($p['stats'] as $s)
                <div class="stat"><strong>{{ $s['value'] }}</strong><span>{{ $s['label'] }}</span></div>
            @endforeach
        </div>
    </section>

    {{-- SERVICES --}}
    <section id="services" class="section">
        <div class="wrap">
            <p class="eyebrow">What I can do for you</p>
            <h2>Services</h2>
            <div class="grid-3">
                @foreach($p['services'] as $s)
                    <article class="card reveal">
                        <div class="card-icon">@include('partials.icon', ['name' => $s['icon']])</div>
                        <h3>{{ $s['title'] }}</h3>
                        <p>{{ $s['text'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- WORK --}}
    <section id="work" class="section alt">
        <div class="wrap">
            <p class="eyebrow">Selected work</p>
            <h2>Projects</h2>
            <div class="grid-2">
                @foreach($p['projects'] as $i => $proj)
                    <article class="card project reveal">
                        <div class="project-head">
                            <span class="num">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            <span class="badge">{{ $proj['badge'] }}</span>
                        </div>
                        <h3>{{ $proj['title'] }}</h3>
                        <p>{{ $proj['text'] }}</p>
                        <ul class="tags">
                            @foreach($proj['stack'] as $t)<li>{{ $t }}</li>@endforeach
                        </ul>
                        @if($proj['links'])
                            <div class="links">
                                @foreach($proj['links'] as $label => $url)
                                    <a href="{{ $url }}" target="_blank" rel="noopener">{{ $label }} @include('partials.icon', ['name' => 'external'])</a>
                                @endforeach
                            </div>
                        @endif
                    </article>
                @endforeach
            </div>
            <p class="center muted"><a class="text-link" href="{{ $p['socials']['GitHub'] }}" target="_blank" rel="noopener">@include('partials.icon', ['name' => 'github']) More on GitHub</a></p>
        </div>
    </section>

    {{-- EXPERIENCE + SKILLS --}}
    <section id="experience" class="section">
        <div class="wrap two-col">
            <div>
                <p class="eyebrow">Background</p>
                <h2>Experience</h2>
                @foreach($p['experience'] as $job)
                    <div class="timeline reveal">
                        <div class="tl-head">
                            <div>
                                <h3>{{ $job['role'] }}</h3>
                                <p class="muted">{{ $job['company'] }}</p>
                            </div>
                            <span class="badge">{{ $job['period'] }}</span>
                        </div>
                        <ul class="checks">
                            @foreach($job['points'] as $pt)
                                <li>@include('partials.icon', ['name' => 'check']){{ $pt }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach

                <h3 class="sub">Education</h3>
                @foreach($p['education'] as $ed)
                    <div class="edu">
                        <div><strong>{{ $ed['title'] }}</strong><span class="muted">{{ $ed['place'] }}</span></div>
                        <span class="muted small">{{ $ed['period'] }}</span>
                    </div>
                @endforeach
                <p class="muted small">Languages: {{ implode(', ', $p['languages']) }}</p>
            </div>
            <div>
                <p class="eyebrow">Toolbox</p>
                <h2>Skills</h2>
                @foreach($p['skills'] as $group => $items)
                    <div class="skill-group reveal">
                        <h4>{{ $group }}</h4>
                        <ul class="tags lg">
                            @foreach($items as $it)<li>{{ $it }}</li>@endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- PROCESS --}}
    <section id="process" class="section alt">
        <div class="wrap">
            <p class="eyebrow">How we'll work together</p>
            <h2>A simple, transparent process</h2>
            <ol class="steps">
                @foreach($p['process'] as $i => $step)
                    <li class="reveal">
                        <span class="step-num">{{ $i + 1 }}</span>
                        <h3>{{ $step['title'] }}</h3>
                        <p>{{ $step['text'] }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- CONTACT --}}
    <section id="contact" class="section">
        <div class="wrap contact">
            <div>
                <p class="eyebrow">Let's work together</p>
                <h2>Have a project in mind?</h2>
                <p class="lead">Tell me about it. I usually reply within 24 hours with questions and next steps. No obligation.</p>
                <ul class="contact-list">
                    <li><a href="mailto:{{ $p['email'] }}">@include('partials.icon', ['name' => 'mail']) {{ $p['email'] }}</a></li>
                    <li><a href="https://wa.me/{{ $p['whatsapp'] }}" target="_blank" rel="noopener">@include('partials.icon', ['name' => 'chat']) WhatsApp · {{ $p['phone'] }}</a></li>
                    @foreach($p['socials'] as $label => $url)
                        <li><a href="{{ $url }}" target="_blank" rel="noopener">@include('partials.icon', ['name' => $label === 'GitHub' ? 'github' : 'external']) {{ $label }}</a></li>
                    @endforeach
                </ul>
            </div>

            @php($static = $static ?? false)
            @if($static)
            {{-- Static build (GitHub Pages): no PHP, so the form posts to FormSubmit, which emails it. --}}
            <form class="card form" id="contact-form" method="POST" action="https://formsubmit.co/{{ $p['email'] }}" data-ajax="https://formsubmit.co/ajax/{{ $p['email'] }}">
                <div class="alert ok" data-form-ok hidden>@include('partials.icon', ['name' => 'check']) Thanks! Your message was sent. I'll get back to you soon.</div>
                <div class="alert err" data-form-err hidden>Sorry, something went wrong. Please email me directly at {{ $p['email'] }}.</div>
                <input type="hidden" name="_subject" value="Portfolio enquiry">
                <input type="hidden" name="_template" value="table">
                <input type="hidden" name="_captcha" value="false">
                <input type="hidden" name="_next" value="{{ url('/') }}/#contact">
                <div class="hp" aria-hidden="true"><label>Website <input type="text" name="_honey" tabindex="-1" autocomplete="off"></label></div>
            @else
            <form class="card form" method="POST" action="{{ route('contact') }}" novalidate>
                @csrf
                @if(session('sent'))
                    <div class="alert ok">@include('partials.icon', ['name' => 'check']) Thanks! Your message was sent. I'll get back to you soon.</div>
                @endif
                @if($errors->any())
                    <div class="alert err">Please fix the highlighted fields below.</div>
                @endif

                <div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
            @endif

                <div class="row">
                    <label>Your name
                        <input type="text" name="name" value="{{ old('name') }}" required maxlength="100" @error('name') aria-invalid="true" @enderror>
                        @error('name')<small class="field-err">{{ $message }}</small>@enderror
                    </label>
                    <label>Email
                        <input type="email" name="email" value="{{ old('email') }}" required maxlength="150" @error('email') aria-invalid="true" @enderror>
                        @error('email')<small class="field-err">{{ $message }}</small>@enderror
                    </label>
                </div>
                <div class="row">
                    <label>What do you need?
                        <select name="service">
                            <option value="">Choose a service</option>
                            @foreach($p['services'] as $s)
                                <option @selected(old('service') === $s['title'])>{{ $s['title'] }}</option>
                            @endforeach
                            <option @selected(old('service') === 'Something else')>Something else</option>
                        </select>
                    </label>
                    <label>Budget
                        <select name="budget">
                            <option value="">Select a range</option>
                            @foreach($p['budgets'] as $b)
                                <option @selected(old('budget') === $b)>{{ $b }}</option>
                            @endforeach
                        </select>
                    </label>
                </div>
                <label>Project details
                    <textarea name="message" rows="5" required minlength="10" maxlength="5000" placeholder="What are you building, and when do you need it?" @error('message') aria-invalid="true" @enderror>{{ old('message') }}</textarea>
                    @error('message')<small class="field-err">{{ $message }}</small>@enderror
                </label>
                <button type="submit" class="btn btn-primary btn-block">Send message @include('partials.icon', ['name' => 'arrow'])</button>
            </form>
        </div>
    </section>
</main>

<footer class="footer">
    <div class="wrap footer-inner">
        <span>© {{ date('Y') }} {{ $p['name'] }}. Built with Laravel.</span>
        <a href="#top">Back to top ↑</a>
    </div>
</footer>
@endsection
