<?php

namespace App\Livewire;

use Livewire\Component;

class ClientComponent extends Component
{
    public array $client;

    public function mount(array $client)
    {
        $this->client = $client;
    }
    public function render()
    {
        return view('livewire.client-component');
    }
}
