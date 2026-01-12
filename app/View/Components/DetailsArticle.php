<?php

namespace App\View\Components;

use App\Models\Article;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class DetailsArticle extends Component
{
    private Article $article;
    private int $totalLikes;
    private int $totalDislikes;
    private int $userLike;
    /**
     * Create a new component instance.
     */
    public function __construct(Article $article, int $totalLikes, int $totalDislikes, int $userLike)
    {
        $this->article = $article;
        $this->totalLikes = $totalLikes;
        $this->totalDislikes = $totalDislikes;
        $this->userLike = $userLike;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.details-article', ['article' => $this->article, 'totalLikes' => $this->totalLikes, 'totalDislikes' => $this->totalDislikes, 'userLike' => $this->userLike]);
    }
}
