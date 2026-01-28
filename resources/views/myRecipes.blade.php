@extends('layouts.app')

@section('content')

<h1> {{  Auth::user()->name  }}'s Recipes </h1>
@include('includes.recipeList')

@endsection