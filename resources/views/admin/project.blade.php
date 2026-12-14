@extends('layouts.myLayout')

@section('title', $project->name)

@section('content')
    <span>{{$project->type}}</span>

    <a href="{{ route('projects.edit', $project) }}">Modifica</a>

    <p>
        {{$project->summary}}
    </p>
@endsection