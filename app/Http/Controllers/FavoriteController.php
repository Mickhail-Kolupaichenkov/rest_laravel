<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class FavoriteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, string $userId)
    {
        $validated = $request->validate([
            'book_id' => 'required|exists:books,id'
        ]);

        $user = User::findOrFail($userId);
        $user->favorites()->attach($validated['book_id']);;
        return response()->json([
            'message' => 'Книга добавлена в избранное',
            'data' => [
                'user_id' => $userId,
                'book_id' => $validated['book_id']
            ]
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
        $user = User::findOrFail($userId);
        $user->favorites()->detach($bookId);

        return response()->json([
            'message' => 'Книга удалена из избранного'
        ]);
    }
}
