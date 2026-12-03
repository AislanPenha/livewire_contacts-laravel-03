<div>
   <form action='#' wire:submit="submitForm">
    <input wire:model="name" type='text' name='name' id='name' placeholder="Name">
    <input wire:model="email" type='email' name='email' id='email' placeholder="Email">
    <button type='submit'>Submit</button>
   </form>

   <hr>

   <p>Name: {{ $name }}</p>
   <p>Email: {{ $email }}</p>
</div>
