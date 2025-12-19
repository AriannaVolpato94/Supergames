<x-layout>
    <div class="container">
        <div class=" row py-5 justify-content-center align-items-center text-center">
            <div class="col-12 pt-5">
                <h2 class="display-2"> Articoli della categoria <span class="fst-italic fw-bold"> {{ $category->name}}</span></h2>
            </div>
        </div>
    </div>

    <div class="row height-custom justify-content-center align-items-center py-5">
        @forelse ($articles as $article)
        <div  class="col-12 col-md-3">
            <x-card :article="$article" />
        </div>
        @empty
        <div class="col-12 text-center">
            <h3>
               Non sono ancora stati creati articoli per questa categoria! 
            </h3>
            @auth
            <a class="btn btn-dark my-5" href="{{route('create.article')}}"> Pubblica un articolo</a>
        </div>
        @endauth
        @endforelse
        </div>
    </div>




</x-layout>