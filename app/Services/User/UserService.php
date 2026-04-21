<?php
namespace App\Services\User;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class UserService
{
    public function getUsers($request)
    {
        return User::query()
            ->when($request->search, function ($q) use ($request) {
                $q->where(function ($query) use ($request) {
                    $query->where('name', 'like', "%{$request->search}%")
                        ->orWhere('email', 'like', "%{$request->search}%");
                });
            })
            ->latest()
            ->paginate(10);
    }

    public function createUser(array $data)
    {
        return DB::transaction(function () use ($data) {

            $user = User::create([
                'name' => $data['name'],
                'email' => strtolower($data['email']),
                'password' => Hash::make($data['password'])
            ]);

            Log::info('Admin created user', [
                'admin_id' => auth()->id(),
                'user_id' => $user->id
            ]);

            return $user;
        });
    }

    public function getUserById($id)
    {
        return User::findOrFail($id);
    }

    public function updateUser($id, array $data)
    {
        return DB::transaction(function () use ($id, $data) {

            $user = User::findOrFail($id);

            $user->update([
                'name' => $data['name'],
              //  'email' => strtolower($data['email'])
            ]);

            return $user;
        });
    }

    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
    }

    public function toggleStatus($id)
    {
        $user = User::findOrFail($id);

        $user->update([
            'is_active' => !$user->is_active
        ]);

        return $user;
    }

    // USER SELF METHODS

    public function updateProfile($user, $request)
    {
        return DB::transaction(function () use ($user, $request) {

            $data = ['name' => $request->name];

            if ($request->hasFile('avatar')) {
                $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
            }

            $user->update($data);

            return $user;
        });
    }

    public function changePassword($user, $data)
    {
        if (!Hash::check($data['current_password'], $user->password)) {
            throw new \Exception('Incorrect current password');
        }

        DB::transaction(function () use ($user, $data) {

            $user->update([
                'password' => Hash::make($data['password'])
            ]);

            $user->tokens()->delete();

            Log::info('User password changed', [
                'user_id' => $user->id
            ]);
        });
    }
}