<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>𝓔𝓐𝓢𝓨𝓛𝓘𝓕𝓔 𝓢𝓞𝓛𝓤𝓣𝓘𝓞𝓝</title>
    @include('libraries\styles')
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">

</head>
<body>
    <nav style="background-color: #000000" class="navbar navbar-expand-lg">
        <img src="{{ asset('uploads/images/LOGO.png') }}" alt="Logo" width="80" height="67">
            <div class="container-fluid">
              <a class="navbar-brand" href="/" style="color: #ffffff">
                <link class="d-inline-block align-text-top">
                𝓔𝓐𝓢𝓨𝓛𝓘𝓕𝓔 𝓢𝓞𝓛𝓤𝓣𝓘𝓞𝓝
              </a>
              <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
              </button>
              <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                  <li class="nav-item">
                    <a class="nav-link active " style="color: #ffffff"  aria-current="page" href="#home">Home</a></li>
                    <li class="nav-item">
                    <a class="nav-link active " style="color: #ffffff" aria-current="page" href="#services">Services</a></li>
                    <li class="nav-item">
                    <a class="nav-link active " style="color: #ffffff" aria-current="page" href="#about">About</a></li>
                    <li class="nav-item">
                    <a class="nav-link active " style="color: #ffffff" aria-current="page" href="#contact">Contact</a>
                  </li>
                </ul>
                @if (Route::has('login'))
                <ul class="nav navbar-nav navbar-right">

                    @auth
                    <li>
                        <a
                        href="{{ url(auth()->user()->ProfileType === 'Admin' ? '/admin' : (auth()->user()->ProfileType === 'Tailor' ? '/tailor' : '/customer')) }}"
                            style="color: #ffffff"><span class="glyphicon glyphicon-log-in"></span>
                            Dashboard
                        </a>
                    </li>
                @else
                    <li>
                        <a
                            href="{{ route('login') }}"
                            style="color: #ffffff"><span class="glyphicon glyphicon-log-in"></span>
                            Login
                        </a>
                    </li>

                    @if (Route::has('register'))
                        <li>
                            <a
                                href="{{ route('register') }}"
                                style="color: #ffffff"><span class="glyphicon glyphicon-user"></span>
                                Register
                            </a>
                        </li>
                    @endif
                @endauth
                  </ul>
                  @endif
              </div>
            </div>
          </nav>

    <section id="home" class="jumbotron jumbotron-fluid text-center text-white">
        <img src="{{ asset('uploads/images/LOGO.png') }}" alt="Logo" width="350" height="250">
        <div class="container">
            <h1 class="display-4">Welcome to EASYLIFE SOLUTION</h1>
            <p class="lead">Join us as we bring tailored fashion into the digital age!</p>
            <a href="#services" class="btn btn-lg" style="background-color: #a3ed8b">Explore Services</a>
        </div>
    </section>


    <section id="services" class="py-5 text-center">
        <div class="container">
            <h2>Our Services</h2>
            <div class="row"style="margin-top: 6rem">
                <div class="col-md-4">
                    <i class="fas fa-cut fa-3x mb-4"></i>
                    <img src="{{ asset('uploads/images/Custom.jpg') }}" class="rounded-circle" width="250" height="150">
                    <h4>Custom Tailoring Orders</h4>
                    <p>Choose your fabric, input your measurements, and personalize your design. We handle everything from start to finish, ensuring the perfect fit every time</p>
                </div>
                <div class="col-md-4">
                    <i class="fas fa-shirt fa-3x mb-4"></i>
                    <img src="{{ asset('uploads/images/Tracking.jpg') }}" class="rounded-circle" width="250" height="150">
                    <h4>Real-Time Order Tracking</h4>
                    <p>Stay informed with real-time updates on your order's progress, from fabric selection to delivery.</p>
                </div>
                <div class="col-md-4">
                    <i class="fas fa-scissors fa-3x mb-4"></i>
                    <img src="{{ asset('uploads/images/Communication.jpg') }}" class="rounded-circle" width="250" height="150">
                    <h4>In-Built Communication</h4>
                    <p>Chat directly with your tailor for a personalized experience, track messages related to your order, and get notifications for every update.</p>
                </div>
            </div>
            <div class="row" style="margin-top: 6rem">
                <div class="col-md-4">
                    <i class="fas fa-cut fa-3x mb-4"></i>
                    <img src="{{ asset('uploads/images/Measurement .jpg') }}" class="rounded-circle" width="250" height="150">
                    <h4>Measurement Profile</h4>
                    <p>Easily create, edit, and save measurement profiles for accurate tailoring services. Update your measurements anytime for consistent results.</p>
                </div>
                <div class="col-md-4">
                    <i class="fas fa-shirt fa-3x mb-4"></i>
                    <img src="{{ asset('uploads/images/Feedback and Ratings app.jpg') }}" class="rounded-circle" width="250" height="150">
                    <h4>Feedback and Ratings</h4>
                    <p>Submit feedback and rate your tailor’s service. We believe in continuous improvement based on your input.</p>
                </div>
                <div class="col-md-4">
                    <i class="fas fa-scissors fa-3x mb-4"></i>
                    <img src="{{ asset('uploads/images/Appointment .jpg') }}" class="rounded-circle" width="250" height="150">
                    <h4>Appointment Scheduling</h4>
                    <p>Book appointments for fittings or consultations through our integrated calendar system, with automatic reminders.</p>
                </div>
            </div>

        </div>
    </section>
    <section id="about" class="py-5 bg-secondary-subtle">
        <div class="container text-center">
            <h2>About Us</h2>
            <p class="lead">Welcome to EasyLife Solutions! </br>
                We are a web-based tailoring platform that revolutionizes how you order and manage custom clothing. Our mission is to combine traditional craftsmanship with modern technology, giving you the best of both worlds. Whether you're a customer looking for perfectly tailored clothes or a tailor seeking to streamline your order management process, we offer a platform that simplifies it all.</p>
                <img src="{{ asset('uploads/images/LOGO.png') }}" alt="Logo" width="350" height="250">
        </div>
    </section>


    <section id="contact" class="py-5">
        <div class="container">
            <h2 class="text-center">Contact Us</h2>
            <div class="row">
                <div class="col-md-6">
                    <h4>We’re here to help!</h4>
                    <p>
                        Whether you need assistance with placing an order, have questions about our services, or want to provide feedback, our team is available to assist you.</p>
                </div>
                <div class="col-md-6">
                    <h5>Email: support@easylifesolutions.com </br>
                        Phone: +94 123-4567</h5>

                        <h4>Help Center:</h4>
                        <h5>Visit our Help Center for FAQs</h5>
                        <h5>Submit a Support Request for personalized assistance.</h5>

                </div>
            </div>
        </div>
    </section>


    @include('components\footer')
    @push('css')
    <style>

        .jumbotron {
            background: linear-gradient(-45deg, #3b3a3a, #040404, #5d6163, #020202);
            background-size: 400% 400%;
            animation: gradient 15s ease infinite;
            height: 100vh;
        }

        @keyframes gradient {
            0% {
                background-position: 0% 50%;
            }
            50% {
                background-position: 100% 50%;
            }
            100% {
                background-position: 0% 50%;
            }
        }
        .navbar-nav > li > a:hover {
        background-color: #333333;
        }
        body{
            background-color: #16171708
        }


    </style>
</body>
</html>
