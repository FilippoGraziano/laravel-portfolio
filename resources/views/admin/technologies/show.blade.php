@extends('layouts.myLayout')

@section('title', 'Projects technologies')

@section('links')
    @include('admin.technologies.partials.links')
@endsection

@section('content')

    <a href="{{ route('technologies.index') }}">
        <i class="bi bi-caret-left"></i>
        Technologies
    </a>

    <h2>{{ $technology->name }}</h2>

    <div class="mb-3">
        Color of this technology:
        <span class="position-absolute p-3 border rounded-circle" style="background-color: {{ $technology->color }}; translate: 20% -10%"></span>
    </div>

    <div>
        <a class="btn btn-outline-warning" href="{{ route('technologies.edit', $technology) }}">
            <i class="bi bi-pencil"></i>
        </a>

        <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#exampleModal">
            <i class="bi bi-trash"></i>
        </button>
    </div>





    {{-- Modal --}}
    <div class="modal fade modal-dialog modal-dialog-centered" id="exampleModal" tabindex="-1"
        aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">

            <div class="modal-content">

                {{-- modal header --}}
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Delete technology</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                {{-- modal body --}}
                <div class="modal-body">
                    Do you want to delete this technology? You're gonna lost all your badge on your projects related to "<span id="modal-span">{{ $technology->name }}</span>"
                </div>

                {{-- modal footer --}}
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>

                    <form class="d-inline-block" action="{{ route('technologies.destroy', $technology) }}" method="POST">
                        @csrf
                        @method('DELETE')

                        <input type="submit" class="btn btn-outline-danger" value="Delete">

                    </form>
                </div>

            </div>

        </div>
    </div>
@endsection
