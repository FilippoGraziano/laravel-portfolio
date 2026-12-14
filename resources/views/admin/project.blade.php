@extends('layouts.myLayout')

@section('title', $project->name)

@section('content')
    <span>{{$project->type}}</span>

    <a href="{{ route('projects.edit', $project) }}">Modify</a>
    <form action="{{ route('projects.destroy', $project) }}" method="POST">
        @csrf
        @method('DELETE')

        <input type="submit" value="Delete">

    </form>

    <p>
        {{$project->summary}}
    </p>
@endsection