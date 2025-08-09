<?php

namespace App\Livewire;

use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Todo List')]

class Todolist extends Component
{
    public $todos = [];
    public $todo = '';

    public function addTodo()
    {
        if($this->todo !== '' && $this->todo){
            $this->todos[] = ['text' => $this->todo, 'completed' => false];
            $this->reset('todo');
        }else{
            return;
        }
    }

    public function deleteTodo($index)
    {
        unset($this->todos[$index]);
        $this->todos = array_values($this->todos);
    }

    public function toggleComplete($index)
    {
        $this->todos[$index]['completed'] = !$this->todos[$index]['completed'];
    }

    public function render()
    {
        return view('livewire.todolist');
    }
}
