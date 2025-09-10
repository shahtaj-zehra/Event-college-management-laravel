<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    public function index()
    {
        // Dummy data for recent feedback
        $recentFeedback = [
            [
                'id' => 1,
                'event' => 'Tech Conference 2024',
                'participant' => 'John Doe',
                'rating' => 5,
                'comment' => 'Amazing conference with great speakers and networking opportunities!',
                'date' => '2 days ago',
                'likes' => 8
            ],
            [
                'id' => 2,
                'event' => 'Career Development Workshop',
                'participant' => 'Jane Smith',
                'rating' => 4,
                'comment' => 'Very informative session. Learned a lot about career planning.',
                'date' => '3 days ago',
                'likes' => 5
            ],
            [
                'id' => 3,
                'event' => 'Cultural Festival',
                'participant' => 'Mike Johnson',
                'rating' => 5,
                'comment' => 'Fantastic cultural performances and great food!',
                'date' => '5 days ago',
                'likes' => 12
            ],
            [
                'id' => 4,
                'event' => 'Research Symposium',
                'participant' => 'Sarah Wilson',
                'rating' => 4,
                'comment' => 'Excellent research presentations. Very inspiring work.',
                'date' => '1 week ago',
                'likes' => 6
            ]
        ];

        return view('feedback', compact('recentFeedback'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'event_id' => 'required|exists:events,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:1000',
        ]);

        // Store feedback (in real application, this would save to database)
        
        return redirect()->back()->with('success', 'Thank you for your feedback!');
    }

    public function like(Request $request)
    {
        // Handle feedback like
        return response()->json(['message' => 'Feedback liked successfully']);
    }

    public function report(Request $request)
    {
        // Handle feedback report
        return response()->json(['message' => 'Feedback reported successfully']);
    }
}
