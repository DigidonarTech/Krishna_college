@extends('layouts.app')

@section('content')

<style>
    .home-hero {
        background: linear-gradient(rgba(8, 40, 95, 0.88), rgba(11, 59, 145, 0.88)),
                    url("{{ asset('images/college-bg.jpg') }}");
        background-size: cover;
        background-position: center;
        color: #fff;
        padding: 90px 0;
    }

    .home-hero-content {
        max-width: 760px;
    }

    .home-hero h2 {
        font-size: 46px;
        line-height: 1.2;
        margin: 0 0 18px;
    }

    .home-hero p {
        font-size: 18px;
        color: #e5efff;
        margin-bottom: 28px;
    }

    .hero-buttons {
        display: flex;
        gap: 14px;
        flex-wrap: wrap;
    }

    .btn-yellow {
        background: #f4c400;
        color: #111;
        padding: 14px 28px;
        border-radius: 8px;
        font-weight: 700;
        display: inline-block;
    }

    .btn-white {
        background: #fff;
        color: #0b3b91;
        padding: 14px 28px;
        border-radius: 8px;
        font-weight: 700;
        display: inline-block;
    }

    .section-title {
        text-align: center;
        margin-bottom: 35px;
    }

    .section-title h2 {
        color: #0b3b91;
        font-size: 34px;
        margin: 0 0 10px;
    }

    .section-title p {
        color: #555;
        max-width: 700px;
        margin: auto;
    }

    .about-grid {
        display: grid;
        grid-template-columns: 1.2fr 0.8fr;
        gap: 30px;
        align-items: center;
    }

    .about-box {
        background: #fff;
        padding: 32px;
        border-radius: 12px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.08);
    }

    .about-box h3 {
        color: #0b3b91;
        font-size: 28px;
        margin-top: 0;
    }

    .highlight-box {
        background: #0b3b91;
        color: #fff;
        padding: 30px;
        border-radius: 12px;
    }

    .highlight-box h3 {
        margin-top: 0;
        color: #f4c400;
        font-size: 26px;
    }

    .highlight-list {
        padding-left: 20px;
        margin-bottom: 0;
    }

    .highlight-list li {
        margin-bottom: 10px;
    }

    .course-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
    }

    .course-card {
        background: #fff;
        padding: 26px 22px;
        border-radius: 12px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.08);
        border-top: 5px solid #f4c400;
        transition: 0.2s ease;
    }

    .course-card:hover {
        transform: translateY(-5px);
    }

    .course-card h3 {
        color: #0b3b91;
        margin: 0 0 10px;
        font-size: 22px;
    }

    .course-card p {
        color: #555;
        margin: 0;
        font-size: 15px;
    }

    .why-section {
        background: #eef5ff;
    }

    .why-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }

    .why-card {
        background: #fff;
        padding: 26px;
        border-radius: 12px;
        text-align: center;
        box-shadow: 0 8px 25px rgba(0,0,0,0.06);
    }

    .why-icon {
        width: 58px;
        height: 58px;
        background: #f4c400;
        color: #111;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 26px;
        margin: 0 auto 15px;
        font-weight: 700;
    }

    .why-card h3 {
        color: #0b3b91;
        margin-bottom: 8px;
    }

    .admission-steps {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 18px;
    }

    .step-card {
        background: #fff;
        padding: 24px;
        border-radius: 12px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.08);
        position: relative;
    }

    .step-number {
        background: #0b3b91;
        color: #fff;
        width: 42px;
        height: 42px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        margin-bottom: 14px;
    }

    .step-card h3 {
        color: #0b3b91;
        margin: 0 0 8px;
    }

    .cta-section {
        background: linear-gradient(135deg, #08285f, #0b3b91);
        color: #fff;
        text-align: center;
        padding: 60px 0;
    }

    .cta-section h2 {
        font-size: 34px;
        margin: 0 0 12px;
    }

    .cta-section p {
        max-width: 680px;
        margin: 0 auto 25px;
        color: #e5efff;
    }

    @media(max-width: 992px) {
        .course-grid,
        .why-grid,
        .admission-steps {
            grid-template-columns: repeat(2, 1fr);
        }

        .about-grid {
            grid-template-columns: 1fr;
        }

        .home-hero h2 {
            font-size: 36px;
        }
    }

    @media(max-width: 600px) {
        .course-grid,
        .why-grid,
        .admission-steps {
            grid-template-columns: 1fr;
        }

        .home-hero {
            padding: 65px 0;
            text-align: center;
        }

        .hero-buttons {
            justify-content: center;
        }

        .home-hero h2 {
            font-size: 30px;
        }
    }
</style>

<section class="home-hero">
    <div class="container">
        <div class="home-hero-content">
            <h2>Build Your Career in Nursing & Paramedical Education</h2>
            <p>
                Krishna Nursing and Paramedical Institute provides quality healthcare education,
                practical training, admission guidance, and career support for future healthcare professionals.
            </p>

            <div class="hero-buttons">
                <a href="{{ route('contact.us') }}" class="btn-yellow">Apply Now</a>
                <a href="#courses" class="btn-white">View Courses</a>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="about-grid">
            <div class="about-box">
                <h3>About Our Institute</h3>
                <p>
                    Krishna Nursing and Paramedical Institute is dedicated to providing professional
                    healthcare education and practical learning opportunities to students who want to
                    make a career in nursing, pharmacy, and paramedical fields.
                </p>
                <p>
                    Our focus is on quality education, discipline, practical exposure, and career-oriented
                    training so that students can confidently move ahead in the healthcare sector.
                </p>
                <a href="{{ route('contact.us') }}" class="btn">Get Admission Enquiry</a>
            </div>

            <div class="highlight-box">
                <h3>Our Focus</h3>
                <ul class="highlight-list">
                    <li>Quality healthcare education</li>
                    <li>Practical training approach</li>
                    <li>Admission counselling support</li>
                    <li>Career guidance for students</li>
                    <li>Professional learning environment</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" id="courses">
    <div class="container">
        <div class="section-title">
            <h2>Our Courses</h2>
            <p>
                Explore our healthcare-focused courses designed for students who want to build
                a strong career in the medical and paramedical sector.
            </p>
        </div>

        <div class="course-grid">
            <div class="course-card">
                <h3>GNM</h3>
                <p>General Nursing and Midwifery course for students aiming to enter nursing careers.</p>
            </div>

            <div class="course-card">
                <h3>ANM</h3>
                <p>Auxiliary Nursing and Midwifery course focused on basic healthcare and nursing support.</p>
            </div>

            <div class="course-card">
                <h3>D.Pharm</h3>
                <p>Diploma in Pharmacy for students interested in the pharmacy and healthcare field.</p>
            </div>

            <div class="course-card">
                <h3>Paramedical</h3>
                <p>Paramedical programs for students interested in medical support and technical roles.</p>
            </div>
        </div>
    </div>
</section>

<section class="section why-section">
    <div class="container">
        <div class="section-title">
            <h2>Why Choose Us?</h2>
            <p>
                We aim to provide a supportive learning environment with practical training and
                guidance for student success.
            </p>
        </div>

        <div class="why-grid">
            <div class="why-card">
                <div class="why-icon">1</div>
                <h3>Experienced Guidance</h3>
                <p>Students receive proper academic and admission guidance from the team.</p>
            </div>

            <div class="why-card">
                <div class="why-icon">2</div>
                <h3>Practical Learning</h3>
                <p>Course structure focuses on practical understanding and healthcare skills.</p>
            </div>

            <div class="why-card">
                <div class="why-icon">3</div>
                <h3>Career Support</h3>
                <p>We guide students for future opportunities in healthcare and allied sectors.</p>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-title">
            <h2>Admission Process</h2>
            <p>
                Our admission process is simple and student-friendly. Submit your enquiry and our team
                will guide you with the next steps.
            </p>
        </div>

        <div class="admission-steps">
            <div class="step-card">
                <div class="step-number">01</div>
                <h3>Submit Enquiry</h3>
                <p>Fill the contact form with your basic details and course interest.</p>
            </div>

            <div class="step-card">
                <div class="step-number">02</div>
                <h3>Get Counselling</h3>
                <p>Our team will contact you and explain course details and eligibility.</p>
            </div>

            <div class="step-card">
                <div class="step-number">03</div>
                <h3>Document Check</h3>
                <p>Submit required documents for eligibility and admission verification.</p>
            </div>

            <div class="step-card">
                <div class="step-number">04</div>
                <h3>Admission Done</h3>
                <p>Complete the admission process and start your learning journey.</p>
            </div>
        </div>
    </div>
</section>

<section class="cta-section">
    <div class="container">
        <h2>Start Your Healthcare Career Today</h2>
        <p>
            Have questions about courses, eligibility, fees, or admission process?
            Submit your enquiry and our counselling team will contact you soon.
        </p>
        <a href="{{ route('contact.us') }}" class="btn-yellow">Contact Us Now</a>
    </div>
</section>

@endsection