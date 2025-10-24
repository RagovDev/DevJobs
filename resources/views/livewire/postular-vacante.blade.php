<div class="bg-gray-100 p-5 mt-10 flex flex-col justify-center items-center">
    {{-- The best athlete wants his opponent at his best. --}}
    <h3 class="text-center text-2xl font-bold my-4">Postular a esta vacante</h3>

    @if(session()->has('mensaje'))
        <p class="uppercase border border-green-600 bg-green-100 text-green-600 font-bold p-2 my-5 text-sm rounded-lg">
            {{session('mensaje')}}
        </p>
    @else
        <form wire:submit.prevent='postularme' class="w-96 mt-5" action="">
            {{-- CV en pdf --}}
            <div class="mb-4">           
                <x-input-label for="cv" :value="__('Curriculum o Hoja de vida')" />
                <x-text-input wire:model="cv" id="cv" class="block mt-1 w-full" type="file"  accept=".pdf"/>
                <x-input-error :messages="$errors->get('cv')" class="mt-2" />
            </div>

            <x-primary-button class="my-5 w-full justify-center">
                {{ __('Postularme') }}
            </x-primary-button>
        </form>
    @endif    
</div>
