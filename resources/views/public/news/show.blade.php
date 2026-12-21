@extends('layouts.public')
@section('title',$news->seo_title ?: $news->title)
@section('content')
<article class="news-detail">
    <header><span>{{ $news->category?->name ?? 'Informasi' }} · {{ optional($news->published_at)->translatedFormat('d M Y') }}</span><h1>{{ $news->title }}</h1><p>{{ $news->excerpt }}</p></header>
    @if($news->featured_image)<figure><img src="{{ asset('storage/'.$news->featured_image) }}" alt="{{ $news->image_caption ?: $news->title }}">@if($news->image_caption)<figcaption>{{ $news->image_caption }}</figcaption>@endif</figure>@endif
    <div class="news-body">{!! $news->content !!}</div>
</article>
@endsection
