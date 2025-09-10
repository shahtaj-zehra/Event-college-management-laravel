<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MediaController extends Controller
{
    public function index()
    {
        // Dummy data for media gallery
        $mediaItems = [
            [
                'id' => 1,
                'title' => 'Tech Conference Opening',
                'event' => 'Tech Conference 2024',
                'date' => 'March 15, 2024',
                'type' => 'image',
                'thumbnail' => 'https://via.placeholder.com/400x300/007bff/ffffff?text=Tech+Conference'
            ],
            [
                'id' => 2,
                'title' => 'Workshop Session',
                'event' => 'Career Development Workshop',
                'date' => 'March 20, 2024',
                'type' => 'video',
                'thumbnail' => 'https://via.placeholder.com/400x300/28a745/ffffff?text=Workshop'
            ],
            [
                'id' => 3,
                'title' => 'Cultural Performance',
                'event' => 'Cultural Festival',
                'date' => 'March 25, 2024',
                'type' => 'image',
                'thumbnail' => 'https://via.placeholder.com/400x300/17a2b8/ffffff?text=Cultural+Event'
            ],
            [
                'id' => 4,
                'title' => 'Research Presentation',
                'event' => 'Research Symposium',
                'date' => 'March 10, 2024',
                'type' => 'image',
                'thumbnail' => 'https://via.placeholder.com/400x300/ffc107/000000?text=Research'
            ],
            [
                'id' => 5,
                'title' => 'Sports Action',
                'event' => 'Sports Tournament',
                'date' => 'March 12, 2024',
                'type' => 'video',
                'thumbnail' => 'https://via.placeholder.com/400x300/dc3545/ffffff?text=Sports'
            ],
            [
                'id' => 6,
                'title' => 'AI Workshop Demo',
                'event' => 'AI Workshop',
                'date' => 'March 30, 2024',
                'type' => 'image',
                'thumbnail' => 'https://via.placeholder.com/400x300/6f42c1/ffffff?text=AI+Workshop'
            ]
        ];

        return view('media', compact('mediaItems'));
    }

    public function upload(Request $request)
    {
        // Handle media upload
        return response()->json(['message' => 'Media uploaded successfully']);
    }

    public function destroy($id)
    {
        // Handle media deletion
        return response()->json(['message' => 'Media deleted successfully']);
    }

    public function search(Request $request)
    {
        // Handle media search
        return response()->json(['media' => []]);
    }
}
