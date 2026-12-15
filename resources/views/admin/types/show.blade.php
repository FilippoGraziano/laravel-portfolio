@extends('layouts.myLayout')

@section('title', 'Projects types')

@section('links')
    <a class="nav-link" href="{{ route('projects.index') }}">My projects</a>
@endsection

@section('content')

    <a href="{{ route('types.index') }}">
        <i class="bi bi-caret-left"></i>
        Types
    </a>

    <h2>{{ $type->name }}</h2>

    <a class="btn btn-outline-warning" href="{{ route('types.edit', $type) }}">
        <i class="bi bi-pencil"></i>
    </a>

    <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#exampleModal">
        <i class="bi bi-trash"></i>
    </button>





    {{-- Modal --}}
    <div class="modal fade modal-dialog modal-dialog-centered" id="exampleModal" tabindex="-1"
        aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">

            <div class="modal-content">

                {{-- modal header --}}
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Delete type</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                {{-- modal body --}}
                <div class="modal-body">
                    Do you want to delete this type? If you delete this type, you're gonna lost all your projects related to "<span id="modal-span">{{ $type->name }}</span>"
                </div>

                {{-- modal footer --}}
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>

                    <form class="d-inline-block" action="{{ route('types.destroy', $type) }}" method="POST">
                        @csrf
                        @method('DELETE')

                        <input type="submit" class="btn btn-outline-danger" value="Delete">

                    </form>
                </div>

            </div>

        </div>
    </div>
@endsection
