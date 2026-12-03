<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Books;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Books::latest()->get();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'released_at' => 'required',
        ]);

        $book = Books::create($validated);

        return response()->json([
            'title' => $book->title,
            'author' => $book->author,
            'released_at' => $book->released_at,
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(/*string $id*/ Books $book)
    {
        return $book;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, /*string $id*/ Books $book)
    {
        $book->update($request->validate([
            'title' => 'sometimes|string|max:255',
            'author' => 'sometimes|string|max:255',
            'released_at' => 'sometimes',
        ]));

        return $book;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(/* string $id */ Books $book)
    {
        $book->delete();

        return response()->noContent();
    }
}
