@extends('layouts.myLayout')

@section('title', 'Create a new type')

@section('links')
    <a class="nav-link" href="{{ route('projects.index') }}">My projects</a>
@endsection

@section('content')
    <a href="{{ route('types.index') }}">
        <i class="bi bi-caret-left"></i>
        Types
    </a>

    <form action="{{ route('types.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="name-input" class="form-label">Name</label>
            <input type="text" class="form-control" name="name" id="name-input" required>
        </div>

        <button type="submit">Submit</button>
    </form>
@endsection
