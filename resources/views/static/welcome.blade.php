<x-layout.app title="Accueil">
<section class="hero-section">
    <img src="{{Vite::asset('resources/images/banner.jpg') }}" alt="Bannière" class="hero-background">
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <p class="hero-title">Découvrez nos contenus les plus lus</p>
        <svg xmlns="http://www.w3.org/2000/svg" width="104" height="104" color="white" fill="currentColor" viewBox="0 0 24 24">  
            <path d="m12 15.41 5.71-5.7-1.42-1.42-4.29 4.3-4.29-4.3-1.42 1.42z"></path>
        </svg>
    </div>
</section>

<div id="scroll" class="popular-articles-header">
    <h1>Articles populaires</h1>
</div>
    <!-- cette section affiche les 3 articles les plus populaires en fonction de nb_vues-->
    <section id="article-section" class="articles-popular">
    @foreach($articles->take(3) as $article)
        <a href="{{ route('articles.show', $article->id) }}" class="read-more-link">
            <x-card-article :article="$article"/>
        </a>
    @endforeach
</section>
</x-layout.app>