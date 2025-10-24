<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\Vacante;
use App\Models\User;

class VacantePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        // return false;
        // Este policy se crea para evitar que los usuario con el rol 'developer' puedan ver las views del usuario con rol 'recruiter'
        return $user->rol === 2;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Vacante $vacante): bool
    {
        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        // Este policy se crea para evitar que los usuario con el rol 'developer' puedan ver las paginas del usuario con rol 'recruiter'
        return $user->rol === 2;
        return false;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Vacante $vacante): bool
    {
        // return false;
        //Esta policy se crea para evitar que un usuario reclutador no actualice las vacantes de otro usuario con el mismo rol.
        return $user->id === $vacante->user_id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Vacante $vacante): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Vacante $vacante): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Vacante $vacante): bool
    {
        return false;
    }
}
