@extends('layouts.myLayout')

@section('title', 'Modify technology: ' . $technology->name)

@section('links')
    @include('admin.technologies.partials.links')
@endsection

@section('content')
    <div class="d-flex justify-content-between">

        <a class="btn btn-outline-primary mb-3" href="{{ route('technologies.show', $technology) }}">
            <i class="bi bi-caret-left"></i>
            Return to technology
        </a>

        <a class="btn btn-outline-primary mb-3" href="{{ route('technologies.index') }}">
            Technologies
        </a>

    </div>

    <form action="{{ route('technologies.update', $technology) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="name-input" class="form-label">Name</label>
            <input type="text" class="form-control" name="name" id="name-input" value="{{ $technology->name }}" required>
        </div>

        <div class="mb-3">
            <label for="color-input" class="form-label">Color picker</label>
            <input type="color" name="color" class="form-control form-control-color" id="color-input" value="{{ $technology->color }}" title="Choose your color">
        </div>

        <button type="submit">Submit</button>
    </form>
@endsection
