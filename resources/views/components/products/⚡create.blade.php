<?php

use App\Models\Category;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Spendings;
use Symfony\Component\HttpFoundation\Request;

new class extends Component
{
    use WithFileUploads;

    public $categories = [];
    public $category_id = '';
    public $spent = 0;
    public $name = '';
    public $file;
    public $reason = '';
    


    public function mount(): void
    {
        $this->categories = Category::query()->get(['id', 'name'])->all();
    }

    public function store() {
       $data = $this->validate([
            'category_id' => 'required',
            'name' => 'required',
            'spent' => '',
            'reason' => 'required',
            'file' => 'image|mimes:jpeg,png,svg,jpg,gif|max:2048' 
        ]);

       
        if ($this->file) {
            $data['file'] = $this->file->store('photos', 'public');
        }
        Spendings::create([
            'user_id' => Auth::id(),
            'category_id' => $data['category_id'],
            'name' => $data['name'],
            'spent' => $data['spent'],
            'reason' => $data['reason'],
            'image' => $data['file']
        ]);
        return redirect()->to('/product');
    }
}; 
?>

<div class="w-full h-full md:min-h-auto md:flex md:items-center md:justify-center md:p-4">
    <div class="bg-zinc-900 border-none rounded-lg p-3 md:w-full md:max-w-lg">
        <div class="h-auto md:min-h-auto  flex justify-center ">
            <p class="font-semibold mb-2">Create new BadSpend!</p>
        </div>
        <div>
           <form wire:submit="store">


                    <flux:input type="text" wire:model="name" label="Name of the product" class="mb-2" placeholder="name of the product"/>

                    <flux:error name="text" />



                    <flux:input type="file" wire:model="file" label="Image" class="mb-2"/>

                    <div class="mb-2">
                        <label class="block text-sm font-medium mb-1">Category</label>
                        <select
                            wire:model="category_id"
                            class="w-full rounded-md bg-zinc-800 border border-zinc-700 px-3 py-2 text-sm"
                        >
                            <option value="">Select a category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category['id'] }}">{{ $category['name'] }}</option>
                            @endforeach
                        </select>
                    </div>

                    <flux:textarea wire:model="reason" label="Reason" placeholder="Why are you putting this product in BadSpend?"/>
            
                <div class="mt-6">
                    <flux:button variant="primary" type="submit" class="w-full" >Create</flux:button>
                </div>
            </form>
        </div>
    </div>
</div>