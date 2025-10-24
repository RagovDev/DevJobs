<div class="max-w-7xl mx-auto sm:px-6 lg:px-8 pt-12">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @php
            $stats = [
                'Vacantes disponibles' => $totalVacantes,
                'Categorías disponibles' => $totalCategorias,
                'Usuarios registrados' => $totalUsuarios,
                'Developers disponibles' => $totalDevelopper,
                'Recruiters disponibles' => $totalRecruiter,
            ];
        @endphp

        @foreach ($stats as $label => $value)
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 font-semibold text-lg text-center">
                    <p>{{ $label }}</p>
                    <p class="text-blue-600 text-2xl font-bold">{{ $value }}</p>
                </div>
            </div>
        @endforeach
    </div>
</div>
