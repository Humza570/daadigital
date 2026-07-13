<?php

namespace App\Http\Livewire;

use App\Models\BlogPost;
use Livewire\Component;
use Livewire\WithPagination;

class AllPosts extends Component
{
    use WithPagination;

    public $perpage = 100;
    public $search = null;
    public $category = null;
    public $author = null;
    public $orderBy = null;

    public function mount()
    {
        $this->resetPage();
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingCategory()
    {
        $this->resetPage();
    }

    public function updatingAuthor()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = BlogPost::search(trim($this->search))
            ->when($this->category, function ($query) {
                $query->where('category_id', $this->category);
            })
            ->when($this->author, function ($query) {
                $query->where('author_id', $this->author);
            })
            ->when($this->orderBy, function ($query) {
                $query->orderBy('id', $this->orderBy);
            });

        if (auth()->user()->type !== 'admin') {
            $query->where('author_id', auth()->id());
        }

        return view('livewire.all-posts', [
            'allposts' => $query->paginate($this->perpage)
        ]);
    }
}
