<x-layout>

    <div class="card mx-auto csrd-w text-center mb-3" >
        <img src="http://pictsum.photos/200" class="card-img-top" alt="Immagine dekk'articolo {{$article->title}}">
        <div class="card-body">
            <h4 class="card-title"> {{ $article->title}}</h4>
            <h6 class="card-subtitle"> {{ $article->description}}</h6>
            <div class="d-flex justify-content-center align-items-center mt-5">
                <a href="{{route('article.show', compact('article'))}}" class="btn btn-primary"> Dettaglio </a>
                <a href="{{route('byCategory', ['category' => $article->category])}}" class="btn btn-outline-info"> Categoria </a>
            </div>
        </div>
    </div>


</x-layout>