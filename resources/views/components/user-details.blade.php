<div class="profile-container">
    <!-- Header Profil -->
    <section class="profile-header">
        <div class="profile-avatar">
            <img src="{{asset($user->avatar)}}" alt="Photo de profil de {{$user->name}}" class="profile-avatar__img">
        </div>
        <div class="profile-info">
            <h1 class="profile-name">{{$user->name}}</h1>
            <div class="profile-stats">
                <div class="profile-stat">
                    <span class="profile-stat__label">Suivis</span>
                    <span class="profile-stat__value">{{count($user->suivis)}}</span>
                </div>
                <div class="profile-stat">
                    <span class="profile-stat__label">Followers</span>
                    <span class="profile-stat__value">{{count($user->suiveurs)}}</span>
                </div>
            </div>
        </div>
        <form action="{{ route('user.suivre', $user->id) }}" method="POST" class="profile-form">
            @csrf
            @if(auth()->user()->suivis()->where('suivi_id', $user->id)->exists())
                <button type="submit" class="profile-btn profile-btn--secondary">Arrêter de suivre</button>
            @else
                <button type="submit" class="profile-btn profile-btn--primary">Suivre</button>
            @endif
        </form>
    </section>

    <!-- Section Articles Aimés -->
    <section class="profile-section">
        <h3 class="profile-section__title">Articles aimés</h3>
        <div class="profile-articles">
            @foreach($user->likes as $article)
                @if($article->pivot->nature)
                    <x-card-article :article="$article"/>
                @endif
            @endforeach
        </div>
    </section>
</div>
