<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $title ?? 'Krishna Nursing and Paramedical Institute' }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        :root {
            --blue: #0b3b91;
            --dark-blue: #08285f;
            --yellow: #f4c400;
            --light: #f7f7f7;
            --text: #222;
            --white: #fff;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: var(--light);
            color: var(--text);
            line-height: 1.6;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        .top-header {
            background: var(--dark-blue);
            color: var(--white);
            padding: 18px 0;
        }

        .container {
            width: 92%;
            max-width: 1150px;
            margin: auto;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .brand-logo {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: #fff;
            object-fit: contain;
        }

        .brand h1 {
            margin: 0;
            font-size: 24px;
            line-height: 1.2;
        }

        .brand p {
            margin: 4px 0 0;
            font-size: 14px;
            color: #dbeafe;
        }

        .nav {
            background: var(--yellow);
            padding: 11px 0;
        }

        .nav-links {
            display: flex;
            justify-content: center;
            gap: 28px;
            flex-wrap: wrap;
        }

        .nav-links a {
            font-size: 14px;
            font-weight: 700;
            text-transform: uppercase;
            color: #111;
        }

        .nav-links a:hover {
            color: var(--blue);
        }

        .hero {
            background: linear-gradient(135deg, var(--dark-blue), var(--blue));
            color: #fff;
            padding: 60px 0;
            text-align: center;
        }

        .hero h2 {
            font-size: 38px;
            margin: 0 0 10px;
        }

        .hero p {
            max-width: 720px;
            margin: auto;
            color: #e5efff;
        }

        .section {
            padding: 55px 0;
        }

        .card {
            background: #fff;
            padding: 34px;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
        }

        .content h3 {
            color: var(--blue);
            margin-top: 26px;
            margin-bottom: 8px;
            font-size: 22px;
        }

        .content h3:first-child {
            margin-top: 0;
        }

        .content p {
            margin-bottom: 14px;
        }

        .content ul {
            padding-left: 22px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        label {
            font-weight: 700;
            display: block;
            margin-bottom: 7px;
        }

        input, select, textarea {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 15px;
            outline: none;
        }

        input:focus, select:focus, textarea:focus {
            border-color: var(--blue);
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        .consent-box {
            border: 3px solid #e11d48;
            padding: 18px;
            border-radius: 8px;
            display: flex;
            gap: 12px;
            align-items: flex-start;
            background: #fff;
        }

        .consent-box input {
            width: 20px;
            height: 20px;
            margin-top: 6px;
        }

        .consent-box label {
            font-size: 17px;
            font-weight: 500;
            line-height: 1.7;
            margin: 0;
        }

        .btn {
            background: var(--blue);
            color: #fff;
            border: none;
            padding: 15px 32px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
        }

        .btn:hover {
            background: var(--dark-blue);
        }

        .contact-boxes {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 28px;
        }

        .info-box {
            background: #eff6ff;
            border: 1px solid #c7ddff;
            padding: 20px;
            border-radius: 10px;
        }

        .info-box h4 {
            margin: 0 0 8px;
            color: var(--blue);
        }

        .info-box p {
            margin: 0;
        }

        .footer {
            background: var(--blue);
            color: #fff;
            padding: 40px 0 18px;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1.5fr;
            gap: 28px;
        }

        .footer h4 {
            margin-top: 0;
            color: var(--yellow);
        }

        .footer a,
        .footer p {
            color: #e5efff;
            font-size: 14px;
        }

        .footer a {
            display: block;
            margin-bottom: 8px;
        }

        .copyright {
            text-align: center;
            margin-top: 25px;
            padding-top: 15px;
            border-top: 1px solid rgba(255,255,255,0.2);
            color: #dbeafe;
            font-size: 13px;
        }

        @media(max-width: 768px) {
            .brand {
                flex-direction: column;
                text-align: center;
            }

            .hero h2 {
                font-size: 28px;
            }

            .form-grid,
            .contact-boxes,
            .footer-grid {
                grid-template-columns: 1fr;
            }

            .card {
                padding: 24px;
            }
        }
    </style>
</head>
<body>

<header>
    <div class="top-header">
        <div class="container">
            <div class="brand">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" class="brand-logo">
                <div>
                    <h1>Krishna Nursing and Paramedical Institute</h1>
                    <p>Nurturing Future Healthcare Professionals</p>
                </div>
            </div>
        </div>
    </div>

    <nav class="nav">
        <div class="container">
            <div class="nav-links">
                <a href="{{ url('/') }}">Home</a>
                <a href="{{ route('privacy.policy') }}">Privacy Policy</a>
                <a href="{{ route('terms.conditions') }}">Terms & Conditions</a>
                <a href="{{ route('contact.us') }}">Contact Us</a>
            </div>
        </div>
    </nav>
</header>

@yield('content')

<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <div>
                <h4>Krishna Nursing and Paramedical Institute</h4>
                <p>
                    We provide quality healthcare education, admission guidance, training support,
                    and career assistance for future healthcare professionals.
                </p>
            </div>

            <div>
                <h4>Quick Links</h4>
                <a href="{{ url('/') }}">Home</a>
                <a href="{{ route('privacy.policy') }}">Privacy Policy</a>
                <a href="{{ route('terms.conditions') }}">Terms & Conditions</a>
                <a href="{{ route('contact.us') }}">Contact Us</a>
            </div>

            <div>
                <h4>Reach Us</h4>
                <p>Krishna Nursing and Paramedical Institute</p>
                <p>Email: knpinursing@gmail.com</p>
                <p>Phone: +91 9336614592</p>
            </div>
        </div>

        <div class="copyright">
            © {{ date('Y') }} Krishna Nursing and Paramedical Institute. All Rights Reserved.
        </div>
    </div>
</footer>

</body>
</html>