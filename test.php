<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Testimonials</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', sans-serif;
        }

        body.dark-mode {
            background-color: #121212;
            color: #ffffff;
        }

        body.dark-mode {
            background-color: #121212;
            color: #ffffff;
        }

        body.dark-mode h1,
        body.dark-mode h2,
        body.dark-mode h3,
        body.dark-mode h4,
        body.dark-mode h5,
        body.dark-mode h6,
        body.dark-mode p,
        body.dark-mode a,
        body.dark-mode span,
        body.dark-mode li {
            color: #ffffff !important;
        }

        body.dark-mode .testimonial-name {
            color: #ffffff !important;
        }

        body.dark-mode .navbar,
        body.dark-mode .card,
        body.dark-mode .testimonial-card {
            background-color: #2a2a2a !important;
            color: #ffffff !important;
        }

        body.dark-mode .testimonial-card {
            background: #2a2a2a;
            color: #f5f5f5;
            box-shadow: 0 8px 25px rgba(255, 255, 255, 0.08);
        }

        .testimonial-card {
            width: 320px;
            padding: 25px 20px;
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
            margin: 15px auto;
            transition: transform 0.3s ease;
        }

        .testimonial-card:hover {
            transform: scale(1.03);
        }

        .testimonial-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            margin-bottom: 15px;
            object-fit: cover;
        }

        .testimonial-name {
            font-size: 1.2rem;
            font-weight: 600;
            color: #333;
        }

        .testimonial-role {
            font-size: 0.95rem;
            color: #888;
            margin-bottom: 12px;
        }

        .testimonial-text {
            font-size: 1rem;
            color: #444;
            line-height: 1.5;
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <div class="navbar" style="background-color: #1e293b; color: #fff; padding: 12px 20px; display: flex; justify-content: space-between; align-items: center;">
        <h4 style="margin: 0;">🌟 Testimonials</h4>
        <div class="toggle-mode" onclick="toggleDarkMode()" style="background: rgba(255, 255, 255, 0.1); padding: 6px 12px; border-radius: 20px; cursor: pointer; color: #fff;">
            🌙 / ☀️
        </div>
    </div>

    <div class="container py-5">
        <h2 class="text-center mb-4">⭐ What Our Users Say</h2>
        <div class="row g-4">
            <!-- Testimonial 1 -->
            <div class="col-md-4">
                <div class="testimonial-card text-center">
                    <img src="images/user1.png" class="testimonial-avatar" alt="User 1">
                    <div class="testimonial-name">Aarav Mehta</div>
                    <div class="testimonial-role">Warehouse Manager</div>
                    <p class="testimonial-text">“This inventory system simplified our daily operations. The UI is clean and easy to navigate!”</p>
                </div>
            </div>
            <!-- Testimonial 2 -->
            <div class="col-md-4">
                <div class="testimonial-card text-center">
                    <img src="images/user2.png" class="testimonial-avatar" alt="User 2">
                    <div class="testimonial-name">Ishita Rao</div>
                    <div class="testimonial-role">Retail Owner</div>
                    <p class="testimonial-text">“Low stock alerts and real-time updates saved me from many stockouts. Love the dark mode too!”</p>
                </div>
            </div>
            <!-- Testimonial 3 -->
            <div class="col-md-4">
                <div class="testimonial-card text-center">
                    <img src="images/user3.png" class="testimonial-avatar" alt="User 3">
                    <div class="testimonial-name">Rakprit Sharma</div>
                    <div class="testimonial-role">Tech Consultant</div>
                    <p class="testimonial-text">“It's well-optimized and scalable. Perfect for startups managing electronics or any products.”</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Toggle dark mode
        function toggleDarkMode() {
            const isDark = document.body.classList.toggle('dark-mode');
            localStorage.setItem('darkMode', isDark);
        }

        // Load user's theme preference
        window.onload = () => {
            if (localStorage.getItem('darkMode') === 'true') {
                document.body.classList.add('dark-mode');
            }
        };
    </script>

</body>

</html>