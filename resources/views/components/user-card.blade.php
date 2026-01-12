<a href="{{route('user.show', $user->id)}}" class="user-card-profile"><div >
   <img src="{{$user->avatar}}" alt="Photo de profil de {{$user->name}}" />
   <div class="user-card-name">
       {{$user->name}}
   </div>
</div>
</a>

