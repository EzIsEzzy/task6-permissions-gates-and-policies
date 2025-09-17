<?php

namespace App\Policies;

use App\Models\Blog;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class BlogPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user, Blog $blog): bool
    {
        return $user->can('blogs-read') || $user->id === $blog->user_id;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Blog $blog)
    {
        return $user->can('blogs-view') || $user->id === $blog->user_id;
    }

    /**
     * Determine if the user can create blogs.
     */
    public function create(User $user)
    {
        return $user->can('blogs-create');
    }

    /**
     * Determine if the user can update the blog.
     */
    public function update(User $user, Blog $blog)
    {
        return $user->can('blogs-update') && $user->id === $blog->user_id;
    }

    /**
     * Determine if the user can delete the blog.
     */
    public function delete(User $user, Blog $blog)
    {
        return $user->can('blogs-delete') && $user->id === $blog->user_id;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Blog $blog): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Blog $blog): bool
    {
        return false;
    }
}
