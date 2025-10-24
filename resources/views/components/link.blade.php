<div>
    <!-- I begin to speak only when I am certain what I will say is not better left unsaid. - Cato the Younger -->
    @php
        $classes = "underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
    @endphp

    {{-- Asigna las variables $classes al atributo html class. Esto se hace para poder asignarle un href especifico desde la vista login.blade.php.
    Este merge me permite crear ya asginar cosas personalizadas desde el logic.blade.php al componente link.blade.php --}}
    <a {{$attributes->merge(['class'=>$classes])}}>
        {{ $slot }}
    </a>
</div>