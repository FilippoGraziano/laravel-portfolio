@extends('layouts.myLayout')

@section('title', 'Projects types')

@section('links')
    @include('admin.types.partials.links')
@endsection

@section('content')

    <a href="{{ route('types.create') }}">Add a new type</a>

    <ul>
        @foreach ($types as $type)
            <li>
                <a href="{{ route('types.show', $type) }}">{{ $type->name }}</a>
            </li>
        @endforeach
    </ul>
@endsection