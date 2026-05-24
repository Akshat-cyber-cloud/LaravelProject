<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\StudentActivity;
use Illuminate\Support\Facades\Auth;

class ShopController extends Controller
{
    private $themes = [
        'sakura' => [
            'name' => 'Sakura Night',
            'cost' => 200,
        ],
        'forest' => [
            'name' => 'Forest Zen',
            'cost' => 400,
        ],
        'cyberpunk' => [
            'name' => 'Cyberpunk Focus',
            'cost' => 600,
        ],
    ];

    public function purchaseTheme(Request $request)
    {
        $themeKey = $request->input('theme');
        $user = Auth::user();

        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        if (!array_key_exists($themeKey, $this->themes)) {
            return response()->json(['success' => false, 'message' => 'Invalid theme selected'], 400);
        }

        $themeDetails = $this->themes[$themeKey];
        $cost = $themeDetails['cost'];

        $unlocked = $user->unlocked_themes ?? ['default'];
        if (!is_array($unlocked)) {
            $unlocked = ['default'];
        }

        if (in_array($themeKey, $unlocked)) {
            return response()->json(['success' => false, 'message' => 'Theme already unlocked'], 400);
        }

        $currentXp = $user->xp ?? 0;
        if ($currentXp < $cost) {
            return response()->json(['success' => false, 'message' => 'Insufficient XP balance'], 400);
        }

        // Deduct XP and append theme
        $user->xp = $currentXp - $cost;
        $unlocked[] = $themeKey;
        $user->unlocked_themes = $unlocked;
        $user->active_theme = $themeKey;
        $user->save();

        // Log recent update notification
        StudentActivity::create([
            'user_id' => $user->id,
            'type' => 'shop_purchase',
            'description' => 'Unlocked ' . $themeDetails['name'] . ' theme for ' . $cost . ' XP!',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Theme purchased successfully!',
            'xp' => $user->xp,
            'unlocked_themes' => $user->unlocked_themes,
            'active_theme' => $user->active_theme,
        ]);
    }

    public function activateTheme(Request $request)
    {
        $themeKey = $request->input('theme');
        $user = Auth::user();

        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        if ($themeKey !== 'default' && !array_key_exists($themeKey, $this->themes)) {
            return response()->json(['success' => false, 'message' => 'Invalid theme selected'], 400);
        }

        $unlocked = $user->unlocked_themes ?? ['default'];
        if (!is_array($unlocked)) {
            $unlocked = ['default'];
        }

        if ($themeKey !== 'default' && !in_array($themeKey, $unlocked)) {
            return response()->json(['success' => false, 'message' => 'You must purchase this theme first'], 400);
        }

        $user->active_theme = $themeKey;
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Theme activated successfully!',
            'active_theme' => $user->active_theme,
        ]);
    }
}
