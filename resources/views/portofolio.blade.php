@extends('layouts.app')

@section('title', 'Portofolio')

@section('content')
    <section class="portfolio">
        <h2>Portofolio</h2>
        <div class="projects">
            @foreach ($projects as $project)
                <div class="project">
                    <h3>{{ $project->title }}</h3>
                    <p>{{ $project->description }}</p>
                    <a href="{{ $project->url }}" target="_blank">Lihat Proyek</a>
                </div>
            @endforeach
        </div>
    </section>
@endsection