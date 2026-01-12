<x-layout.app title="Auteurs">
    <div class="auteurs-page">
        <form method="GET" action="{{ route('auteurs.index') }}" class="auteurs-filter">
            <div class="auteurs-filter__group">
                <label for="name" class="auteurs-filter__label">Nom d'utilisateur :</label>
                <input type="text" name="name" id="name" class="auteurs-filter__input" value="{{ $name }}" placeholder="Rechercher par nom d'utilisateur">
            </div>
            <button type="submit" class="auteurs-filter__button">Filtrer</button>
        </form>

        <section class="auteurs-grid">
            @forelse($auteurs as $auteur)
                <x-user-card :user="$auteur"/>
            @empty
                <p class="auteurs-empty">Aucun auteur pour ces filtres.</p>
            @endforelse
        </section>
        
    </div>
</x-layout.app>

