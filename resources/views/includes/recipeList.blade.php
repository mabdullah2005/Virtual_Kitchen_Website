@foreach ($recipes as $recipe)
<a class="recipeLink" href="{{ route('recipe', $recipe->rid) }}">
    <div class="recipe">
        <div class="recipeDetails">
            <h1>{{ $recipe['name'] }}</h1>
            <p> {{ $recipe['type'] }} | By {{ $recipe->user->name }}</p>
            @if($recipe['description'])
            <h4> {{ $recipe['description'] }}</h4>
            @endif

            @if (Auth::check() && (Auth::user()->name == $recipe->user->name))
            <br>
            <div class="recipeOps">
                <a href="{{ route('edit', ['id'=>$recipe->rid]) }}">Update</a>
                <a href="{{ route('delete', ['id'=>$recipe->rid]) }}">Delete</a>
            </div>
            @endif
        </div>

        @if($recipe['image'])
        <div class="recipeImage">
            <img src="{{ $recipe['image'] }}" alt="recipeImage">
        </div>
        @endif
    </div>
</a>
@endforeach