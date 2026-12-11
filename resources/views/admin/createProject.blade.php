@extends('layouts.myLayout')

@section('title', 'Add a new project')

@section('content')
    <form action="{{ route('projects.store') }}" method="POST">
        @csrf

        <label>
            Project name:
            <input type="text" name="name" required>
        </label>

        <select name="type">
            <option value="">Project Type</option>
            <option value="Front end">Front end</option>
            <option value="Back end">Back end</option>
            <option value="Full stack">Full stack</option>
            <option value="Web Design">Web design</option>
            <option value="Graphic design">Graphic design</option>
        </select>

        <label>
            Client name:
            <input type="text" name="client">
        </label>

        <label>
            In progress?
            <input type="checkbox" name="in_progress">
        </label>

        <label>
            How much time did you spend on this project?
            <input type="text" name="period">
        </label>

        <label>
            Project summary:
            <textarea name="summary" required></textarea>
        </label>

        <button type="submit">Submit</button>

    </form>
@endsection