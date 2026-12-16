@extends('layouts.myLayout')

@section('title', 'My projects')

@section('links')
    <a class="nav-link" href="{{ route('types.index') }}">Projects type</a>
@endsection

@section('content')


    <a class="btn btn-outline-primary mb-3" href="{{ route('projects.index') }}">
        <i class="bi bi-caret-left"></i>
        Projects
    </a>

    <h2 class="mb-3">{{ $project->name }}</h2>

    <div class="position-relative border {{ $project->in_progress == 0 ? 'border-success' : 'border-warning-subtle' }} rounded p-3">

        @if ($project->in_progress == 0)
            <span class="position-absolute top-0 start-50 translate-middle badge rounded-pill text-bg-success">Complete</span>
        @else
            <span class="position-absolute top-0 start-50 translate-middle badge rounded-pill text-bg-warning">In progress</span>
        @endif

        <span class="d-block mb-3">Type: {{ $project->type->name }}</span>

        @if (count($project->technologies) != 0)
            <span class="d-block mb-3">
                Technologies:
                @foreach ($project->technologies as $technology)

                    @if ($loop->last)
                        {{ $technology->name }}
                    @else
                        {{ $technology->name . ', ' }}
                    @endif

                @endforeach
            </span>
        @endif

        @if (!is_null($project->client))
            <span class="d-block mb-3">Client: {{ $project->client }}</span>
        @endif

        <p>
            Summary: {{ $project->summary }}
        </p>

        <div>
            <a class="btn btn-outline-warning" href="{{ route('projects.edit', $project) }}">
                <i class="bi bi-pencil"></i>
            </a>

            <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#exampleModal">
                <i class="bi bi-trash"></i>
            </button>
        </div>
    </div>





    {{-- Modal --}}
    <div class="modal fade modal-dialog modal-dialog-centered" id="exampleModal" tabindex="-1"
        aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">

            <div class="modal-content">

                {{-- modal header --}}
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Delete project</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                {{-- modal body --}}
                <div class="modal-body">
                    Do you want to delete this project?
                </div>

                {{-- modal footer --}}
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>

                    <form class="d-inline-block" action="{{ route('projects.destroy', $project) }}" method="POST">
                        @csrf
                        @method('DELETE')

                        <input type="submit" class="btn btn-outline-danger" value="Delete">

                    </form>
                </div>

            </div>

        </div>
    </div>
@endsection
