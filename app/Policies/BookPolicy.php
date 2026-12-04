<?php

namespace App\Policies;

use App\Policies\BookPolicy;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Model;

use App\Models\Books;
use App\Models\User;
use Illuminate\Auth\Access\Response;

use Illuminate\Support\Facades\Gate;

class BookPolicy {
    public function modify (User $user, Books $book): Response 
    {
        return $user->id === $book->user_id
            ? Response::allow()
            : Response::deny("You didnt write this book!");
    }
}