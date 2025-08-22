<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\On;

use App\Models\Persona;

class GestionarPersonas extends Component
{

    public $personas;
    public $delete_id;

    public function mount(){
        $this->personas = Persona::all();
    }

    //
    public function deleteConfirmation($Id)
    {
        $this->delete_id = $Id;
        $this->dispatch('show-delete-confirmation');
    }
    //
    #[On('deleteConfirmed')]
    public function destroy()
    {
        $persona = Persona::find($this->delete_id);
        $persona->delete();
        $this->dispatch('delete-register');  

    }

    #[On('reload-page')]
    public function reload()
    {
        $this->redirect('#');
    }

    public function render()
    {
        return view('livewire.gestionar-personas');
    }
}
