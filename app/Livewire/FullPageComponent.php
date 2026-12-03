<?php

namespace App\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

class FullPageComponent extends Component
{
    public int $number1, $number2, $sum_result;

    public function mount(int $number1, int $number2) {
        $this->number1 = $number1;
        $this->number2 = $number2;
        $this->sum_result = $number1 + $number2;
        
    }
    // #[Layout('components.layouts.new-layout')]
    #[Title('Full Page Layout')]
    public function render()
    {
        return view('livewire.full-page-component');
    }


}
