@extends('layouts.public')

@section('title', 'School Management System - Public Portal')

@section('content')
    <!-- HERO -->
    <section class="hero" id="overview">
        <div class="container hero-inner">
            <div class="hero-copy">
                <h1>All‑in‑one School Management System</h1>
                <p class="hero-lead">
                    A complete solution to manage student records, classes, exams, fees, library, communication and more —
                    for administrators, teachers, students, parents, accountants and librarians.
                </p>
                <div class="hero-actions">
                    <a href="#features" class="btn btn-primary">Explore Features</a>
                    <a href="#contact" class="btn btn-ghost">Contact Us</a>
                </div>
                <ul class="hero-highlights">
                    <li>7 dedicated user account types</li>
                    <li>Centralized student &amp; academic records</li>
                    <li>Calendar, payments &amp; library management</li>
                </ul>
            </div>
            <div class="hero-visual">
                <div class="hero-image-column">
                    <div class="hero-card">
                        <img class="hero-logo"
                             src="{{ asset('assets/images/image2.png') }}"
                             alt="Seasia Public School emblem">
                        <div class="hero-card-header">
                            <span class="pill pill-success">Live Dashboard</span>
                            <span class="pill pill-muted">Secure &amp; Role‑Based</span>
                        </div>
                        <div class="hero-card-body">
                            <h2>At‑a‑glance school overview</h2>
                            <p>
                                See classes, exams, fees, notices and events in one clean, intuitive dashboard designed
                                for busy school teams.
                            </p>
                            <div class="hero-metrics">
                                <div class="metric">
                                    <span class="metric-label">User Roles</span>
                                    <span class="metric-value">7</span>
                                </div>
                                <div class="metric">
                                    <span class="metric-label">Core Modules</span>
                                    <span class="metric-value">10+</span>
                                </div>
                                <div class="metric">
                                    <span class="metric-label">Focus</span>
                                    <span class="metric-value">Academics</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- USER ROLES -->
    <section class="section" id="user-roles">
        <div class="container">
            <header class="section-header">
                <h2>7 Specialized User Accounts</h2>
                <p>
                    Each user type gets a tailored experience and permissions to keep your school data secure, organized,
                    and easy to manage.
                </p>
            </header>
            <div class="role-grid">
                <article class="card role-card">
                    <h3>Administrators</h3>
                    <p class="role-subtitle">Super Admin &amp; Admin</p>
                    <ul>
                        <li>Manage students, classes and sections</li>
                        <li>Create, edit and manage all user accounts</li>
                        <li>Control exams, grades and subjects</li>
                        <li>Configure system settings &amp; noticeboard</li>
                        <li>Manage payments &amp; fees</li>
                    </ul>
                </article>
                <article class="card role-card">
                    <h3>Super Admin</h3>
                    <p class="role-subtitle emphasis">Full system authority</p>
                    <ul>
                        <li>Delete any record in the system</li>
                        <li>Create any user account type</li>
                        <li>Oversee critical system operations</li>
                    </ul>
                </article>
                <article class="card role-card">
                    <h3>Librarian</h3>
                    <ul>
                        <li>Manage books and library inventory</li>
                        <li>Track book availability and status</li>
                    </ul>
                </article>
                <article class="card role-card">
                    <h3>Accountant</h3>
                    <ul>
                        <li>Manage payments and student fees</li>
                        <li>Print and manage payment receipts</li>
                    </ul>
                </article>
                <article class="card role-card">
                    <h3>Teacher</h3>
                    <ul>
                        <li>Manage assigned class/section</li>
                        <li>Record and manage exam results</li>
                        <li>Manage class timetable (if class teacher)</li>
                        <li>Upload study materials</li>
                        <li>Manage own profile</li>
                    </ul>
                </article>
                <article class="card role-card">
                    <h3>Student</h3>
                    <ul>
                        <li>View teachers and class subjects</li>
                        <li>Access marks, timetable &amp; payments</li>
                        <li>View library books &amp; status</li>
                        <li>See noticeboard &amp; school events</li>
                        <li>Manage own profile</li>
                    </ul>
                </article>
            </div>
        </div>
    </section>

    <!-- INSTITUTIONS USING THE SYSTEM -->
    <section class="section section-alt" id="institutions">
        <div class="container">
            <header class="section-header">
                <h2>Institutions Using Our System</h2>
                <p>Trusted by schools and educational institutes to manage academics and administration efficiently.</p>
            </header>
            <div class="institution-strip-wrapper">
                <div class="institution-strip">
                    <div class="institution-card">
                        <div class="institution-logo">A</div>
                        <div class="institution-text">
                            <span class="institution-name">Apex International School</span>
                            <span class="institution-meta">K‑12 · Urban Campus</span>
                        </div>
                    </div>
                    <div class="institution-card">
                        <div class="institution-logo">G</div>
                        <div class="institution-text">
                            <span class="institution-name">Green Valley Public School</span>
                            <span class="institution-meta">CBSE · Day &amp; Boarding</span>
                        </div>
                    </div>
                    <div class="institution-card">
                        <div class="institution-logo">S</div>
                        <div class="institution-text">
                            <span class="institution-name">Sunrise Scholars Academy</span>
                            <span class="institution-meta">Senior Secondary · Science &amp; Commerce</span>
                        </div>
                    </div>
                    <div class="institution-card">
                        <div class="institution-logo">C</div>
                        <div class="institution-text">
                            <span class="institution-name">City Horizon High School</span>
                            <span class="institution-meta">ICSE · Co‑educational</span>
                        </div>
                    </div>
                    <div class="institution-card">
                        <div class="institution-logo">R</div>
                        <div class="institution-text">
                            <span class="institution-name">Riverdale Kids Learning</span>
                            <span class="institution-meta">Pre‑School &amp; Primary</span>
                        </div>
                    </div>

                    <!-- duplicate set for seamless scrolling -->
                    <div class="institution-card">
                        <div class="institution-logo">A</div>
                        <div class="institution-text">
                            <span class="institution-name">Apex International School</span>
                            <span class="institution-meta">K‑12 · Urban Campus</span>
                        </div>
                    </div>
                    <div class="institution-card">
                        <div class="institution-logo">G</div>
                        <div class="institution-text">
                            <span class="institution-name">Green Valley Public School</span>
                            <span class="institution-meta">CBSE · Day &amp; Boarding</span>
                        </div>
                    </div>
                    <div class="institution-card">
                        <div class="institution-logo">S</div>
                        <div class="institution-text">
                            <span class="institution-name">Sunrise Scholars Academy</span>
                            <span class="institution-meta">Senior Secondary · Science &amp; Commerce</span>
                        </div>
                    </div>
                    <div class="institution-card">
                        <div class="institution-logo">C</div>
                        <div class="institution-text">
                            <span class="institution-name">City Horizon High School</span>
                            <span class="institution-meta">ICSE · Co‑educational</span>
                        </div>
                    </div>
                    <div class="institution-card">
                        <div class="institution-logo">R</div>
                        <div class="institution-text">
                            <span class="institution-name">Riverdale Kids Learning</span>
                            <span class="institution-meta">Pre‑School &amp; Primary</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FEATURES -->
    <section class="section section-alt" id="features">
        <div class="container">
            <header class="section-header">
                <h2>Core Modules &amp; Capabilities</h2>
                <p>Built to support day‑to‑day academic, administrative and financial workflows in one place.</p>
            </header>
            <div class="feature-grid">
                <article class="card feature-card">
                    <h3>Student &amp; Class Management</h3>
                    <p>Organize students into classes and sections, maintain complete records, and stay on top of academic progress.</p>
                    <ul>
                        <li>Class &amp; section assignment</li>
                        <li>Student profile management</li>
                        <li>View marksheets &amp; academic history</li>
                    </ul>
                </article>
                <article class="card feature-card">
                    <h3>Exams, Grades &amp; Subjects</h3>
                    <p>Create and manage exams, grade definitions and subjects with flexible configurations.</p>
                    <ul>
                        <li>Exam creation &amp; grading</li>
                        <li>Subject assignment to classes</li>
                        <li>Teacher exam record management</li>
                    </ul>
                </article>
                <article class="card feature-card">
                    <h3>Fees &amp; Payments</h3>
                    <p>Centralize fee management for administrators and accountants with clear visibility for parents and students.</p>
                    <ul>
                        <li>Payment &amp; fee tracking</li>
                        <li>Printable payment receipts</li>
                        <li>Individual payment history view</li>
                    </ul>
                </article>
                <article class="card feature-card">
                    <h3>Library Management</h3>
                    <p>Keep your library catalog and book availability accurate and searchable.</p>
                    <ul>
                        <li>Book inventory management</li>
                        <li>Book status &amp; availability</li>
                        <li>Student library access view</li>
                    </ul>
                </article>
                <article class="card feature-card">
                    <h3>Dashboard, Noticeboard &amp; Calendar</h3>
                    <p>Communicate clearly with staff, students and parents through notices and event calendars.</p>
                    <ul>
                        <li>Noticeboard management</li>
                        <li>Events visible in dashboard calendar</li>
                        <li>Role‑based dashboards</li>
                    </ul>
                    <p class="feature-note">
                        <strong>Work‑in‑progress:</strong> some dashboard calendar and noticeboard improvements are under active development.
                    </p>
                </article>
                <article class="card feature-card">
                    <h3>Profiles &amp; Study Materials</h3>
                    <p>Give each stakeholder a dedicated area to manage and access personal information and resources.</p>
                    <ul>
                        <li>Teacher &amp; student profiles</li>
                        <li>Parent access to child details</li>
                        <li>Teacher study materials upload <span class="tag tag-wip">WIP</span></li>
                    </ul>
                </article>
            </div>
        </div>
    </section>

    <!-- CAMPUS GALLERY -->
    <section class="section" id="campus-gallery">
        <div class="container">
            <header class="section-header">
                <h2>Campus &amp; Learning Environment</h2>
                <p>Give parents, students and staff a quick visual feel of your school community.</p>
            </header>
            <div class="gallery-grid">
                <figure class="gallery-card">
                    <img src="{{ asset('assets/images/image1.jpg') }}" alt="Students collaborating in a classroom" />
                    <figcaption>Engaging classrooms that support active learning.</figcaption>
                </figure>
                <figure class="gallery-card">
                    <img src="{{ asset('assets/images/image2.png') }}" alt="Modern school building exterior" />
                    <figcaption>A modern campus that reflects your school identity.</figcaption>
                </figure>
                <figure class="gallery-card">
                    <img src="{{ asset('assets/images/image3.jpg') }}" alt="Library and study resources for students" />
                    <figcaption>Well‑equipped library and study spaces.</figcaption>
                </figure>
                <figure class="gallery-card">
                    <img src="{{ asset('assets/images/image4.jpg') }}" alt="Outdoor activities and sports on campus" />
                    <figcaption>Balanced academics with co‑curricular activities.</figcaption>
                </figure>
            </div>
        </div>
    </section>

    <!-- CONTRIBUTING & ROADMAP -->
    <section class="section" id="contributing">
        <div class="container">
            <article class="card roadmap-card">
                <header class="section-header">
                    <h2>Contributions &amp; Roadmap</h2>
                    <p>See how the system continues to evolve and where you can get involved.</p>
                </header>
                <div class="two-column">
                    <div>
                        <h3>Contributing</h3>
                        <p>
                            Contributions and suggestions are welcome. If you would like to improve this School Management System,
                            please submit a Pull Request.
                        </p>
                        <ul class="bullet-list">
                            <li>Bug fixes and performance improvements</li>
                            <li>New features and role enhancements</li>
                            <li>UI/UX improvements and accessibility</li>
                            <li>Documentation updates</li>
                        </ul>
                    </div>
                    <div>
                        <h3>Work‑in‑Progress Areas</h3>
                        <p>Certain sections of the project are actively being improved:</p>
                        <ul class="bullet-list">
                            <li>Noticeboard &amp; calendar in the dashboard area</li>
                            <li>Librarian and Accountant dedicated pages</li>
                            <li>Library resources &amp; study materials upload for students</li>
                        </ul>
                    </div>
                </div>
            </article>
        </div>
    </section>

    <!-- CONTACT -->
    <section class="section section-alt" id="contact">
        <div class="container two-column">
            <div>
                <h2>Contact</h2>
                <p>
                    Interested in using this system for your school, or want more information? Send us a message using the form.
                </p>
                <ul class="contact-list">
                    <li><span>Email:</span> <a href="mailto:seasia@gmail.com">seasia@gmail.com</a></li>
                    <li><span>Phone:</span> <a href="tel:+919872638652">+91&nbsp;98726&nbsp;38652</a></li>
                </ul>
                <p class="security-note">
                    We typically respond within 1–2 business days.
                </p>
            </div>
            <div>
                <h2>Send a Message</h2>
                <form class="contact-form" action="#" method="post">
                    <div class="form-grid">
                        <div class="field">
                            <label for="name">Name</label>
                            <input id="name" name="name" type="text" placeholder="Your full name" required />
                        </div>
                        <div class="field">
                            <label for="email">Email</label>
                            <input id="email" name="email" type="email" placeholder="your@email.com" required />
                        </div>
                        <div class="field">
                            <label for="phone">Phone</label>
                            <input id="phone" name="phone" type="tel" placeholder="+1 555 000 0000" />
                        </div>
                        <div class="field">
                            <label for="subject">Subject</label>
                            <input id="subject" name="subject" type="text" placeholder="Subject" required />
                        </div>
                        <div class="field field-full">
                            <label for="message">Description</label>
                            <textarea id="message" name="message" rows="5" placeholder="Write your message..." required></textarea>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>
            </div>
        </div>
    </section>
@endsection

