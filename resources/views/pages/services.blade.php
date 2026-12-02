@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Epidemcrest offers Population Health Skills Diagnostic, Biostatistics Math Coaching, Public Health Literature Block, Huntington Avenue Research Lab, Epidemiology Learner Cohort, and Department Chair Progress Review across Boston, Fenway, Brookline, Cambridge & Greater Boston.</p>
        <div class="grid-3">
            @foreach([
                ['population-health-skills-diagnostic','Population Health Skills Diagnostic','https://images.unsplash.com/photo-1576091160399-112ba8d25d1f?auto=format&fit=crop&w=1600&q=80'],
                ['biostatistics-math-coaching','Biostatistics Math Coaching','https://images.unsplash.com/photo-1582719508461-9050b1311a3a?auto=format&fit=crop&w=1600&q=80'],
                ['public-health-literature-block','Public Health Literature Block','https://images.unsplash.com/photo-1578493449882-25f407d356e1?auto=format&fit=crop&w=1600&q=80'],
                ['huntington-avenue-research-lab','Huntington Avenue Research Lab','https://images.unsplash.com/photo-1526254062950-ffcaf608913b?auto=format&fit=crop&w=1600&q=80'],
                ['epidemiology-learner-cohort','Epidemiology Learner Cohort','https://images.unsplash.com/photo-1559757148-f18e6deb8dcb?auto=format&fit=crop&w=1600&q=80'],
                ['department-chair-progress-review','Department Chair Progress Review','https://images.unsplash.com/photo-1579152951782-69c3a1e1f1f9?auto=format&fit=crop&w=1600&q=80'],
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
