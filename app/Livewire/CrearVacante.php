<?php

namespace App\Livewire;

use App\Models\Salario;
use App\Models\Vacante;
use Livewire\Component;
use App\Models\Categoria;
use Livewire\Features\SupportFileUploads\WithFileUploads;

class CrearVacante extends Component
{
    public $titulo;
    public $salario;
    public $categoria;
    public $empresa;
    public $ultimo_dia;
    public $descripcion;
    public $imagen;
    
    use WithFileUploads;

    protected $rules =[
        'titulo' => 'required|string',
        'salario' => 'required',
        'categoria' => 'required',
        'empresa' => 'required',
        'ultimo_dia' => 'required',
        'descripcion' => 'required',
        'imagen' => 'required|image|max:1024',
    ];

    public function crearVacante(){
        $datos = $this->validate();
        
        //Almacenar la imagen
        // La siguiente función define la ubicación donde se guardará el archivo.
        // En Laravel, no se define una ruta específica para guardar o mostrar el archivo directamente.
        // Sin embargo, es importante almacenarlo correctamente, ya que para visualizarlo es necesario crear un enlace simbólico.
        // Si el archivo no se guarda en la ubicación adecuada, no podrá ser accesible.
        // La siguiente función especifica la carpeta donde se guardará el archivo, en este caso, "vacantes".
        // Si la carpeta no existe, Laravel la creará automáticamente.
        // Además, se utiliza el disco configurado en el archivo "filesystems.php",
        // donde por defecto Laravel define la ruta de almacenamiento en "storage/app/public".
        $imagen = $this->imagen->store('vacantes', 'public');

        //Se hace lo siguiente para que se gaurde solo e nombre de la imagen y no la ruta de la carpeta
        $datos['image'] = str_replace('vacantes/', '', $imagen);

        // dd($nombre_imagen);

        //Crear vacante
        Vacante::create([
            'titulo' => $datos['titulo'],
            'salario_id' => $datos['salario'],
            'categoria_id' => $datos['categoria'],
            'empresa' => $datos['empresa'],
            'ultimo_dia' => $datos['ultimo_dia'],
            'descripcion' => $datos['descripcion'],
            'imagen' => $datos['image'],
            'user_id' => auth()->user()->id,  //en el video usaron auth()-user()->id, pero aca no sirve
        ]);

        //Crear mensaje
        session()->flash('mensaje','The vacancy was published correctly');

        //Redireccionar al usuario
        // return redirect()->route('vacantes.index');
        $this->redirectRoute('vacantes.index');

    } 
    
    public function render()
    {
        //consultar BD
        $salarios = Salario::all();
        $categorias = Categoria::all();

        return view('livewire.crear-vacante',[
            'salarios' => $salarios,
            'categorias' => $categorias
        ]);
    }
}
