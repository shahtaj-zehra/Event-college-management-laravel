<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Dummy data for upcoming events
        $upcomingEvents = [
            [
                'id' => 1,
                'title' => 'Tech Conference 2024',
                'date' => 'March 15, 2024',
                'time' => '9:00 AM - 5:00 PM',
                'venue' => 'Convention Center',
                'description' => 'Join us for the biggest technology conference of the year featuring industry leaders and innovative solutions.',
                'category' => 'Technology',
                'color' => 'primary',
                'icon' => 'fas fa-laptop-code'
            ],
            [
                'id' => 2,
                'title' => 'Career Development Workshop',
                'date' => 'March 20, 2024',
                'time' => '2:00 PM - 4:00 PM',
                'venue' => 'Library Auditorium',
                'description' => 'Learn essential skills for career advancement and networking opportunities.',
                'category' => 'Workshop',
                'color' => 'success',
                'icon' => 'fas fa-graduation-cap'
            ],
            [
                'id' => 3,
                'title' => 'Cultural Festival',
                'date' => 'March 25, 2024',
                'time' => '6:00 PM - 10:00 PM',
                'venue' => 'Main Campus Ground',
                'description' => 'Celebrate diversity with music, dance, and cultural performances from around the world.',
                'category' => 'Cultural',
                'color' => 'info',
                'icon' => 'fas fa-users'
            ]
        ];

        // Dummy data for ongoing events
        $ongoingEvents = [
            [
                'id' => 4,
                'title' => 'Research Symposium',
                'date' => 'March 10-12, 2024',
                'time' => '9:00 AM - 6:00 PM',
                'venue' => 'Research Center',
                'description' => 'Annual research symposium showcasing innovative projects and discoveries.',
                'category' => 'Research',
                'color' => 'warning',
                'icon' => 'fas fa-microscope'
            ],
            [
                'id' => 5,
                'title' => 'Sports Tournament',
                'date' => 'March 8-15, 2024',
                'time' => '8:00 AM - 8:00 PM',
                'venue' => 'Sports Complex',
                'description' => 'Inter-departmental sports tournament with multiple events and competitions.',
                'category' => 'Sports',
                'color' => 'warning',
                'icon' => 'fas fa-trophy'
            ]
        ];

        return view('home', compact('upcomingEvents', 'ongoingEvents'));
    }
}
