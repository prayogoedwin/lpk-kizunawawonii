@extends('site.layout')

@section('title', $page->title_id.' | '.config('app.name'))

@section('content')
    <section class="hero {{ $page->type === 'custom' ? 'compact' : '' }}">
        <div class="wrap">
            <h1>
                <span class="t" lang="id">{{ $page->title_id }}</span>
                <span class="t" lang="ja">{{ $page->title_ja }}</span>
            </h1>
        </div>
    </section>
    <section class="sec">
        <div class="wrap">
            @if ($page->type === 'alur')
                <div class="steps">
                    @foreach ($page->sections as $section)
                        <article>
                            <h3>
                                <span class="t" lang="id">{{ $section->heading_id }}</span>
                                <span class="t" lang="ja">{{ $section->heading_ja }}</span>
                            </h3>
                            <p>
                                <span class="t" lang="id">{{ $section->body_id }}</span>
                                <span class="t" lang="ja">{{ $section->body_ja }}</span>
                            </p>
                        </article>
                    @endforeach
                </div>
            @elseif ($page->type === 'custom')
                <div class="docs">
                    @foreach ($page->sections as $section)
                        <article class="paper">
                            @if (filled($section->heading_id) || filled($section->heading_ja))
                                <h2>
                                    <span class="t" lang="id">{{ $section->heading_id }}</span>
                                    <span class="t" lang="ja">{{ $section->heading_ja }}</span>
                                </h2>
                            @endif
                            @if (filled($section->body_id) || filled($section->body_ja))
                                <p class="prose">
                                    <span class="t" lang="id">{{ $section->body_id }}</span>
                                    <span class="t" lang="ja">{{ $section->body_ja }}</span>
                                </p>
                            @endif
                            @if ($section->fileUrl())
                                <a class="btn" href="{{ $section->fileUrl() }}" download>
                                    <span class="t" lang="id">Unduh berkas</span>
                                    <span class="t" lang="ja">ファイルをダウンロード</span>
                                </a>
                                <div class="sheet">
                                    @if ($section->isPdf())
                                        <iframe src="{{ $section->fileUrl() }}#view=FitH" title="{{ $section->heading_id ?: $page->title_id }}"></iframe>
                                    @elseif ($section->isImage())
                                        <img src="{{ $section->fileUrl() }}" alt="{{ $section->heading_id ?: $page->title_id }}">
                                    @endif
                                </div>
                            @endif
                        </article>
                    @endforeach
                </div>
            @elseif ($page->type === 'galeri')
                <div class="grid">
                    @foreach ($page->sections as $section)
                        <article class="card">
                            @if ($section->image_url)
                                <img src="{{ $section->image_url }}" alt="{{ $section->heading_id }}">
                            @endif
                            <div>
                                <h3>
                                    <span class="t" lang="id">{{ $section->heading_id }}</span>
                                    <span class="t" lang="ja">{{ $section->heading_ja }}</span>
                                </h3>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="grid">
                    @foreach ($page->sections as $section)
                        <article class="card">
                            @if ($section->image_url)
                                <img src="{{ $section->image_url }}" alt="">
                            @endif
                            <div>
                                <h3>
                                    <span class="t" lang="id">{{ $section->heading_id }}</span>
                                    <span class="t" lang="ja">{{ $section->heading_ja }}</span>
                                </h3>
                                @if ($section->note_id || $section->note_ja)
                                    <p class="note">
                                        <span class="t" lang="id">{{ $section->note_id }}</span>
                                        <span class="t" lang="ja">{{ $section->note_ja }}</span>
                                    </p>
                                @endif
                                <p class="prose">
                                    <span class="t" lang="id">{{ $section->body_id }}</span>
                                    <span class="t" lang="ja">{{ $section->body_ja }}</span>
                                </p>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection
