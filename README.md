# EventSphere - Laravel Event Management Platform

A comprehensive event management platform built with Laravel and Bootstrap 5, designed to connect communities through meaningful events and experiences.

## 🚀 Features

### Core Functionality
- **Event Discovery**: Browse upcoming, ongoing, and past events
- **User Registration**: Role-based access (Student, Organizer, Admin)
- **Event Management**: Create, edit, and manage events
- **Registration System**: Register for events with approval workflow
- **Certificate Generation**: Automatic certificate creation for completed events
- **Media Gallery**: Upload and share event photos/videos
- **Feedback System**: Rate and review events
- **QR Check-in**: Digital attendance tracking

### User Roles
- **Students**: Browse events, register, receive certificates, submit feedback
- **Organizers**: Create events, manage registrations, track attendance
- **Admins**: System oversight, user management, content moderation

## 🛠️ Technology Stack

- **Backend**: Laravel 10
- **Frontend**: Bootstrap 5, HTML5, CSS3, JavaScript
- **Database**: MySQL (configurable)
- **Icons**: Font Awesome 6
- **Authentication**: Laravel Sanctum

## 📁 Project Structure

```
eventsphere/
├── app/
│   └── Http/Controllers/
│       ├── HomeController.php
│       ├── EventController.php
│       ├── AuthController.php
│       ├── DashboardController.php
│       ├── MediaController.php
│       ├── FeedbackController.php
│       └── CertificateController.php
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php
│       ├── includes/
│       │   ├── header.blade.php
│       │   └── footer.blade.php
│       ├── dashboards/
│       │   ├── student.blade.php
│       │   ├── organizer.blade.php
│       │   └── admin.blade.php
│       ├── events/
│       │   ├── index.blade.php
│       │   └── show.blade.php
│       ├── home.blade.php
│       ├── login.blade.php
│       ├── media.blade.php
│       ├── feedback.blade.php
│       ├── certificate.blade.php
│       ├── about.blade.php
│       ├── contact.blade.php
│       └── faq.blade.php
├── public/
│   ├── css/
│   │   └── styles.css
│   ├── js/
│   │   └── script.js
│   └── index.php
├── routes/
│   └── web.php
├── composer.json
└── README.md
```

##  Installation & Setup

### Prerequisites
- PHP 8.1 or higher
- Composer
- MySQL/MariaDB
- Web server (Apache/Nginx)

### Installation Steps

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd eventsphere
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Database configuration**
   - Update `.env` file with your database credentials
   - Create the database
   ```bash
   php artisan migrate
   ```

5. **Start the development server**
   ```bash
   php artisan serve
   ```

6. **Access the application**
   - Open your browser and navigate to `http://localhost:8000`

##  Demo Accounts

For testing purposes, you can use these demo accounts:

### Student Account
- **Email**: student@demo.com
- **Password**: password
- **Features**: Browse events, register, view certificates, submit feedback

### Organizer Account
- **Email**: organizer@demo.com
- **Password**: password
- **Features**: Create events, manage registrations, track attendance

### Admin Account
- **Email**: admin@demo.com
- **Password**: password
- **Features**: System management, user oversight, content moderation

## 📱 Pages & Features

### Public Pages
- **Home**: Hero section, upcoming events, announcements
- **Events**: Event listing with filters and search
- **Event Detail**: Full event information, registration
- **Media Gallery**: Photo/video gallery with filters
- **Feedback**: Rating system and feedback submission
- **About Us**: Company information and team
- **Contact Us**: Contact form and information
- **FAQ**: Frequently asked questions

### Dashboard Pages
- **Student Dashboard**: Registered events, certificates, notifications
- **Organizer Dashboard**: Event management, registration approval
- **Admin Dashboard**: Analytics, user management, content moderation

##  Design Features

- **Responsive Design**: Mobile-first approach with Bootstrap 5
- **Modern UI**: Clean, professional interface
- **Interactive Elements**: Hover effects, animations, modals
- **Accessibility**: ARIA labels, keyboard navigation
- **Cross-browser Compatibility**: Works on all modern browsers

##  Customization

### Adding New Event Types
1. Update the category options in forms
2. Add corresponding icons and colors
3. Update filter options

### Styling Modifications
- Edit `public/css/styles.css` for custom styles
- Modify Bootstrap variables for theme changes
- Update Blade templates for layout changes

### Adding New Features
1. Create new controllers in `app/Http/Controllers/`
2. Add routes in `routes/web.php`
3. Create corresponding Blade views
4. Update navigation and menus

##  Database Schema (Planned)

The application is designed to work with the following main entities:
- Users (students, organizers, admins)
- Events (with categories, dates, venues)
- Registrations (user-event relationships)
- Certificates (generated for completed events)
- Media (photos/videos from events)
- Feedback (ratings and comments)

##  Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

##  License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

##  Support

For support and questions:
- Check the FAQ page
- Contact us through the contact form
- Submit feedback through the feedback system

##  Future Enhancements

- Real-time notifications
- Mobile app development
- Advanced analytics dashboard
- Integration with calendar systems
- Social media integration
- Multi-language support
- Advanced reporting features

---

**EventSphere** - Connecting communities through meaningful events and experiences.