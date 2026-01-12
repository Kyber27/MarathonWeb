<nav>
    <div class="nav-links">
        <a href="{{route('accueil')}}">Accueil</a>
        <a href="{{route('articles.index')}}">Articles</a>
        <a href="{{route('auteurs.index')}}">Auteurs</a>
        <a href="{{route('contact')}}">Contact</a>
    </div>


    <div class="nav-auth">
        @auth
            <a href="{{route('profil.show')}}"><span class="user-name">{{ Auth::user()->name }}</span></a>
            <a href="{{route('logout')}}" class="logout-link"
               onclick="document.getElementById('logout').submit(); return false;">
                Logout
            </a>
            <form id="logout" action="{{route('logout')}}" method="post">
                @csrf
            </form>
        @else
            <a href="{{route('login')}}">Login</a>
            <a href="{{route('register')}}">Register</a>
        @endauth
    </div>
</nav>
