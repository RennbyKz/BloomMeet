<?php

namespace App\Http\Controllers;

use App\Http\Resources\MatchResource;
use App\Http\Resources\UserResource;
use App\Models\MatchModel;
use App\Models\User;
use Illuminate\Http\Request;

class MatchController extends Controller
{
    public function suggestions(Request $request)
    {
        $user = $request->user();

        if ($user->cluster_id === null || $user->cluster_id === -1) {
            return UserResource::collection(collect());
        }

        $alreadySeen = MatchModel::where('user_one_id', $user->id)
            ->orWhere('user_two_id', $user->id)
            ->get()
            ->flatMap(fn ($m) => [$m->user_one_id, $m->user_two_id])
            ->unique();

        $candidates = User::where('cluster_id', $user->cluster_id)
            ->where('id', '!=', $user->id)
            ->whereNotIn('id', $alreadySeen)
            ->with('interests')
            ->limit(20)
            ->get();

        return UserResource::collection($candidates);
    }

    public function respond(Request $request, User $target)
    {
        $request->validate(['status' => 'required|in:liked,rejected']);

        $user = $request->user();
        [$one, $two] = $user->id < $target->id ? [$user->id, $target->id] : [$target->id, $user->id];

        $match = MatchModel::firstOrNew(['user_one_id' => $one, 'user_two_id' => $two]);
        $match->status = $request->input('status');
        $match->save();

        return new MatchResource($match);
    }
}
