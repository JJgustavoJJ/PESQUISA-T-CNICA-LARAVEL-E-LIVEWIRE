<?php

namespace App\Livewire;

use App\Models\Pessoa;
use Livewire\Component;


class PessoaCreate extends Component
{

    public $nome = '';
    public $email = '';
    public $telefone = '';
    public $senha = '';

    protected $rules =[
        'nome'=>'required|string|max:255|min:8|',
        'email'=>'required|string|max:50|unique|',
        'telefone'=>'required|integer|max:11|min:11|unique',
        'senha' => 'required|string|max:50|min:8',

    ];
    
    protected $message = [
        
    'nome.required' => 'nome',
    'nome.min' => 'numero minimo de 8 caracteres',
    'email.required' => 'é necessario um email valido',
    'email.unique' => 'esse email ja està cadastrado',
    'email.max'=>'o email passou do limite de 50 caracteres',
    'telefone.required'=> 'telefone',
    'telefone.unique'=> 'telefone já cadastrado',
    'telefone.max'=> 'São aceitos apenas 11 numeros',
    'senha.required'=> 'senha',
    'senha.min'=> 'a senha deve conter no minimo 8 caracteres',
    
    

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