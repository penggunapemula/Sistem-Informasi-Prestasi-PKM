@extends('layouts.public')
@section('title', 'Struktur Organisasi')
@section('content')
<section class="public-page-head"><span>Organisasi</span><h1>Struktur Organisasi</h1></section>
@php
    $render = function ($nodes) use (&$render) {
        foreach ($nodes as $node) {
            echo '<article class="org-node"><strong>'.e($node->name).'</strong><span>'.e($node->title).'</span>';
            $children = $node->subordinates()->where('is_active', true)->get();
            if ($children->isNotEmpty()) echo '<div class="org-children">'.$render($children).'</div>';
            echo '</article>';
        }
    };
@endphp
<div class="org-chart">@php($render($roots))</div>
@if($positions->isEmpty())<p class="muted">Struktur organisasi belum dipublikasikan.</p>@endif
@endsection
