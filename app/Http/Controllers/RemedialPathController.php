<?php

namespace App\Http\Controllers;

use App\Models\RemedialPath;
use App\Models\StudentActivity;
use App\Services\RiskScoreService;
use App\Services\RemedialPathService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RemedialPathController extends Controller
{
    /**
     * Display the student's personalized remedial learning path.
     */
    public function show()
    {
        $user = Auth::user();

        // Security check: Only students get remedial paths
        if ($user->role !== 'student') {
            return redirect()->route('dashboard')->with('error', 'Only students have access to remedial paths.');
        }

        // Fetch latest active remedial path
        $activePath = RemedialPath::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->first();

        // Calculate current risk profile metrics
        $riskProfile = RiskScoreService::calculateForUser($user);

        return view('remedial.show', [
            'activePath' => $activePath,
            'riskProfile' => $riskProfile,
        ]);
    }

    /**
     * Trigger generation/regeneration of the remedial path via AI or Fallback.
     */
    public function generate(Request $request)
    {
        $user = Auth::user();

        if ($user->role !== 'student') {
            return back()->with('error', 'Unauthorized.');
        }

        // Generate the new path
        $path = RemedialPathService::generateForUser($user);

        // Record student activity
        StudentActivity::create([
            'user_id' => $user->id,
            'type' => 'remedial_generated',
            'description' => "Generated a new AI-Driven Remedial Path for {$user->subject_interests} tailored to {$user->learning_style} learning style.",
        ]);

        return redirect()->route('remedial-path')->with('success', 'AI has successfully generated your tailored learning path!');
    }

    /**
     * Toggle a learning step as complete/incomplete.
     */
    public function toggleStep(Request $request)
    {
        $request->validate([
            'step_id' => ['required', 'string'],
        ]);

        $user = Auth::user();
        $stepId = $request->input('step_id');

        $activePath = RemedialPath::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->first();

        if (!$activePath) {
            return response()->json(['success' => false, 'message' => 'No active path found.'], 404);
        }

        $completedSteps = $activePath->completed_steps ?? [];
        $xpReward = 15;
        $levelUpOccurred = false;
        $oldLevel = $user->level ?? 1;

        if (in_array($stepId, $completedSteps)) {
            // Toggle off (mark as incomplete)
            $completedSteps = array_values(array_diff($completedSteps, [$stepId]));
            $isComplete = false;

            // Deduct XP
            $user->xp = max(0, ($user->xp ?? 0) - $xpReward);

            StudentActivity::create([
                'user_id' => $user->id,
                'type' => 'remedial_step_undone',
                'description' => "Marked step '{$stepId}' as incomplete in learning path. (-{$xpReward} XP)",
            ]);
        } else {
            // Toggle on (mark as complete)
            $completedSteps[] = $stepId;
            $isComplete = true;

            // Reward XP
            $user->xp = ($user->xp ?? 0) + $xpReward;

            StudentActivity::create([
                'user_id' => $user->id,
                'type' => 'remedial_step_done',
                'description' => "Marked step '{$stepId}' as completed in learning path. (+{$xpReward} XP)",
            ]);
        }

        // Recalculate Level
        $newLevel = floor(($user->xp ?? 0) / 100) + 1;
        if ($newLevel != $oldLevel) {
            $user->level = $newLevel;
            $levelUpOccurred = ($newLevel > $oldLevel);
            
            if ($levelUpOccurred) {
                StudentActivity::create([
                    'user_id' => $user->id,
                    'type' => 'level_up',
                    'description' => "🌟 Leveled up to Level {$newLevel}! Keep it up!",
                ]);
            }
        }
        
        $user->save();

        $activePath->update([
            'completed_steps' => $completedSteps,
        ]);

        // Calculate progress percentage
        $totalSteps = count($activePath->path_data['remedial_steps'] ?? []);
        $completedCount = count($completedSteps);
        $progress = $totalSteps > 0 ? round(($completedCount / $totalSteps) * 100) : 0;

        return response()->json([
            'success' => true,
            'is_completed' => $isComplete,
            'completed_steps' => $completedSteps,
            'progress' => $progress,
            'xp' => $user->xp,
            'level' => $user->level,
            'level_up_occurred' => $levelUpOccurred,
        ]);
    }
}
