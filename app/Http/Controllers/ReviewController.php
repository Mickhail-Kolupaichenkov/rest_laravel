<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Review;

class ReviewController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(string $id)
    {
        $book = Book::findOrFail($id);
        $reviews = $book->reviews;
        return response()->json($reviews);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, string $userId)
    {
        $validated = $request->validate([
            'book_id' => 'required|exists:books,id',
            'text' => 'required|string|min:10'
        ]);

        $review = Review::create([
            'user_id' => $userId,
            'book_id' => $validated['book_id'],
            'text' => $validated['text']
        ]);

        return response()->json([
            'message' => 'Отзыв создан',
            'data' => $review
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $userId, string $bookId)
    {
        $review = Review::where('user_id', $userId)
            ->where('book_id', $bookId)
            ->firstOrFail();

        $review->delete();

        return response()->json([
            'message' => 'Отзыв удален'
        ]);
    }
}
