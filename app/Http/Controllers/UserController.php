<?php

namespace App\Http\Controllers;

use App\Models\Conclusion;
use App\Models\Rythme;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $name    = request()->input('name', 'All');

        $query = User::whereHas('mesArticles')->orderBy('name', 'asc');

        if ($name !== 'All' && $name !== null && $name !== '') {
            $query->where('name', 'LIKE', '%' . $name . '%');
        }


        $auteurs = $query->take(50)->get();

        return view('/users/index', compact('auteurs', 'name'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Formulaire pour créer un utilisateur si nécessaire
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Enregistrer un nouvel utilisateur si nécessaire
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        // Vérifier si l'utilisateur est authentifié
        if (!auth()->check()) {
            // Rediriger l'utilisateur vers la page de connexion s'il n'est pas authentifié
            return redirect()->route('login')->with('error', 'Vous devez être connecté pour voir cette page.');
        }

        // Récupérer l'utilisateur via l'ID passé en paramètre
        $user = User::findOrFail($id);

        // Autres traitements que tu fais dans ta méthode show
        $rythmeFavori = $this->rythmeFav($user);
        $conclusionFavori = $this->conclusionFav($user);

        // Vérifier si l'utilisateur connecté suit l'utilisateur affiché
        $isFollowing = auth()->user()->suivis()->where('suivi_id', $id)->exists();

        return view('users.show', compact('user', 'isFollowing'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit()
    {
        $user = auth()->user(); // Récupérer l'utilisateur connecté
        return view('profil.edit', compact('user'));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        // Récupérer l'utilisateur connecté
        $user = auth()->user();

        // Validation des données
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id, // Assurez-vous que l'email est unique sauf pour l'utilisateur actuel
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // Validation pour l'avatar
        ]);

        // Mise à jour des informations de base
        $user->name = $request->input('name');
        $user->email = $request->input('email');

        // Si un nouvel avatar est téléchargé, on le sauvegarde
        if ($request->hasFile('avatar')) {
            // On supprime l'ancien avatar (si existant)
            if ($user->avatar && file_exists(storage_path($user->avatar))) {
                unlink(storage_path($user->avatar)); // Supprimer l'avatar précédent
            }

            // Sauvegarde du nouvel avatar dans le dossier public/avatars
            $avatarPath = $request->file('avatar')->store('images');
            $user->avatar = 'storage/' . $avatarPath; // Met à jour le chemin du nouvel avatar
        }

        // Enregistrer les modifications dans la base de données
        $user->save();

        // Rediriger avec un message de succès
        return redirect()->route('profil.show')->with('success', 'Profil mis à jour avec succès.');
    }





    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        // Supprimer un utilisateur si nécessaire
    }

    /**
     * Follow or unfollow a user.
     */
    public function suivre(int $userId)
    {
        $currentUser = auth()->user();
        $userToFollow = User::findOrFail($userId);

        // Vérifier si l'utilisateur essaie de se suivre lui-même
        if ($currentUser->id === $userToFollow->id) {
            return redirect()->back()->with('error', "Vous ne pouvez pas vous suivre vous-même.");
        }

        // Vérifier si l'utilisateur suit déjà l'autre utilisateur
        $following = $currentUser->suivis()->where('suivi_id', $userId)->exists();

        if ($following) {
            // Si déjà suivi, arrêter de suivre
            $currentUser->suivis()->detach($userId);
            return redirect()->back()->with('success', "Vous avez arrêté de suivre cet utilisateur.");
        } else {
            // Sinon, suivre l'utilisateur
            $currentUser->suivis()->attach($userId);
            return redirect()->back()->with('success', "Vous suivez maintenant cet utilisateur.");
        }
    }

    public function conclusionFav(User $user) {
        $likedArticles = $user->likes()->get();
        $conclusionsPossibles = Conclusion::pluck('id')->toArray();
        $conclusionCount = array_fill_keys($conclusionsPossibles, 0);

        foreach ($likedArticles as $article) {
            if ($article->conclusion_id) {
                $conclusionCount[$article->conclusion_id] = ($conclusionCount[$article->conclusion_id] ?? 0) + 1;
            }
        }

        if (max($conclusionCount) != 0) {
            $conclusionId = array_search(max($conclusionCount), $conclusionCount);
            return Conclusion::find($conclusionId)->texte;
        }
        else {
            return 'Aucun';
        }
    }

    public function rythmeFav(User $user) {
        $likedArticles = $user->likes()->get();
        $rythmesPossibles = Rythme::pluck('id')->toArray();
        $rythmeCount = array_fill_keys($rythmesPossibles, 0);

        foreach ($likedArticles as $article) {
            if ($article->rythme_id) {
                $rythmeCount[$article->rythme_id] = ($rythmeCount[$article->rythme_id] ?? 0) + 1;
            }
        }

        if (max($rythmeCount) != 0) {
            $rythmeId = array_search(max($rythmeCount), $rythmeCount);
            return Rythme::find($rythmeId)->texte;
        }
        else {
            return 'Aucun';
        }

    }

}
