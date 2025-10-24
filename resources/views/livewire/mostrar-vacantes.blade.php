<div>
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">

        {{-- El siguiente '@forelse', es una directiva exclusiva de laravel.
        Esta directiva, es la mezcla de un '@foreach' y un '@if'. En una sola linea.
        El siguiente codigo es equivalente a:
            @if ()
                @foreach ( as )
                    
                @endforeach
            @else
            
            @endif 
        --}}
    
        @forelse ($vacantes as $vacante)        
            <div class="p-6 bg-white border-b border-gray-200 md:flex md:justify-between md:items-center">
                <div class="space-y-3">
                    {{-- titulo --}}
                    <a href="{{route('vacantes.show',$vacante->id)}}" class="text-xl font-bold">
                        {{$vacante->titulo}}
                    </a>
    
                    {{-- empresa --}}
                    <p class="text-sm text-gray-600 font-bold">{{$vacante->empresa}}</p>
    
                    {{-- fecha --}}
                    <p class="text-gray-500 text-sm">Ultimo dia: {{$vacante->ultimo_dia->format('d/m/Y')}}</p>                
                </div>
    
                {{-- botones --}}
                <div class="flex flex-col md:flex-row items-stretch gap-3 mt-5 md:mt-0">

                    <a href="{{route('candidatos.index',$vacante)}}" class="bg-slate-800 py-2 px-4 rounded-lg text-white text-xs font-bold uppercase text-center">{{$vacante->candidatos->count()}} Candidatos</a>

                    {{-- En la ruta colocada a continuacion se le pasa, el nombre de la ruta del archivo web.php a usar y luego, la variable que solicita esa ruta. Importante notar que usa la variable 'vacante', definida en el forelse --}}
                    <a href="{{route('vacantes.edit', $vacante->id)}}" class="bg-blue-800 py-2 px-4 rounded-lg text-white text-xs font-bold uppercase text-center">Editar</a>

                    <button wire:click="$dispatch('mostrarAlerta', {{$vacante->id}})" 
                        class="bg-red-600 py-2 px-4 rounded-lg text-white text-xs font-bold uppercase text-center">Eliminar
                    </button>
                
 
                </div>
    
            </div>
            
        @empty
            <p class="p-3 text-center text-sm text-gray-600">No hay vacantes por mostrar</p>
        @endforelse
    
    </div>
    
    {{-- Paginacion, se hace gracias a la manera como se consulta la informacion en el controlador MostrarVacantes.php --}}
    <div class="mt-10">
        {{$vacantes->links()}}
    </div>
</div>

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        Livewire.on('mostrarAlerta',vacanteID=>{
           
            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, delete it!"
            }).then((result) => {
            if (result.isConfirmed) {
                //eliminar la vacante.
                Livewire.dispatch('eliminarVacante', {vacante: vacanteID});

                Swal.fire({
                title: "Deleted!",
                text: "Your file has been deleted.",
                icon: "success"
                });
            }
            });
        })
        
    </script>
@endpush



