<div class="article-container">


   @can('view', $article)


       {{-- TITRE --}}
       <h1 class="article-title">
           {{ $article->titre }}
       </h1>


       {{-- BOUTON MODIFIER --}}
       @can('update', $article)
           <a href="{{ route('articles.edit', $article->id) }}" class="article-edit-btn">
               Modifier
           </a>
       @endcan


       {{-- RÉSUMÉ --}}
       <p class="article-resume">
           {{ $article->resume }}
       </p>


       {{-- MÉTAS --}}
       <div class="article-meta">
           <x-user-card :user="$article->editeur"/>
           <span>• {{ $article->nb_vues }} vues</span>
       </div>


       {{-- IMAGE --}}
       @if($article->image)
           <img
               src="{{ asset($article->image) }}"
               alt="{{ $article->titre }}"
               class="article-image"
           >
       @endif


       {{-- AUDIO --}}
       @if($article->media)
           <div class="article-media">
               <audio controls>
                   <source src="{{ $article->media }}">
               </audio>
           </div>
       @endif


       {{-- CARACTÉRISTIQUES --}}
       <h3 class="article-section-title">Caractéristiques</h3>
       <ul class="article-features">
           <li><strong>Rythme :</strong> {{ $article->rythme->texte ?? '—' }}</li>
           <li><strong>Accessibilité :</strong> {{ $article->accessibilite->texte ?? '—' }}</li>
       </ul>


       {{-- CONTENU --}}
       <div class="article-content">
           <x-markdown>
               {!! $article->texte !!}
           </x-markdown>
       </div>


       {{-- CONCLUSION --}}
       @if($article->conclusion)
           <div class="article-conclusion">
               <strong>Conclusion</strong>
               <p>{{ $article->conclusion->texte }}</p>
           </div>
       @endif


       {{-- LIKES --}}
       <div class="article-reactions">
           @can('like', $article)


               <form action="{{ route('articles.like', [$article, 1]) }}" method="POST">
                   @csrf
                   <button type="submit" class="reaction-btn btn">
                       👍 {{ $totalLikes }} Likes
                   </button>
               </form>


               <form action="{{ route('articles.like', [$article, 0]) }}" method="POST">
                   @csrf
                   <button type="submit" class="reaction-btn btn">
                       👎 {{ $totalDislikes }} Dislikes
                   </button>
               </form>


           @else
               <div class="reaction-count">👍 {{ $article->likes->where('pivot.nature', 1)->count() }}</div>
               <div class="reaction-count">👎 {{ $article->likes->where('pivot.nature', 0)->count() }}</div>
           @endcan
       </div>


       {{-- AVIS --}}
       <h3 class="article-section-title">
           Avis ({{ $article->avis->count() }})
       </h3>


       @can('comment', $article)
           <form
               action="{{ route('articles.comment', $article->id) }}"
               method="POST"
               class="article-comment-form"
           >
               @csrf


               <label for="contenu">Votre avis</label>
               <textarea
                   name="contenu"
                   id="contenu"
                   rows="4"
                   required
               ></textarea>


               <button type="submit" class="btn">
                   Envoyer
               </button>
           </form>
       @endcan


       {{-- LISTE AVIS --}}
       @forelse($article->avis as $avis)
           <div class="article-comment">
               <strong>{{ $avis->user->name ?? 'Visiteur' }}</strong>


               @if($avis->note)
                   <span class="comment-note">⭐ {{ $avis->note }}/5</span>
               @endif


               <p>{{ $avis->contenu }}</p>
           </div>
       @empty
           <p class="article-empty">
               Aucun avis pour le moment.
           </p>
       @endforelse


       {{-- ACTIVATION --}}
       @if(!$article->en_ligne && Auth::id() === $article->user_id)
           <form action="{{ route('articles.activate', $article->id) }}" method="POST">
               @csrf
               <button type="submit" class="reaction-btn like">
                   Activer l'article
               </button>
           </form>
       @endif


   @else
       <p class="article-empty">
           Cet article n'est pas encore activé.
       </p>
   @endif


</div>

