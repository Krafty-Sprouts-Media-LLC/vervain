{{-- A section's topics as buttons, given $subject: its subsections, or the way back up from one of them. Nothing for a section with neither. --}}
@if (($subject?->parent ?? null) !== null || ($subject?->children ?? []) !== [])
    <nav class="topics" aria-label="{{ __('Topics') }}">
        @if ($subject->parent !== null)
            <a class="pick" href="{{ $subject->parent->url }}">{{ __('All :section', ['section' => $subject->parent->name]) }}</a>
        @endif
        <a class="pick" href="{{ $subject->url }}" aria-current="page">{{ $subject->parent === null ? __('All') : $subject->title }}</a>
        @foreach ($subject->children as $topic)
            <a class="pick" href="{{ $topic->url }}">{{ $topic->name }}</a>
        @endforeach
    </nav>
@endif
