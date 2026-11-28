@props(['eyebrow', 'title', 'copy' => null])
<div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
    <div>
        <p class="text-xs font-bold uppercase tracking-[.15em] text-[#e06a38]">{{ $eyebrow }}</p>
        <h1 class="mt-2 font-serif text-3xl font-semibold text-forest sm:text-4xl">{{ $title }}</h1>
        @if ($copy)<p class="mt-2 text-sm text-[#78827c]">{{ $copy }}</p>@endif
    </div>
    @isset($action)<div class="flex flex-wrap gap-3">{{ $action }}</div>@endisset
</div>
