<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Landing Page</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- Lottie player straight from lottie website --> 
    <script src="https://unpkg.com/@dotlottie/player-component@2.7.12/dist/dotlottie-player.mjs" type="module"></script>
  </head>
  <body>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Club Central</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>



    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">Club Central</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="#">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Search</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="favoriteclubs.php">Favorite Clubs</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="profile.php">Profile</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="projectS.php">About the Project</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="team.php">About Us</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="hero-wrapper">
        <!-- Lottie Background -->
        <div class="lottie-container">
            <dotlottie-player 
                src="https://lottie.host/3532c582-ed08-40fd-b5c4-9a4b1d8c3508/KjWQS2qPAC.lottie" 
                background="transparent" 
                speed="1" 
                style="width: 100%; height: 100%;" 
                loop 
                autoplay
            ></dotlottie-player>
        </div>
        <!--changed hero section to overlay on top of the lottie file as a background -->
        <div class="content-overlay">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8 text-center hero-content">
                        <h1 class="display-4 fw-bold">Connect. Discover. Belong.</h1>
                        <h2 class="subtitle">Finding the perfect club has never been so easy.</h2>
                        <p class="lead">Whether you're a student looking for new experiences or a club ready to grow, Club Central brings <span class="highlight">You</span> and your campus connections to life.</p>
                        <div class="mt-4">
                            <a href="login.php" class="btn btn-primary btn-lg">Login</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


        <!-- New Features Section using cards and icons  -->
        <section class="features">
        <div class="container">
            <div class="row text-center">
                <div class="col-12">
                    <h2 class="section-title">Why Choose Club Central?</h2>
                </div>
            </div>
            <div class="row mt-5">
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-people"></i>
                        </div>
                        <h3>Connect</h3>
                        <p>Find like-minded individuals and build meaningful connections with students who share your interests.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-search"></i>
                        </div>
                        <h3>Discover</h3>
                        <p>Explore a wide range of clubs and activities that match your passions and help you grow.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-house-heart"></i>
                        </div>
                        <h3>Belong</h3>
                        <p>Find your community and create a sense of belonging within your campus environment.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="cta">
        <div class="container text-center">
            <h2>Ready to find your perfect club?</h2>
            <p>Join thousands of students who have found their community through Club Central.</p>
            <a href="login.php" class="btn btn-primary btn-lg mt-3">Get Started Today</a>
        </div>
    </section>
</div>
<script src="js/site.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
