<?php
namespace App\Http\Controllers\API\Admin;

use App\Http\Controllers\API\BaseController;
use App\Http\Requests\Admin\UserStoreRequest;
use App\Http\Requests\Admin\UserUpdateRequest;
use App\Services\User\UserService;
use Illuminate\Http\Request;

class AdminUserController extends BaseController
{
    protected $service;

    public function __construct(UserService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $users = $this->service->getUsers($request);

        return $this->success($users, 'Users fetched');
    }

    public function store(UserStoreRequest $request)
    {
        $user = $this->service->createUser($request->validated());

        return $this->success($user, 'User created');
    }

    public function show($id)
    {
        $user = $this->service->getUserById($id);

        return $this->success($user, 'User details');
    }

    public function update(UserUpdateRequest $request, $id)
    {
        $user = $this->service->updateUser($id, $request->validated());

        return $this->success($user, 'User updated');
    }

    public function destroy($id)
    {
        $this->service->deleteUser($id);

        return $this->success(null, 'User deleted');
    }

    public function toggleStatus($id)
    {
        $user = $this->service->toggleStatus($id);

        return $this->success($user, 'User status updated');
    }
}