<x-layout.app title="Articles">
    <div>
        <form method="GET" action="{{ route('articles.index') }}" class="filter-form">
        <div class="filter-form-group">
            <label for="rythme" class="filter-form-label">Rythme :</label>
            <select name="rythme" id="rythme" class="filter-form-select">
                <option value="All">Tous les rythmes</option>
                    @foreach($rythmes as $rythme)
                <option value="{{ $rythme->id }}" {{request('rythme') == $rythme->id ? 'selected' : ''}}>{{ $rythme->texte }}</option>
                    @endforeach
            </select>
        </div>
        <div class="filter-form__group">            
            <label for="titre" class="filter-form-label">Titre :</label>
            <input type="text" name="titre" id="titre" class="filter-form-input" value="{{ $titre }}" placeholder="Rechercher par titre">
        </div>
        <button type="submit" class="filter-form-button">Filtrer</button>
        <x-create-article-button class="create-article-button"/>
        </form>
    </div>
    <section class="articles-grid">
        @forelse($articles as $article)
            @can('view', $article)
            <x-card-article :article="$article" class="read-more-link"/>
            @endcan
        @empty
            <p>Aucun article pour ces filtres.</p>
        @endforelse
    </section>
</x-layout.app>