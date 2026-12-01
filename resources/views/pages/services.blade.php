@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Cairolane offers Nile Scholar Skills Diagnostic, STEM Methods Coaching, Arabic Source Review Block, Giza Quarter Lab Studio, Graduate Nile Cohort, and Dean Progress Review across Cairo, Giza, Heliopolis, 6th October City & Greater Cairo.</p>
        <div class="grid-3">
            @foreach([
                ['nile-scholar-skills-diagnostic','Nile Scholar Skills Diagnostic','https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1600&q=80'],
                ['stem-methods-coaching','STEM Methods Coaching','https://images.unsplash.com/photo-1576086213048-3a9e9bd8d881?auto=format&fit=crop&w=1600&q=80'],
                ['arabic-source-review-block','Arabic Source Review Block','https://images.unsplash.com/photo-1560523160-4ca8c7921c24?auto=format&fit=crop&w=1600&q=80'],
                ['giza-quarter-lab-studio','Giza Quarter Lab Studio','https://images.unsplash.com/photo-1553877522-43269d4a9842?auto=format&fit=crop&w=1600&q=80'],
                ['graduate-nile-cohort','Graduate Nile Cohort','https://images.unsplash.com/photo-1582719478250-c89cae1dc537?auto=format&fit=crop&w=1600&q=80'],
                ['dean-progress-review','Dean Progress Review','https://images.unsplash.com/photo-1523050854053-8deb96d68b7a?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
