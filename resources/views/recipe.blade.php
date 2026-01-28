@extends('layouts.app')

@section('content')
    <div class="recipeDetails">
        <h1>{{ $recipe['name'] }}</h1>
        <p> By {{ $user }}</p>
        <p> {{ $recipe['type'] }} @if ($recipe['Cookingtime'])
        | Cooking Time: {{ $recipe['Cookingtime'] }} mins
        @endif </p>
        @if ($recipe['description'])
            <h3>{{ $recipe['description'] }}</h3><br>
        @endif
        @if ($recipe['ingredients'])
        <h5>Ingredients: {{ $recipe['ingredients'] }}</h5>        
        @endif
        @if ($recipe['instructions'])
        <h5>Instructions: {{ $recipe['instructions'] }}</h5>
        @endif
        @if ($recipe['image'])
        <img src="{{ $recipe['image'] }}" alt="recipeImage">
        @endif

        @if (Auth::check() && (Auth::user()->name == $recipe->user->name))
        <br>
        <div class="recipeOps">
            <a href="{{ route('edit', [$recipe->rid]) }}">Update</a>
            <a href="{{ route('edit', [$recipe->rid]) }}">Delete</a>
        </div>
        @endif
    </div>
@endsection