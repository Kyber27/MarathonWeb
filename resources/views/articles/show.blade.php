<x-layout.app title="{{$article->titre}}">
    <div>
        <x-details-article :article="$article" :totalLikes="$totalLikes" :totalDislikes="$totalDislikes" :userLike="$userLike"/>
    </div>
</x-layout.app>
