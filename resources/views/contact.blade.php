@extends('layouts.public')

@section('title', 'Contact Us - School Management System')

@section('content')
    <section class="section section-alt">
        <div class="container two-column">
            <div>
                <h2>Contact Us</h2>
                <p>
                    Schools and institutions interested in this School Management System can reach out using the form.
                    We will get back to you with details and a walkthrough.
                </p>
                <ul class="contact-list">
                    <li><span>Email:</span> <a href="mailto:seasia@gmail.com">seasia@gmail.com</a></li>
                    <li><span>Phone:</span> <a href="tel:+919872638652">+91&nbsp;98726&nbsp;38652</a></li>
                </ul>
                <p class="security-note">
                    Please include your school name, location, and the best time to contact you.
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
                            <input id="phone" name="phone" type="tel" placeholder="+91 98726 38652" />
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

 