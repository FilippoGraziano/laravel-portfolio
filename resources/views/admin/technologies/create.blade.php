@extends('layouts.myLayout')

@section('title', 'Create a new technologies')

@section('links')
    @include('admin.technologies.partials.links')
@endsection

@section('content')
    <a href="{{ route('technologies.index') }}">
        <i class="bi bi-caret-left"></i>
        Technologies
    </a>

    <form action="{{ route('technologies.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="name-input" class="form-label">Name</label>
            <input type="text" class="form-control" name="name" id="name-input" required>
        </div>

        <div class="mb-3">
            <label for="color-input" class="form-label">Color picker</label>
            <input type="color" name="color" class="form-control form-control-color" id="color-input" title="Choose your color">
        </div>

        <button type="submit">Submit</button>
    </form>
@endsection
