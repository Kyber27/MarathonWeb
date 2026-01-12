<x-layout.app title="Profil">

   <section class="profile-page">


       {{-- Header profil --}}
       <div class="profile-header">
           <div class="profile-info">
               <h1 class="profile-name">{{ $user->name }}</h1>
               <p class="profile-email">{{ $user->email }}</p>


               <a href="{{ route('profil.edit') }}" class="profile-edit-btn">
                   Modifier
               </a>
           </div>


           <div class="profile-avatar">
               <img src="{{ $user->avatar }}"
                    alt="Photo de profil de {{ $user->name }}">
           </div>
       </div>


       {{-- Préférences --}}
       <div class="profile-preferences">
           <div class="profile-preference">
               Rythme préféré : <span>{{ $rythmeFavori }}</span>
           </div>


           <div class="profile-preference">
               Conclusion préférée : <span>{{ $conclusionFavori }}</span>
           </div>
       </div>


       {{-- Bouton création article --}}
       <div class="profile-create-article">
           <x-create-article-button/>
       </div>


       {{-- Contenu --}}
       <div class="profile-content">


           <aside class="profile-menu">
               <p class="profile-menu-item active" id="btn-redaction">En cours de rédaction</p>
               <p class="profile-menu-item" id="btn-like">Articles likés</p>
           </aside>


           <div class="profile-sections">


               {{-- Articles en cours --}}
<div class="profile-section">
   <h2 class="profile-section-title" id="title-redaction">Articles en cours</h2>


   <div class="profile-cards" id="section-redaction">
       @if(!empty($articlesEnCourt))
           @foreach($articlesEnCourt as $article)
               <x-card-article :article="$article"/>
           @endforeach
       @else
           <p class="profile-empty">Aucun article en cours</p>
       @endif
   </div>
</div>


{{-- Articles likés --}}
<div class="profile-section">
   <h2 class="profile-section-title" id="title-like">Articles likés</h2>


   <div class="profile-cards" id="section-like">
       @if(!empty($user->likes))
           @foreach($user->likes as $article)
               <x-card-article :article="$article" class="read-more-link"/>
           @endforeach
       @else
           <p class="profile-empty">Aucun article liké</p>
       @endif
   </div>
</div>


           </div>
       </div>


   </section>


</x-layout.app>
