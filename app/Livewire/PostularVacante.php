<?php

namespace App\Livewire;

use App\Models\Vacante;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use App\Notifications\NuevoCandidato;
use Livewire\Features\SupportFileUploads\WithFileUploads;

class PostularVacante extends Component
{
    // Creamos la variable a recibir, segun el wire:model del input del formulario
    public $cv;
    public $vacante;

    // La siguiente linea debe usarse para que laravel habilite la carga de archivos.
    use WithFileUploads;

    // Reglas de validacion.
    protected $rules=[
        'cv'=> 'required|mimes:pdf'
    ];

    public function mount(Vacante $vacante){
        $this->vacante = $vacante;
    }

    // Funcion usada para validar el formulario, relacionada en el wire:submit.prevent
    public function postularme(){
        $datos = $this->validate();

        // Almacenar CV en el disco 
        $cv = $this->cv->store('cv', 'public');

        //Se hace lo siguiente para que se gaurde solo e nombre del pdf y no la ruta de la carpeta
        $datos['cv'] = str_replace('cv/', '', $cv);

        // Crear candidato a la vacante
        $this->vacante->candidatos()->create([
            'user_id' => Auth::user()->id,  //auth()->user()->id (laravel 9 y 10)
            'cv' => $datos['cv'],
        ]);


        // Crear notificacion y enviar email.
        $this->vacante->reclutador->notify(new NuevoCandidato($this->vacante->id, $this->vacante->titulo, Auth::user()->id)); //auth()->user()->id (laravel 9 y 10)

        // Mostrar al usuario un mensaje de que todo se envio correctamente.
        session()->flash('mensaje', 'Your information was sent correctly. Good luck.');
        return redirect()->back();

    }

    public function render()
    {
        return view('livewire.postular-vacante');
    }
}
 