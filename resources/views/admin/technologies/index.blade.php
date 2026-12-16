@extends('layouts.myLayout')

@section('title', 'Projects technologies')

@section('links')
    @include('admin.technologies.partials.links')
@endsection

@section('content')

    <a href="{{ route('technologies.create') }}">Add a new technology</a>

    <ul>
        @foreach ($technologies as $technology)
            <li>
                <a href="{{ route('technologies.show', $technology) }}">{{ $technology->name }}</a>
            </li>
        @endforeach
    </ul>
@endsection