<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class UsersController extends Controller
{
    public function index()
    {
        $users = User::all();
        return response()->json($users);
    }
    public function store(Request $request)
    {
        Log::info($request->all());
        $user = User::create($request->all());
        return response()->json($user, 201);
    }
    public function show($id)
    {
        $user = User::find($id);
        return response()->json($user);
    }
    public function update(Request $request, $id)
    {
        $user = User::find($id);
        $user->update($request->all());
        return response()->json($user);
    }
    public function destroy($id)
    {
        Log::info("Deleting user with id: " . $id);
        $user = User::find($id);
        $user->delete();
        return response()->json(null, 204);
    }
}
