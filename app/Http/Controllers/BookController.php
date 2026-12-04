<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Books;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

use App\Policies\BookPolicy;

use Illuminate\Support\Facades\Gate;

class BookController extends Controller implements HasMiddleware
{
    public static function middleware() {
        return [
            new Middleware('auth:sanctum', except:['index', 'show'])
        ];
    }

    public function index()
    {
        return Books::latest()->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'released_at' => 'required',
        ]);

        $book = $request->user()->books()->create($validated);

        return response()->json([
            'title' => $book->title,
            'author' => $book->author,
            'released_at' => $book->released_at,
        ]);
    }

    public function show(/*string $id*/ Books $book)
    {
        return $book;
    }

    public function update(Request $request, /*string $id*/ Books $book)
    {
        Gate::authorize('modify', $book);
    
        $book->update($request->validate([
            'title' => 'sometimes|string|max:255',
            'author' => 'sometimes|string|max:255',
            'released_at' => 'sometimes',
        ]));

        return $book;
    }

    public function destroy(/* string $id */ Books $book)
    {
         Gate::authorize('modify', $book);
    
        $book->delete();

        return response()->noContent();
    }
}
