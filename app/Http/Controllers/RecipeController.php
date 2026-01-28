<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Recipe;

class RecipeController extends Controller
{
    public function recipe($id){
        $recipe = Recipe::find($id);
        if($recipe){
            return view('recipe', array('recipe'=>$recipe, 'user'=> $recipe->user->name));
        }
        else{
            $errorMessage = "Oops! The Recipe Does Not Exist. Try Again Please";
            return view('error', array('errorMessage'=>$errorMessage));
        }
    }

    public function myRecipes(){
        if(!Auth::check()){
            return redirect()->route('login');
        }

        $myRecipes = Recipe::with('user')->where('uid', Auth::id())->get();
        return view('myrecipes', array('recipes'=>$myRecipes));
    }

    public function list(){
        return view('list', array('recipes'=>Recipe::all()));
    }

    public function search(Request $request){
        $entry = $request->input('search');
        $results = Recipe::whereAny(['name', 'type'], 'LIKE', "%$entry%")->get();

        if($results->count() > 0){
            return view('searchResults', array('recipes'=>$results, 'search'=>$entry));
        }
        else{
            $errorMessage = "No Result Found From Search: $entry";
            return view('error', array('errorMessage'=>$errorMessage));
        }
    }

    public function addRecipe(Request $request){
        $recipe = Recipe::create([
            'name'=>$request['name'],
            'description'=>$request['description'] ?? null,
            'type'=>$request['type'],
            'Cookingtime'=>$request['Cookingtime'] ?? null,
            'ingredients'=>$request['ingredients'] ?? null,
            'instructions'=>$request['instructions'] ?? null,
            'image'=>$request['image'] ?? null,
            'uid'=>auth()->user()->uid,
        ]);

        return $this->recipe($recipe->rid);
    }

    public function edit($id){
        $recipe = Recipe::findOrFail($id);

        if($recipe->uid !== Auth::id()){
            $errorMessage = "You are unauthorised to update this recipe";
            return view('/error', array('errorMessage'=>$errorMessage));
        }

        return view('editRecipe', array('recipe'=>$recipe));
    }

    public function updateRecipe(Request $request, $id){
        $recipe = Recipe::findOrFail($id);

        if($recipe->uid !== Auth::id()){
            $errorMessage = "You are unauthorised to update this recipe";
            return view('error', array('errorMessage'=>$errorMessage));
        }

        $recipe->update([
            'name'=>$request['name'],
            'description'=>$request['description'] ?? null,
            'type'=>$request['type'],
            'Cookingtime'=>$request['Cookingtime'] ?? null,
            'ingredients'=>$request['ingredients'] ?? null,
            'instructions'=>$request['instructions'] ?? null,
            'image'=>$request['image'] ?? null,
        ]);

        return $this->myRecipes();
    }

    public function delete($id){
        $recipe = Recipe::findOrFail($id);

        if($recipe->uid !== Auth::id()){
            $errorMessage = 'You are unauthorised to delete this recipe';
            return view('error', array('errorMessage'=>$errorMessage));
        }
        
        $recipe->delete();
        return $this->myRecipes();
    }

}
