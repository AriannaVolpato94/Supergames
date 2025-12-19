<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Validate;
use Illuminate\Support\Facades\Auth;
use App\Models\Article;

class CreateArticleForm extends Component
{
    use WithFileUploads;

    #[Validate('required|min:5')]
    public $title;

    #[Validate('required|min:10')]
    public $description;

    #[Validate('required|exists:categories,id')]
    public $category;

    public $images = [];
    public $temporary_images = [];

    public function render()
    {
        return view('livewire.create-article-form');
    }

    
    public function updateTemporaryImages()
    {
        $this->validate([
            'temporary_images.*' => 'image|max:2048',
            'temporary_images'   => 'max:6',
        ]);

        foreach ($this->temporary_images as $image) {
            $this->images[] = $image;
        }

        $this->temporary_images = [];
    }

    
    public function removeImage($key)
    {
        if (isset($this->images[$key])) {
            unset($this->images[$key]);
            $this->images = array_values($this->images); // reindex
        }
    }


    public function store()
    {
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'Devi essere loggato per pubblicare un articolo.');
        }

        $this->validate();

        $article = Article::create([
            'title'       => $this->title,
            'description' => $this->description,
            'category_id' => $this->category,
            'user_id'     => Auth::id(),
        ]);

    
        foreach ($this->images as $image) {
            $article->images()->create([
                'path' => $image->store('images', 'public')
            ]);
        }

        session()->flash('success', 'Articolo creato con successo!');
        $this->cleanForm();
    }

    protected function cleanForm()
    {
        $this->title = '';
        $this->description = '';
        $this->category = '';
        $this->images = [];
        $this->temporary_images = [];
    }
}
