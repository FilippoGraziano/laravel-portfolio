@extends('layouts.myLayout')

@section('title', 'Modify project: ' . $project->name)

@section('links')
    <a class="nav-link" href="{{ route('types.index') }}">Projects type</a>
@endsection

@section('content')

    <div class="d-flex justify-content-between">

        <a class="btn btn-outline-primary mb-3" href="{{ route('projects.show', $project) }}">
            <i class="bi bi-caret-left"></i>
            Return to project
        </a>

        <a class="btn btn-outline-primary mb-3" href="{{ route('projects.index') }}">
            Projects
        </a>

    </div>

    <form class="row g-3" action="{{ route('projects.update', $project) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="col-md-6">
            <label for="name-input" class="form-label">Project name</label>
            <input class="form-control" id="name-input" type="text" name="name" value="{{ $project->name }}" required>
        </div>

        <div class="col-md-6">
            <label for="type-input" class="form-label">Project type</label>
            <select name="type" class="form-select" id="type-input" required>
                @foreach ($types as $type)
                    <option value="{{ $type->id }}" {{ $type->id == $project->type_id ? 'selected' : '' }}>
                        {{ $type->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-md-6">
            <label for="client-input" class="form-label">Client name</label>
            <input class="form-control" id="client-input" type="text" value="{{ $project->client }}" name="client">
        </div>

        <div class="col-md-6">
            <label for="summary-input" class="form-label">Project summary</label>
            <textarea class="form-control" id="summary-input" name="summary" required>{{ $project->summary }}</textarea>
        </div>

        <div class="form-control d-flex flex-wrap gap-2">

            @foreach ($technologies as $technology)
                <input role="button" class="form-check-input" type="checkbox" name="technologies[]"
                    value="{{ $technology->id }}"
                    id="technology-{{ $technology->id }}" {{ $project->technologies->contains($technology->id) ? 'checked' : '' }}
                >
                <label role="button" class="form-check-label"
                    for="technology-{{ $technology->id }}"
                >{{ $technology->name }}</label>
            @endforeach

        </div>

        <div class="col-md-12">
            <label for="time-input" class="form-label">How much time did you spend on this project?</label>
            <input class="form-control" id="time-input" type="text" value="{{ $project->period }}" name="period"
                required>
        </div>

        <div class="col-12">
            <div class="form-check">
                <input class="form-check-input" id="check-in-progress" type="checkbox" name="in_progress"
                    {{ $project->in_progress == 1 ? 'checked' : '' }}>
                <label class="form-check-label" for="check-in-progress">In progress</label>
            </div>
        </div>

        <div class="col-12">
            <button type="submit" class="btn btn-outline-success">Submit</button>
        </div>

    </form>
@endsection
