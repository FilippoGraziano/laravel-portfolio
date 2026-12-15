@extends('layouts.myLayout')

@section('title', 'My projects')

@section('links')
    <a class="nav-link" href="{{ route('types.index') }}">Projects type</a>
@endsection

@section('content')

    <a class="btn btn-outline-success mb-3" href="{{ route('projects.create') }}">
        Add new project
    </a>

    <div class="list-group">

        @foreach ($projects as $project)
            <a class="list-group-item list-group-item-action" href="{{ route('projects.show', $project) }}">
                {{ $project->name }}
                <span class="float-end p-2 {{ $project->in_progress == 0 ? 'bg-success' : 'bg-warning' }} border border-light rounded-circle"></span>
            </a>
        @endforeach

    </div>

@endsection
