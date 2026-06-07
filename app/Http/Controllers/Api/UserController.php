<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\UserService;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function __construct(
        private UserService $userService
    ) {}

    public function index()
    {
        return response()->json(
            $this->userService->getAllUsers()
        );
    }

    public function show($id)
    {
        return response()->json(
            $this->userService->getUser($id)
        );
    }

    public function store(Request $request)
    {
        return response()->json(
            $this->userService->createUser(
                $request->all()
            ),
            201
        );
    }


    public function update(Request $request, $id)
    {
        return response()->json(
            $this->userService->updateUser(
                $id,
                $request->all()
            )
        );
    }

    public function destroy($id)
    {
        $this->userService->deleteUser($id);

        return response()->json([
            'message' => 'User deleted successfully'
        ]);
    }
}