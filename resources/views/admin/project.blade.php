@extends('layouts.myLayout')

@section('title', $project->name)

@section('content')
    <span>{{$project->type}}</span>

    <p>
        {{$project->summary}}
    </p>
@endsection