<?php

namespace App\Http\Controllers;

use App\Models\Accessibilite;
use App\Models\Article;
use App\Models\Avis;
use App\Models\Rythme;
use App\Policies\ArticlePolicy;
use Illuminate\Contracts\View\View;
use App\Models\Conclusion;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

#[UsePolicy(ArticlePolicy::class)]

class ArticleController extends Controller
{
    public function show($id)
    {
        // Récupération de l'article avec toutes ses relations
        $article = Article::with([
            'editeur',
            'avis.user',
            'likes',
            'accessibilite',
            'conclusion',
            'rythme'
        ])->findOrFail($id);

        Gate::authorize('view', $article);

        // Incrémenter le nombre de vues
        $article->increment('nb_vues');

        // Calcul des statistiques de likes
        $totalLikes = $article->likes->where('pivot.nature', 1)->count();
        $totalDislikes = $article->likes->where('pivot.nature', 0)->count();

        $userLike = 0;
        if($article->likes->where('pivot.user_id', auth()->id())->where('pivot.nature', 1)->first()) {
            $userLike = 1;
        } elseif ($article->likes->where('pivot.user_id', auth()->id())->where('pivot.nature', 0)->first()) {
            $userLike = -1;
        }

        return view('articles.show', compact('article', 'totalLikes', 'totalDislikes', 'userLike'));
    }

    public function create()
    {
        Gate::authorize('create', Article::class);
        return view('articles.create', [
            'rythmes' => Rythme::all(),
            'accessibilites' => Accessibilite::all(),
            'conclusions' => Conclusion::all(),
        ]);
    }

    public function store(Request $request)
    {
        Gate::authorize('create', Article::class);
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'resume' => 'required|string',
            'texte' => 'required|string',
            'image' => 'nullable|url',
            // Accepte soit une URL, soit un data:image base64
            'media' => [
                'required',
                function ($attribute, $value, $fail) {
                    if (!filter_var($value, FILTER_VALIDATE_URL) && !str_starts_with($value, 'data:image/')) {
                        $fail($attribute.' doit être une URL ou un base64 image.');
                    }
                }
            ],
            'rythme_id' => 'required|exists:rythmes,id',
            'accessibilite_id' => 'required|exists:accessibilites,id',
            'conclusion_id' => 'nullable|exists:conclusions,id',
            'en_ligne' => 'nullable|boolean',
        ]);

        $article = Article::create([
            'titre' => $validated['titre'],
            'resume' => $validated['resume'],
            'texte' => $validated['texte'],
            'image' => $validated['image'] ?? null,
            'media' => $validated['media'] ?? null,
            'rythme_id' => $validated['rythme_id'],
            'accessibilite_id' => $validated['accessibilite_id'],
            'conclusion_id' => $validated['conclusion_id'] ?? null,
            'en_ligne' => $validated['en_ligne'] ?? false,
            'nb_vues' => 0,
            'user_id' => Auth::id(),
        ]);

        return redirect()
            ->route('articles.show', $article->id)
            ->with('success', 'Article créé avec succès.');
    }

    public function index(): View
    {
        Gate::authorize('view-any', Article::class);
        $rythmeId = request()->input('rythme', 'All');
        $titre    = request()->input('titre', 'All');

        $query = Article::with('rythme')->orderBy('nb_vues', 'desc');

        if ($rythmeId !== 'All') {
            $query->where('rythme_id', $rythmeId);
        }

        if ($titre !== 'All' && $titre !== null && $titre !== '') {
            $query->where('titre', 'LIKE', '%' . $titre . '%');
        }


        $articles = $query->take(50)->get();

        $rythmes = Rythme::all();

        return view('/articles/index', compact('articles', 'rythmes', 'rythmeId', 'titre'));
    }

    public function activate($id)
    {
        $article = Article::findOrFail($id);

        Gate::authorize('update', $article);

        // Vérifie que l'utilisateur est bien l'auteur
        if ($article->user_id !== Auth::id()) {
            abort(403, "Vous n'êtes pas autorisé à activer cet article.");
        }

        $article->en_ligne = true;
        $article->save();

        return redirect()->back()->with('success', "Article activé et visible par tous.");
    }

    public function edit($id) {
        $article = Article::findOrFail($id);
        Gate::authorize('update', $article);
        return view('articles.edit', [
            'article' => $article,
            'rythmes' => Rythme::all(),
            'accessibilites' => Accessibilite::all(),
            'conclusions' => Conclusion::all(),
        ]);
    }

    public function update(Request $request, $id) {
        $article = Article::findOrFail($id);
        Gate::authorize('update', $article);

        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'resume' => 'required|string',
            'texte' => 'required|string',
            'image' => 'nullable|url',
            // Accepte soit une URL, soit un data:image base64
            'media' => [
                'required',
                function ($attribute, $value, $fail) {
                    if (!filter_var($value, FILTER_VALIDATE_URL) && !str_starts_with($value, 'data:image/')) {
                        $fail($attribute.' doit être une URL ou un base64 image.');
                    }
                }
            ],
            'rythme_id' => 'required|exists:rythmes,id',
            'accessibilite_id' => 'required|exists:accessibilites,id',
            'conclusion_id' => 'nullable|exists:conclusions,id',
            'en_ligne' => 'nullable|boolean',
        ]);

        $article->update([
            'titre' => $validated['titre'],
            'resume' => $validated['resume'],
            'texte' => $validated['texte'],
            'image' => $validated['image'] ?? null,
            'media' => $validated['media'] ?? null,
            'rythme_id' => $validated['rythme_id'],
            'accessibilite_id' => $validated['accessibilite_id'],
            'conclusion_id' => $validated['conclusion_id'] ?? null,
            'en_ligne' => $validated['en_ligne'] ?? false,
        ]);

        return redirect()
            ->route('articles.show', $article->id)
            ->with('success', 'Article modifié avec succès.');
    }

    public function like(int $idArticle, bool $nature)
    {
        $userId = auth()->id();
        $article = Article::findOrFail($idArticle);
        Gate::authorize('like', $article);

        $like = $article->likes()
            ->where('user_id', $userId)
            ->first();

        // Si un like existe déjà
        if ($like) {
            if ($like->pivot->nature == $nature) {
                $article->likes()->detach($userId);
            } else {
                $article->likes()->updateExistingPivot($userId, [
                    'nature' => $nature,
                ]);
            }
        } else {
            // Aucun like existant
            $article->likes()->attach($userId, [
                'nature' => $nature,
            ]);
        }
        return redirect()->back()->with('success', "Modification du like enregistrée");
    }
    public function comment(Request $request, Article $article)
    {
        Gate::authorize('comment', $article);

        $validated = $request->validate(['contenu' => 'required|string|max:2000',]);

        Avis::create([
            'contenu' => $validated['contenu'],
            'user_id' => Auth::id(),
            'article_id' => $article->id,
        ]);

        return redirect()->back()->with('success', "Votre commentaire a été publié.");
    }

    public function destroy(Article $article)
    {
        // Vérifier si l'utilisateur authentifié est celui qui a créé l'article
        if (auth()->id() !== $article->user_id) {
            return redirect()->route('articles.index')->with('error', 'Vous n\'êtes pas autorisé à supprimer cet article.');
        }

        // Supprimer l'article
        $article->delete();

        // Rediriger avec un message de succès
        return redirect()->route('articles.index')->with('success', 'L\'article a été supprimé avec succès.');
    }





}