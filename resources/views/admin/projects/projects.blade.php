@extends('layouts.myLayout')

@section('title', 'My projects')

@section('links')
    @include('admin.projects.partials.links')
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
