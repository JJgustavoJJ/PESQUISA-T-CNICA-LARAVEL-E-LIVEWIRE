<?php

namespace App\Livewire;

use App\Models\Pessoa;
use Livewire\Attributes\Validate;
use Livewire\Component;
use App\Models\Post;
use Ramsey\Uuid\Type\Integer;

class PessoaCreate extends Component
{

    public $nome = '';
    public $email = '';
    public $telefone = '';
    public $senha = '';

    protected $rules =[
        'nome'=>'required|string|max:255|',
        'email'=>'required|string|max:50|',
        'telefone'=>'required|integer|max:11',
        'senha' => 'required|string|max:50',

    ];
    
    protected $messages = [

    ];

      public function updated($property)
    {
        $this->validateOnly($property);
    }
    
    public function store(){
     $dados = $this->validate();
     Pessoa::create($dados);

        session()->flash('message', 'Pessoa cadastrada com sucesso!');

        $this->reset();

        $this->resetValidation();

         session()->flash('success', 'Cadastrado');
        return redirect()->route('');
    }
    
public function render()
    {
        return view('livewire.pessoa-create');
    }

}