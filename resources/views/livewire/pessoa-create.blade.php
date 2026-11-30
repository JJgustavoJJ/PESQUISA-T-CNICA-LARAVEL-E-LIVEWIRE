<div class="container">
    <div class="card">
    <form action="" wire:submit>
        <label wire:model class="form-label mb-2">nome</label>
        <input type="text" class="form-control" placeholder="joãozinho" wire:model.live.blur="nome">
         @error('nome') <span>{{ $message }}</span> @enderror
        <label  wire:model class="form-label mb-2">Email address</label>
        <input type="email" class="form-control" wire:model.live.blur='email'  placeholder="name@example.com">
         @error('email') <span>{{ $message }}</span> @enderror
        <label  wire:model class="form-label mb-2">telefone</label>
        <input type="integer" class="form-control" placeholder="(18)000-000-000" wire:model.live.blur='telefone' placeholder="">
        @error('telefone') <span>{{ $message }}</span> @enderror
        <label  wire:model class="form-label mb-2">senha</label>
        <input type="password" class="form-control" wire:model.live.blur='senha' placeholder="">
        @error('senha') <span>{{ $message }}</span> @enderror
        <button wire:submit>Enviar</a></button>
    </form>
    </div>
</div>
