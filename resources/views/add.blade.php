@extends('layouts.app')


@section('content')

    @auth
    <h1> Create A Recipe </h1>
    <form class="addForm" method="POST" action="{{ route('addRecipe') }}" enctype="multipart/form-data">
        @csrf

        <div class="formInput">
            <label for="name">Name of Recipe: </label>
            <input type="text" id="name" name="name" required>

            <div class="textArea">
            <label for="description">Description: </label>
            <textarea id="description" name="description" rows="5" maxlength="300"></textarea><br>
            </div>

            <label for="type">Type: </label>
            <select id="type" name="type" required>
                <option value="French">French</option>
                <option value="Italian">Italian</option>
                <option value="Chinese">Chinese</option>
                <option value="Indian">Indian</option>
                <option value="Mexican">Mexican</option>
                <option value="Others">Others</option>
            </select>

            <label for="Cookingtime">Cooking Time: </label>
            <input type="number" id="Cookingtime" name="Cookingtime"><br>

            <div class="textArea">
            <label for="ingredients">Ingredients: </label>
            <textarea for id="ingredients" name="ingredients" rows="5" maxlength="1000"></textarea>
            </div>

            <div class="textArea">
            <label for="instructions">Cooking instructions: </label>
            <textarea id="instructions" name="instructions" rows="5" maxlength="1000"></textarea><br>
            </div>

            <label for="image">Image: </label>
            <input type="file" id="image" name="image" accept="image/*"><br>
        </div>

        <button type="submit">Create</button>
        <button type="reset">Reset</button>
    </form>
    @endauth

    @guest
    <h1>Sorry. You Must Be a Registered User to Create Recipes.</h1>
    <a href="{{ route('login') }}"> Log In </a>
    <a href="{{ route('register') }}">Don't Have an Account? Register Now!</a>
    @endguest

@endsection