<?php

namespace App\Livewire\Produto;

use Livewire\Component;

class ProdutoCreate extends Component
{
    public function render()
    {
    public $nome;
    public $descricao;
    public $preco;
    public $quantidade;
    public $quantidade_minima;



    protected $rules = [

        'nome' => 'required|string|max:255',
        'descricao' => 'required|',
        'preco' => 'required|',
        'quantidade' => 'required',
        'quantidade_minima,' => 'required|',
       
        
    ];

    protected $messages = [
        'nome.required' => 'O nome é obrigatório.',
        'descricao.required' => 'A descricao é obrigatório.',
        'preco.required' => 'O preco é obrigatório',
        'quantidade.required' => 'A quantidade deve ser informada.',
        'quantidade_minima.required' => 'A qunatidade deve ser obrigatória',
        
        
    ];

    public function store()
    {
        $this->validate();
        $user = User::create([
            'email' => $this->email,
            'password' => $this->password,
            'user_type' => 'Aluno',
        ]);

        Aluno::create([
            'nome' => $this->nome,
            'cpf' => $this->cpf,
            'matricula' => $this->matricula,
            'serie_atual' => $this->serie_atual,
            'user_id' => $user->id
        ]);

        session()->flash('message', 'Aluno cadastrado com sucesso!');
        redirect()->route('produtos.index');
    }



        return view('livewire.produto.produto-create');
    }
}
