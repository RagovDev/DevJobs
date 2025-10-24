<?php

namespace App\Livewire;

use App\Models\User;
use App\Models\Salario;
use App\Models\Vacante;
use Livewire\Component;
use App\Models\Categoria;

class MostrarEstadisticas extends Component
{
    public function render()
    {
        $totalVacantes = Vacante::count();
        $totalCategorias = Categoria::Count();
        $totalUsuarios = User::Count();
        $totalDevelopper = User::where('rol', '2')->count();
        $totalRecruiter = User::where('rol', '1')->count();

        return view('livewire.mostrar-estadisticas', [
            'totalVacantes' => $totalVacantes,
            'totalCategorias' => $totalCategorias,
            'totalUsuarios' => $totalUsuarios,
            'totalDevelopper' => $totalDevelopper,
            'totalRecruiter' => $totalRecruiter
        ]);
    }
}
