<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Notificaciones') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{-- {{ __("You're logged in!") }} --}}
                    
                    <h1 class="text-2xl font-bold text-center my-10">Mis notificaciones</h1>

                    <div class="divide-y divide-gray-200">
                        @forelse ($notificaciones as  $notificacion)
                            <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-3 p-5 mt-5 md:mt-0">
                                <div>
                                    <p>Tiene un nuevo candidato en:
                                        <span class="font-bold">
                                            {{$notificacion->data['nombre_vacante']}}
                                        </span>
                                    </p>
                                    <p>
                                        <span class="font-bold">
                                            {{$notificacion->created_at->diffForHumans()}}
                                        </span>
                                    </p>
                                </div>
                                <div>
                                    <a href="{{route('candidatos.index', $notificacion->data['id_vacante'])}}" role="button" class="bg-blue-800 py-2 px-4 rounded-lg text-white text-xs font-bold uppercase text-center">
                                        Ver Candidatos
                                    </a>                            
                                </div>                            
                            </div>
                        @empty
                            <p class='text-center text-gray-600'>No Hay Notificaciones Nuevas</p>
                        @endforelse
                    </div>                  
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
