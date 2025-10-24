<div class="md:w-1/2">
    <form action="" class="space-y-5" wire:submit.prevent='editarVacante'>

        {{-- ----------------------------------------------------- --}}
        {{-- Esta es otra forma de procesar los errores en el formulario usando la validacion con live wire.--}}
        {{-- En este caso se crea un compponente con live wire, se define una variable en el componente y se envian los mensajes al componente de forma dinamica usando los dos puntos :  --}}
        {{-- En este caso se hizo solo la de la input de titulo, pero puede hacerse con todas las inputs.  --}}
        @error('titulo')
            <livewire:mostrar-alerta :message="$message"/>
        @enderror

        {{-- ----------------------------------------------------- --}}


        <!-- Titulo vacante -->
        <div>
            <x-input-label for="titulo" :value="__('Titulo vacante')" />
            <x-text-input wire:model="titulo" id="titulo" class="block mt-1 w-full" type="text"  :value="old('titulo')" autocomplete="username" placeholder="Titulo vacante"/>
            <x-input-error :messages="$errors->get('titulo')" class="mt-2" />
        </div>

        <!-- Salario mensual -->
        <div>
            <x-input-label for="salario" :value="__('Salario mensual')" />
            <select wire:model="salario" id="salario" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full">
                {{-- Estas se imprimiran desde BD --}}
                <option value="">-- Seleccione --</option>
                @foreach ($salarios as $salario)
                    <option value="{{$salario->id}}">{{$salario->salario}}</option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('salario')" class="mt-2" />
        </div>

        <!-- Categoria -->
        <div>
            <x-input-label for="categoria" :value="__('Categoria')" />
            <select wire:model="categoria" id="categoria" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full">
                {{-- Estas se imprimiran desde BD --}}
                <option value="">-- Seleccione --</option>
                @foreach ($categorias as $categoria)
                    <option value="{{$categoria->id}}">{{$categoria->categoria}}</option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('categoria')" class="mt-2" />
        </div>

        <!-- Empresa -->
        <div>
            <x-input-label for="empresa" :value="__('Empresa')" />
            <x-text-input wire:model="empresa" id="empresa" class="block mt-1 w-full" type="text"  :value="old('empresa')" autocomplete="username" placeholder="Empresa: ej. Netflix, Uber, Shopify"/>
            <x-input-error :messages="$errors->get('empresa')" class="mt-2" />
        </div>

        <!-- Ultimo dia para postularse -->
        <div>
            <x-input-label for="ultimo_dia" :value="__('Ultimo dia para postularse')" />
            <x-text-input wire:model="ultimo_dia" id="ultimo_dia" class="block mt-1 w-full" type="date"  :value="old('ultimo_dia')" autocomplete="username"/>
            <x-input-error :messages="$errors->get('ultimo_dia')" class="mt-2" />
        </div>

          <!-- Descripcion puesto -->
          <div>
            <x-input-label for="descripcion" :value="__('Descripcion puesto')" />
            <textarea wire:model="descripcion" id="descripcion" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full h-72"  placeholder="Descripcion general del puesto"></textarea>
            <x-input-error :messages="$errors->get('empresa')" class="mt-2" />
        </div>

        <!-- Imagen -->
        <div>
            <x-input-label for="imagen" :value="__('Imagen')" />
            <x-text-input wire:model="imagen_nueva" id="imagen" class="block mt-1 w-full" type="file"  autocomplete="username" accept="image/*"/>

            <div class="my-5 w-56">
                <x-input-label :value="__('Imagen actual')" />
                <img src="{{ asset('storage/vacantes/'.$imagen) }}" alt="Imagen Vacante {{ $titulo }}">
            </div>

            <div class="my-5 w-56">
                @if($imagen_nueva)
                    New image:
                    <img src="{{$imagen_nueva->temporaryUrl()}}" alt="">
                @endif
            </div>

            <x-input-error :messages="$errors->get('imagen_nueva')" class="mt-2" />
        </div>

        <x-primary-button class="w-full justify-center">
            {{ __('Guardar cambios') }}
        </x-primary-button>
    </form>
</div>
