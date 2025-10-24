<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class NotificacionController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        // Con el siguiente comando laravel ya sabe cuales son los ids de los usuarios que tienen notificaciones y por tanto el mostrara las notificaciones pendientes los usuarios correspondientes (Busca el id de susuario en la tabal notificaiones en la columna notifiable_id)
        $notificaciones = Auth::user()->unreadNotifications;

        // Limpiar notificaciones
        Auth::user()->unreadNotifications->markAsRead();
        
        return view('notificaciones.index', [
            'notificaciones' => $notificaciones
        ]);
    }
}
