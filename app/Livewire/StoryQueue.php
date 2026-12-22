<?php

namespace App\Livewire;

use App\Models\Story;
use Livewire\Component;
use Livewire\WithPagination;

class StoryQueue extends Component
{
    use WithPagination;

    public string $status = '';
    public string $search = '';

    public function updatedStatus(): void { $this->resetPage(); }
    public function updatedSearch(): void { $this->resetPage(); }

    public function render()
    {
        $query = Story::latest('updated_at')->orderByDesc('id');
        if (auth()->user()->role !== 'editor') $query->where('user_id', auth()->id());
        if ($this->search !== '') $query->where('working->title','like','%'.$this->search.'%');
        match ($this->status) {
            'trash' => $query->onlyTrashed(),
            'scheduled' => $query->where('published_at','>',now()),
            'published' => $query->visible(),
            'draft','review' => $query->where('status',$this->status),
            default => null,
        };
        return view('livewire.story-queue',['stories'=>$query->paginate(20)]);
    }
}
