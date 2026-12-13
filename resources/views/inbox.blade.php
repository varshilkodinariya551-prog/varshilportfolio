@extends('layouts.app')

@section('title', 'Inbox · '.config('portfolio.name'))

@section('content')
<main class="section">
    <div class="wrap">
        <p class="eyebrow"><a class="text-link" href="{{ route('home') }}">← Back to site</a></p>
        <h2>Enquiries <span class="muted">({{ $messages->total() }})</span></h2>

        @forelse($messages as $m)
            <article class="card inbox-item {{ $m->read_at ? 'is-read' : '' }}">
                <div class="tl-head">
                    <div>
                        <h3>{{ $m->name }} @unless($m->read_at)<span class="badge">New</span>@endunless</h3>
                        <p class="muted small"><a href="mailto:{{ $m->email }}">{{ $m->email }}</a> · {{ $m->created_at->format('d M Y, H:i') }}</p>
                    </div>
                    <div class="inbox-actions">
                        <form method="POST" action="{{ route('inbox.read', $m) }}">@csrf @method('PATCH')
                            <button class="btn btn-sm btn-ghost">{{ $m->read_at ? 'Mark unread' : 'Mark read' }}</button>
                        </form>
                        <form method="POST" action="{{ route('inbox.destroy', $m) }}" onsubmit="return confirm('Delete this message?')">@csrf @method('DELETE')
                            <button class="btn btn-sm btn-ghost">Delete</button>
                        </form>
                    </div>
                </div>
                @if($m->service || $m->budget)
                    <ul class="tags">
                        @if($m->service)<li>{{ $m->service }}</li>@endif
                        @if($m->budget)<li>{{ $m->budget }}</li>@endif
                    </ul>
                @endif
                <p class="pre">{{ $m->message }}</p>
            </article>
        @empty
            <p class="muted">No enquiries yet.</p>
        @endforelse

        @if($messages->hasPages())
            <div class="cta-row">
                @if($messages->previousPageUrl())<a class="btn btn-sm btn-ghost" href="{{ $messages->previousPageUrl() }}">← Newer</a>@endif
                @if($messages->nextPageUrl())<a class="btn btn-sm btn-ghost" href="{{ $messages->nextPageUrl() }}">Older →</a>@endif
            </div>
        @endif
    </div>
</main>
@endsection
