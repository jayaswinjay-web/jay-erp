<?php

namespace App\Http\Controllers;

use App\Models\CustomDashboard;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardShareController extends Controller
{
    /**
     * Display a listing of shared dashboards.
     */
    public function index()
    {
        $user = Auth::user();
        $sharedDashboards = CustomDashboard::whereHas('sharedWith', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })->get();
        
        return view('dashboards.shared', compact('sharedDashboards'));
    }

    /**
     * Share dashboard with users.
     */
    public function share(Request $request, CustomDashboard $dashboard)
    {
        $validated = $request->validate([
            'user_ids' => 'required|array',
            'user_ids.*' => 'exists:users,id',
            'can_edit' => 'boolean',
        ]);

        foreach ($validated['user_ids'] as $userId) {
            $dashboard->sharedWith()->attach($userId, [
                'can_edit' => $validated['can_edit'] ?? false,
            ]);
        }

        return response()->json(['message' => 'Dashboard shared successfully']);
    }

    /**
     * Remove sharing for a user.
     */
    public function unshare(Request $request, CustomDashboard $dashboard)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        $dashboard->sharedWith()->detach($validated['user_id']);

        return response()->json(['message' => 'Dashboard unshared successfully']);
    }

    /**
     * Toggle favorite status.
     */
    public function toggleFavorite(CustomDashboard $dashboard)
    {
        $dashboard->update([
            'is_favorite' => !$dashboard->is_favorite,
        ]);

        return response()->json([
            'message' => $dashboard->is_favorite ? 'Added to favorites' : 'Removed from favorites',
            'is_favorite' => $dashboard->is_favorite,
        ]);
    }
}
