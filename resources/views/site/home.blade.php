@extends('site.layout')

@section('title', $page->title_id.' | '.config('app.name'))

@section('content')
    @php $hero = $page->sections->first(); @endphp
    <section class="hero">
        <div class="wrap">
            <h1>
                <span class="t" lang="id">{{ $hero?->heading_id ?? $page->title_id }}</span>
                <span class="t" lang="ja">{{ $hero?->heading_ja ?? $page->title_ja ?? $page->title_id }}</span>
            </h1>
            @if ($hero)
                <p>
                    <span class="t" lang="id">{{ $hero->body_id }}</span>
                    <span class="t" lang="ja">{{ $hero->body_ja }}</span>
                </p>
            @endif
            <a class="btn" href="https://wa.me/6285266668894">
                <span class="t" lang="id">Konsultasi lewat WhatsApp</span>
                <span class="t" lang="ja">WhatsAppで相談する</span>
            </a>
        </div>
    </section>
    <section class="sec">
        <div class="wrap grid">
            @foreach ($highlights as $item)
                @php $lead = $item->sections->first(); @endphp
                <a class="card" href="{{ $item->publicUrl() }}">
                    @if ($lead?->image_url)
                        <img src="{{ $lead->image_url }}" alt="">
                    @endif
                    <div>
                        <h3>
                            <span class="t" lang="id">{{ $item->title_id }}</span>
                            <span class="t" lang="ja">{{ $item->title_ja }}</span>
                        </h3>
                        @if ($lead)
                            <p>
                                <span class="t" lang="id">{{ $lead->heading_id }}</span>
                                <span class="t" lang="ja">{{ $lead->heading_ja }}</span>
                            </p>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>
    </section>
@endsection
