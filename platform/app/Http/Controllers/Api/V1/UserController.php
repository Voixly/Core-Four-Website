<?php

namespace App\Http\Controllers\Api\V1;

use App\Mail\StaffInviteMail;
use App\Models\User;
use App\Support\SiteSeo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UserController extends ApiController
{
    public function index(): JsonResponse
    {
        return $this->ok(User::query()->orderBy('name')->get(['id', 'name', 'email', 'phone', 'role', 'is_active']));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:40'],
            'role' => ['required', Rule::in(['admin', 'agency', 'owner', 'staff'])],
        ]);

        $user = User::query()->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'role' => $data['role'],
            'password' => Str::password(40),
            'is_active' => true,
        ]);

        return $this->ok([
            'user' => $user->only(['id', 'name', 'email', 'phone', 'role', 'is_active']),
            'invite_sent' => $this->sendInvite($user),
        ], 201);
    }

    public function update(Request $request, User $user): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:40'],
            'role' => ['required', Rule::in(['admin', 'agency', 'owner', 'staff', 'customer'])],
        ]);
        $user->update($data);

        return $this->ok($user->only(['id', 'name', 'email', 'phone', 'role', 'is_active']));
    }

    public function invite(User $user): JsonResponse
    {
        if (! $this->sendInvite($user)) {
            return $this->fail('The invite email did not send.', 502);
        }

        return $this->ok(['invite_sent' => true]);
    }

    public function toggle(User $user): JsonResponse
    {
        $user->update(['is_active' => ! $user->is_active]);

        return $this->ok($user->only(['id', 'name', 'email', 'phone', 'role', 'is_active']));
    }

    public function destroy(Request $request, User $user): JsonResponse
    {
        $request->validate(['confirm_word' => ['required', 'in:DELETE']]);
        $name = $user->name;
        $user->delete();

        return $this->ok(['deleted' => $name]);
    }

    private function sendInvite(User $user): bool
    {
        try {
            $token = Password::broker()->createToken($user);
            $path = route('password.reset', [
                'token' => $token,
                'email' => $user->email,
            ], false);
            Mail::to($user->email)->send(new StaffInviteMail($user, SiteSeo::origin().$path));
        } catch (\Throwable) {
            return false;
        }

        return true;
    }
}
