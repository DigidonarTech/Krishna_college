@extends('layouts.app')

@section('content')

<section class="hero">
    <div class="container">
        <h2>Contact Us</h2>
        <p>Have questions about courses, admission, or counselling? Submit your enquiry below.</p>
    </div>
</section>

<section class="section">
    <div class="container">

        <div class="contact-boxes">
            <div class="info-box">
                <h4>Call Us</h4>
                <p>+91 9336614592</p>
            </div>

            <div class="info-box">
                <h4>Email Us</h4>
                <p>knpinursing@gmail.com</p>
            </div>

            <div class="info-box">
                <h4>Visit Us</h4>
                <p>Krishna Nursing and Paramedical Institute</p>
            </div>
        </div>

        <div class="card">
            <form action="#" method="POST">
                @csrf

                <div class="form-grid">

                    <div>
                        <label for="name">Full Name *</label>
                        <input type="text" id="name" name="name" placeholder="Enter your full name" required>
                    </div>

                    <div>
                        <label for="phone">Mobile Number *</label>
                        <input type="tel" id="phone" name="phone" placeholder="Enter your mobile number" required>
                    </div>

                    <div>
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" placeholder="Enter your email address">
                    </div>

                    <div>
                        <label for="course">Interested Course</label>
                        <select id="course" name="course">
                            <option value="">Select Course</option>
                            <option value="GNM">GNM</option>
                            <option value="ANM">ANM</option>
                            <option value="D.Pharm">D.Pharm</option>
                            <option value="Paramedical">Paramedical</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>

                    <div class="form-group full">
                        <label for="message">Message</label>
                        <textarea id="message" name="message" placeholder="Write your message or enquiry"></textarea>
                    </div>

                    <div class="form-group full">
                        <div class="consent-box">
                            <input type="checkbox" id="consent" name="consent" value="1" required>

                            <label for="consent">
                                I agree and authorise to call/ send SMS/ RCS / Promotional/
                                Informational messages/notifications. This will override the
                                registry with DNC/NDNC *
                            </label>
                        </div>
                    </div>

                    <div class="form-group full">
                        <button type="submit" class="btn">Send Message</button>
                    </div>

                </div>
            </form>
        </div>

    </div>
</section>

@endsection