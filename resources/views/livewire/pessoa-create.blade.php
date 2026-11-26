<div class="container">
    <div class="card">
    <form action="" wire:submit>
        <label wire:model class="form-label mb-2">nome</label>
        <input type="text" class="form-control" wire:model>
        
        <label  wire:model class="form-label mb-2">Email address</label>
        <input type="email" class="form-control" wire:model id="exampleFormControlInput" placeholder="name@example.com">
        
        <label for="exampleFormControlInput" wire:model class="form-label mb-2">Email address</label>
        <input type="email" class="form-control" wire:model id="exampleFormControlInput" placeholder="name@example.com">
        <button wire:submit>Enviar</button>
    </form>
    </div>
</div>
