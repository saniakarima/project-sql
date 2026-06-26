<?php
ob_start();
require_once 'config/database.php';

// Jika sudah login, redirect sesuai role
if (isLoggedIn()) {
    if (isAdmin()) {
        header("Location: dashboard_admin.php");
    } else {
        header("Location: dashboard_customer.php");
    }
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SewaKendaraan - Sistem Penyewaan Kendaraan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
            background: #ffffff;
        }

        /* ===== NAVBAR ===== */
        .navbar-custom {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            padding: 15px 0;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            transition: all 0.4s ease;
        }

        .navbar-custom.scrolled {
            background: rgba(255, 255, 255, 0.98);
            box-shadow: 0 4px 30px rgba(0,0,0,0.08);
            padding: 10px 0;
        }

        .navbar-custom .navbar-brand {
            font-weight: 800;
            font-size: 1.6rem;
            background: linear-gradient(135deg, #6C63FF 0%, #4A43D4 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: -0.5px;
        }

        .navbar-custom .navbar-brand i {
            -webkit-text-fill-color: #6C63FF;
        }

        .navbar-custom .nav-link {
            color: #1a1a2e !important;
            font-weight: 500;
            font-size: 0.95rem;
            padding: 8px 20px !important;
            transition: all 0.3s ease;
            position: relative;
        }

        .navbar-custom .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 2px;
            background: linear-gradient(135deg, #6C63FF, #4A43D4);
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }

        .navbar-custom .nav-link:hover::after {
            width: 60%;
        }

        .navbar-custom .nav-link:hover {
            color: #6C63FF !important;
            transform: translateY(-2px);
        }

        .btn-login-nav {
            background: linear-gradient(135deg, #6C63FF 0%, #4A43D4 100%) !important;
            color: white !important;
            border-radius: 50px !important;
            padding: 10px 30px !important;
            font-weight: 600 !important;
            transition: all 0.3s ease !important;
            box-shadow: 0 4px 15px rgba(108, 99, 255, 0.3);
        }

        .btn-login-nav:hover {
            transform: translateY(-3px) !important;
            box-shadow: 0 8px 30px rgba(108, 99, 255, 0.4) !important;
        }

        .btn-login-nav::after {
            display: none !important;
        }

        .btn-register-nav {
            background: transparent !important;
            color: #1a1a2e !important;
            border: 2px solid #e0e0e0 !important;
            border-radius: 50px !important;
            padding: 10px 30px !important;
            font-weight: 600 !important;
            transition: all 0.3s ease !important;
        }

        .btn-register-nav:hover {
            border-color: #6C63FF !important;
            color: #6C63FF !important;
            transform: translateY(-3px) !important;
        }

        .btn-register-nav::after {
            display: none !important;
        }

        /* ===== HERO SECTION ===== */
        .hero-section {
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 120px 0 80px;
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, #f8f7ff 0%, #f0eeff 50%, #e8e5ff 100%);
        }

        .hero-section .floating-shapes {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            overflow: hidden;
            pointer-events: none;
        }

        .hero-section .shape {
            position: absolute;
            border-radius: 50%;
            opacity: 0.1;
            animation: floatShape 15s infinite ease-in-out;
        }

        .hero-section .shape:nth-child(1) {
            width: 400px;
            height: 400px;
            background: #6C63FF;
            top: -100px;
            right: -100px;
            animation-delay: 0s;
        }

        .hero-section .shape:nth-child(2) {
            width: 300px;
            height: 300px;
            background: #FF6B6B;
            bottom: -80px;
            left: -80px;
            animation-delay: -5s;
        }

        .hero-section .shape:nth-child(3) {
            width: 200px;
            height: 200px;
            background: #4ECDC4;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            animation-delay: -10s;
        }

        @keyframes floatShape {
            0%, 100% { transform: translate(0, 0) scale(1); }
            33% { transform: translate(30px, -30px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
        }

        .hero-section .hero-badge {
            display: inline-block;
            background: rgba(108, 99, 255, 0.1);
            color: #6C63FF;
            padding: 8px 24px;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 20px;
            border: 1px solid rgba(108, 99, 255, 0.15);
        }

        .hero-section h1 {
            font-size: 4.2rem;
            font-weight: 900;
            line-height: 1.1;
            color: #1a1a2e;
            margin-bottom: 20px;
            letter-spacing: -2px;
        }

        .hero-section h1 .gradient-text {
            background: linear-gradient(135deg, #6C63FF 0%, #4A43D4 50%, #FF6B6B 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-size: 200% 200%;
            animation: gradientMove 3s ease-in-out infinite;
        }

        @keyframes gradientMove {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }

        .hero-section p {
            font-size: 1.2rem;
            color: #6b6b8a;
            line-height: 1.8;
            max-width: 500px;
            margin-bottom: 35px;
            font-weight: 400;
        }

        .hero-section .btn-hero {
            background: linear-gradient(135deg, #6C63FF 0%, #4A43D4 100%);
            color: white;
            padding: 16px 45px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.4s ease;
            box-shadow: 0 8px 35px rgba(108, 99, 255, 0.35);
            border: none;
            text-decoration: none;
            display: inline-block;
        }

        .hero-section .btn-hero:hover {
            transform: translateY(-5px) scale(1.02);
            box-shadow: 0 15px 50px rgba(108, 99, 255, 0.45);
        }

        .hero-section .hero-features {
            margin-top: 35px;
            display: flex;
            gap: 30px;
            flex-wrap: wrap;
        }

        .hero-section .hero-features span {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #4a4a6a;
            font-weight: 500;
            font-size: 0.95rem;
        }

        .hero-section .hero-features i {
            color: #6C63FF;
            font-size: 1.2rem;
        }

        .hero-section .hero-image {
            position: relative;
            animation: floatImage 4s ease-in-out infinite;
        }

        @keyframes floatImage {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }

        .hero-section .hero-image-wrapper {
            background: linear-gradient(135deg, rgba(108, 99, 255, 0.05), rgba(108, 99, 255, 0.1));
            border-radius: 50% 50% 30% 70% / 50% 30% 70% 50%;
            padding: 40px;
            position: relative;
        }

        .hero-section .hero-image-wrapper .car-icon {
            font-size: 18rem;
            color: #6C63FF;
            opacity: 0.8;
            display: block;
            animation: pulseIcon 3s ease-in-out infinite;
        }

        @keyframes pulseIcon {
            0%, 100% { transform: scale(1); opacity: 0.8; }
            50% { transform: scale(1.05); opacity: 1; }
        }

        .hero-section .floating-cards {
            position: absolute;
            background: white;
            border-radius: 20px;
            padding: 15px 25px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
            display: flex;
            align-items: center;
            gap: 12px;
            animation: floatCard 5s ease-in-out infinite;
        }

        .hero-section .floating-cards:nth-child(2) {
            top: 10%;
            right: -5%;
            animation-delay: -1s;
        }

        .hero-section .floating-cards:nth-child(3) {
            bottom: 15%;
            left: -8%;
            animation-delay: -2.5s;
        }

        @keyframes floatCard {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-15px); }
        }

        .hero-section .floating-cards .card-icon {
            width: 45px;
            height: 45px;
            border-radius: 12px;
            background: rgba(108, 99, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            color: #6C63FF;
        }

        .hero-section .floating-cards .card-text {
            font-weight: 600;
            color: #1a1a2e;
            font-size: 0.9rem;
        }

        .hero-section .floating-cards .card-text small {
            display: block;
            font-weight: 400;
            color: #6b6b8a;
            font-size: 0.75rem;
        }

        /* ===== TRUSTED BY ===== */
        .trusted-section {
            padding: 40px 0;
            background: white;
            border-top: 1px solid rgba(0,0,0,0.03);
            border-bottom: 1px solid rgba(0,0,0,0.03);
        }

        .trusted-section .brands {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 60px;
            flex-wrap: wrap;
        }

        .trusted-section .brands span {
            font-weight: 600;
            font-size: 1.3rem;
            color: #b0b0c8;
            opacity: 0.6;
            transition: all 0.3s ease;
            letter-spacing: 2px;
        }

        .trusted-section .brands span:hover {
            opacity: 1;
            color: #6C63FF;
        }

        /* ===== FEATURES ===== */
        .features-section {
            padding: 100px 0;
            background: #fafaff;
        }

        .features-section .section-label {
            display: inline-block;
            background: rgba(108, 99, 255, 0.08);
            color: #6C63FF;
            padding: 6px 20px;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .features-section h2 {
            font-size: 2.8rem;
            font-weight: 800;
            color: #1a1a2e;
            margin-bottom: 15px;
        }

        .features-section .subtitle {
            color: #6b6b8a;
            font-size: 1.1rem;
            max-width: 500px;
            margin: 0 auto 50px;
        }

        .feature-card {
            background: white;
            padding: 40px 30px;
            border-radius: 24px;
            transition: all 0.5s cubic-bezier(0.23, 1, 0.32, 1);
            height: 100%;
            border: 1px solid rgba(108, 99, 255, 0.05);
            position: relative;
            overflow: hidden;
        }

        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(108, 99, 255, 0.02), rgba(108, 99, 255, 0.05));
            opacity: 0;
            transition: all 0.5s ease;
            border-radius: 24px;
        }

        .feature-card:hover::before {
            opacity: 1;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 60px rgba(108, 99, 255, 0.12);
            border-color: rgba(108, 99, 255, 0.15);
        }

        .feature-card .icon-wrapper {
            width: 70px;
            height: 70px;
            border-radius: 20px;
            background: linear-gradient(135deg, rgba(108, 99, 255, 0.08), rgba(108, 99, 255, 0.15));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: #6C63FF;
            margin-bottom: 20px;
            transition: all 0.4s ease;
        }

        .feature-card:hover .icon-wrapper {
            background: linear-gradient(135deg, #6C63FF, #4A43D4);
            color: white;
            transform: scale(1.05) rotate(-5deg);
        }

        .feature-card h5 {
            font-weight: 700;
            font-size: 1.2rem;
            color: #1a1a2e;
            margin-bottom: 12px;
        }

        .feature-card p {
            color: #6b6b8a;
            font-size: 0.95rem;
            line-height: 1.7;
            margin-bottom: 0;
        }

        /* ===== STATS ===== */
        .stats-section {
            padding: 80px 0;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            position: relative;
            overflow: hidden;
        }

        .stats-section::before {
            content: '';
            position: absolute;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(108, 99, 255, 0.08) 0%, transparent 70%);
            top: -200px;
            right: -200px;
        }

        .stats-section::after {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(108, 99, 255, 0.05) 0%, transparent 70%);
            bottom: -150px;
            left: -150px;
        }

        .stat-item {
            text-align: center;
            position: relative;
            z-index: 1;
        }

        .stat-item .stat-number {
            font-size: 3rem;
            font-weight: 800;
            color: white;
            margin-bottom: 5px;
            background: linear-gradient(135deg, #6C63FF, #4ECDC4);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .stat-item .stat-label {
            color: rgba(255,255,255,0.6);
            font-size: 0.95rem;
            font-weight: 400;
        }

        /* ===== HOW IT WORKS ===== */
        .how-section {
            padding: 100px 0;
            background: white;
        }

        .how-section .section-label {
            display: inline-block;
            background: rgba(108, 99, 255, 0.08);
            color: #6C63FF;
            padding: 6px 20px;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .how-section h2 {
            font-size: 2.8rem;
            font-weight: 800;
            color: #1a1a2e;
            margin-bottom: 15px;
        }

        .step-card {
            text-align: center;
            padding: 30px 20px;
            position: relative;
        }

        .step-card .step-number {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: linear-gradient(135deg, #6C63FF, #4A43D4);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
            font-weight: 800;
            margin: 0 auto 20px;
            box-shadow: 0 8px 25px rgba(108, 99, 255, 0.25);
            transition: all 0.4s ease;
        }

        .step-card:hover .step-number {
            transform: scale(1.1) rotate(-5deg);
        }

        .step-card .step-connector {
            position: absolute;
            top: 55px;
            right: -20%;
            width: 40%;
            height: 2px;
            background: linear-gradient(90deg, rgba(108, 99, 255, 0.2), rgba(108, 99, 255, 0.05));
        }

        .step-card:last-child .step-connector {
            display: none;
        }

        .step-card h5 {
            font-weight: 700;
            color: #1a1a2e;
            margin-bottom: 10px;
        }

        .step-card p {
            color: #6b6b8a;
            font-size: 0.95rem;
            line-height: 1.7;
            max-width: 250px;
            margin: 0 auto;
        }

        /* ===== TESTIMONIALS ===== */
        .testimonial-section {
            padding: 100px 0;
            background: #fafaff;
        }

        .testimonial-section .section-label {
            display: inline-block;
            background: rgba(108, 99, 255, 0.08);
            color: #6C63FF;
            padding: 6px 20px;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .testimonial-section h2 {
            font-size: 2.8rem;
            font-weight: 800;
            color: #1a1a2e;
            margin-bottom: 15px;
        }

        .testimonial-card {
            background: white;
            padding: 35px;
            border-radius: 24px;
            box-shadow: 0 5px 30px rgba(0,0,0,0.04);
            transition: all 0.4s ease;
            height: 100%;
            border: 1px solid rgba(108, 99, 255, 0.04);
        }

        .testimonial-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 50px rgba(108, 99, 255, 0.08);
            border-color: rgba(108, 99, 255, 0.08);
        }

        .testimonial-card .stars {
            color: #FFD93D;
            font-size: 1.1rem;
            margin-bottom: 15px;
            letter-spacing: 2px;
        }

        .testimonial-card .quote {
            font-size: 1rem;
            color: #1a1a2e;
            line-height: 1.8;
            font-style: italic;
            margin-bottom: 20px;
        }

        .testimonial-card .author-wrapper {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .testimonial-card .author-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(135deg, #6C63FF, #4A43D4);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 1.2rem;
        }

        .testimonial-card .author-name {
            font-weight: 600;
            color: #1a1a2e;
            margin-bottom: 0;
        }

        .testimonial-card .author-role {
            color: #6b6b8a;
            font-size: 0.85rem;
        }

        /* ===== CTA SECTION ===== */
        .cta-section {
            padding: 100px 0;
            background: linear-gradient(135deg, #6C63FF 0%, #4A43D4 50%, #2D1B69 100%);
            position: relative;
            overflow: hidden;
        }

        .cta-section::before {
            content: '';
            position: absolute;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(255,255,255,0.05) 0%, transparent 70%);
            top: -200px;
            right: -100px;
        }

        .cta-section::after {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(255,255,255,0.03) 0%, transparent 70%);
            bottom: -150px;
            left: -100px;
        }

        .cta-section h2 {
            font-size: 3rem;
            font-weight: 800;
            color: white;
            margin-bottom: 20px;
            position: relative;
            z-index: 1;
        }

        .cta-section p {
            color: rgba(255,255,255,0.8);
            font-size: 1.2rem;
            max-width: 500px;
            margin: 0 auto 35px;
            position: relative;
            z-index: 1;
        }

        .cta-section .btn-cta {
            background: white;
            color: #6C63FF;
            padding: 16px 50px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1.1rem;
            transition: all 0.4s ease;
            box-shadow: 0 8px 35px rgba(0,0,0,0.15);
            text-decoration: none;
            display: inline-block;
            position: relative;
            z-index: 1;
        }

        .cta-section .btn-cta:hover {
            transform: translateY(-5px) scale(1.02);
            box-shadow: 0 15px 50px rgba(0,0,0,0.25);
        }

        /* ===== FOOTER ===== */
        .footer {
            background: #0f0f1a;
            color: rgba(255,255,255,0.7);
            padding: 60px 0 30px;
        }

        .footer h5 {
            color: white;
            font-weight: 700;
            margin-bottom: 20px;
            font-size: 1.1rem;
        }

        .footer .brand-text {
            font-size: 1.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, #6C63FF, #4ECDC4);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .footer a {
            color: rgba(255,255,255,0.6);
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-block;
            margin-bottom: 8px;
        }

        .footer a:hover {
            color: #6C63FF;
            transform: translateX(5px);
        }

        .footer .social-icons a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
            margin-right: 10px;
            transition: all 0.3s ease;
        }

        .footer .social-icons a:hover {
            background: #6C63FF;
            transform: translateY(-5px);
            color: white;
        }

        .footer .copyright {
            border-top: 1px solid rgba(255,255,255,0.05);
            padding-top: 30px;
            margin-top: 40px;
            text-align: center;
            font-size: 0.9rem;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 991px) {
            .hero-section h1 {
                font-size: 2.8rem;
            }
            
            .hero-section .hero-image-wrapper .car-icon {
                font-size: 12rem;
            }
            
            .step-card .step-connector {
                display: none;
            }
            
            .features-section h2,
            .how-section h2,
            .testimonial-section h2 {
                font-size: 2.2rem;
            }
            
            .cta-section h2 {
                font-size: 2.2rem;
            }
        }

        @media (max-width: 768px) {
            .hero-section {
                padding: 100px 0 50px;
            }
            
            .hero-section h1 {
                font-size: 2.2rem;
            }
            
            .hero-section .hero-image-wrapper .car-icon {
                font-size: 8rem;
            }
            
            .hero-section .hero-features {
                gap: 15px;
            }
            
            .stat-item .stat-number {
                font-size: 2rem;
            }
            
            .trusted-section .brands {
                gap: 30px;
            }
            
            .trusted-section .brands span {
                font-size: 1rem;
            }
            
            .cta-section h2 {
                font-size: 1.8rem;
            }
        }

        /* ===== SCROLL ANIMATIONS ===== */
        .reveal {
            opacity: 0;
            transform: translateY(40px);
            transition: all 0.8s cubic-bezier(0.23, 1, 0.32, 1);
        }

        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        .reveal-left {
            opacity: 0;
            transform: translateX(-60px);
            transition: all 0.8s cubic-bezier(0.23, 1, 0.32, 1);
        }

        .reveal-left.active {
            opacity: 1;
            transform: translateX(0);
        }

        .reveal-right {
            opacity: 0;
            transform: translateX(60px);
            transition: all 0.8s cubic-bezier(0.23, 1, 0.32, 1);
        }

        .reveal-right.active {
            opacity: 1;
            transform: translateX(0);
        }
    </style>
</head>
<body>

<!-- ===== NAVBAR ===== -->
<nav class="navbar navbar-expand-lg navbar-custom" id="navbar">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <i class="bi bi-car-front"></i> SewaKendaraan
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link" href="#features">Fitur</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#how-it-works">Cara Kerja</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#testimonials">Testimoni</a>
                </li>
                <li class="nav-item ms-2">
                    <a class="nav-link btn-login-nav" href="login.php">
                        <i class="bi bi-box-arrow-in-right"></i> Login
                    </a>
                </li>
                <li class="nav-item ms-2">
                    <a class="nav-link btn-register-nav" href="register.php">
                        <i class="bi bi-person-plus"></i> Daftar
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- ===== HERO SECTION ===== -->
<section class="hero-section" id="home">
    <div class="floating-shapes">
        <div class="shape"></div>
        <div class="shape"></div>
        <div class="shape"></div>
    </div>
    
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="hero-badge">
                    <i class="bi bi-rocket"></i> Platform Penyewaan Terpercaya
                </div>
                <h1>
                    Sewa Kendaraan <br>
                    <span class="gradient-text">Mudah & Cepat</span>
                </h1>
                <p>
                    Sistem penyewaan kendaraan modern untuk mobil dan motor. 
                    Proses mudah, transparan, dan terpercaya dengan dukungan 24/7.
                </p>
                <a href="register.php" class="btn-hero">
                    <i class="bi bi-rocket"></i> Mulai Sekarang
                </a>
                <div class="hero-features">
                    <span><i class="bi bi-check-circle-fill"></i> Tanpa ribet</span>
                    <span><i class="bi bi-check-circle-fill"></i> Harga transparan</span>
                    <span><i class="bi bi-check-circle-fill"></i> 24/7 support</span>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="hero-image">
                    <div class="hero-image-wrapper">
                        <i class="bi bi-car-front car-icon"></i>
                    </div>
                    <div class="floating-cards">
                        <div class="card-icon"><i class="bi bi-car-front"></i></div>
                        <div class="card-text">
                            50+ Kendaraan
                            <small>Tersedia untuk disewa</small>
                        </div>
                    </div>
                    <div class="floating-cards">
                        <div class="card-icon"><i class="bi bi-people"></i></div>
                        <div class="card-text">
                            500+ Customer
                            <small>Puas dengan layanan</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== TRUSTED BY ===== -->
<section class="trusted-section">
    <div class="container">
        <div class="brands">
            <span>✦ TOYOTA</span>
            <span>✦ HONDA</span>
            <span>✦ YAMAHA</span>
            <span>✦ SUZUKI</span>
            <span>✦ BMW</span>
        </div>
    </div>
</section>

<!-- ===== STATS ===== -->
<section class="stats-section">
    <div class="container">
        <div class="row">
            <div class="col-md-3 col-sm-6 mb-4 mb-md-0">
                <div class="stat-item">
                    <div class="stat-number" data-count="50">0</div>
                    <div class="stat-label">Kendaraan Tersedia</div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-4 mb-md-0">
                <div class="stat-item">
                    <div class="stat-number" data-count="500">0</div>
                    <div class="stat-label">Customer Puas</div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-4 mb-md-0">
                <div class="stat-item">
                    <div class="stat-number" data-count="98">0</div>
                    <div class="stat-label">% Tingkat Kepuasan</div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stat-item">
                    <div class="stat-number" data-count="24">0</div>
                    <div class="stat-label">Jam Support / 7 Hari</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== FEATURES ===== -->
<section class="features-section" id="features">
    <div class="container">
        <div class="text-center reveal">
            <div class="section-label">✨ Fitur Unggulan</div>
            <h2>Kenapa Pilih Kami?</h2>
            <p class="subtitle">Nikmati kemudahan menyewa kendaraan dengan fitur-fitur terbaik</p>
        </div>
        <div class="row">
            <div class="col-md-4 mb-4 reveal" style="transition-delay: 0.1s;">
                <div class="feature-card">
                    <div class="icon-wrapper">
                        <i class="bi bi-search"></i>
                    </div>
                    <h5>Cari Kendaraan</h5>
                    <p>Temukan mobil atau motor yang sesuai dengan kebutuhan Anda dengan mudah dan cepat.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4 reveal" style="transition-delay: 0.2s;">
                <div class="feature-card">
                    <div class="icon-wrapper">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                    <h5>Sewa Online</h5>
                    <p>Proses sewa online tanpa ribet, cukup pilih tanggal dan kendaraan langsung jadi.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4 reveal" style="transition-delay: 0.3s;">
                <div class="feature-card">
                    <div class="icon-wrapper">
                        <i class="bi bi-credit-card"></i>
                    </div>
                    <h5>Pembayaran Mudah</h5>
                    <p>Bayar dengan berbagai metode: Tunai, Transfer Bank, atau E-Wallet favorit Anda.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4 reveal" style="transition-delay: 0.4s;">
                <div class="feature-card">
                    <div class="icon-wrapper">
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <h5>Riwayat Sewa</h5>
                    <p>Lihat riwayat sewa Anda kapan saja untuk memudahkan tracking dan pengelolaan.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4 reveal" style="transition-delay: 0.5s;">
                <div class="feature-card">
                    <div class="icon-wrapper">
                        <i class="bi bi-bar-chart"></i>
                    </div>
                    <h5>Laporan Lengkap</h5>
                    <p>Untuk admin, tersedia laporan lengkap tentang penyewaan kendaraan secara real-time.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4 reveal" style="transition-delay: 0.6s;">
                <div class="feature-card">
                    <div class="icon-wrapper">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <h5>Keamanan Terjamin</h5>
                    <p>Sistem aman dengan verifikasi data dan pembayaran yang terpercaya dan terjamin.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== HOW IT WORKS ===== -->
<section class="how-section" id="how-it-works">
    <div class="container">
        <div class="text-center reveal">
            <div class="section-label">📋 Panduan</div>
            <h2>Bagaimana Cara Kerjanya?</h2>
            <p class="subtitle">Ikuti 4 langkah mudah untuk menyewa kendaraan</p>
        </div>
        <div class="row">
            <div class="col-md-3">
                <div class="step-card reveal" style="transition-delay: 0.1s;">
                    <div class="step-number">1</div>
                    <div class="step-connector"></div>
                    <h5>Daftar Akun</h5>
                    <p>Buat akun gratis untuk mulai menyewa kendaraan.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="step-card reveal" style="transition-delay: 0.2s;">
                    <div class="step-number">2</div>
                    <div class="step-connector"></div>
                    <h5>Pilih Kendaraan</h5>
                    <p>Cari dan pilih mobil atau motor yang Anda inginkan.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="step-card reveal" style="transition-delay: 0.3s;">
                    <div class="step-number">3</div>
                    <div class="step-connector"></div>
                    <h5>Ajukan Sewa</h5>
                    <p>Isi form sewa dan tunggu konfirmasi dari admin.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="step-card reveal" style="transition-delay: 0.4s;">
                    <div class="step-number">4</div>
                    <h5>Bayar & Gunakan</h5>
                    <p>Lakukan pembayaran dan nikmati kendaraan Anda.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== TESTIMONIALS ===== -->
<section class="testimonial-section" id="testimonials">
    <div class="container">
        <div class="text-center reveal">
            <div class="section-label">💬 Testimoni</div>
            <h2>Apa Kata Mereka?</h2>
            <p class="subtitle">Testimoni dari customer yang sudah menggunakan layanan kami</p>
        </div>
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="testimonial-card reveal" style="transition-delay: 0.1s;">
                    <div class="stars">★★★★★</div>
                    <div class="quote">
                        "Proses sewa sangat mudah dan cepat. Kendaraan dalam kondisi bersih dan terawat. Recommended!"
                    </div>
                    <div class="author-wrapper">
                        <div class="author-avatar">A</div>
                        <div>
                            <div class="author-name">Andi Pratama</div>
                            <div class="author-role">Customer</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="testimonial-card reveal" style="transition-delay: 0.2s;">
                    <div class="stars">★★★★★</div>
                    <div class="quote">
                        "Sistem pembayaran yang fleksibel membuat saya mudah untuk menyewa kapan saja. 👍"
                    </div>
                    <div class="author-wrapper">
                        <div class="author-avatar">S</div>
                        <div>
                            <div class="author-name">Siti Rahayu</div>
                            <div class="author-role">Customer</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="testimonial-card reveal" style="transition-delay: 0.3s;">
                    <div class="stars">★★★★★</div>
                    <div class="quote">
                        "Admin sangat responsif dan membantu. Layanan terbaik untuk penyewaan kendaraan!"
                    </div>
                    <div class="author-wrapper">
                        <div class="author-avatar">B</div>
                        <div>
                            <div class="author-name">Budi Santoso</div>
                            <div class="author-role">Customer</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== CTA SECTION ===== -->
<section class="cta-section">
    <div class="container text-center">
        <h2 class="reveal">Siap Menyewa Kendaraan?</h2>
        <p class="reveal" style="transition-delay: 0.1s;">
            Daftar sekarang dan nikmati kemudahan menyewa kendaraan kapan saja!
        </p>
        <a href="register.php" class="btn-cta reveal" style="transition-delay: 0.2s;">
            <i class="bi bi-person-plus"></i> Daftar Gratis
        </a>
    </div>
</section>

<!-- ===== FOOTER ===== -->
<footer class="footer">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4">
                <h5><span class="brand-text"><i class="bi bi-car-front"></i> SewaKendaraan</span></h5>
                <p style="color: rgba(255,255,255,0.6); line-height: 1.8;">
                    Sistem penyewaan kendaraan modern yang memudahkan Anda 
                    untuk menyewa mobil dan motor dengan mudah dan cepat.
                </p>
                <div class="social-icons">
                    <a href="#"><i class="bi bi-facebook"></i></a>
                    <a href="#"><i class="bi bi-twitter"></i></a>
                    <a href="#"><i class="bi bi-instagram"></i></a>
                    <a href="#"><i class="bi bi-youtube"></i></a>
                </div>
            </div>
            <div class="col-md-2 mb-4">
                <h5>Menu</h5>
                <div><a href="#features">Fitur</a></div>
                <div><a href="#how-it-works">Cara Kerja</a></div>
                <div><a href="#testimonials">Testimoni</a></div>
                <div><a href="login.php">Login</a></div>
            </div>
            <div class="col-md-3 mb-4">
                <h5>Kontak</h5>
                <div style="margin-bottom: 8px;">
                    <i class="bi bi-envelope" style="color: #6C63FF;"></i> 
                    <a href="mailto:info@sewakendaraan.com">info@sewakendaraan.com</a>
                </div>
                <div style="margin-bottom: 8px;">
                    <i class="bi bi-phone" style="color: #6C63FF;"></i> 
                    <a href="tel:+6281234567890">0812-3456-7890</a>
                </div>
                <div>
                    <i class="bi bi-geo-alt" style="color: #6C63FF;"></i> 
                    <span>Jl. Merdeka No. 123, Jakarta</span>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <h5>Jam Operasional</h5>
                <div style="margin-bottom: 5px;">Senin - Jumat: 08:00 - 20:00</div>
                <div style="margin-bottom: 5px;">Sabtu: 09:00 - 17:00</div>
                <div>Minggu: Tutup</div>
            </div>
        </div>
        <div class="copyright">
            &copy; 2024 <span style="color: #6C63FF;">SewaKendaraan</span>. All rights reserved.
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// ===== NAVBAR SCROLL =====
window.addEventListener('scroll', function() {
    const navbar = document.getElementById('navbar');
    if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
    } else {
        navbar.classList.remove('scrolled');
    }
});

// ===== COUNTER ANIMATION =====
document.addEventListener('DOMContentLoaded', function() {
    const counters = document.querySelectorAll('.stat-number');
    
    const animateCounter = (counter) => {
        const target = parseInt(counter.getAttribute('data-count'));
        const duration = 2000;
        const step = target / (duration / 16);
        let current = 0;
        
        const updateCounter = () => {
            current += step;
            if (current < target) {
                counter.textContent = Math.round(current);
                requestAnimationFrame(updateCounter);
            } else {
                counter.textContent = target + (target === 98 ? '%' : '');
            }
        };
        
        updateCounter();
    };
    
    // Trigger counter when stats section is visible
    const statsSection = document.querySelector('.stats-section');
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                counters.forEach(counter => {
                    if (!counter.classList.contains('animated')) {
                        counter.classList.add('animated');
                        animateCounter(counter);
                    }
                });
            }
        });
    }, { threshold: 0.3 });
    
    observer.observe(statsSection);
});

// ===== SCROLL REVEAL ANIMATION =====
document.addEventListener('DOMContentLoaded', function() {
    const revealElements = document.querySelectorAll('.reveal, .reveal-left, .reveal-right');
    
    const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('active');
            }
        });
    }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });
    
    revealElements.forEach(el => revealObserver.observe(el));
});

// ===== SMOOTH SCROLL =====
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});
</script>
</body>
</html>
<?php
if (ob_get_level()) {
    ob_end_flush();
}
?>