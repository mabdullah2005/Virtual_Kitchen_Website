@extends('layouts.app')


@section('content')
        @if (Auth::check())
                <h1> Welcome Back {{ Auth::user()->name }}!</h1>
                <a href="{{ route('myRecipes') }}"> Your Recipes </a>
                <a href="{{ route('add') }}"> Create a New Recipe </a>

        @else
                <h1> Welcome to Virtual Kitchen </h1>
                <a href="{{ route('register') }}"> Register Now! </a>
                <a href="{{ route('login') }}"> Already Have An Account? Log In! </a>
        @endif
@endsection