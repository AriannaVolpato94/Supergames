
<x-layout>
    <div class="container-fluid text-center bg-body-tertiary">
        <div class="row vh-100 justify-content-center align-items-center">
            <div class="col-12">
                
                <h1 class="display-4">Supergames</h1>

                <div class="my-3">  
                    
                    @if (session()->has('errorMessage'))
                        <div class="alert alert-danger text-center shadow rounded w-50 mx-auto">
                            {{ session('errorMessage') }}
                        </div>
                    @endif

                    @auth
                        <a class="btn btn-dark" href="{{ route('create.article') }}">
                            Pubblica un articolo
                        </a>
                    @endauth

                    @if (session()->has('message'))
                        <div class="alert alert-success text-center shadow rounded w-50 mx-auto">
                            {{ session('message') }}
                        </div>
                    @endif

                </div> 

            </div> 
        </div> 
    </div> 
</x-layout>
