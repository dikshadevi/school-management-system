<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'School Management System - Public Portal')</title>
    <meta name="description" content="@yield('meta_description', 'Modern School Management System for administrators, teachers, students, parents, accountants and librarians. Manage classes, exams, fees, library, and more.')">
    <link rel="stylesheet" href="{{ asset('assets/css/public.css') }}" />
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <div class="brand">
                <div class="logo-mark">
                    <img src="{{ asset('assets/images/image2.png') }}" alt="Seasia Public School logo">
                </div>
                <div class="brand-text">
                    <span class="brand-name">School Management System</span>
                    <span class="brand-tagline">Smart, Centralized &amp; Secure</span>
                </div>
            </div>
            <nav class="main-nav">
                <a href="{{ route('home_section') }}#overview">Home</a>
                <a href="{{ route('contact_us') }}">Contact Us</a>
                <a href="{{ route('privacy_policy') }}">Privacy Policy</a>
                <a href="{{ route('terms_of_use') }}">Terms &amp; Conditions</a>
                <a href="{{ route('about_us') }}">About Us</a>
                <a  class="btn btn-primary"  style="color:white; text-decoration: none;" href="{{ route('login') }}">Login</a>
            </nav>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container footer-inner">
            <p>&copy; <span id="year"></span> School Management System. All rights reserved.</p>
            <p class="footer-meta">Designed for schools of all sizes.</p>
        </div>
    </footer>

    <script>
        (function () {
            var yearSpan = document.getElementById('year');
            if (yearSpan) {
                yearSpan.textContent = new Date().getFullYear();
            }
        })();
    </script>
</body>
</html>

