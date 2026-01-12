<x-layout.app title="Modifier un article">
    <div class="container">

        <h1>Modifier un article</h1>

        <form action="{{ route('articles.update', $article->id) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- TITRE --}}
            <div class="mb-3">
                <label class="form-label">Titre</label>
                <input type="text"
                       name="titre"
                       class="form-control"
                       value="{{old('titre', $article->titre)}}"
                       required>
            </div>

            {{-- RÉSUMÉ --}}
            <div class="mb-3">
                <label class="form-label">Résumé</label>
                <textarea name="resume"
                          class="form-control"
                          rows="2"
                          required>{{old('resume', $article->resume)}}</textarea>
            </div>

            {{-- TEXTE --}}
            <div class="mb-3">
                <label class="form-label">Texte</label>
                <textarea name="texte"
                          class="form-control"
                          rows="6"
                          required>{{old('texte', $article->texte)}}</textarea>
            </div>

            {{-- IMAGE --}}
            <div class="mb-3">
                <label class="form-label">Image (URL ou chemin)</label>
                <input type="text"
                       name="image"
                       value="{{old('image', $article->image)}}"
                       class="form-control">
            </div>

            {{-- MEDIA --}}
            <div class="mb-3">
                <label class="form-label">Média (audio / vidéo)</label>
                <input type="text"
                       name="media"
                       value="{{old('media', $article->media)}}"
                       class="form-control">
            </div>

            {{-- RYTHME --}}
            <div class="mb-3">
                <label class="form-label">Rythme</label>
                <select name="rythme_id" class="form-select" required>
                    @foreach($rythmes as $rythme)
                        <option value="{{ $rythme->id }}" {{ old('rythme_id', $article->rythme_id) == $rythme->id ? 'selected' : '' }}>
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
                        <option value="{{ $accessibilite->id }}" {{ old('accessibilite_id', $article->accessibilite_id) == $accessibilite->id ? 'selected' : '' }}>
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
                        <option value="{{ $conclusion->id }}" {{ old('conclusion_id', $article->conclusion_id) == $conclusion->id ? 'selected' : '' }}>
                            {{ $conclusion->texte ?? 'Conclusion '.$conclusion->id }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- PUBLICATION --}}
            <div class="form-check mb-3">
                <input type="checkbox"
                       name="en_ligne"
                       value="1" {{ old('en_ligne', $article->en_ligne) ? 'checked' : '' }}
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
