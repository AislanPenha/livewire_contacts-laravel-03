<?php

namespace App\Livewire;

use Livewire\Component;

class FormComponent extends Component
{
    public string $name, $email;

    public function render()
    {
        return view('livewire.form-component');
    }

    public function submitForm()
    {
        $this->name;
        $this->email;
    }
}
