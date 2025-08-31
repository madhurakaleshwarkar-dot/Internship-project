<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>FAQs - ElectroTrack</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f5f7fa;
      color: #333;
      font-family: 'Segoe UI', sans-serif;
      transition: background-color 0.3s, color 0.3s;
    }

    body.dark-mode {
      background-color: #121212;
      color: #f1f1f1;
    }

    /* Navbar */
    .navbar {
      background-color: #1e293b;
      color: #fff;
      padding: 10px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .navbar h4 {
      margin: 0;
      color: #fff;
    }

    .toggle-mode {
      background: rgba(255, 255, 255, 0.1);
      padding: 6px 12px;
      border-radius: 20px;
      cursor: pointer;
      color: #fff;
      font-size: 16px;
    }

    .accordion-button:not(.collapsed) {
      background-color: #007bff;
      color: white;
    }

    .accordion-body {
      background-color: inherit;
    }

    .dark-mode .accordion-button {
      background-color: #1e1e1e;
      color: #f1f1f1;
    }

    .dark-mode .accordion-button:not(.collapsed) {
      background-color: #007bff;
    }

    .dark-mode .accordion-body {
      background-color: #1e1e1e;
      color: #f1f1f1;
    }
  </style>
</head>
<body>

  <!-- 🧭 Navbar -->
  <div class="navbar">
    <h4>❓ FAQs - ElectroTrack</h4>
    <div class="toggle-mode" onclick="toggleDark()">🌙 / ☀️</div>
  </div>

  <div class="container my-5">
    <h2 class="mb-4 text-center">❓ Frequently Asked Questions</h2>

    <div class="accordion" id="faqAccordion">

      <!-- FAQ 1 -->
      <div class="accordion-item">
        <h2 class="accordion-header" id="faq1-heading">
          <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
            1️⃣ How do I add a new product to the inventory?
          </button>
        </h2>
        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
          <div class="accordion-body">
            To add a product, go to the Dashboard and click on “Add Product.” Fill in the product details and submit the form.
          </div>
        </div>
      </div>

      <!-- FAQ 2 -->
      <div class="accordion-item">
        <h2 class="accordion-header" id="faq2-heading">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
            2️⃣ What does “Low Stock” mean?
          </button>
        </h2>
        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
          <div class="accordion-body">
            Low Stock means the quantity is below the minimum threshold (e.g., less than 5 units). These products will show up in the Low Stock section.
          </div>
        </div>
      </div>

      <!-- FAQ 3 -->
      <div class="accordion-item">
        <h2 class="accordion-header" id="faq3-heading">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
            3️⃣ How do I switch to dark mode?
          </button>
        </h2>
        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
          <div class="accordion-body">
            Click the 🌙 / ☀️ toggle button in the top right. The system remembers your choice.
          </div>
        </div>
      </div>

      <!-- FAQ 4 -->
      <div class="accordion-item">
        <h2 class="accordion-header" id="faq4-heading">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
            4️⃣ Can multiple users access the system?
          </button>
        </h2>
        <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
          <div class="accordion-body">
            Currently, only one admin user is supported. Multi-user access is planned for future updates.
          </div>
        </div>
      </div>

    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    function toggleDark() {
      document.body.classList.toggle("dark-mode");
      localStorage.setItem("darkMode", document.body.classList.contains("dark-mode"));
    }

    window.onload = () => {
      const dark = localStorage.getItem("darkMode") === "true";
      if (dark) document.body.classList.add("dark-mode");
    };
  </script>
</body>
</html>