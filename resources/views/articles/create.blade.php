<x-layout.app title="Créer un article">
    <div class="container-create">

        <h1>Créer un article</h1>

        <form action="{{ route('articles.store') }}" method="POST" class="create-article-form">
            @csrf

            {{-- TITRE --}}
            <div class="mb-3">
                <label class="form-label">Titre</label>
                <input type="text"
                       name="titre"
                       class="form-control"
                       required>
            </div>

            {{-- RÉSUMÉ --}}
            <div class="mb-3">
                <label class="form-label">Résumé</label>
                <textarea name="resume"
                          class="form-control"
                          rows="2"
                          required></textarea>
            </div>

            {{-- TEXTE --}}
            <div class="mb-3">
                <label class="form-label">Texte</label>
                <textarea name="texte"
                          class="form-control"
                          rows="6"
                          required></textarea>
            </div>

            {{-- IMAGE --}}
            <div class="mb-3">
                <label class="form-label">Image (URL ou chemin)</label>
                <input type="text"
                       name="image"
                       class="form-control">
            </div>

            {{-- MEDIA --}}
            <div class="mb-3">
                <label class="form-label">Média (audio / vidéo)</label>
                <input type="text"
                       name="media"
                       class="form-control">
            </div>

            {{-- RYTHME --}}
            <div class="mb-3">
                <label class="form-label">Rythme</label>
                <select name="rythme_id" class="form-select" required>
                    @foreach($rythmes as $rythme)
                        <option value="{{ $rythme->id }}">
                            {{ $rythme->texte }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- ACCESSIBILITÉ --}}
            <div class="mb-3">
                <label class="form-label">Accessibilité</label>
                <select name="accessibilite_id" class="form-select" required>
                    @foreach($accessibilites as $accessibilite)
                        <option value="{{ $accessibilite->id }}">
                            {{ $accessibilite->texte }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- CONCLUSION --}}
            <div class="mb-3">
                <label class="form-label">Conclusion</label>
                <select name="conclusion_id" class="form-select">
                    <option value="">—</option>
                    @foreach($conclusions as $conclusion)
                        <option value="{{ $conclusion->id }}">
                            {{ $conclusion->texte ?? 'Conclusion '.$conclusion->id }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- PUBLICATION --}}
            <div class="form-check mb-3">
                <input type="checkbox"
                       name="en_ligne"
                       value="1"
                       class="form-check-input">
                <label class="form-check-label">
                    Mettre l’article en ligne
                </label>
            </div>

            <button class="btn btn-primary">
                Enregistrer l’article
            </button>
        </form>

    </div>
</x-layout.app>
