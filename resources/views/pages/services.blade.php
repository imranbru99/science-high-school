@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Labspan offers STEM Admissions Tour, Research Pathways, Lab Practicum Block, Science Fair & Symposium, STEM Counseling Session, and Transcript & Research Log across Oak Ridge, Knoxville, Maryville, Farragut & East Tennessee.</p>
        <div class="grid-3">
            @foreach([
                ['stem-admissions-tour','STEM Admissions Tour','https://images.unsplash.com/photo-1532094349784-50391aa45dcc?auto=format&fit=crop&w=1600&q=80'],
                ['research-pathways','Research Pathways','https://images.unsplash.com/photo-1507413356057-f38fc35c57ac?auto=format&fit=crop&w=1600&q=80'],
                ['lab-practicum-block','Lab Practicum Block','https://images.unsplash.com/photo-1579154392429-89e695b86f78?auto=format&fit=crop&w=1600&q=80'],
                ['science-fair-symposium','Science Fair & Symposium','https://images.unsplash.com/photo-1581091226825-a6eabb98d507?auto=format&fit=crop&w=1600&q=80'],
                ['stem-counseling-session','STEM Counseling Session','https://images.unsplash.com/photo-1582719478250-04aaf40c5a6e?auto=format&fit=crop&w=1600&q=80'],
                ['transcript-research-log','Transcript & Research Log','https://images.unsplash.com/photo-1507413356057-f38fc35c57ac?auto=format&fit=crop&w=1600&q=80'],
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
