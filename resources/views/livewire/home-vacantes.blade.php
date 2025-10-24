<div>
    <livewire:filtrar-vacantes />
    
    <div class="py-12">
        <div class="max-w-7xl mx-auto">
            <h3 class="font-extrabold text-4xl text-gray-700 mb-12">Nuestras Vacantes Disponibles</h3>

            <div class="bg-white shadow-sm rounded-lg p-6 divide-y divide-gray-200">
                @forelse ($vacantes as $vacante)
                    <div class="md:flex md:justify-between md:items-center py-5">
                        <div class="md:flex-1">
                            {{-- Nombre vacante --}}
                            <a href="{{ route('vacantes.show', $vacante->id) }}" 
                               class="text-2xl font-extrabold text-gray-600 hover:text-gray-800"
                               aria-label="Ver detalles de {{ $vacante->titulo }}">
                                {{ $vacante->titulo }}
                            </a>

                            {{-- Empresa --}}
                            <p class="text-base text-gray-600 mb-1">{{ $vacante->empresa }}</p>

                            {{-- categoria --}}
                            <p class="text-gray-600 mb-1">{{ $vacante->categoria->categoria }}</p>

                            {{-- salario --}}
                            <p class="text-base text-gray-600 mb-1">{{ $vacante->salario->salario }}</p>

                            {{-- Ultimo dia --}}
                            <p class="font-bold text-xs text-gray-600 mb-3">
                                Ultimo dia para postularse: 
                                <span class="font-normal">
                                    {{ $vacante->ultimo_dia->format('d/m/Y') }}
                                </span> 
                            </p>
                        </div>

                        <div class="mt-5 md:mt-0">
                            {{-- Link para ver la vacante --}}
                            <a href="{{ route('vacantes.show', $vacante->id) }}" 
                               class="bg-blue-800 hover:bg-blue-900 py-2 px-4 rounded-lg text-white text-xs font-bold uppercase text-center block"
                               aria-label="Ver vacante {{ $vacante->titulo }}">
                                Ver Vacante
                            </a>
                        </div>
                    </div>
                @empty
                    <p class="p-3 text-center text-sm text-gray-600">No hay vacantes aún</p>
                @endforelse
            </div>
        </div>
    </div>    
</div>

 