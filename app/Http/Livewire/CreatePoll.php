<?php

namespace App\Http\Livewire;

use App\Models\Option;
use App\Models\Poll;
use Livewire\Component;

class CreatePoll extends Component
{
    // Jeżeli zrobimy zmienną public, to ona od razu bęzdie dostępna w zwracanym niżej widoku, nic nie trzeba przekazywać jak w kontrolerach.
    public $title, $options = [];

    protected $rules = [
        "title"=> "required|min:3|max:255",
        "options"=> "required|array|min:1|max:10",
        "options.*"=> "required|min:1|max:255",
    ];

    protected $messages = [
        "options.*"=> "The option can't be empty.",
    ];

    public function render()
    {
        return view('livewire.create-poll');
    }

    public function addOption()
    {
        $this->options[] = '';
    }

    public function removeOption($index)
    {
        unset($this->options[$index]);
        $this->options = array_values($this->options);
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function createPoll()
    {
        $this->validate();


        Poll::create([
            'title'=> $this->title,
        ])->options()->createMany(
            collect($this->options)
                ->map(fn ($option) => ['name' => $option])
                ->all()
        );
        
        
        
        // $poll = Poll::create([
        //     'title'=> $this->title,
        // ]);

        // foreach($this->options as $optionName) {
        //     $poll->options()->create(['name' => $optionName]);
        // }

        $this->reset(['title','options']);

        $this->emit('pollCreated');
    }

    // public function mount()
    // {
        
    // }
}
