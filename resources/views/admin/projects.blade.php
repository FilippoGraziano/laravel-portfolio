@extends('layouts.myLayout')

@section('title', 'My projects')

@section('content')

    <ul>

        @foreach ($projects as $project)
            <li>
                <a href="{{ route('projects.show', $project) }}">
                    {{ $project->name }}
                </a>
            </li>
        @endforeach

    </ul>

@endsection
