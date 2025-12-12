
<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - BOOK N PLAY</title>
    
    <style>
        /* 1. CSS Variables for easy color customization */
        :root {
            --primary-dark: #1e1e1e;
            --accent-orange: #FF7F00; /* Vibrant sporty orange */
            --accent-yellow: #FFBF00; /* Energetic yellow accent */
            --soft-white: #f5f5f5;
            --soft-white-90: rgba(245, 245, 245, 0.9);
            --soft-white-70: rgba(245, 245, 245, 0.7);
            --soft-white-30: rgba(245, 245, 245, 0.3);
            --black-30: rgba(0, 0, 0, 0.3);
            --black-40: rgba(0, 0, 0, 0.4);
            --shadow-orange: rgba(255, 127, 0, 0.5);
            --shadow-dark: rgba(0, 0, 0, 0.7);
            --box-shadow-2xl: 0 25px 50px -12px var(--shadow-dark);
        }

        /* Base Styles and Typography */
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--primary-dark);
            -webkit-font-smoothing: antialiased;
            margin: 0;
            padding: 0;
        }

        /* 2. Hero Section - Background Image and Layout */
        .contact-hero {
            min-height: 100vh;
            background-image: url('images/contact1.png');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3rem 0; /* py-12 */
        }

        /* Container for content centering */
        .page-container {
            max-width: 1280px; /* max-w-7xl */
            width: 100%;
            margin-left: auto;
            margin-right: auto;
            padding-left: 1rem; /* px-4 */
            padding-right: 1rem;
        }
        @media (min-width: 640px) {
            .page-container {
                padding-left: 1.5rem; /* sm:px-6 */
                padding-right: 1.5rem;
            }
        }
        @media (min-width: 1024px) {
            .page-container {
                padding-left: 2rem; /* lg:px-8 */
                padding-right: 2rem;
            }
        }

        /* Headline Styles */
        .headline-text {
            font-size: 3rem; /* text-5xl */
            font-weight: 800;
            color: var(--soft-white);
            line-height: 1.25;
            text-shadow: 0 4px 6px var(--shadow-dark); /* drop-shadow-lg */
            margin-bottom: 2.5rem; /* mb-10 */
        }
        .headline-text span {
            color: var(--accent-yellow);
        }
        .sub-headline {
            margin-top: 1rem;
            font-size: 1.25rem; /* text-xl */
            color: var(--soft-white-90);
            max-width: 48rem; /* max-w-3xl */
            margin-left: auto;
            margin-right: auto;
            text-shadow: 0 1px 2px var(--shadow-dark); /* drop-shadow-md */
        }
        @media (min-width: 768px) {
            .contact-hero { padding: 5rem 0; } /* md:py-20 */
            .headline-text { font-size: 4.5rem; } /* md:text-7xl */
            .headline-container { margin-bottom: 4rem; } /* md:mb-16 */
        }

        /* 3. Glass/Frosted Effect for Content Cards */
        .glass-card {
            background-color: var(--black-40); 
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 2rem; /* p-8 */
            border-radius: 0.75rem; /* rounded-xl */
            box-shadow: var(--box-shadow-2xl);
            transition: all 0.5s ease;
        }
        .glass-card:hover {
            box-shadow: 0 4px 20px 0 var(--shadow-orange); /* hover:shadow-accent-orange/50 */
        }
        @media (min-width: 768px) {
            .glass-card { padding: 2.5rem; } /* md:p-10 */
        }
        
        /* Card Headings */
        .card-heading-orange {
            font-size: 1.875rem; /* text-3xl */
            font-weight: 700;
            color: var(--accent-orange);
            margin-bottom: 2rem; /* mb-8 */
        }
        .card-heading-yellow {
            font-size: 1.875rem; /* text-3xl */
            font-weight: 700;
            color: var(--accent-yellow);
            margin-bottom: 2rem; /* mb-8 */
        }


        /* 4. Grid Layout for Form and Info */
        .contact-grid {
            display: grid;
            grid-template-columns: 1fr; /* grid-cols-1 */
            gap: 2rem; /* gap-8 */
        }
        @media (min-width: 1024px) {
            .contact-grid {
                grid-template-columns: repeat(2, 1fr); /* lg:grid-cols-2 */
                gap: 3rem; /* lg:gap-12 */
            }
        }
        .info-group {
            margin-bottom: 2rem; /* space-y-8 */
        }
        .contact-detail {
            display: flex;
            align-items: center;
            margin-bottom: 1.5rem; /* space-y-6 */
        }
        .contact-detail:first-child { margin-top: 0; }
        .contact-detail:last-child { margin-bottom: 0; }
        .contact-detail svg {
            width: 1.5rem;
            height: 1.5rem;
            color: var(--accent-orange);
            flex-shrink: 0;
            margin-right: 1rem;
        }
        .contact-detail div {
            margin-left: 1rem;
        }
        .detail-label {
            font-size: 0.875rem; /* text-sm */
            font-weight: 300;
            color: var(--soft-white-70);
        }
        .detail-value {
            font-size: 1.125rem; /* text-lg */
            font-weight: 600;
            color: var(--soft-white);
            transition: color 0.2s ease;
        }
        .detail-value:hover {
            color: var(--accent-yellow);
            cursor: pointer;
        }
        .location-icon {
            margin-top: 0.25rem; /* mt-1 */
        }
        .location-text {
            cursor: default;
        }
        .location-text:hover {
             color: var(--soft-white); /* don't change color on hover for static address */
        }

        /* 5. Form Element Styling */
        .form-group {
            margin-bottom: 1.5rem; /* mb-6 */
        }
        .form-group:last-of-type {
            margin-bottom: 2rem; /* mb-8 */
        }
        .form-label {
            display: block;
            font-size: 0.875rem; /* text-sm */
            font-weight: 500;
            color: var(--soft-white);
            margin-bottom: 0.5rem; /* mb-2 */
        }
        .form-input, .form-textarea {
            width: 100%;
            padding: 0.75rem 1rem; /* px-4 py-3 */
            background-color: var(--black-30);
            border: 1px solid var(--soft-white-30);
            color: var(--soft-white);
            border-radius: 0.5rem; /* rounded-lg */
            transition: all 0.2s ease;
        }
        .form-input:focus, .form-textarea:focus {
            outline: none;
            border-color: var(--accent-yellow);
            box-shadow: 0 0 0 3px rgba(255, 191, 0, 0.3); /* focus:ring-accent-yellow/50 */
        }
        .form-textarea {
            resize: vertical;
        }

        /* 6. Submit Button Styling */
        .btn-gradient {
            width: 100%;
            padding-top: 0.75rem; /* py-3 */
            padding-bottom: 0.75rem; /* py-3 */
            font-size: 1.125rem; /* text-lg */
            font-weight: 600;
            color: var(--primary-dark);
            border-radius: 0.5rem; /* rounded-lg */
            background-image: linear-gradient(to right, var(--accent-yellow) 0%, var(--accent-orange) 100%);
            text-transform: uppercase;
            letter-spacing: 0.05em; /* tracking-wider */
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-gradient:hover {
            opacity: 0.9;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px var(--shadow-orange);
        }
        
        /* Map and Branding */
        .map-container {
            border-radius: 0.75rem; /* rounded-xl */
            box-shadow: var(--box-shadow-2xl);
            overflow: hidden;
            height: 16rem; /* h-64 */
            width: 100%;
        }
        .branding {
            margin-top: 5rem; /* mt-20 */
            text-align: center;
            color: var(--soft-white-70);
            font-size: 1rem;
        }
        .branding .bold-orange {
            font-weight: 700;
            color: var(--accent-orange);
        }
        .branding .bold-yellow {
            font-weight: 700;
            color: var(--accent-yellow);
        }

        /* Status Message */
        #statusMessage {
            margin-top: 1rem;
            text-align: center;
            font-size: 0.875rem;
            font-weight: 500;
        }
        .text-green-400 { color: #4ade80; }
        .text-accent-yellow { color: var(--accent-yellow); }
        .hidden { display: none; }
    </style>
</head>

<body class="bg-primary-dark font-sans antialiased">

    <!-- Contact Hero Section & Main Content Container (Full Screen) -->
    <main class="contact-hero">
        <div class="page-container">
            
            <!-- Headline -->
            <div class="headline-container text-center">
                <h1 class="headline-text">
                    Contact <span>Us</span>
                </h1>
            </div>

            <!-- Contact Grid (Form & Info) -->
            <div class="contact-grid">
                
                <!-- LEFT SIDE: Contact Form (Glass Card) -->
                <div class="glass-card">
                    <h2 class="card-heading-orange">Send Us a Message</h2>
                   <form id="contactForm" method="POST">
    <!-- Name Field -->
                       <div class="form-group">
                           <label for="name" class="form-label">Full Name</label>
                           <input type="text" id="name" name="name" required class="form-input" placeholder="Enter your full name">
                       </div>
                   
                       <!-- Email Field -->
                       <div class="form-group">
                           <label for="email" class="form-label">Email Address</label>
                           <input type="email" id="email" name="email" required class="form-input" placeholder="example@domain.com">
                       </div>
                   
                       <!-- Message Field -->
                       <div class="form-group">
                           <label for="message" class="form-label">Your Message</label>
                           <textarea id="message" name="message" rows="5" required class="form-textarea" placeholder="Tell us how we can help..."></textarea>
                       </div>
                   
                       <!-- Status Message -->
                       <div id="statusMessage" class="hidden mt-2 text-center"></div>
                   
                       <!-- Submit Button -->
                       <button type="submit" class="btn-gradient">Send Inquiry</button>
                   </form>
    </div>
                   


                <!-- RIGHT SIDE: Contact Information & Map Container -->
                <div class="info-group">
                    <!-- Contact Details Card (Glass Card) -->
                    <div class="glass-card mb-8">
                        <h2 class="card-heading-yellow">Direct Contact</h2>
                        <div class="space-y-6">
                            
                            <!-- Phone -->
                            <div class="contact-detail">
                                <!-- Phone Icon -->
                                <svg class="w-6 h-6 text-accent-orange flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                <div>
                                    <p class="detail-label">Call Us</p>
                                    <p class="detail-value">+91 81560 19145</p>
                                </div>
                            </div>

                            <!-- Email -->
                            <div class="contact-detail">
                                <!-- Email Icon -->
                                <svg class="w-6 h-6 text-accent-orange flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8m-2 4v7a2 2 0 01-2 2H5a2 2 0 01-2-2v-7"></path></svg>
                                <div>
                                    <p class="detail-label">Email Us</p>
                                    <p class="detail-value">info@booknplay.com</p>
                                </div>
                            </div>

                            <!-- Location (Rajkot) -->
                            <div class="contact-detail items-start">
                                <!-- Location Icon -->
                                <svg class="w-6 h-6 text-accent-orange flex-shrink-0 location-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                <div>
                                    <p class="detail-label">Our Office</p>
                                    <p class="detail-value location-text">
                                        The Spire 2, 1107
                                        <br>
                                        Near Shital Park 150ft Ring Road. Rajkot, Gujarat, India  PinCode - 360006
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Map Placeholder (Rajkot) -->
                    <div class="map-container">
                        <iframe 
                            class="w-full h-full border-0"
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3691.688863615967!2d70.7712373752528!3d22.29067578028713!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3959c996847844ed%3A0xf64f5a34e007d4b!2sRajkot%2C%20Gujarat!5e0!3m2!1sen!2sin!4v1700000000000!5m2!1sen!2sin"
                            width="100%" 
                            height="100%"
                            allowfullscreen="" 
                            loading="lazy">
                        </iframe>
                    </div>
                </div>
            </div>
            
            <!-- Simple Branding -->
            <div class="branding">
                <span class="bold-orange">BOOK</span> N <span class="bold-yellow">PLAY</span>
            </div>
            
        </div>
    </main>
    

<script>
document.getElementById('contactForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const form = this;
    const statusMessage = document.getElementById('statusMessage');

    // Show "sending..." message
    statusMessage.classList.remove('hidden', 'text-red-400', 'text-green-400');
    statusMessage.classList.add('text-accent-yellow');
    statusMessage.textContent = 'Sending message... Please wait.';

    // Send data to PHP using AJAX (fetch)
    fetch('include_files/contact_add.php', {
        method: 'POST',
        body: new FormData(form)
    })
    .then(response => response.text())
    .then(data => {
        // If PHP inserted successfully
        if (data.includes("success")) {
            form.reset();
            statusMessage.classList.remove('text-accent-yellow');
            statusMessage.classList.add('text-green-400');
            statusMessage.textContent = '✅ Success! Thank You For Your FeedBack';
        } else {
            statusMessage.classList.remove('text-accent-yellow');
            statusMessage.classList.add('text-red-400');
            statusMessage.textContent = '❌ Error! Could not send your message. Try again.';
        }
    })
    .catch(() => {
        statusMessage.classList.remove('text-accent-yellow');
        statusMessage.classList.add('text-red-400');
        statusMessage.textContent = '⚠ Network error. Please try again later.';
    });
});
</script>
    <!-- <script>
        // Simple form submission handler (client-side only for this example)
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const statusMessage = document.getElementById('statusMessage');
            statusMessage.classList.remove('hidden', 'text-red-400', 'text-green-400');
            statusMessage.classList.add('text-accent-yellow');
            statusMessage.textContent = 'Sending message... Please wait.';
            
            // Simulate network request
            setTimeout(() => {
                // Clear form fields
                document.getElementById('contactForm').reset();
                
                // Show success message
                statusMessage.classList.remove('text-accent-yellow');
                statusMessage.classList.add('text-green-400');
                statusMessage.textContent = 'Success! Your inquiry has been sent to the Rajkot team.';
                
            }, 2000);
        });
    </script> -->
</body>
</html>
