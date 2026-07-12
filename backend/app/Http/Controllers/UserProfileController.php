<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateProfileRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class UserProfileController extends Controller
{
    use AuthorizesRequests;

    public function show(User $user)
    {
        return new UserResource($user->load('interests'));
    }

    public function update(UpdateProfileRequest $request, User $user)
    {
        $this->authorize('update', $user);

        $user->update($request->safe()->except('interest_ids'));

        if ($request->has('interest_ids')) {
            $user->interests()->sync($request->input('interest_ids'));
        }

        return new UserResource($user->fresh('interests'));
    }

    public function destroy(User $user)
    {
        $this->authorize('delete', $user);
        $user->delete();
        return response()->noContent();
    }
}
