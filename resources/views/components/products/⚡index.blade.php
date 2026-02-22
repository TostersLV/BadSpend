<?php

use Livewire\Component;
use App\Models\Spendings;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

new class extends Component
{

    public $spendings;
    public $categories;
    public array $spent = [];
    public $search = '';


    public function mount(): void
    {
        
        $this->spent = Spendings::where('user_id', Auth::id())->pluck('spent', 'id')->toArray();
    }
    public function spendings()
    {
        return Spendings::query()->with('category')->where('user_id', Auth::id())->where('name', 'like', "%{$this->search}%")->latest()->get();
    }

    
    public function update(int $spendingId): void
    {
        $validated = $this->validate([
            'spent.' . $spendingId => ['required', 'numeric', 'min:0'],
        ]);

        $inputed = (float) $validated['spent'][$spendingId];

        $spending = Spendings::query()->where('user_id', Auth::id())->findOrFail($spendingId);  

        $current = (float) ($spending->spent ?? 0);
        $spending->update([
            'spent' => $current + $inputed,
        ]);

        $this->spendings = Spendings::query()->with('category')->where('user_id', Auth::id())->latest()->get();

        $this->spent = $this->spendings->pluck('spent', 'id')->toArray();
    }

    public function delete($id) 
    {
      $spending = Spendings::findOrFail($id);
      Storage::disk(name: 'public')->delete($spending->image);
      $spending->delete();
      session()->flash('success', 'Post successfully updated');
    }

};
?>

<div class="w-full h-full">
        <div>
            <div class="w-1/4">
                    <flux:input type="text" wire:model.live.debounce.300ms="search" class=" mb-3" placeholder="Find it by name"/>
                    
            </div>
        </div>
  <div class="flex flex-col lg:flex-row lg:flex-wrap gap-4">

        
        @foreach($this->spendings() as $spending)
        <div class="w-full sm:w-80 bg-zinc-900 rounded-lg mx-auto lg:mx-0">
          <div class="w-full aspect-video overflow-hidden rounded-t-lg bg-white">
            <img
              src="{{ Storage::url($spending->image) }}"
              alt=""
              class="block w-full h-full object-contain"
            >
          </div>
            <div class="p-4">
                <div class="" wire:key="{{ $spending->id }}">Name: {{ $spending->name}}</div>
                <div>Category: {{ $spending->category->name  }}</div>
                <div>Spent: {{ $spending->spent}}</div>
                <div>Reason: {{ $spending->reason}}</div>
            </div>
            <div class="p-4">
            <form wire:submit.prevent="update({{ $spending->id }})" class="mb-4">
                <flux:input type="number" wire:model.defer="spent.{{ $spending->id }}" label="How much have you spent?" class="mb-3"/>
                <flux:button variant="primary" type="submit" class="w-full" >Save</flux:button>
            </form>
            <form wire:submit.prevent="delete({{ $spending->id }})">
              <flux:button  variant="primary" type="submit" class="w-full" >Delete</flux:button>
            </form>
            </div>

           
        </div>

        
        @endforeach
    </div>
</div>

