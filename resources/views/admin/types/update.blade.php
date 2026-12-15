@extends('layouts.myLayout')

@section('title', 'Modify type: ' . $type->name)

@section('links')
    <a class="nav-link" href="{{ route('projects.index') }}">My projects</a>
@endsection

@section('content')
    <div class="d-flex justify-content-between">

        <a class="btn btn-outline-primary mb-3" href="{{ route('types.show', $type) }}">
            <i class="bi bi-caret-left"></i>
            Return to type
        </a>

        <a class="btn btn-outline-primary mb-3" href="{{ route('types.index') }}">
            Types
        </a>

    </div>

    <form action="{{ route('types.update', $type) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="name-input" class="form-label">Name</label>
            <input type="text" class="form-control" name="name" id="name-input" value="{{ $type->name }}" required>
        </div>

        <button type="submit">Submit</button>
    </form>
@endsection
