<?php

namespace App\Policies;

use App\Models\Document;
use App\Models\User;

class DocumentPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true; // Everyone can see *some* documents (filtered by scope)
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Document $document): bool
    {
        return $user->isSuperuser() || $document->user_id == $user->id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return true; // All authenticated users can upload
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Document $document): bool
    {
        return $user->isSuperuser() || $document->user_id == $user->id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Document $document): bool
    {
        return $user->isSuperuser() || $document->user_id == $user->id;
    }

    /**
     * Determine whether the user can sign the document.
     */
    public function sign(User $user, Document $document): bool
    {
        // Only owner can sign their document
        // Superuser can technically sign, but business logic usually implies 
        // the person whose NIK is used signs it.
        // For now, let's restrict signing to the owner or superuser (if superuser owns it).
        return $document->user_id == $user->id;
    }
}
