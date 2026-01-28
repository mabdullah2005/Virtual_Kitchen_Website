@extends('layouts.app')

@section('content')

<h1> Results for search: '{{ $search }}'</h1>
@include('includes.recipeList')

@endsection