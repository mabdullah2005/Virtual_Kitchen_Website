<header>
    <div class="upperHeader">
            <div class="logo">
                <img src="{{ asset('images_icons_logos/vkLogo.png') }}" alt="vkLogo">
                <h1>Virtual Kitchen</h1>
            </div>
            <div class="auth">
                @if (Auth::check())
                <a href="{{ route('addRecipe') }}">Create Recipe</a>
                <a href="{{ route('myRecipes') }}">{{ Auth::user()->name }}'s Recipes</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"> Log Out</button>
                </form>
                
                @else
                <a href="{{ route('login') }}">Log In</a>
                <a href="{{ route('register') }}">Register</a>
                @endif
            </div>
    </div>
    <nav>
        <ul>
            <li>
                <a href="{{ route('index') }}"> Home </a>
            </li>
            <li>
                <a href="{{ route('list') }}"> Recipes </a>
            </li>
        </ul>
        <div class="searchBar">
            <form method="get" action="{{ route('searchResults') }}">
                <input type="search" name="search" placeholder="Search A Recipe By Name Or Type">
                <button type="submit"> Search </button>
            </form>
        </div>
    </nav>
</header>
