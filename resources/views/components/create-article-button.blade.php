@can('create', App\Models\Article::class)
    <a href="{{route('articles.create')}}" class="create-article-button {{ $attributes->get('class') }}">
        Créer un article
    </a>
@endcan