<x-layout.app title="{{ $user->name }}">


   <div class="profile-edit-page">


       <div class="profile-edit-card">


           <h1 class="profile-edit-title">
               Modifier votre profil
           </h1>


           @if(session('success'))
               <div class="profile-alert success">
                   {{ session('success') }}
               </div>
           @endif


           @if($errors->any())
               <div class="profile-alert error">
                   <ul>
                       @foreach($errors->all() as $error)
                           <li>{{ $error }}</li>
                       @endforeach
                   </ul>
               </div>
           @endif


           <form
               action="{{ route('profil.update') }}"
               method="POST"
               enctype="multipart/form-data"
               class="profile-edit-form"
           >
               @csrf
               @method('PUT')


               {{-- Nom --}}
               <div class="profile-form-group">
                   <label for="name" class="profile-label">Nom</label>
                   <input
                       type="text"
                       id="name"
                       name="name"
                       class="profile-input"
                       value="{{ old('name', $user->name) }}"
                       required
                   >
               </div>


               {{-- Email --}}
               <div class="profile-form-group">
                   <label for="email" class="profile-label">Email</label>
                   <input
                       type="email"
                       id="email"
                       name="email"
                       class="profile-input"
                       value="{{ old('email', $user->email) }}"
                       required
                   >
               </div>


               {{-- Avatar --}}
               <div class="profile-form-group">
                   <label for="avatar" class="profile-label">Avatar</label>
                   <input
                       type="file"
                       id="avatar"
                       name="avatar"
                       class="profile-input"
                   >


                   @if($user->avatar)
                       <img
                           src="{{ asset($user->avatar) }}"
                           alt="Avatar"
                           class="profile-avatar-preview"
                       >
                   @endif
               </div>


               <button type="submit" class="btn">
                   Mettre à jour
               </button>
           </form>


       </div>


   </div>


</x-layout.app>

