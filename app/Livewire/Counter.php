<?php

namespace App\Livewire;

use Livewire\Component;

class Counter extends Component
{
    public function __construct(
        public int $variavel = 0
    )
    {
        
    }
    public function render()
    {
        return view('livewire.counter');
    }

    public function acrescentar()
    {
        $this->variavel++;
    }
    public function decrescentar()
    {
        $this->variavel--;
    }
}
