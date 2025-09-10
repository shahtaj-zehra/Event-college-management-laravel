<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index()
    {
        // Dummy data for events listing
        $events = [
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
            ],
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
                'color' => 'danger',
                'icon' => 'fas fa-trophy'
            ],
            [
                'id' => 6,
                'title' => 'AI Workshop',
                'date' => 'March 30, 2024',
                'time' => '10:00 AM - 3:00 PM',
                'venue' => 'Computer Lab',
                'description' => 'Hands-on workshop on artificial intelligence and machine learning applications.',
                'category' => 'Technology',
                'color' => 'primary',
                'icon' => 'fas fa-robot'
            ]
        ];

        return view('events.index', compact('events'));
    }

    public function show($id)
    {
        // Dummy data for event detail
        $event = [
            'id' => $id,
            'title' => 'Tech Conference 2024',
            'date' => 'March 15, 2024',
            'time' => '9:00 AM - 5:00 PM',
            'venue' => 'Convention Center',
            'organizer' => 'Dr. Sarah Johnson',
            'description' => 'Join us for the biggest technology conference of the year featuring industry leaders and innovative solutions. This comprehensive event will cover the latest trends in technology, including artificial intelligence, blockchain, cloud computing, and cybersecurity. Attendees will have the opportunity to network with industry professionals, participate in hands-on workshops, and gain insights from keynote speakers.',
            'category' => 'Technology',
            'color' => 'primary',
            'icon' => 'fas fa-laptop-code',
            'status' => 'upcoming',
            'maxParticipants' => 200,
            'currentParticipants' => 150
        ];

        return view('events.show', compact('event'));
    }

    public function create()
    {
        return view('events.create');
    }

    public function store(Request $request)
    {
        // Handle event creation
        return redirect()->route('events.index')->with('success', 'Event created successfully!');
    }

    public function edit($id)
    {
        // Handle event editing
        return view('events.edit', compact('id'));
    }

    public function update(Request $request, $id)
    {
        // Handle event update
        return redirect()->route('events.show', $id)->with('success', 'Event updated successfully!');
    }

    public function destroy($id)
    {
        // Handle event deletion
        return redirect()->route('events.index')->with('success', 'Event deleted successfully!');
    }

    public function register(Request $request, $id)
    {
        // Handle event registration
        return redirect()->back()->with('success', 'Successfully registered for the event!');
    }

    public function unregister(Request $request, $id)
    {
        // Handle event unregistration
        return redirect()->back()->with('success', 'Successfully unregistered from the event!');
    }

    public function search(Request $request)
    {
        // Handle event search
        return response()->json(['events' => []]);
    }

    public function filter(Request $request)
    {
        // Handle event filtering
        return response()->json(['events' => []]);
    }
}
