<?php

namespace App\Services;

use App\Models\User;
use App\Models\TestResult;
use App\Models\AssignmentSubmission;
use App\Models\StudentActivity;

class RiskScoreService
{
    /**
     * Calculate a comprehensive learning risk score (0-100) for a student.
     */
    public static function calculateForUser(User $user): array
    {
        // 1. Fetch data
        $results = TestResult::where('user_id', $user->id)
            ->with('test')
            ->orderBy('created_at', 'asc')
            ->get();

        $submissions = AssignmentSubmission::where('user_id', $user->id)->get();
        $activitiesCount = StudentActivity::where('user_id', $user->id)->count();

        // ─── Metric 1: Baseline Assessment Score (Accuracy) ──────────────────
        $totalCorrect = 0;
        $totalQuestions = 0;
        foreach ($results as $res) {
            $totalCorrect += $res->correct_answers;
            $totalQuestions += $res->total_questions;
        }
        $accuracy = $totalQuestions > 0 ? ($totalCorrect / $totalQuestions) : 1.0;
        $accuracyPercent = round($accuracy * 100);

        // Classification of Signal 1
        if ($accuracyPercent < 40) {
            $signal1Status = 'Strong Indicator';
            $signal1Class = 'indicator-danger';
            $signal1Desc = 'Scores are below 40%, pointing directly to fundamental knowledge gaps.';
            $accuracyScore = 1.0; // High risk contribution
        } elseif ($accuracyPercent <= 60) {
            $signal1Status = 'Moderate Indicator';
            $signal1Class = 'indicator-warning';
            $signal1Desc = 'Scores are between 40% and 60%, showing fluctuating understanding.';
            $accuracyScore = 0.5; // Moderate risk contribution
        } else {
            $signal1Status = 'Normal Learner';
            $signal1Class = 'indicator-success';
            $signal1Desc = 'Scores are above 60%, indicating stable retention of core concepts.';
            $accuracyScore = 0.0; // Low risk contribution
        }

        // ─── Metric 2: Response Time Analysis ────────────────────────────────
        $totalStudentTime = 0;
        $totalClassTime = 0;
        $hesitationCount = 0;
        foreach ($results as $res) {
            if ($res->test) {
                $totalStudentTime += $res->time_taken;
                $totalClassTime += $res->test->class_avg_time;

                // Check for question time anomalies (hesitation)
                $avgStudentTimePerQ = $res->time_taken / $res->total_questions;
                $avgClassTimePerQ = $res->test->class_avg_time / $res->total_questions;
                if ($avgStudentTimePerQ > 1.4 * $avgClassTimePerQ) {
                    $hesitationCount++;
                }
            }
        }
        $timeFactor = $totalClassTime > 0 ? ($totalStudentTime / $totalClassTime) : 1.0;
        // Normalize time factor to 0 - 2 scale
        $normalizedTimeFactor = min(2.0, max(0.5, $timeFactor));

        // Classification of Signal 2
        if ($timeFactor > 1.5) {
            $signal2Status = 'Extreme Processing Delay';
            $signal2Class = 'indicator-danger';
            $signal2Desc = 'Takes > 1.5x class average time. Processing speed and heavy hesitation detected.';
            $timePenalty = 1.0;
        } elseif ($timeFactor > 1.2) {
            $signal2Status = 'Moderate Processing Delay';
            $signal2Class = 'indicator-warning';
            $signal2Desc = 'Takes 1.2x - 1.5x class average time. Noticeable hesitation and slow pace.';
            $timePenalty = 0.5;
        } else {
            $signal2Status = 'Normal Pace';
            $signal2Class = 'indicator-success';
            $signal2Desc = 'Solving times align with class averages. Solid speed and minimal hesitation.';
            $timePenalty = 0.0;
        }

        // ─── Metric 3: Learning Style Mismatch ────────────────────────────────
        $learningStyle = $user->learning_style ?? 'Visual';
        $mismatchDetected = false;
        $mismatchStatusText = 'Perfect Match';
        $signal3Status = 'Healthy Synergy';
        $signal3Class = 'indicator-success';
        $signal3Desc = "Your preferred learning style ($learningStyle) matches the delivery style of your courses.";
        $mismatchPenalty = 0.0;

        // If visual or kinesthetic learner enrolled in Text-Heavy courses
        if (in_array($learningStyle, ['Visual', 'Kinesthetic'])) {
            $mismatchDetected = true;
            $mismatchStatusText = "Mismatch Detected ($learningStyle vs Text-Heavy/Auditory)";
            $signal3Status = 'Artificial Barrier Active';
            $signal3Class = 'indicator-danger';
            $signal3Desc = "You prefer $learningStyle learning, but Mathematics and Science are delivered as Text-Heavy/Auditory. This creates an artificial slow learning speed barrier!";
            $mismatchPenalty = 1.0;
        }

        // ─── Metric 4: Improvement Trend ──────────────────────────────────────
        // Compare last 3 tests vs past tests
        $trendPenalty = 0.0;
        $trendDirection = 'Stable';
        $scores = $results->pluck('score_percent')->toArray();
        $count = count($scores);
        if ($count >= 3) {
            $recent = array_slice($scores, -2);
            $recentAvg = array_sum($recent) / count($recent);

            $past = array_slice($scores, 0, $count - 2);
            $pastAvg = array_sum($past) / count($past);

            $diff = $recentAvg - $pastAvg;
            if ($diff < -5) {
                $trendPenalty = 1.0; // Negative trend
                $trendDirection = 'Declining';
            } elseif (abs($diff) <= 5) {
                $trendPenalty = 0.5; // Stagnant trend
                $trendDirection = 'Stagnant';
            } else {
                $trendPenalty = 0.0; // Positive trend
                $trendDirection = 'Improving';
            }
        }

        // ─── Metric 5: Engagement (Missed Assignments) ──────────────────────
        $missedAssignments = 0;
        $totalAssignments = count($submissions);
        foreach ($submissions as $sub) {
            if ($sub->status === 'missed') {
                $missedAssignments++;
            }
        }
        $missedRatio = $totalAssignments > 0 ? ($missedAssignments / $totalAssignments) : 0.0;

        // Combine login activity (e.g. low activity if < 5 recorded items)
        $activityPenalty = $activitiesCount < 5 ? 1.0 : 0.0;
        $lowEngagement = ($missedRatio * 0.7) + ($activityPenalty * 0.3);

        // ─── Combined Risk Score Formula (0 - 100 scale) ──────────────────────
        // Weighted formula leveraging the three primary signals and secondary trend/engagement signals
        // risk_score = (0.4 * Accuracy) + (0.2 * Time Taken) + (0.15 * Mismatch) + (0.15 * Trend) + (0.10 * Engagement)
        $rawScore = (0.4 * $accuracyScore) +
                     (0.2 * $timePenalty) +
                     (0.15 * $mismatchPenalty) +
                     (0.15 * $trendPenalty) +
                     (0.10 * $lowEngagement);

        // Map to 0-100 range nicely
        $riskScore = max(0, min(100, round($rawScore * 100)));

        // Classification logic
        if ($riskScore <= 30) {
            $classification = 'Normal';
            $statusClass = 'status-normal';
            $alertClass = 'alert-success';
            $icon = '✅';
            $desc = 'Excelling at the current academic pace. Keep up the high consistency and speed!';
        } elseif ($riskScore <= 60) {
            $classification = 'Needs Attention';
            $statusClass = 'status-attention';
            $alertClass = 'alert-warning';
            $icon = '⚠️';
            $desc = 'Showing mild fluctuations in precision and solve times. Guided exercises recommended.';
        } else {
            $classification = 'Slow Learner';
            $statusClass = 'status-slow';
            $alertClass = 'alert-danger';
            $icon = '🛑';
            $desc = 'Exhibiting slow cognitive response intervals and trend stagnation. Highly recommend remedial tracks.';
        }

        return [
            'score' => $riskScore,
            'classification' => $classification,
            'status_class' => $statusClass,
            'alert_class' => $alertClass,
            'icon' => $icon,
            'description' => $desc,
            'metrics' => [
                'accuracy' => $accuracyPercent,
                'time_factor' => number_format($timeFactor, 2),
                'trend' => $trendDirection,
                'consistency' => $count >= 2 ? 'Calculated' : 'Not Enough Data',
                'missed_assignments' => $missedAssignments,
                'total_tests' => $count,
                'activities_count' => $activitiesCount,
            ],
            'signals' => [
                'signal_1' => [
                    'name' => 'Baseline Assessment Score',
                    'value' => $accuracyPercent . '%',
                    'status' => $signal1Status,
                    'indicator_class' => $signal1Class,
                    'desc' => $signal1Desc,
                ],
                'signal_2' => [
                    'name' => 'Response Time Analysis',
                    'value' => number_format($timeFactor, 2) . 'x class average',
                    'status' => $signal2Status,
                    'indicator_class' => $signal2Class,
                    'desc' => $signal2Desc,
                    'hesitations' => $hesitationCount,
                ],
                'signal_3' => [
                    'name' => 'Learning Style Mismatch',
                    'value' => $mismatchStatusText,
                    'status' => $signal3Status,
                    'indicator_class' => $signal3Class,
                    'desc' => $signal3Desc,
                    'mismatch_detected' => $mismatchDetected,
                ]
            ]
        ];
    }
}
