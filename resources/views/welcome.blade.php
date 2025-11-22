<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <title>Malibhaiyya - Your Garden's Best Friend</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #2e7d32;
            --primary-light: #4caf50;
            --primary-dark: #1b5e20;
            --secondary: #ff9800;
            --text: #333333;
            --text-light: #666666;
            --background: #f8fdf8;
            --white: #ffffff;
            --shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            --radius: 50px;
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Roboto', sans-serif;
            color: var(--text);
            background-color: var(--background);
            line-height: 1.6;
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            line-height: 1.3;
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        section {
            padding: 80px 0;
        }

        .section-title {
            text-align: center;
            margin-bottom: 50px;
        }

        .section-title h2 {
            font-size: 2.5rem;
            color: var(--primary-dark);
            margin-bottom: 15px;
        }

        .section-title p {
            font-size: 1.1rem;
            color: var(--text-light);
            max-width: 700px;
            margin: 0 auto;
        }

        .btn {
            display: inline-block;
            padding: 12px 28px;
            background-color: var(--primary);
            color: white;
            border: none;
            border-radius: var(--radius);
            font-family: 'Poppins', sans-serif;
            font-weight: 500;
            font-size: 1rem;
            cursor: pointer;
            transition: var(--transition);
            text-decoration: none;
            text-align: center;
        }

        .btn:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: var(--shadow);
        }

        .btn-secondary {
            background-color: var(--secondary);
        }

        .btn-secondary:hover {
            background-color: #e68900;
        }

        .btn-outline {
            background-color: transparent;
            color: var(--primary);
            border: 2px solid var(--primary);
        }

        .btn-outline:hover {
            background-color: var(--primary);
            color: var(--white);
            transform: translateY(-2px);
            box-shadow: var(--shadow);
        }

        /* Header Styles */
        header {
            background-color: var(--white);
            box-shadow: var(--shadow);
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            transition: var(--transition);
        }

        header.scrolled {
            padding: 10px 0;
            background-color: rgba(255, 255, 255, 0.95);
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 0;
            transition: var(--transition);
        }

        header.scrolled .navbar {
            padding: 10px 0;
        }

        .logo {
            display: flex;
            align-items: center;
        }

        .logo h1 {
            font-size: 1.8rem;
            color: var(--primary);
            margin-left: 10px;
        }

        .logo-icon {
            color: var(--primary);
            font-size: 1.8rem;
        }

        .nav-links {
            display: flex;
            list-style: none;
        }

        .nav-links li {
            margin-left: 30px;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--text);
            font-weight: 500;
            transition: var(--transition);
            position: relative;
        }

        .nav-links a:after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -5px;
            left: 0;
            background-color: var(--primary);
            transition: var(--transition);
        }

        .nav-links a:hover:after {
            width: 100%;
        }

        .nav-links a:hover {
            color: var(--primary);
        }

        .mobile-menu {
            display: none;
            font-size: 1.5rem;
            cursor: pointer;
        }

        .auth-buttons {
            display: flex;
            gap: 10px;
        }

        /* Hero Section */
        .hero {
            padding-top: 150px;
            padding-bottom: 158px;
            background: linear-gradient(rgba(255, 255, 255, 0.8), rgba(255, 255, 255)), url('https://images.unsplash.com/photo-1416879595882-3373a0480b5b?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80');
            background-size: cover;
            background-position: center;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .hero:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(46, 125, 50, 0.1) 0%, rgba(76, 175, 80, 0.1) 100%);
            z-index: -1;
        }

        .hero-content {
            max-width: 800px;
            margin: 0 auto;
        }

        .hero h1 {
            font-size: 3.5rem;
            margin-bottom: 20px;
            color: var(--primary-dark);
            animation: fadeInDown 1s ease;
            line-height: 1.2;
        }

        .hero p {
            font-size: 1.3rem;
            color: var(--text-light);
            margin-bottom: 40px;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
            animation: fadeInUp 1s ease 0.3s both;
        }

        .hero-btns {
            display: flex;
            justify-content: center;
            gap: 20px;
            animation: fadeInUp 1s ease 0.6s both;
        }

        .floating-plants {
            position: absolute;
            bottom: 0;
            width: 100%;
            height: 100px;
            overflow: hidden;
        }

        .plant {
            position: absolute;
            bottom: 0;
            font-size: 2rem;
            opacity: 0.7;
            animation: float 6s ease-in-out infinite;
        }

        .plant:nth-child(1) {
            left: 10%;
            animation-delay: 0s;
        }

        .plant:nth-child(2) {
            left: 25%;
            animation-delay: 1s;
        }

        .plant:nth-child(3) {
            left: 40%;
            animation-delay: 2s;
        }

        .plant:nth-child(4) {
            left: 55%;
            animation-delay: 3s;
        }

        .plant:nth-child(5) {
            left: 70%;
            animation-delay: 4s;
        }

        .plant:nth-child(6) {
            left: 85%;
            animation-delay: 5s;
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
            z-index: 2000;
            align-items: center;
            justify-content: center;
            overflow-y: auto;
            padding-top: 20px;
            padding-bottom: 20px;
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background-color: white;
            border-radius: 20px;
            width: 90%;
            max-width: 500px;
            padding: 30px;
            position: relative;
            animation: modalFadeIn 0.3s ease;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            margin: auto;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .modal-header h2 {
            color: var(--primary-dark);
            font-size: 1.8rem;
        }

        .close-modal {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: var(--text-light);
            transition: var(--transition);
        }

        .close-modal:hover {
            color: var(--primary);
            transform: rotate(90deg);
        }

        .modal-body {
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--text);
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: var(--radius);
            font-family: 'Roboto', sans-serif;
            font-size: 1rem;
            transition: var(--transition);
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 2px rgba(46, 125, 50, 0.2);
        }

        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        /* Booking Modal Styles */
        .booking-modal .modal-content {
            max-width: 800px;
            width: 95%;
        }

        .booking-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .progress-bar {
            display: flex;
            justify-content: center;
            margin-bottom: 30px;
        }

        .progress-step {
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
            width: 25%;
        }

        .progress-step:not(:last-child):after {
            content: '';
            position: absolute;
            top: 20px;
            left: 60%;
            width: 80%;
            height: 2px;
            background-color: #ddd;
            z-index: 1;
            transition: var(--transition);
        }

        .step-number {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: #ddd;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-bottom: 10px;
            z-index: 2;
            transition: var(--transition);
        }

        .step-label {
            font-size: 0.9rem;
            color: var(--text-light);
        }

        .progress-step.active .step-number {
            background-color: var(--primary);
        }

        .progress-step.completed .step-number {
            background-color: var(--primary);
        }

        .progress-step.completed:after {
            background-color: var(--primary);
        }

        .step-content {
            display: none;
        }

        .step-content.active {
            display: block;
        }

        .service-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .service-option {
            border: 2px solid #ddd;
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            cursor: pointer;
            transition: var(--transition);
        }

        .service-option:hover {
            border-color: var(--primary-light);
            transform: translateY(-5px);
        }

        .service-option.selected {
            border-color: var(--primary);
            background-color: rgba(46, 125, 50, 0.05);
        }

        .service-icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
            color: var(--primary);
        }

        .service-option h3 {
            font-size: 1.2rem;
            margin-bottom: 10px;
            color: var(--primary-dark);
        }

        .service-option p {
            color: var(--text-light);
            font-size: 0.9rem;
        }

        .booking-actions {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
        }

        .booking-summary {
            background-color: #f9f9f9;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }

        .summary-total {
            display: flex;
            justify-content: space-between;
            font-weight: bold;
            font-size: 1.2rem;
            margin-top: 10px;
            padding-top: 10px;
            border-top: 2px solid #ddd;
        }

        .addon-option {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 10px;
            margin-bottom: 15px;
            cursor: pointer;
            transition: var(--transition);
        }

        .addon-option:hover {
            border-color: var(--primary-light);
        }

        .addon-option.selected {
            border-color: var(--primary);
            background-color: rgba(46, 125, 50, 0.05);
        }

        .addon-info {
            display: flex;
            align-items: center;
        }

        .addon-checkbox {
            margin-right: 15px;
            width: 20px;
            height: 20px;
            border-radius: 5px;
            border: 2px solid #ddd;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
        }

        .addon-option.selected .addon-checkbox {
            background-color: var(--primary);
            border-color: var(--primary);
        }

        .addon-option.selected .addon-checkbox:after {
            content: '✓';
            color: white;
            font-size: 0.8rem;
        }

        .addon-price {
            font-weight: bold;
            color: var(--primary);
        }

        .payment-option {
            display: flex;
            align-items: center;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 10px;
            margin-bottom: 15px;
            cursor: pointer;
            transition: var(--transition);
        }

        .payment-option:hover {
            border-color: var(--primary-light);
        }

        .payment-option.selected {
            border-color: var(--primary);
            background-color: rgba(46, 125, 50, 0.05);
        }

        .payment-radio {
            margin-right: 15px;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            border: 2px solid #ddd;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
        }

        .payment-option.selected .payment-radio {
            border-color: var(--primary);
        }

        .payment-option.selected .payment-radio:after {
            content: '';
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background-color: var(--primary);
        }

        .payment-info {
            display: flex;
            align-items: center;
        }

        .payment-logo {
            margin-right: 15px;
            font-size: 1.5rem;
            color: var(--primary);
        }

        .step3-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }

        .account-options {
            display: flex;
            gap: 15px;
            margin-top: 10px;
        }

        .coupon-group {
            display: flex;
            gap: 10px;
        }

        /* Services Section */
        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
        }

        .service-card {
            background-color: var(--white);
            border-radius: var(--radius);
            padding: 30px;
            text-align: center;
            box-shadow: var(--shadow);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .service-card:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            transform: scaleX(0);
            transform-origin: left;
            transition: var(--transition);
        }

        .service-card:hover:before {
            transform: scaleX(1);
        }

        .service-card:hover {
            transform: translateY(-10px);
        }

        .service-card .service-icon {
            font-size: 3rem;
            color: var(--primary);
            margin-bottom: 20px;
            display: inline-block;
            transition: var(--transition);
        }

        .service-card:hover .service-icon {
            transform: scale(1.2) rotate(5deg);
        }

        .service-card h3 {
            font-size: 1.5rem;
            margin-bottom: 15px;
            color: var(--primary-dark);
        }

        .service-card p {
            color: var(--text-light);
            margin-bottom: 20px;
        }

        .services-cta {
            text-align: center;
            margin-top: 50px;
        }

        /* Testimonials Section */
        .testimonials {
            background-color: var(--background);
            position: relative;
            overflow: hidden;
        }

        .testimonials:before {
            content: '';
            position: absolute;
            bottom: -50%;
            left: -50%;
            width: 100%;
            height: 200%;
            background: radial-gradient(circle, rgba(76, 175, 80, 0.05) 0%, rgba(255, 255, 255, 0) 70%);
            z-index: 0;
        }

        .testimonials-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            position: relative;
            z-index: 1;
        }

        .testimonial-card {
            background-color: var(--white);
            border-radius: var(--radius);
            padding: 30px;
            box-shadow: var(--shadow);
            transition: var(--transition);
            position: relative;
            z-index: 1;
        }

        .testimonial-card:hover {
            transform: translateY(-5px);
        }

        .testimonial-text {
            font-style: italic;
            margin-bottom: 20px;
            color: var(--text-light);
            position: relative;
        }

        .testimonial-text:before {
            content: "“";
            font-size: 4rem;
            color: var(--primary-light);
            opacity: 0.2;
            position: absolute;
            top: -20px;
            left: -10px;
            font-family: Georgia, serif;
        }

        .testimonial-author {
            display: flex;
            align-items: center;
        }

        .author-image {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            overflow: hidden;
            margin-right: 15px;
            transition: var(--transition);
        }

        .testimonial-card:hover .author-image {
            transform: scale(1.1);
        }

        .author-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .author-info h4 {
            font-size: 1.1rem;
            margin-bottom: 5px;
            color: var(--primary-dark);
        }

        .author-info p {
            color: var(--text-light);
            font-size: 0.9rem;
        }

        .testimonial-rating {
            color: #ffc107;
            margin-top: 5px;
        }

        /* FAQ Section */
        .faq {
            background-color: var(--white);
            position: relative;
            overflow: hidden;
        }

        .faq:before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 200%;
            background: radial-gradient(circle, rgba(76, 175, 80, 0.05) 0%, rgba(255, 255, 255, 0) 70%);
            z-index: 0;
        }

        .faq-container {
            max-width: 800px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        .faq-item {
            margin-bottom: 20px;
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: var(--transition);
        }

        .faq-item:hover {
            transform: translateY(-3px);
        }

        .faq-question {
            background-color: var(--primary);
            color: white;
            padding: 20px;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: var(--transition);
        }

        .faq-question:hover {
            background-color: var(--primary-dark);
        }

        .faq-question h3 {
            font-size: 1.2rem;
            margin: 0;
        }

        .faq-icon {
            transition: var(--transition);
        }

        .faq-item.active .faq-icon {
            transform: rotate(180deg);
        }

        .faq-answer {
            background-color: var(--background);
            padding: 0;
            max-height: 0;
            overflow: hidden;
            transition: var(--transition);
        }

        .faq-item.active .faq-answer {
            padding: 20px;
            max-height: 500px;
        }

        .faq-answer p {
            color: var(--text-light);
            margin: 0;
        }

        /* Contact Section */
        .contact {
            background-color: var(--white);
            position: relative;
            overflow: hidden;
        }

        .contact:before {
            content: '';
            position: absolute;
            bottom: -50%;
            left: -50%;
            width: 100%;
            height: 200%;
            background: radial-gradient(circle, rgba(76, 175, 80, 0.05) 0%, rgba(255, 255, 255, 0) 70%);
            z-index: 0;
        }

        .contact-content {
            display: flex;
            gap: 50px;
            position: relative;
            z-index: 1;
        }

        .contact-form {
            flex: 1;
        }

        .contact-info {
            flex: 1;
        }

        .contact-info h3 {
            font-size: 1.5rem;
            margin-bottom: 20px;
            color: var(--primary-dark);
        }

        .contact-methods {
            margin-bottom: 30px;
        }

        .contact-method {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
            transition: var(--transition);
        }

        .contact-method:hover {
            transform: translateX(5px);
        }

        .contact-icon {
            width: 40px;
            height: 40px;
            background-color: var(--primary-light);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            transition: var(--transition);
        }

        .contact-method:hover .contact-icon {
            background-color: var(--primary-dark);
            transform: scale(1.1);
        }

        .contact-details h4 {
            font-size: 1rem;
            margin-bottom: 5px;
        }

        .contact-details p {
            color: var(--text-light);
        }

        .whatsapp-btn {
            display: inline-flex;
            align-items: center;
            background-color: #25D366;
            color: white;
            padding: 12px 20px;
            border-radius: var(--radius);
            text-decoration: none;
            font-weight: 500;
            transition: var(--transition);
            animation: pulse 2s infinite;
        }

        .whatsapp-btn:hover {
            background-color: #128C7E;
            transform: translateY(-2px);
        }

        .whatsapp-btn i {
            margin-right: 10px;
            font-size: 1.2rem;
        }

        /* Footer */
        footer {
            background-color: var(--primary-dark);
            color: white;
            padding: 60px 0 30px;
            position: relative;
            overflow: hidden;
        }

        footer:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('https://www.transparenttextures.com/patterns/absurdity.png');
            opacity: 0.05;
            z-index: 0;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 40px;
            margin-bottom: 40px;
            position: relative;
            z-index: 1;
        }

        .footer-column h3 {
            font-size: 1.3rem;
            margin-bottom: 20px;
            color: white;
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 10px;
        }

        .footer-links a {
            color: #ccc;
            text-decoration: none;
            transition: var(--transition);
            position: relative;
            padding-left: 0;
        }

        .footer-links a:before {
            content: '▸';
            position: absolute;
            left: 0;
            color: var(--primary-light);
            opacity: 0;
            transition: var(--transition);
        }

        .footer-links a:hover {
            color: white;
            padding-left: 15px;
        }

        .footer-links a:hover:before {
            opacity: 1;
        }

        .social-links {
            display: flex;
            gap: 15px;
        }

        .social-links a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            color: white;
            transition: var(--transition);
        }

        .social-links a:hover {
            background-color: var(--primary-light);
            transform: translateY(-3px);
        }

        .footer-bottom {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: #ccc;
            font-size: 0.9rem;
            position: relative;
            z-index: 1;
        }

        /* Animations */
        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes float {
            0% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-20px);
            }
            100% {
                transform: translateY(0px);
            }
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(37, 211, 102, 0.7);
            }
            70% {
                box-shadow: 0 0 0 10px rgba(37, 211, 102, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(37, 211, 102, 0);
            }
        }

        @keyframes modalFadeIn {
            from {
                opacity: 0;
                transform: translateY(-50px) scale(0.9);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        /* Progress Bar */
        .progress-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: transparent;
            z-index: 1001;
        }

        .progress-container .progress-bar {
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            width: 0%;
            transition: width 0.3s ease;
        }

        /* Scroll to Top Button */
        .scroll-to-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 50px;
            height: 50px;
            background-color: var(--primary);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: var(--transition);
            opacity: 0;
            visibility: hidden;
            z-index: 999;
        }

        .scroll-to-top.active {
            opacity: 1;
            visibility: visible;
        }

        .scroll-to-top:hover {
            background-color: var(--primary-dark);
            transform: translateY(-5px);
        }

        /* Responsive Styles */
        @media (max-width: 992px) {
            .contact-content {
                flex-direction: column;
            }
            .hero h1 {
                font-size: 2.8rem;
            }
        }

        @media (max-width: 768px) {
            .nav-links {
                display: none;
            }
            .nav-links.active {
                display: flex;
                flex-direction: column;
                position: absolute;
                top: 100%;
                left: 0;
                width: 100%;
                background-color: var(--white);
                box-shadow: var(--shadow);
                padding: 10px 0;
            }
            .nav-links.active li {
                margin: 10px 20px;
                text-align: center;
            }
            .auth-buttons {
                display: none;
            }
            .mobile-menu {
                display: block;
            }
            .hero-btns {
                flex-direction: column;
                align-items: center;
            }
            .hero-btns .btn {
                width: 100%;
                max-width: 300px;
            }
            section {
                padding: 60px 0;
            }
            .section-title h2 {
                font-size: 2rem;
            }
            .testimonials-grid {
                grid-template-columns: 1fr;
            }
            .booking-modal .modal-content {
                width: 95%;
                padding: 20px;
            }
            .service-grid {
                grid-template-columns: 1fr;
            }
            .booking-actions {
                flex-direction: column;
                gap: 15px;
            }
            .booking-actions .btn {
                width: 100%;
            }
            .step3-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 576px) {
            .hero h1 {
                font-size: 2.0rem;
                text-align: center;
            }
            .hero p {
                font-size: 1.1rem;
            }
            .floating-plants {
                display: none;
            }
            .modal-content {
                padding: 20px;
            }
            .faq-question h3 {
                font-size: 1rem;
            }
            .progress-step:not(:last-child):after {
                width: 70%;
            }
            .account-options {
                flex-direction: column;
                gap: 10px;
            }
            .coupon-group {
                flex-direction: column;
            }
            .coupon-group .btn {
                width: 100%;
            }
        }

        /* New Styles for Payment Success/Processing */
        .payment-status-content {
            text-align: center;
            padding: 40px 20px;
            display: none;
        }

        .payment-status-content.active {
            display: block;
        }

        .payment-status-content i {
            font-size: 4rem;
            margin-bottom: 20px;
        }

        #paymentProcessing i {
            color: var(--secondary);
        }

        #paymentSuccess i {
            color: var(--primary);
        }

        #paymentSuccess h2 {
            color: var(--primary);
        }

        .booking-details-box {
            background-color: #f0fff0;
            border: 1px solid var(--primary-light);
            border-radius: 10px;
            padding: 20px;
            margin-top: 20px;
        }
    </style>
</head>

<body>
    <div class="progress-container">
        <div class="progress-bar" id="progressBar"></div>
    </div>

    <div class="scroll-to-top" id="scrollToTop">
        <i class="fas fa-chevron-up"></i>
    </div>

    <div class="modal" id="loginModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Login to Your Account</h2>
                <button class="close-modal" id="closeLoginModal">&times;</button>
            </div>
            <div class="modal-body">
                <form id="loginForm">
                    <div class="form-group">
                        <label for="loginEmail">Email Address</label>
                        <input type="email" id="loginEmail" class="form-control" placeholder="Enter your email" required>
                    </div>
                    <div class="form-group">
                        <label for="loginPassword">Password</label>
                        <input type="password" id="loginPassword" class="form-control" placeholder="Enter your password" required>
                    </div>
                    <div class="form-group">
                        <a href="#" style="color: var(--primary); text-decoration: none;">Forgot Password?</a>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn" id="submitLogin">Login</button>
            </div>
            <div style="text-align: center; margin-top: 20px;">
                <p>Don't have an account? <a href="#" style="color: var(--primary); text-decoration: none;">Sign Up</a></p>
            </div>
        </div>
    </div>

    <div class="modal booking-modal" id="bookingModal">
        <div class="modal-content">
            <div id="bookingSteps">
                <div class="modal-header">
                    <h2>Book a Service</h2>
                    <button class="close-modal" id="closeBookingModal">&times;</button>
                </div>
                <div class="booking-header">
                    <div class="progress-bar">
                        <div class="progress-step active" data-step="1">
                            <div class="step-number">1</div>
                            <div class="step-label">Service</div>
                        </div>
                        <div class="progress-step" data-step="2">
                            <div class="step-number">2</div>
                            <div class="step-label">Schedule</div>
                        </div>
                        <div class="progress-step" data-step="3">
                            <div class="step-number">3</div>
                            <div class="step-label">Add-ons</div>
                        </div>
                        <div class="progress-step" data-step="4">
                            <div class="step-number">4</div>
                            <div class="step-label">Confirm & Pay</div>
                        </div>
                    </div>
                </div>

                <div class="step-content active" id="step1">
                    <h3 style="text-align: center; margin-bottom: 20px;">What kind of gardening service do you need?</h3>
                    <div class="service-grid">
                        <div class="service-option" data-service="balcony">
                            <div class="service-icon">🪴</div>
                            <h3>Balcony Garden</h3>
                            <p>Pot setup & plant care</p>
                        </div>
                        <div class="service-option" data-service="lawn">
                            <div class="service-icon">🌾</div>
                            <h3>Lawn Care</h3>
                            <p>Grass trimming & maintenance</p>
                        </div>
                        <div class="service-option" data-service="full">
                            <div class="service-icon">🌳</div>
                            <h3>Full Garden Maintenance</h3>
                            <p>Monthly care package</p>
                        </div>
                        <div class="service-option" data-service="pest">
                            <div class="service-icon">🐛</div>
                            <h3>Pest Control</h3>
                            <p>Eco-friendly garden pest treatment</p>
                        </div>
                        <div class="service-option" data-service="planting">
                            <div class="service-icon">🌱</div>
                            <h3>Planting & Potting</h3>
                            <p>Soil, potting & plant installation</p>
                        </div>
                    </div>
                    <div class="booking-actions">
                        <div></div> <button class="btn" id="nextToStep2">Next →</button>
                    </div>
                </div>

                <div class="step-content" id="step2">
                    <h3 style="text-align: center; margin-bottom: 20px;">When & Where should our gardener come?</h3>
                    <div class="form-group">
                        <label for="address">Enter your address</label>
                        <input type="text" id="address" class="form-control" placeholder="123 Main St, City">
                    </div>
                    <div class="form-group">
                        <label for="date">Select Date</label>
                        <input type="date" id="date" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="time">Select Time Slot</label>
                        <select id="time" class="form-control">
                            <option value="">Choose a time</option>
                            <option value="9:00 AM - 10:00 AM">9:00 AM - 10:00 AM</option>
                            <option value="10:30 AM - 11:30 AM">10:30 AM - 11:30 AM</option>
                            <option value="1:00 PM - 2:00 PM">1:00 PM - 2:00 PM</option>
                            <option value="3:00 PM - 4:00 PM">3:00 PM - 4:00 PM</option>
                        </select>
                    </div>
                    <div class="booking-actions">
                        <button class="btn btn-outline" id="backToStep1">← Back</button>
                        <button class="btn" id="nextToStep3">Next →</button>
                    </div>
                </div>

                <div class="step-content" id="step3">
                    <div class="step3-grid">
                        <div>
                            <h3 style="margin-bottom: 20px;">Enhance your service with these add-ons</h3>
                            <div class="addon-option" data-addon="fertilizer">
                                <div class="addon-info">
                                    <div class="addon-checkbox"></div>
                                    <div>
                                        <h4>Premium Fertilizer</h4>
                                        <p>Organic nutrients for healthy growth</p>
                                    </div>
                                </div>
                                <div class="addon-price">₹150</div>
                            </div>
                            <div class="addon-option" data-addon="pest-control">
                                <div class="addon-info">
                                    <div class="addon-checkbox"></div>
                                    <div>
                                        <h4>Organic Pest Control</h4>
                                        <p>Natural protection from pests</p>
                                    </div>
                                </div>
                                <div class="addon-price">₹250</div>
                            </div>
                            <div class="addon-option" data-addon="tool-sharpening">
                                <div class="addon-info">
                                    <div class="addon-checkbox"></div>
                                    <div>
                                        <h4>Tool Sharpening</h4>
                                        <p>Sharpen your gardening tools</p>
                                    </div>
                                </div>
                                <div class="addon-price">₹100</div>
                            </div>
                        </div>
                        <div>
                            <h3 style="margin-bottom: 20px;">Your Order Summary</h3>
                            <div class="booking-summary">
                                <div class="summary-item">
                                    <span>Service:</span>
                                    <span id="summary-service">-</span>
                                </div>
                                <div class="summary-item">
                                    <span>Date:</span>
                                    <span id="summary-date">-</span>
                                </div>
                                <div class="summary-item">
                                    <span>Time:</span>
                                    <span id="summary-time">-</span>
                                </div>
                                <div class="summary-item">
                                    <span>Address:</span>
                                    <span id="summary-address">-</span>
                                </div>
                                <div class="summary-item">
                                    <span>Base Service Cost:</span>
                                    <span id="summary-base-cost">₹0</span>
                                </div>
                                <div id="addons-summary"></div>
                                <div class="summary-total">
                                    <span>TOTAL:</span>
                                    <span id="summary-total">₹0</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="booking-actions">
                        <button class="btn btn-outline" id="backToStep2">← Back</button>
                        <button class="btn" id="nextToStep4">Proceed to Payment →</button>
                    </div>
                </div>

                <div class="step-content" id="step4">
                    <h3 style="text-align: center; margin-bottom: 20px;">Confirm & Pay</h3>
                    <div style="text-align: center; margin-bottom: 30px;">
                        <h2 style="color: var(--primary); font-size: 2.5rem;" id="final-total">₹0</h2>
                    </div>

                    <div class="form-group">
                        <label>Already a customer? <a href="#" style="color: var(--primary); text-decoration: none;" id="loginFromBooking">Login</a></label>
                        <div class="account-options">
                            <div style="display: flex; align-items: center;">
                                <input type="radio" id="guest" name="account" checked>
                                <label for="guest" style="margin-left: 8px;">Continue as Guest</label>
                            </div>
                            <div style="display: flex; align-items: center;">
                                <input type="radio" id="create-account" name="account">
                                <label for="create-account" style="margin-left: 8px;">Create Account & Pay</label>
                            </div>
                        </div>
                    </div>

                    <div id="guest-fields">
                        <div class="form-group">
                            <label for="guest-email">Email Address</label>
                            <input type="email" id="guest-email" class="form-control" placeholder="Enter your email">
                        </div>
                    </div>

                    <div id="account-fields" style="display: none;">
                        <div class="form-group">
                            <label for="account-email">Email Address</label>
                            <input type="email" id="account-email" class="form-control" placeholder="Enter your email">
                        </div>
                        <div class="form-group">
                            <label for="account-password">Password</label>
                            <input type="password" id="account-password" class="form-control" placeholder="Create a password">
                        </div>
                        <div class="form-group">
                            <label for="account-confirm-password">Confirm Password</label>
                            <input type="password" id="account-confirm-password" class="form-control" placeholder="Confirm your password">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Select Payment Method</label>
                        <div class="payment-option selected" data-payment="razorpay">
                            <div class="payment-info">
                                <div class="payment-radio"></div>
                                <div class="payment-logo">
                                    <i class="fas fa-credit-card"></i>
                                </div>
                                <div>
                                    <h4>Pay with Razorpay</h4>
                                    <p>Cards, UPI, Netbanking</p>
                                </div>
                            </div>
                        </div>
                        <div class="payment-option" data-payment="other">
                            <div class="payment-info">
                                <div class="payment-radio"></div>
                                <div class="payment-logo">
                                    <i class="fas fa-wallet"></i>
                                </div>
                                <div>
                                    <h4>Cash on Delivery (COD)</h4>
                                    <p>Other Payment Method</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="coupon">Have a coupon code?</label>
                        <div class="coupon-group">
                            <input type="text" id="coupon" class="form-control" placeholder="Enter coupon code">
                            <button class="btn" style="white-space: nowrap;">Apply</button>
                        </div>
                    </div>

                    <div class="form-group">
                        <div style="display: flex; align-items: center;">
                            <input type="checkbox" id="terms" style="margin-right: 10px;">
                            <label for="terms">By proceeding, I agree to the <a href="#" style="color: var(--primary); text-decoration: none;">Terms & Conditions</a></label>
                        </div>
                    </div>

                    <div class="booking-actions">
                        <button class="btn btn-outline" id="backToStep3">← Back</button>
                        <button class="btn" id="payNow">Pay Now</button>
                    </div>
                </div>
            </div>

            <div class="payment-status-content" id="paymentProcessing">
                <i class="fas fa-spinner fa-spin"></i>
                <h2>Processing Payment...</h2>
                <p>Please do not close this window. Redirecting you to the payment gateway.</p>
            </div>

            <div class="payment-status-content" id="paymentSuccess">
                <i class="fas fa-check-circle"></i>
                <h2>Booking Confirmed!</h2>
                <p>Your gardening service has been successfully booked.</p>
                <div class="booking-details-box">
                    <h4 style="color: var(--primary-dark); margin-bottom: 10px;">Order Details</h4>
                    <div id="bookingDetails" style="text-align: left; font-size: 0.95rem;">
                    </div>
                </div>
                <button class="btn" style="margin-top: 20px;" id="closeAfterSuccess">Done</button>
            </div>

        </div>
    </div>

    <header id="header">
        <div class="container">
            <nav class="navbar">
                <div class="logo">
                    <i class="fas fa-leaf logo-icon"></i>
                    <h1>Malibhaiyya</h1>
                </div>
                <ul class="nav-links">
                    <li><a href="#home">Home</a></li>
                    <li><a href="#services">Services</a></li>
                    <li><a href="#testimonials">Testimonials</a></li>
                    <li><a href="#faq">FAQ</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
                <div class="auth-buttons">
                    <button class="btn" id="bookAppointmentBtn">Book Appointment</button>
                </div>
                <div class="mobile-menu">
                    <i class="fas fa-bars"></i>
                </div>
            </nav>
        </div>
    </header>

    <section class="hero" id="home">
        <div class="container">
            <div class="hero-content">
                <h1>Solutions for Garden Maintenance Book Your Slot</h1>
                <p>Book appointments with malibhaiya.com for your gardening needs</p>
                <div class="hero-btns">
                    <button class="btn btn-secondary" id="heroBookBtn">Book Appointment</button>
                </div>
            </div>
        </div>
        <div class="floating-plants">
            <div class="plant">🌿</div>
            <div class="plant">🌱</div>
            <div class="plant">🪴</div>
            <div class="plant">🌾</div>
            <div class="plant">🌳</div>
            <div class="plant">🌴</div>
        </div>
    </section>

    <section class="services" id="services">
        <div class="container">
            <div class="section-title">
                <h2>Our Services</h2>
                <p>Professional gardening services tailored to your needs</p>
            </div>
            <div class="services-grid">
                <div class="service-card">
                    <div class="service-icon">🌿</div>
                    <h3>Balcony Garden Maintenance</h3>
                    <p>Regular care and maintenance for your balcony garden</p>
                    <button class="btn book-service-btn" data-service="balcony">Book Now</button>
                </div>
                <div class="service-card">
                    <div class="service-icon">🪴</div>
                    <h3>Indoor Plant Care</h3>
                    <p>Keep your indoor plants healthy and thriving</p>
                    <button class="btn book-service-btn" data-service="indoor">Book Now</button>
                </div>
                <div class="service-card">
                    <div class="service-icon">🌾</div>
                    <h3>Lawn Mowing & Maintenance</h3>
                    <p>Professional lawn care for a lush green space</p>
                    <button class="btn book-service-btn" data-service="lawn">Book Now</button>
                </div>
                <div class="service-card">
                    <div class="service-icon">🌳</div>
                    <h3>Cutting & Pruning</h3>
                    <p>Seasonal trimming to maintain shape and growth</p>
                    <button class="btn book-service-btn" data-service="pruning">Book Now</button>
                </div>
                <div class="service-card">
                    <div class="service-icon">🌴</div>
                    <h3>Tree Cutting Services</h3>
                    <p>Safe and skilled tree removal and trimming</p>
                    <button class="btn book-service-btn" data-service="tree">Book Now</button>
                </div>
                <div class="service-card">
                    <div class="service-icon">🎨</div>
                    <h3>Garden Designing</h3>
                    <p>Creative landscape planning to transform your outdoor space</p>
                    <button class="btn book-service-btn" data-service="design">Book Now</button>
                </div>
            </div>
            <div class="services-cta">
                <button class="btn" id="viewAllServices">View All Services →</button>
            </div>
        </div>
    </section>

    <section class="testimonials" id="testimonials">
        <div class="container">
            <div class="section-title">
                <h2>What Our Clients Say</h2>
                <p>Hear from our satisfied customers</p>
            </div>
            <div class="testimonials-grid">
                <div class="testimonial-card">
                    <div class="testimonial-text">
                        My balcony looks like a mini jungle now! Malibhaiyya's team visits weekly and keeps everything perfect. The plants have never been healthier.
                    </div>
                    <div class="testimonial-author">
                        <div class="author-image">
                            <img src="https://randomuser.me/api/portraits/women/65.jpg" alt="Ritu Sharma">
                        </div>
                        <div class="author-info">
                            <h4>Ritu Sharma</h4>
                            <p>Mumbai</p>
                            <div class="testimonial-rating">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card">
                    <div class="testimonial-text">
                        Excellent service! The team transformed my neglected terrace into a beautiful garden. Their knowledge of plants is impressive.
                    </div>
                    <div class="testimonial-author">
                        <div class="author-image">
                            <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Rajesh Kumar">
                        </div>
                        <div class="author-info">
                            <h4>Rajesh Kumar</h4>
                            <p>Delhi</p>
                            <div class="testimonial-rating">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star-half-alt"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card">
                    <div class="testimonial-text">
                        Professional, punctual, and passionate about gardening. My indoor plants have never looked better. Highly recommended!
                    </div>
                    <div class="testimonial-author">
                        <div class="author-image">
                            <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="Priya Patel">
                        </div>
                        <div class="author-info">
                            <h4>Priya Patel</h4>
                            <p>Bangalore</p>
                            <div class="testimonial-rating">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="faq" id="faq">
        <div class="container">
            <div class="section-title">
                <h2>Frequently Asked Questions</h2>
                <p>Find answers to common questions about our services</p>
            </div>
            <div class="faq-container">
                <div class="faq-item">
                    <div class="faq-question">
                        <h3>How often should I get garden maintenance services?</h3>
                        <span class="faq-icon"><i class="fas fa-chevron-down"></i></span>
                    </div>
                    <div class="faq-answer">
                        <p>For optimal garden health, we recommend weekly maintenance for balcony gardens, bi-weekly for small to medium gardens, and monthly for larger spaces. However, we can customize a schedule based on your specific needs and plant types.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">
                        <h3>Do you provide all the necessary tools and equipment?</h3>
                        <span class="faq-icon"><i class="fas fa-chevron-down"></i></span>
                    </div>
                    <div class="faq-answer">
                        <p>Yes, our professional gardeners come fully equipped with all necessary tools, equipment, and safety gear. You don't need to provide anything unless you have specific preferences for certain organic products.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">
                        <h3>What areas do you currently serve?</h3>
                        <span class="faq-icon"><i class="fas fa-chevron-down"></i></span>
                    </div>
                    <div class="faq-answer">
                        <p>We currently serve major metropolitan areas including Mumbai, Delhi, Bangalore, Pune, and Hyderabad. We're expanding rapidly, so if your city isn't listed, please contact us as we may be starting services there soon.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="contact" id="contact">
        <div class="container">
            <div class="section-title">
                <h2>Let's Grow Your Garden Together!</h2>
                <p>Get in touch for a free garden inspection</p>
            </div>
            <div class="contact-content">
                <div class="contact-form">
                    <form id="contactForm">
                        <div class="form-group">
                            <label for="name">Full Name</label>
                            <input type="text" id="name" class="form-control" placeholder="Enter your name">
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" class="form-control" placeholder="Enter your phone number">
                        </div>
                        <div class="form-group">
                            <label for="location">Location</label>
                            <input type="text" id="location" class="form-control" placeholder="Enter your location">
                        </div>
                        <div class="form-group">
                            <label for="message">Message</label>
                            <textarea id="message" class="form-control" rows="5" placeholder="Tell us about your gardening needs"></textarea>
                        </div>
                        <button type="submit" class="btn">Book Your Free Garden Inspection 🌿</button>
                    </form>
                </div>
                <div class="contact-info">
                    <h3>Contact Information</h3>
                    <div class="contact-methods">
                        <div class="contact-method">
                            <div class="contact-icon">
                                <i class="fas fa-phone-alt"></i>
                            </div>
                            <div class="contact-details">
                                <h4>Call Us</h4>
                                <p>+91 98765 43210</p>
                            </div>
                        </div>
                        <div class="contact-method">
                            <div class="contact-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="contact-details">
                                <h4>Email Us</h4>
                                <p>support@malibhaiyya.com</p>
                            </div>
                        </div>
                        <div class="contact-method">
                            <div class="contact-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="contact-details">
                                <h4>Location</h4>
                                <p>Mumbai, India</p>
                            </div>
                        </div>
                    </div>
                    <a href="https://wa.me/919876543210" class="whatsapp-btn">
                        <i class="fab fa-whatsapp"></i> Chat on WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h3>Malibhaiyya</h3>
                    <p>Your Garden's Best Friend - From Plants to Perfection</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                    </div>
                </div>
                <div class="footer-column">
                    <h3>Quick Links</h3>
                    <ul class="footer-links">
                        <li><a href="#home">Home</a></li>
                        <li><a href="#services">Services</a></li>
                        <li><a href="#testimonials">Testimonials</a></li>
                        <li><a href="#faq">FAQ</a></li>
                        <li><a href="#contact">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Services</h3>
                    <ul class="footer-links">
                        <li><a href="#">Balcony Garden Maintenance</a></li>
                        <li><a href="#">Indoor Plant Care</a></li>
                        <li><a href="#">Lawn Mowing & Maintenance</a></li>
                        <li><a href="#">Cutting & Pruning</a></li>
                        <li><a href="#">Tree Cutting Services</a></li>
                        <li><a href="#">Garden Designing</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Contact</h3>
                    <ul class="footer-links">
                        <li><a href="tel:+919876543210">+91 98765 43210</a></li>
                        <li><a href="mailto:support@malibhaiyya.com">support@malibhaiyya.com</a></li>
                        <li><a href="#">Mumbai, India</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 Malibhaiyya.com. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Helper: Safe Event Listener
            function addSafeListener(id, event, callback) {
                const el = document.getElementById(id);
                if (el) {
                    el.addEventListener(event, callback);
                } else {
                    console.warn('Element not found:', id);
                }
            }

            // Modal Elements
            const bookingModal = document.getElementById('bookingModal');
            const loginModal = document.getElementById('loginModal');
            const bookingStepsContainer = document.getElementById('bookingSteps');
            const paymentProcessingView = document.getElementById('paymentProcessing');
            const paymentSuccessView = document.getElementById('paymentSuccess');

            // Booking Logic Variables
            const serviceOptions = document.querySelectorAll('.service-option');
            let selectedService = null;
            const addonOptions = document.querySelectorAll('.addon-option');
            const selectedAddons = [];
            const paymentOptions = document.querySelectorAll('.payment-option');
            const guestRadio = document.getElementById('guest');
            const createAccountRadio = document.getElementById('create-account');
            const guestFields = document.getElementById('guest-fields');
            const accountFields = document.getElementById('account-fields');
            const payNowBtn = document.getElementById('payNow');

            // Price Configuration
            const servicePrices = {
                'balcony': 1,
                'lawn': 1,
                'full': 1,
                'pest': 1,
                'planting': 1,
                'indoor': 1,
                'pruning': 1,
                'tree': 1,
                'design': 1
            };
            const serviceNames = {
                'balcony': 'Balcony Garden',
                'lawn': 'Lawn Care',
                'full': 'Full Garden',
                'pest': 'Pest Control',
                'planting': 'Planting',
                'indoor': 'Indoor Plant Care',
                'pruning': 'Cutting & Pruning',
                'tree': 'Tree Cutting',
                'design': 'Garden Design'
            };
            const addonPrices = {
                'fertilizer': 1,
                'pest-control': 1,
                'tool-sharpening': 1
            };
            const addonNames = {
                'fertilizer': 'Premium Fertilizer',
                'pest-control': 'Organic Pest Control',
                'tool-sharpening': 'Tool Sharpening'
            };

            // Utility Functions
            function showPaymentError(message) {
                paymentProcessingView.classList.remove('active');
                bookingStepsContainer.style.display = 'block';
                if (payNowBtn) payNowBtn.disabled = false;

                Swal.fire({
                    icon: 'error',
                    title: 'Payment Error',
                    text: message,
                    confirmButtonColor: '#2e7d32'
                });
            }

            function showPaymentSuccess(booking) {
                paymentProcessingView.classList.remove('active');
                bookingStepsContainer.style.display = 'none';
                paymentSuccessView.classList.add('active');

                const bookingDetails = document.getElementById('bookingDetails');
                if (bookingDetails) {
                    bookingDetails.innerHTML = `
                        <p><strong>Booking ID:</strong> ${booking.booking_id}</p>
                        <p><strong>Service:</strong> ${serviceNames[booking.service_type] || booking.service_type}</p>
                        <p><strong>Date:</strong> ${booking.booking_date}</p>
                        <p><strong>Time:</strong> ${booking.time_slot}</p>
                        <p><strong>Address:</strong> ${booking.address}</p>
                        <p><strong>Total Paid:</strong> ₹${booking.total_price}</p>
                    `;
                }

                const closeAfterSuccessBtn = document.getElementById('closeAfterSuccess');
                if (closeAfterSuccessBtn) {
                    closeAfterSuccessBtn.onclick = function() {
                        closeModals();
                        resetBookingForm();
                        paymentSuccessView.classList.remove('active');
                        bookingStepsContainer.style.display = 'block';
                    };
                }
            }

            function goToStep(step) {
                document.querySelectorAll('.step-content').forEach(content => content.classList.remove('active'));
                const targetStep = document.getElementById(`step${step}`);
                if (targetStep) targetStep.classList.add('active');

                document.querySelectorAll('.progress-step').forEach(stepEl => {
                    stepEl.classList.remove('active', 'completed');
                });

                for (let i = 1; i <= step; i++) {
                    const stepEl = document.querySelector(`.progress-step[data-step="${i}"]`);
                    if (stepEl) {
                        if (i === step) stepEl.classList.add('active');
                        else stepEl.classList.add('completed');
                    }
                }
            }

            function updateSummary() {
                const basePrice = servicePrices[selectedService] || 0;
                const serviceNameDisplay = serviceNames[selectedService] || '-';
                
                const sName = document.getElementById('summary-service');
                const sCost = document.getElementById('summary-base-cost');
                if (sName) sName.textContent = serviceNameDisplay;
                if (sCost) sCost.textContent = `₹${basePrice}`;

                const addr = document.getElementById('address').value;
                const date = document.getElementById('date').value;
                const time = document.getElementById('time').value;

                if (document.getElementById('summary-address')) document.getElementById('summary-address').textContent = addr || '-';
                if (document.getElementById('summary-date')) document.getElementById('summary-date').textContent = date || '-';
                if (document.getElementById('summary-time')) document.getElementById('summary-time').textContent = time || '-';

                const addonsSummary = document.getElementById('addons-summary');
                let addonsTotal = 0;
                if (addonsSummary) {
                    addonsSummary.innerHTML = '';
                    selectedAddons.forEach(addon => {
                        const price = addonPrices[addon] || 0;
                        addonsTotal += price;
                        const div = document.createElement('div');
                        div.className = 'summary-item';
                        div.innerHTML = `<span>+ ${addonNames[addon]}</span><span>₹${price}</span>`;
                        addonsSummary.appendChild(div);
                    });
                }

                const total = basePrice + addonsTotal;
                const totalEl = document.getElementById('summary-total');
                const finalTotalEl = document.getElementById('final-total');
                if (totalEl) totalEl.textContent = `₹${total}`;
                if (finalTotalEl) finalTotalEl.textContent = `₹${total}`;

                return total;
            }

            function closeModals() {
                if (bookingModal) bookingModal.classList.remove('active');
                if (loginModal) loginModal.classList.remove('active');
                document.body.style.overflow = 'auto';
                resetBookingForm();
            }

            function resetBookingForm() {
                goToStep(1);
                selectedService = null;
                selectedAddons.length = 0;

                const inputs = ['address', 'date', 'time', 'guest-email', 'account-email', 'account-password', 'account-confirm-password', 'coupon'];
                inputs.forEach(id => {
                    const el = document.getElementById(id);
                    if (el) el.value = '';
                });

                const terms = document.getElementById('terms');
                if (terms) terms.checked = false;

                serviceOptions.forEach(o => o.classList.remove('selected'));
                addonOptions.forEach(o => o.classList.remove('selected'));
                paymentOptions.forEach(o => o.classList.remove('selected'));
                const defaultPayment = document.querySelector('.payment-option[data-payment="razorpay"]');
                if (defaultPayment) defaultPayment.classList.add('selected');

                if (guestRadio) {
                    guestRadio.checked = true;
                    if (guestFields) guestFields.style.display = 'block';
                    if (accountFields) accountFields.style.display = 'none';
                }
                updateSummary();
            }

            function handlePaymentFailure(response, bookingData) {
                console.error('Payment failed:', response.error);

                fetch('/payment-failed', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        error: response.error,
                        booking_data: bookingData
                    })
                }).catch(error => console.error('Error logging payment failure:', error));

                showPaymentError(`Payment failed: ${response.error.description || 'Transaction cancelled by user.'}`);
            }

            function handlePaymentSuccess(response, bookingData, orderData) {
                paymentProcessingView.innerHTML = '<i class="fas fa-check-circle" style="color: var(--secondary);"></i><h2>Verifying Payment...</h2><p>Please wait while we confirm your transaction.</p>';

                fetch('/verify-payment', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        razorpay_payment_id: response.razorpay_payment_id,
                        razorpay_order_id: response.razorpay_order_id,
                        razorpay_signature: response.razorpay_signature,
                        booking_data: bookingData,
                        booking_id: orderData.booking_id
                    })
                })
                .then(response => {
                    if (response.ok) return response.json();
                    throw new Error('Server error during verification.');
                })
                .then(data => {
                    if (data.status === 'success') {
                        showPaymentSuccess(data.booking);
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'success',
                            title: 'Payment Confirmed!',
                            showConfirmButton: false,
                            timer: 3000,
                            timerProgressBar: true
                        });
                    } else {
                        showPaymentError(data.message || 'Payment verification failed');
                    }
                })
                .catch(error => {
                    console.error('Error verifying payment:', error);
                    showPaymentError('Payment verification failed. Please contact support.');
                });
            }

            function initializeRazorpayCheckout(orderData, bookingData) {
                if (payNowBtn) payNowBtn.disabled = false;

                const options = {
                    key: orderData.razorpay_key,
                    amount: orderData.amount,
                    currency: orderData.currency,
                    name: 'Malibhaiyya',
                    description: 'Gardening Service Booking',
                    order_id: orderData.id,
                    handler: function(response) {
                        handlePaymentSuccess(response, bookingData, orderData);
                    },
                    prefill: {
                        name: bookingData.name || 'Customer',
                        email: bookingData.email,
                        contact: bookingData.phone || '9999999999'
                    },
                    notes: {
                        booking_data: JSON.stringify(bookingData),
                        booking_id: orderData.booking_id
                    },
                    theme: {
                        color: '#2e7d32'
                    }
                };

                const rzp = new Razorpay(options);
                rzp.open();

                rzp.on('close', function() {
                    paymentProcessingView.classList.remove('active');
                    bookingStepsContainer.style.display = 'block';
                    if (payNowBtn) payNowBtn.disabled = false;

                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'info',
                        title: 'Payment Window Closed',
                        text: 'You can try again or select a different payment method.',
                        showConfirmButton: false,
                        timer: 4000
                    });
                });

                rzp.on('payment.failed', function(response) {
                    handlePaymentFailure(response, bookingData);
                });
            }

            function createRazorpayOrder(bookingData) {
                const csrfToken = document.querySelector('meta[name="csrf-token"]');
                
                // Fixed: Use absolute URL instead of Blade syntax
                const RAZORPAY_ORDER_URL = '/create-order';

                if (!csrfToken) {
                    showPaymentError('Configuration Error: CSRF token is missing.');
                    if (payNowBtn) payNowBtn.disabled = false;
                    return;
                }

                fetch(RAZORPAY_ORDER_URL, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken.getAttribute('content')
                    },
                    body: JSON.stringify(bookingData)
                })
                .then(response => {
                    if (response.ok) return response.json();
                    return response.json().then(errorData => {
                        throw new Error(errorData.message || `Server responded with status: ${response.status}`);
                    });
                })
                .then(data => {
                    if (data.status === 'success') {
                        initializeRazorpayCheckout(data.order, bookingData);
                    } else {
                        showPaymentError(data.message || 'Failed to create payment order.');
                    }
                })
                .catch(error => {
                    console.error('Error creating Razorpay order:', error);
                    showPaymentError(error.message || 'Network error. Please try again.');
                    if (payNowBtn) payNowBtn.disabled = false;
                });
            }

            function handleOtherPayment(bookingData) {
                const csrfToken = document.querySelector('meta[name="csrf-token"]');
                if (!csrfToken) {
                    showPaymentError('Configuration Error: CSRF token is missing.');
                    if (payNowBtn) payNowBtn.disabled = false;
                    return;
                }

                fetch('/book-appointment', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken.getAttribute('content')
                    },
                    body: JSON.stringify(bookingData)
                })
                .then(response => {
                    if (response.ok) return response.json();
                    return response.json().then(errorData => {
                        throw new Error(errorData.message || `Server responded with status: ${response.status}`);
                    });
                })
                .then(data => {
                    if (payNowBtn) payNowBtn.disabled = false;
                    if (data.status === 'success') {
                        showPaymentSuccess({
                            booking_id: data.booking_id,
                            service_type: bookingData.service,
                            booking_date: bookingData.date,
                            time_slot: bookingData.time,
                            address: bookingData.address,
                            total_price: bookingData.total_price
                        });
                    } else {
                        showPaymentError(data.message || 'Failed to create booking.');
                    }
                })
                .catch(error => {
                    if (payNowBtn) payNowBtn.disabled = false;
                    console.error('Error in COD booking:', error);
                    showPaymentError(error.message || 'Network error during booking. Please try again.');
                });
            }

            // Header Scroll Effect
            const header = document.getElementById('header');
            if (header) {
                window.addEventListener('scroll', function() {
                    if (window.scrollY > 50) {
                        header.classList.add('scrolled');
                    } else {
                        header.classList.remove('scrolled');
                    }
                });
            }

            // Progress Bar
            window.addEventListener('scroll', function() {
                const winHeight = window.innerHeight;
                const docHeight = document.documentElement.scrollHeight;
                const winTop = window.pageYOffset;
                const progressBar = document.getElementById('progressBar');
                if (progressBar && docHeight > winHeight) {
                    const progress = (winTop / (docHeight - winHeight)) * 100;
                    progressBar.style.width = progress + '%';
                }
            });

            // Scroll to Top
            const scrollToTopBtn = document.getElementById('scrollToTop');
            if (scrollToTopBtn) {
                window.addEventListener('scroll', function() {
                    if (window.pageYOffset > 300) {
                        scrollToTopBtn.classList.add('active');
                    } else {
                        scrollToTopBtn.classList.remove('active');
                    }
                });
                scrollToTopBtn.addEventListener('click', function() {
                    window.scrollTo({
                        top: 0,
                        behavior: 'smooth'
                    });
                });
            }

            // Mobile Menu
            const mobileMenu = document.querySelector('.mobile-menu');
            const navLinks = document.querySelector('.nav-links');
            if (mobileMenu && navLinks) {
                mobileMenu.addEventListener('click', function() {
                    navLinks.classList.toggle('active');
                });
            }
            
            // Open Booking Modal Functions
            function openBookingModal(e) {
                if (e) e.preventDefault();
                if (bookingModal) {
                    bookingModal.classList.add('active');
                    document.body.style.overflow = 'hidden';
                    resetBookingForm();
                    bookingStepsContainer.style.display = 'block';
                    paymentProcessingView.classList.remove('active');
                    paymentSuccessView.classList.remove('active');
                }
            }

            // Attach to all Booking Buttons safely
            addSafeListener('bookAppointmentBtn', 'click', openBookingModal);
            addSafeListener('heroBookBtn', 'click', openBookingModal);
            addSafeListener('viewAllServices', 'click', openBookingModal);

            // Service Cards Buttons
            document.querySelectorAll('.book-service-btn').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    const service = this.getAttribute('data-service');
                    openBookingModal();

                    setTimeout(() => {
                        const serviceOption = document.querySelector(`.service-option[data-service="${service}"]`);
                        if (serviceOption) {
                            selectService(serviceOption);
                        }
                    }, 100);
                });
            });

            // Close Modal Functions
            addSafeListener('closeBookingModal', 'click', closeModals);
            addSafeListener('closeLoginModal', 'click', closeModals);

            // Click outside to close
            window.addEventListener('click', function(e) {
                if (e.target === bookingModal || e.target === loginModal) {
                    closeModals();
                }
            });

            // Login Modal Logic
            function openLoginModal(e) {
                if (e) e.preventDefault();
                if (bookingModal) bookingModal.classList.remove('active');
                if (loginModal) {
                    loginModal.classList.add('active');
                    document.body.style.overflow = 'hidden';
                }
            }

            addSafeListener('loginFromBooking', 'click', openLoginModal);

            // Booking Step Navigation
            addSafeListener('nextToStep2', 'click', () => {
                if (!selectedService) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Select Service',
                        text: 'Please select a service to continue',
                        confirmButtonColor: '#2e7d32'
                    });
                    return;
                }
                goToStep(2);
            });

            addSafeListener('nextToStep3', 'click', () => {
                const addr = document.getElementById('address').value;
                const date = document.getElementById('date').value;
                const time = document.getElementById('time').value;
                if (!addr || !date || !time) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Missing Details',
                        text: 'Please fill in all schedule details',
                        confirmButtonColor: '#2e7d32'
                    });
                    return;
                }
                updateSummary();
                goToStep(3);
            });

            addSafeListener('nextToStep4', 'click', () => {
                updateSummary();
                goToStep(4);
            });

            addSafeListener('backToStep1', 'click', () => goToStep(1));
            addSafeListener('backToStep2', 'click', () => goToStep(2));
            addSafeListener('backToStep3', 'click', () => goToStep(3));

            // Service & Addon Selection Logic
            serviceOptions.forEach(option => {
                option.addEventListener('click', function() {
                    selectService(this);
                });
            });

            function selectService(option) {
                serviceOptions.forEach(opt => opt.classList.remove('selected'));
                option.classList.add('selected');
                selectedService = option.getAttribute('data-service');
                updateSummary();
            }

            addonOptions.forEach(option => {
                option.addEventListener('click', function() {
                    const addon = this.getAttribute('data-addon');
                    if (this.classList.contains('selected')) {
                        this.classList.remove('selected');
                        const index = selectedAddons.indexOf(addon);
                        if (index > -1) selectedAddons.splice(index, 1);
                    } else {
                        this.classList.add('selected');
                        selectedAddons.push(addon);
                    }
                    updateSummary();
                });
            });

            // Payment Selection
            paymentOptions.forEach(option => {
                option.addEventListener('click', function() {
                    paymentOptions.forEach(opt => opt.classList.remove('selected'));
                    this.classList.add('selected');
                });
            });

            // Account Type Toggle
            if (guestRadio && createAccountRadio) {
                guestRadio.addEventListener('change', function() {
                    if (this.checked) {
                        guestFields.style.display = 'block';
                        accountFields.style.display = 'none';
                    }
                });
                createAccountRadio.addEventListener('change', function() {
                    if (this.checked) {
                        guestFields.style.display = 'none';
                        accountFields.style.display = 'block';
                    }
                });
            }
            
            // FAQ Accordion
            document.querySelectorAll('.faq-question').forEach(q => {
                q.addEventListener('click', function() {
                    const item = this.parentElement;
                    const isActive = item.classList.contains('active');
                    document.querySelectorAll('.faq-item').forEach(i => i.classList.remove('active'));
                    if (!isActive) item.classList.add('active');
                });
            });

            // Date Input Min
            const dateInput = document.getElementById('date');
            if (dateInput) {
                dateInput.min = new Date().toISOString().split('T')[0];
            }

            // Contact Form Submission
            const contactForm = document.getElementById('contactForm');
            if (contactForm) {
                contactForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'success',
                        title: 'Request Submitted!',
                        text: 'We will contact you soon for your free garden inspection.',
                        confirmButtonColor: '#2e7d32'
                    });
                    contactForm.reset();
                });
            }

            // PAY NOW / Payment Flow LISTENER
            if (payNowBtn) {
                payNowBtn.addEventListener('click', function() {
                    const terms = document.getElementById('terms');
                    const total = updateSummary();
                    const selectedPaymentMethod = document.querySelector('.payment-option.selected').getAttribute('data-payment');
                    const isGuest = document.getElementById('guest').checked;
                    let email = isGuest ? document.getElementById('guest-email').value : document.getElementById('account-email').value;

                    // Validation Checks
                    if (terms && !terms.checked) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Terms Required',
                            text: 'Please agree to the Terms & Conditions',
                            confirmButtonColor: '#2e7d32'
                        });
                        return;
                    }

                    if (!email) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Email Required',
                            text: 'Please enter your email address.',
                            confirmButtonColor: '#2e7d32'
                        });
                        return;
                    }

                    // Gather booking data
                    const bookingData = {
                        service: selectedService,
                        addons: selectedAddons,
                        address: document.getElementById('address').value,
                        date: document.getElementById('date').value,
                        time: document.getElementById('time').value,
                        email: email,
                        account_type: isGuest ? 'guest' : 'registered',
                        total_price: total,
                        payment_method: selectedPaymentMethod,
                        name: document.getElementById('name') ? document.getElementById('name').value : 'Guest User',
                        phone: document.getElementById('phone') ? document.getElementById('phone').value : '9999999999'
                    };

                    payNowBtn.disabled = true;

                    // Dispatch to Payment Handler
                    if (selectedPaymentMethod === 'razorpay') {
                        bookingStepsContainer.style.display = 'none';
                        paymentProcessingView.classList.add('active');
                        createRazorpayOrder(bookingData);
                    } else {
                        handleOtherPayment(bookingData);
                    }
                });
            }
        });
    </script>
</body>
</html>