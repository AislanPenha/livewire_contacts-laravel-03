<x-layouts.main-layout>
    <div class="w-300">
        <h2 class="text-2xl font-bold">CLIENTES:</h2>

        <hr>

        <p class="mt-2">Lista de clientes</p>

        @foreach ($clients as $client)
            @livewire('client-component', ['client' => $client], key($client['id']))

        @endforeach
    </div>
</x-layouts.main-layout>