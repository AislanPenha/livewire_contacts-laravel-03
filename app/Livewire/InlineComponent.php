<?php

namespace App\Livewire;

use Livewire\Component;

class InlineComponent extends Component
{
    public string $valor, $valor_php;
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }
    
    public function mount(string $value, string $php_value)
    {
        $this->valor = $value; 
        $this->valor_php = $php_value;
    }
    
    public function render()
    {
        return <<<'HTML'
        <div>
            <p class="text-blue-300 text-2xl">Conteúdo com componente inline</p>
            <p class="text-amber-300">Variável value: <strong>{{ $valor }}</strong></p>
            <p class="text-amber-300">Variável php_value: <strong>{{ $valor_php }}</strong></p>
        </div>
        HTML;
    }

}
