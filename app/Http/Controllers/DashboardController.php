<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Redirect to appropriate dashboard based on user role
        $user = auth()->user();
        
        if (!$user) {
            return redirect()->route('login');
        }

        // For demo purposes, redirect to student dashboard
        // In real application, check user role and redirect accordingly
        return redirect()->route('dashboard.student');
    }

    public function student()
    {
        // Dummy data for student dashboard
        $stats = [
            'registeredEvents' => 5,
            'certificates' => 3,
            'unreadNotifications' => 2,
            'feedbackGiven' => 8
        ];

        $upcomingEvents = [
            [
                'id' => 1,
                'title' => 'Tech Conference 2024',
                'date' => 'March 15, 2024',
                'time' => '9:00 AM - 5:00 PM',
                'venue' => 'Convention Center',
                'color' => 'primary',
                'icon' => 'fas fa-laptop-code'
            ],
            [
                'id' => 2,
                'title' => 'Career Development Workshop',
                'date' => 'March 20, 2024',
                'time' => '2:00 PM - 4:00 PM',
                'venue' => 'Library Auditorium',
                'color' => 'success',
                'icon' => 'fas fa-graduation-cap'
            ]
        ];

        $completedEvents = [
            [
                'id' => 3,
                'title' => 'AI Workshop',
                'date' => 'February 28, 2024',
                'venue' => 'Computer Lab',
                'icon' => 'fas fa-robot'
            ],
            [
                'id' => 4,
                'title' => 'Leadership Summit',
                'date' => 'February 25, 2024',
                'venue' => 'Conference Hall',
                'icon' => 'fas fa-users'
            ]
        ];

        $notifications = [
            [
                'id' => 1,
                'title' => 'Event Reminder',
                'message' => 'Tech Conference 2024 starts in 2 days',
                'date' => '2 hours ago',
                'read' => false,
                'color' => 'primary',
                'icon' => 'calendar'
            ],
            [
                'id' => 2,
                'title' => 'Certificate Ready',
                'message' => 'Your certificate for AI Workshop is now available',
                'date' => '1 day ago',
                'read' => false,
                'color' => 'success',
                'icon' => 'certificate'
            ]
        ];

        return view('dashboards.student', compact('stats', 'upcomingEvents', 'completedEvents', 'notifications'));
    }

    public function organizer()
    {
        // Dummy data for organizer dashboard
        $stats = [
            'totalEvents' => 12,
            'totalParticipants' => 450,
            'upcomingEvents' => 3,
            'averageRating' => 4.5
        ];

        $events = [
            [
                'id' => 1,
                'title' => 'Tech Conference 2024',
                'date' => 'March 15, 2024',
                'time' => '9:00 AM - 5:00 PM',
                'venue' => 'Convention Center',
                'color' => 'primary',
                'icon' => 'fas fa-laptop-code',
                'status' => 'upcoming',
                'maxParticipants' => 200,
                'currentParticipants' => 150
            ],
            [
                'id' => 2,
                'title' => 'Career Development Workshop',
                'date' => 'March 20, 2024',
                'time' => '2:00 PM - 4:00 PM',
                'venue' => 'Library Auditorium',
                'color' => 'success',
                'icon' => 'fas fa-graduation-cap',
                'status' => 'upcoming',
                'maxParticipants' => 50,
                'currentParticipants' => 35
            ]
        ];

        $registrations = [
            [
                'id' => 1,
                'name' => 'John Doe',
                'email' => 'john@example.com',
                'event' => 'Tech Conference 2024',
                'registrationDate' => 'March 10, 2024',
                'status' => 'approved'
            ],
            [
                'id' => 2,
                'name' => 'Jane Smith',
                'email' => 'jane@example.com',
                'event' => 'Career Development Workshop',
                'registrationDate' => 'March 12, 2024',
                'status' => 'pending'
            ]
        ];

        $recentFeedback = [
            [
                'id' => 1,
                'event' => 'AI Workshop',
                'participant' => 'John Doe',
                'rating' => 5,
                'comment' => 'Excellent workshop with practical examples!',
                'date' => '2 days ago',
                'likes' => 5
            ],
            [
                'id' => 2,
                'event' => 'Leadership Summit',
                'participant' => 'Jane Smith',
                'rating' => 4,
                'comment' => 'Great insights on team management.',
                'date' => '3 days ago',
                'likes' => 3
            ]
        ];

        return view('dashboards.organizer', compact('stats', 'events', 'registrations', 'recentFeedback'));
    }

    public function admin()
    {
        // Dummy data for admin dashboard
        $analytics = [
            'totalUsers' => 1250,
            'totalEvents' => 85,
            'totalCertificates' => 320,
            'growthRate' => 15.5
        ];

        $pendingEvents = [
            [
                'id' => 1,
                'title' => 'New Tech Workshop',
                'organizer' => 'Dr. Sarah Johnson',
                'date' => 'March 30, 2024',
                'color' => 'primary',
                'icon' => 'fas fa-laptop-code',
                'status' => 'pending'
            ],
            [
                'id' => 2,
                'title' => 'Cultural Event',
                'organizer' => 'Michael Chen',
                'date' => 'April 5, 2024',
                'color' => 'info',
                'icon' => 'fas fa-users',
                'status' => 'pending'
            ]
        ];

        $users = [
            [
                'id' => 1,
                'name' => 'John Doe',
                'email' => 'john@example.com',
                'department' => 'Computer Science',
                'role' => 'student',
                'status' => 'active'
            ],
            [
                'id' => 2,
                'name' => 'Dr. Sarah Johnson',
                'email' => 'sarah@example.com',
                'department' => 'Information Technology',
                'role' => 'organizer',
                'status' => 'active'
            ],
            [
                'id' => 3,
                'name' => 'Admin User',
                'email' => 'admin@example.com',
                'department' => 'Administration',
                'role' => 'admin',
                'status' => 'active'
            ]
        ];

        $moderation = [
            'pendingEvents' => 5,
            'pendingMedia' => 12,
            'pendingFeedback' => 3
        ];

        return view('dashboards.admin', compact('analytics', 'pendingEvents', 'users', 'moderation'));
    }
}
