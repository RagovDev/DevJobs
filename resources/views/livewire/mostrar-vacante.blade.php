<div class="p-10">
    {{-- The whole world belongs to you. --}}
    <div class="mb-5">
        <h3 class="font-bold text-3xl text-gray-800 my-3">
            {{$vacante->titulo}}
        </h3>

        <div class="md:grid md:grid-cols-2 bg-gray-50 p-4 my-10">
            {{-- Empresa --}}
            <p class="font-bold text-sm uppercase text-gray-800 my-3">
                Empresa: 
                <span class="normal-case font-normal">
                    {{$vacante->empresa}}
                </span>
            </p>

            {{-- Ultimo dia --}}
            <p class="font-bold text-sm uppercase text-gray-800 my-3">
                Ultimo dia para postularse: 
                <span class="normal-case font-normal">
                    {{$vacante->ultimo_dia->toFormattedDateString()}}
                </span>
            </p>

            {{--  
            Las siguientes líneas utilizan las funciones de relación definidas en el modelo *Vacante.php*.  
            Se muestra cómo acceder a los valores de `categoria_id` y `salario_id` almacenados en la variable `$vacante`, que representa un registro de la tabla *vacantes*.  

            Es importante destacar que en la consulta no se usa el nombre exacto de las columnas en la base de datos (`categoria_id` y `salario_id`).  
            En su lugar, Laravel gestiona automáticamente la relación y obtiene los valores correspondientes desde las tablas *categorias* y *salarios*, según el identificador almacenado en `$vacante`.  
            --}}

            {{-- Categoria --}}
            <p class="font-bold text-sm uppercase text-gray-800 my-3">
                Categoria: 
                <span class="normal-case font-normal">
                    {{$vacante->categoria->categoria}}
                </span>
            </p>

            {{-- salario --}}
            <p class="font-bold text-sm uppercase text-gray-800 my-3">
                Salario: 
                <span class="normal-case font-normal">
                    {{$vacante->salario->salario}}
                </span>
            </p>
        </div>
    </div>

    <div class="md:grid md:grid-cols-6 gap-4">
        {{-- imagen --}}
        <div class="md:col-span-2">
            <img src="{{ asset('storage/vacantes/'. $vacante->imagen) }}" alt="Imagen Vacante {{ $vacante->titulo }}">
        </div>

        {{-- descripcion --}}
        <div class="md:col-span-4 ">
            <h2 class="text-2xl font-bold mb-5">Descripcion del puesto</h2>
            <p>{{$vacante->descripcion}}</p>
        </div>
    </div>

    @guest
        <div class="mt-5 bg-gray-50 border border-dashed p-5 text-center">
            <p>
                Do you want to apply for this vacancy? <a href="{{route('register')}}" class="font-bold text-indigo-600">Get an account and apply for this and other vacancies.</a>
            </p>
        </div>
    @endguest

    @cannot('create', App\Models\Vacante::class)
        <livewire:postular-vacante :vacante="$vacante" />
    @endcannot

</div>
 