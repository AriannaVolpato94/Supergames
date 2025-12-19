<form class="bg-body-tertiary p-4 rounded" wire:submit.prevent="save">

    @if (session()->has('message'))
        <div class="alert alert-success">
            {{ session('message') }}
        </div>
    @endif

    <div class="mb-3">
        <label for="title" class="form-label">Titolo:</label>
        <input 
            type="text" 
            class="form-control" 
            id="title" 
            wire:model="title"
        >
        @error('title') 
            <span class="text-danger">{{ $message }}</span> 
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Immagini:</label>

        <input 
            type="file"
            wire:model.live="temporary_images"
            multiple
            class="form-control shadow @error('temporary_images.*') is-invalid @enderror"
        >
        
        @error('temporary_images.*')
            <p class="fst-italic text-danger">{{ $message }}</p>
        @enderror

        @error('temporary_images')
            <p class="fst-italic text-danger">{{ $message }}</p>
        @enderror
    </div>


    @if (!empty($images))
        <div class="row">
            <div class="col-12">
                <p class="fw-semibold">Anteprima immagini:</p>

                <div class="row border border-4 border-success rounded shadow py-4">
                    @foreach ($images as $key => $image)
                        <div class="col d-flex flex-column align-items-center my-3">

                            <div 
                                class="img-preview mx-auto shadow rounded"
                                style="background-image: url('{{ $image->temporaryUrl() }}');"
                            ></div>

                            <button 
                                type="button"
                                class="btn btn-danger mt-2"
                                wire:click="removeImage({{ $key }})"
                            >
                                Rimuovi
                            </button>

                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    <div class="mb-3">
        <label for="description" class="form-label">Descrizione:</label>
        <textarea 
            id="description" 
            rows="6" 
            class="form-control" 
            wire:model="description"
        ></textarea>

        @error('description') 
            <span class="text-danger">{{ $message }}</span> 
        @enderror
    </div>

    <div class="mb-3">
        <label for="category" class="form-label">Categoria:</label>

        <select 
            id="category" 
            wire:model="category" 
            class="form-control"
        >
            <option value="" disabled selected>Seleziona una categoria:</option>

            @foreach ($categories as $categoryItem)
                <option value="{{ $categoryItem->id }}">
                    {{ $categoryItem->name }}
                </option>
            @endforeach
        </select>

        @error('category') 
            <span class="text-danger">{{ $message }}</span> 
        @enderror
    </div>

    <div class="d-flex justify-content-center">
        <button type="submit" class="btn btn-dark px-4">
            Crea
        </button>
    </div>

</form>
