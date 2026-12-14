@extends('layouts.myLayout')

@section('title', 'Modify project: ' . $project->name)

@section('content')
    <form action="{{ route('projects.update', $project) }}" method="POST">
        @csrf
        @method('PUT')

        <label>
            Project name:
            <input type="text" name="name" value="{{ $project->name }}" required>
        </label>

        <select name="type">
            <option value="{{ $project->type }}">{{ $project->type }}</option>
            <option value="Front end">Front end</option>
            <option value="Back end">Back end</option>
            <option value="Full stack">Full stack</option>
            <option value="Web Design">Web design</option>
            <option value="Graphic design">Graphic design</option>
        </select>

        <label>
            Client name:
            <input type="text" name="client" value="{{ $project->client }}">
        </label>

        <label>
            In progress?
            <input type="checkbox" name="in_progress" checked="{{ $project->in_progress }}">
        </label>

        <label>
            How much time did you spend on this project?
            <input type="text" name="period" value="{{ $project->period }}">
        </label>

        <label>
            Project summary:
            <textarea name="summary" required>{{ $project->summary }}</textarea>
        </label>

        <button type="submit">Submit</button>

    </form>
@endsection