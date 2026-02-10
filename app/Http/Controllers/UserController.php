<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Osszes felhasznalo listazasa
     */
    public function index(): JsonResponse
    {
        $users = User::all();
        return response()->json($users);
    }

    /**
     * Felhasznalo frissitese (nev, role)
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|required|string|min:3|max:255',
            'role' => ['sometimes', 'required', Rule::in(['USER', 'EDITOR', 'ADMIN'])],
        ]);

        $user->update($validated);

        return response()->json($user);
    }
}
