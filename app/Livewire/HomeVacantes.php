<?php

namespace App\Livewire;

use App\Models\Vacante;
use Livewire\Component;

class HomeVacantes extends Component
{
    public $termino;
    public $salario;
    public $categoria;

    // Este listener escucha la invocacion desde el archivo filtrarVacantes.php. Que es el que trae la informacion del buscador. Y se trae aca para que pueda ser renderizada.
    // Luego se ejecuta la funcion Buscar
    protected $listeners = [
        'terminosBusqueda' => 'buscar'
    ];

    public function buscar($termino, $categoria, $salario){
        $this->termino = $termino;
        $this->categoria = $categoria;
        $this->salario = $salario;
    }

    public function render()
    {    
        //---------------------------------------------------------------------------------------------------------    
        // when($this->termino, function($query) { ... }) es una forma elegante de aplicar una condición solo si $this->termino tiene un valor.        
        // Si $this->termino es null o vacío, la consulta se ejecuta sin aplicar el filtro.        
        // Si tiene un valor, se ejecuta la función de callback.
        //---------------------------------------------------------------------------------------------------------
        // Dentro del callback, se aplica where('titulo', 'LIKE', "%" . $this->termino . "%").        
        // Esto busca registros en la tabla vacantes donde la columna titulo contenga el valor de $this->termino, usando LIKE para búsqueda parcial.        
        // Los % antes y después de $this->termino hacen que se busquen coincidencias en cualquier parte del titulo.
        //---------------------------------------------------------------------------------------------------------
        $vacantes = Vacante::when($this->termino, function($query){
            $query->where('titulo', 'LIKE', "%" . $this->termino . "%");
        })->when($this->termino, function($query){
            $query->orWhere('empresa', 'LIKE', "%" . $this->termino . "%");
        })->when($this->categoria, function($query){
            $query->where('categoria_id',$this->categoria);
        })->when($this->salario, function($query){
            $query->where('salario_id',$this->salario);
        })->paginate(10);

        return view('livewire.home-vacantes', [
            'vacantes' => $vacantes
        ]);
    }
}
 