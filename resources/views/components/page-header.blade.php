@props(['title', 'desc' => null])
<div class="page-head">
    <div><h1 class="page-title">{{ $title }}</h1>@if ($desc)<p class="page-desc">{{ $desc }}</p>@endif</div>
    @if (trim((string) $slot) !== '')<div class="page-actions">{{ $slot }}</div>@endif
</div>
