@props(['code', 'title', 'units' => 3])

<article {{ $attributes->merge(['class' => 'course-card']) }}>
    <h2 class="course-card-code">
        <a href="{{ route('courses.show', $code) }}">{{ $code }}</a>
    </h2>
    <h3 class="course-card-title">{{ $title }}</h3>
    <div class="course-card-meta">
        <span class="badge">{{ $units }} units</span>
    </div>
    @if ($slot->isNotEmpty())
        <div class="course-card-body">
            {{ $slot }}
        </div>
    @endif
</article>
