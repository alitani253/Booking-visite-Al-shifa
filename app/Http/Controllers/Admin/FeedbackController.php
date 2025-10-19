<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FeedbackController extends Controller
{
    public function index()
    {
        // Get all feedbacks with booking relationship
        $feedbacks = Feedback::with(['booking.timeSlot'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Calculate statistics
        $totalFeedbacks = $feedbacks->count();

        // Average ratings
        $avgQ1 = round($feedbacks->avg('q1'), 2);
        $avgQ2 = round($feedbacks->avg('q2'), 2);

        // Q1 Distribution (Overall experience)
        $q1Distribution = [
            1 => $feedbacks->where('q1', 1)->count(),
            2 => $feedbacks->where('q1', 2)->count(),
            3 => $feedbacks->where('q1', 3)->count(),
            4 => $feedbacks->where('q1', 4)->count(),
            5 => $feedbacks->where('q1', 5)->count(),
        ];

        // Q2 Distribution (Staff quality)
        $q2Distribution = [
            1 => $feedbacks->where('q2', 1)->count(),
            2 => $feedbacks->where('q2', 2)->count(),
            3 => $feedbacks->where('q2', 3)->count(),
            4 => $feedbacks->where('q2', 4)->count(),
            5 => $feedbacks->where('q2', 5)->count(),
        ];

        // Q3 Distribution (Cleanliness)
        $q3Distribution = $feedbacks->groupBy('q3')->map(function ($group) {
            return $group->count();
        })->toArray();

        // Q4 Distribution (Recommendation)
        $q4Distribution = $feedbacks->groupBy('q4')->map(function ($group) {
            return $group->count();
        })->toArray();

        // Overall satisfaction percentage (ratings 4 and 5)
        $satisfiedCount = $feedbacks->filter(function ($feedback) {
            return $feedback->q1 >= 4;
        })->count();
        $satisfactionRate = $totalFeedbacks > 0 ? round(($satisfiedCount / $totalFeedbacks) * 100, 1) : 0;

        // Recommendation rate
        $recommendCount = $feedbacks->filter(function ($feedback) {
            return in_array($feedback->q4, ['Oui', 'Yes', 'نعم', '是']);
        })->count();
        $recommendationRate = $totalFeedbacks > 0 ? round(($recommendCount / $totalFeedbacks) * 100, 1) : 0;

        return view('admin.feedbacks.index', compact(
            'feedbacks',
            'totalFeedbacks',
            'avgQ1',
            'avgQ2',
            'q1Distribution',
            'q2Distribution',
            'q3Distribution',
            'q4Distribution',
            'satisfactionRate',
            'recommendationRate'
        ));
    }
}
