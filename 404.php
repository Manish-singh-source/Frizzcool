<?php include 'header.php';?>
<?php
// Set 404 HTTP status header
http_response_code(404);
?>


<title>404 - Page Not Found | Frizcool India (I) PVT LTD</title>
<!-- CSS Files -->


<style>
/* Custom 404 Page Styles */
.error-section {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #f5f7fa 0%, #e4e8ec 100%);
    padding: 60px 20px 0px 20px;
    position: relative;
    overflow: hidden;
}


.error-container {
    text-align: center;
    position: relative;
    z-index: 1;
    margin-top: 100px;
}

.error-404 {
    font-size: 180px;
    font-weight: 800;
    line-height: 1;
    background: #f38446;
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 20px;
    animation: float 3s ease-in-out infinite;
}

@keyframes float {

    0%,
    100% {
        transform: translateY(0);
    }

    50% {
        transform: translateY(-10px);
    }
}

.error-title {
    font-size: 36px;
    font-weight: 700;
    color: #0a2540;
    margin-bottom: 15px;
}

.error-subtitle {
    font-size: 18px;
    color: #555;
    margin-bottom: 40px;
    line-height: 1.6;
}

.error-icon {
    width: 120px;
    height: 120px;
    margin: 0 auto 30px;
    background: #f38446;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 20px 40px rgb(243 132 70 / 30%);;
}

.error-icon i {
    font-size: 60px;
    color: white;
}

.error-actions {
    display: flex;
    gap: 15px;
    justify-content: center;
    flex-wrap: wrap;
    margin-bottom: 40px;
}

.btn-home,
.btn-back {
    padding: 14px 35px;
    font-size: 16px;
    font-weight: 600;
    border-radius: 8px;
    transition: all 0.3s ease;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.btn-home {
    background: linear-gradient(135deg, #009cde 0%, #005691 100%);
    color: white;
    border: none;
}

.btn-home:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 30px rgba(0, 156, 222, 0.4);
    color: white;
}

.btn-back {
    background: transparent;
    color: #009cde;
    border: 2px solid #009cde;
}

.btn-back:hover {
    background: #009cde;
    color: white;
    transform: translateY(-2px);
}

.helpful-links {
    background: white;
    border-radius: 16px;
    padding: 30px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
}

.helpful-links h5 {
    color: #0a2540;
    font-weight: 700;
    margin-bottom: 20px;
    font-size: 18px;
}

.helpful-links ul {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 20px;
}

.helpful-links ul li a {
    color: #555;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 8px;
}

.helpful-links ul li a:hover {
    color: #009cde;
}

.helpful-links ul li a i {
    font-size: 14px;
}

.divider {
    height: 1px;
    background: linear-gradient(to right, transparent, #ddd, transparent);
    margin: 30px 0;
}

.search-box {
    max-width: 400px;
    margin: 0 auto 30px;
}

.search-box input {
    width: 100%;
    padding: 15px 50px 15px 20px;
    border: 2px solid #e0e0e0;
    border-radius: 50px;
    font-size: 16px;
    outline: none;
    transition: all 0.3s ease;
}

.search-box input:focus {
    border-color: #009cde;
    box-shadow: 0 0 0 4px rgba(0, 156, 222, 0.1);
}

.search-box button {
    position: absolute;
    right: 5px;
    top: 50%;
    transform: translateY(-50%);
    background: #009cde;
    color: white;
    border: none;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    cursor: pointer;
    transition: all 0.3s ease;
}

.search-box button:hover {
    background: #005691;
}

.search-box {
    position: relative;
}

.requested-url {
    background: #fff3cd;
    border: 1px solid #ffc107;
    border-radius: 8px;
    padding: 15px;
    margin-bottom: 30px;
    font-size: 14px;
    color: #856404;
}

@media (max-width: 768px) {
    .error-404 {
        font-size: 120px;
    }

    .error-title {
        font-size: 28px;
    }

    .error-subtitle {
        font-size: 16px;
    }

    .helpful-links ul {
        flex-direction: column;
        align-items: center;
    }

    .error-actions {
        flex-direction: column;
        align-items: center;
    }


}
</style>

<?php include 'navbar.php';?>
<!-- Navigation Start -->


<!-- Error Section -->
<section class="error-section">
    <div class="container">
        <div class="error-container">
            <!-- Requested URL Info -->
            <?php if (isset($_SERVER['REQUEST_URI'])): ?>
            <div class="requested-url">
                <i class="bi bi-info-circle me-2"></i>
                The requested URL <strong><?php echo htmlspecialchars($_SERVER['REQUEST_URI']); ?></strong> was not
                found on this server.
            </div>
            <?php endif; ?>

            <!-- Error Icon -->
            <div class="error-icon">
                <i class="bi bi-exclamation-triangle-fill"></i>
            </div>

            <!-- 404 Number -->
            <div class="error-404">404</div>

            <!-- Error Title -->
            <h1 class="error-title">Oops! Page Not Found</h1>

            <!-- Error Message -->
            <p class="error-subtitle">
                The page you're looking for doesn't exist or has been moved.
                Don't worry, we can help you find your way back.
            </p>

            <!-- Search Box -->
            <!-- <div class="search-box">
                <form action="index.php" method="GET">
                    <input type="text" name="s" placeholder="Search our products...">
                    <button type="submit"><i class="bi bi-search"></i></button>
                </form>
            </div> -->

            <!-- Action Buttons -->
            <div class="error-actions">
                <div class="menu_side_area">
                    <a href="index.php" class="btn-main bg-color-2"> <i class="bi bi-house-door me-2"></i>Back to
                        Home</a>
                    <span id="menu-btn"></span>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php';?>