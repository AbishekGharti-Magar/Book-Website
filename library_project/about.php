<style>
.about-section {
    background: radial-gradient(circle at top, #0f2027, #000);
    color: #ffffff;
    text-align: center;
}

.about-title {
    font-size: 2.6rem;
    font-weight: 800;
    color: #00ffd5;
    text-shadow: 0 0 12px rgba(0,255,213,0.6);
}

.about-subtitle {
    color: #bdbdbd;
    max-width: 650px;
    margin: auto;
}

.about-card {
    background: rgba(255,255,255,0.05);
    border-radius: 18px;
    padding: 30px;
    backdrop-filter: blur(10px);
    box-shadow: 0 10px 35px rgba(0,0,0,0.6);
    transition: all 0.35s ease;
}

.about-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 45px rgba(0,255,255,0.4);
}

.about-card.highlight {
    border: 1px solid rgba(0,255,213,0.4);
}

.card-title {
    color: #00bfff;
    font-weight: 700;
}

.custom-list {
    list-style: none;
    padding-left: 0;
}

.custom-list li {
    padding-left: 28px;
    margin-bottom: 10px;
    position: relative;
}

.custom-list li::before {
    content: "✔";
    position: absolute;
    left: 0;
    color: #00ff7f;
}

.about-wide-card {
    background: linear-gradient(135deg, #1e1e1e, #111);
    padding: 35px;
    border-radius: 20px;
    box-shadow: 0 12px 40px rgba(0,0,0,0.7);
}

.tech-list div {
    font-weight: 600;
    color: #ffcc00;
}

.future-title {
    color: #ff6b6b;
    font-weight: 700;
}

.future-text {
    max-width: 750px;
    margin: auto;
    color: #cccccc;
}
</style>

<section id="about" class="py-5 about-section">
    <div class="container">

        <!-- Heading -->
        <div class="text-center mb-5">
            <h2 class="about-title">About Our Digital Library</h2>
            <p class="about-subtitle">
                A modern platform designed to manage, access, and share knowledge digitally
            </p>
        </div>

        <!-- Main Content -->
        <div class="row g-4 align-items-stretch">

            <!-- Left Card -->
            <div class="col-md-6">
                <div class="about-card h-100">
                    <h4 class="card-title">📘 What is this System?</h4>
                    <p>
                        This Library Management System is a web-based application that allows 
                        users to explore, view, and download books in PDF format easily. 
                        It eliminates the need for physical books by providing a centralized 
                        digital library accessible anytime.
                    </p>

                    <h4 class="card-title mt-4">👥 Who is it for?</h4>
                    <ul class="custom-list">
                        <li>Students preparing for exams</li>
                        <li>Readers looking for digital books</li>
                        <li>Administrators managing library resources</li>
                    </ul>
                </div>
            </div>

            <!-- Right Card -->
            <div class="col-md-6">
                <div class="about-card highlight h-100">
                    <h4 class="card-title">⚙️ Key Features</h4>
                    <ul class="custom-list">
                        <li>Secure admin authentication</li>
                        <li>Upload books in PDF format</li>
                        <li>Upload cover images (JPG only)</li>
                        <li>Public book listing with download option</li>
                        <li>Complete CRUD functionality</li>
                        <li>Responsive and user-friendly interface</li>
                    </ul>
                </div>
            </div>

        </div>

        <!-- Tech Stack -->
        <div class="row mt-5">
            <div class="col-12">
                <div class="about-wide-card">
                    <h4 class="card-title text-center">🛠 Technologies Used</h4>
                    <div class="row text-center mt-3 tech-list">
                        <div class="col-md-3">HTML5</div>
                        <div class="col-md-3">CSS3 & Bootstrap 5</div>
                        <div class="col-md-3">PHP</div>
                        <div class="col-md-3">MySQL</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Future Scope -->
        <div class="row mt-5">
            <div class="col-12 text-center">
                <h4 class="future-title">🚀 Future Enhancements</h4>
                <p class="future-text">
                    This system can be further enhanced by introducing book categories, 
                    advanced search and filtering, online PDF preview, user accounts, 
                    and analytics for tracking downloads.
                </p>
            </div>
        </div>

    </div>
</section>
