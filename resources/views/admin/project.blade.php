@extends('layouts.myLayout')

@section('title', $project->name)

@section('content')
    <p>
        {{$project->summary}}
    </p>
@endsection