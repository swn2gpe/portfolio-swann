<?php
session_start();
require_once 'db_config.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réserver un Vol - Earth Travel</title>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <!-- Main Style -->
    <link rel="stylesheet" href="css/style_flygo.css">
    
    <style>
        /* -----------------------------------------------
           RESET & BASE
        ----------------------------------------------- */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #0a0e1a;
            color: white;
            overflow-x: hidden;
        }

        .bg-image {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background-image: url('https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?q=80&w=3840&auto=format&fit=crop');
            background-position: center; background-size: cover; z-index: -2;
            transition: background-image 1s ease;
        }
        .bg-overlay {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: linear-gradient(180deg, rgba(10,14,26,0.88) 0%, rgba(10,14,26,0.55) 40%, rgba(10,14,26,0.85) 100%);
            z-index: -1;
        }

        /* -----------------------------------------------
           HERO
        ----------------------------------------------- */
        .flight-hero {
            padding: 110px 30px 40px;
            text-align: center;
        }
        .flight-hero h1 {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
            text-shadow: 0 4px 20px rgba(0,0,0,0.5);
            letter-spacing: -0.5px;
        }
        .flight-hero p {
            font-size: 1.15rem;
            opacity: 0.85;
            font-weight: 300;
        }

        /* -----------------------------------------------
           BOOKING CONTAINER
        ----------------------------------------------- */
        .booking-container {
            max-width: 1100px;
            margin: 20px auto 60px;
            padding: 35px 40px 45px;
            background: rgba(255,255,255,0.12);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border: 1px solid rgba(255,255,255,0.18);
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.35);
        }

        /* -----------------------------------------------
           STEPPER
        ----------------------------------------------- */
        .stepper {
            display: flex;
            justify-content: center;
            gap: 0;
            margin-bottom: 40px;
            position: relative;
        }
        .stepper::before {
            content: '';
            position: absolute;
            top: 22px;
            left: 15%;
            right: 15%;
            height: 2px;
            background: rgba(255,255,255,0.15);
        }
        .step {
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
            z-index: 1;
            flex: 1;
            cursor: default;
        }
        .step-circle {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: rgba(255,255,255,0.1);
            border: 2px solid rgba(255,255,255,0.25);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            transition: all 0.4s ease;
            color: rgba(255,255,255,0.5);
        }
        .step.active .step-circle {
            background: linear-gradient(135deg, #0062e6, #33aeff);
            border-color: #33aeff;
            color: white;
            box-shadow: 0 0 20px rgba(0,98,230,0.4);
        }
        .step.completed .step-circle {
            background: linear-gradient(135deg, #00b894, #55efc4);
            border-color: #55efc4;
            color: white;
        }
        .step-label {
            margin-top: 8px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            opacity: 0.5;
            transition: opacity 0.3s;
        }
        .step.active .step-label,
        .step.completed .step-label {
            opacity: 1;
        }

        /* -----------------------------------------------
           STEP CONTENT
        ----------------------------------------------- */
        .step-content {
            display: none;
            animation: fadeSlideIn 0.4s ease;
        }
        .step-content.active {
            display: block;
        }
        @keyframes fadeSlideIn {
            from { opacity: 0; transform: translateY(15px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* -----------------------------------------------
           STEP 1 — SEARCH PANEL
        ----------------------------------------------- */
        .search-section-title {
            text-align: center;
            font-size: 1.6rem;
            font-weight: 700;
            margin-bottom: 30px;
        }
        .search-section-title i {
            color: #33aeff;
            margin-right: 10px;
        }

        /* Trip type toggle */
        .trip-toggle {
            display: flex;
            justify-content: center;
            gap: 4px;
            margin-bottom: 28px;
            background: rgba(255,255,255,0.08);
            border-radius: 12px;
            padding: 4px;
            width: fit-content;
            margin-left: auto;
            margin-right: auto;
        }
        .trip-toggle button {
            padding: 10px 28px;
            border: none;
            border-radius: 10px;
            background: transparent;
            color: rgba(255,255,255,0.6);
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }
        .trip-toggle button.active {
            background: linear-gradient(135deg, #0062e6, #33aeff);
            color: white;
            box-shadow: 0 4px 15px rgba(0,98,230,0.3);
        }

        /* Search grid */
        .search-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 24px;
        }
        .search-grid.three-cols {
            grid-template-columns: 1fr 1fr 1fr;
        }
        .field-group {
            position: relative;
        }
        .field-group label {
            display: block;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: rgba(255,255,255,0.6);
            margin-bottom: 8px;
        }
        .field-group label i {
            margin-right: 6px;
            color: #33aeff;
        }
        .field-group input,
        .field-group select {
            width: 100%;
            padding: 14px 16px;
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.15);
            border-radius: 12px;
            color: white;
            font-size: 1rem;
            font-family: inherit;
            transition: all 0.3s;
            outline: none;
        }
        .field-group input:focus,
        .field-group select:focus {
            border-color: #33aeff;
            background: rgba(255,255,255,0.12);
            box-shadow: 0 0 0 3px rgba(51,174,255,0.15);
        }
        .field-group select option {
            background: #1a1a2e;
            color: white;
        }
        .field-group select optgroup {
            background: #1a1a2e;
            color: rgba(255,255,255,0.5);
            font-weight: 700;
            font-style: normal;
            font-size: 0.8rem;
            letter-spacing: 0.5px;
            padding: 8px 0 4px;
        }
        .field-group select optgroup option {
            color: white;
            font-weight: 400;
            font-size: 0.95rem;
            padding: 8px 12px;
        }
        .field-group select {
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='%2333aeff' viewBox='0 0 16 16'%3E%3Cpath d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 16px center;
            padding-right: 40px;
            cursor: pointer;
        }
        .field-group select::-ms-expand {
            display: none;
        }
        .field-group input[type="date"]{
            color-scheme: dark;
        }
        .field-group input[type="date"]::-webkit-calendar-picker-indicator {
            filter: brightness(0.7) invert(0.5) sepia(1) saturate(5) hue-rotate(185deg);
            cursor: pointer;
            opacity: 0.7;
            transition: opacity 0.2s;
        }
        .field-group input[type="date"]::-webkit-calendar-picker-indicator:hover {
            opacity: 1;
        }

        /* Passenger counter */
        .passenger-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 24px;
        }
        .pax-counter {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .pax-counter .pax-info {
            flex: 1;
        }
        .pax-counter .pax-info .pax-label {
            font-size: 0.95rem;
            font-weight: 600;
        }
        .pax-counter .pax-info .pax-sub {
            font-size: 0.75rem;
            color: rgba(255,255,255,0.5);
        }
        .pax-controls {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .pax-btn {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            border: 1.5px solid rgba(255,255,255,0.25);
            background: rgba(255,255,255,0.05);
            color: white;
            font-size: 1.1rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }
        .pax-btn:hover:not(:disabled) {
            background: rgba(255,255,255,0.15);
            border-color: #33aeff;
        }
        .pax-btn:disabled {
            opacity: 0.3;
            cursor: not-allowed;
        }
        .pax-count {
            font-size: 1.2rem;
            font-weight: 700;
            min-width: 24px;
            text-align: center;
        }

        /* Search button */
        .search-btn {
            display: block;
            width: 100%;
            max-width: 400px;
            margin: 10px auto 0;
            padding: 16px 40px;
            background: linear-gradient(135deg, #0062e6, #33aeff);
            color: white;
            border: none;
            border-radius: 14px;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            letter-spacing: 0.5px;
        }
        .search-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(0,98,230,0.4);
        }
        .search-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
        }
        .search-btn i {
            margin-right: 10px;
        }



        /* -----------------------------------------------
           STEP 2 — FLIGHT RESULTS
        ----------------------------------------------- */
        .flights-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
            padding-bottom: 16px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .flights-header h2 {
            font-size: 1.3rem;
            font-weight: 700;
        }
        .flights-header h2 i {
            color: #33aeff;
            margin-right: 10px;
        }
        .flights-header .route-info {
            font-size: 0.9rem;
            color: rgba(255,255,255,0.6);
        }

        .flight-direction-label {
            font-size: 1.1rem;
            font-weight: 700;
            margin: 25px 0 15px;
            padding: 10px 18px;
            background: rgba(0,98,230,0.15);
            border-left: 3px solid #33aeff;
            border-radius: 0 8px 8px 0;
        }
        .flight-direction-label i {
            margin-right: 8px;
        }

        .flight-card {
            display: grid;
            grid-template-columns: 1fr auto 1fr auto;
            align-items: center;
            gap: 20px;
            padding: 20px 24px;
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 14px;
            margin-bottom: 12px;
            cursor: pointer;
            transition: all 0.3s;
        }
        .flight-card:hover {
            background: rgba(255,255,255,0.1);
            border-color: rgba(51,174,255,0.3);
            transform: translateX(4px);
        }
        .flight-card.selected {
            border-color: #33aeff;
            background: rgba(0,98,230,0.15);
            box-shadow: 0 0 20px rgba(0,98,230,0.2);
        }
        .flight-card.selected::after {
            content: '\f00c';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #55efc4;
            font-size: 1.1rem;
        }
        .flight-card {
            position: relative;
        }

        .flight-time {
            text-align: center;
        }
        .flight-time .time {
            font-size: 1.5rem;
            font-weight: 800;
            line-height: 1;
        }
        .flight-time .airport {
            font-size: 0.78rem;
            color: rgba(255,255,255,0.5);
            margin-top: 4px;
            font-weight: 600;
        }

        .flight-path {
            display: flex;
            flex-direction: column;
            align-items: center;
            min-width: 140px;
        }
        .flight-path .duration {
            font-size: 0.78rem;
            color: rgba(255,255,255,0.5);
            font-weight: 600;
            margin-bottom: 6px;
        }
        .flight-path .path-line {
            width: 100%;
            height: 2px;
            background: rgba(255,255,255,0.2);
            position: relative;
        }
        .flight-path .path-line::before {
            content: '';
            position: absolute;
            right: -2px;
            top: -4px;
            width: 0;
            height: 0;
            border-left: 8px solid rgba(255,255,255,0.4);
            border-top: 5px solid transparent;
            border-bottom: 5px solid transparent;
        }
        .flight-path .stops {
            font-size: 0.72rem;
            margin-top: 6px;
            color: #55efc4;
            font-weight: 600;
        }
        .flight-path .stops.has-stop {
            color: #ffeaa7;
        }

        .flight-price {
            text-align: right;
            min-width: 100px;
        }
        .flight-price .price {
            font-size: 1.3rem;
            font-weight: 800;
            color: #33aeff;
        }
        .flight-price .price-sub {
            font-size: 0.72rem;
            color: rgba(255,255,255,0.5);
        }
        .flight-airline {
            font-size: 0.78rem;
            color: rgba(255,255,255,0.5);
            margin-top: 2px;
        }
        .flight-number {
            font-size: 0.72rem;
            color: rgba(255,255,255,0.35);
        }

        /* Nav Buttons */
        .nav-buttons {
            display: flex;
            justify-content: space-between;
            margin-top: 35px;
            gap: 16px;
        }
        .btn {
            padding: 14px 32px;
            border: none;
            border-radius: 12px;
            font-size: 0.95rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .btn-primary {
            background: linear-gradient(135deg, #0062e6, #33aeff);
            color: white;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,98,230,0.35);
        }
        .btn-primary:disabled {
            opacity: 0.4;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }
        .btn-secondary {
            background: rgba(255,255,255,0.08);
            color: white;
            border: 1px solid rgba(255,255,255,0.15);
        }
        .btn-secondary:hover {
            background: rgba(255,255,255,0.15);
        }

        /* -----------------------------------------------
           STEP 3 — PASSENGER INFO
        ----------------------------------------------- */
        .pax-form-title {
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 25px;
            text-align: center;
        }
        .pax-form-title i {
            color: #33aeff;
            margin-right: 10px;
        }

        .passenger-card {
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 16px;
        }
        .passenger-card h3 {
            font-size: 1rem;
            font-weight: 700;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .passenger-card h3 .pax-badge {
            background: linear-gradient(135deg, #0062e6, #33aeff);
            color: white;
            padding: 3px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
        }
        .pax-form-grid {
            display: grid;
            grid-template-columns: 120px 1fr 1fr;
            gap: 14px;
        }
        .pax-form-grid select,
        .pax-form-grid input {
            width: 100%;
            padding: 12px 14px;
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 10px;
            color: white;
            font-size: 0.95rem;
            font-family: inherit;
            outline: none;
            transition: border-color 0.3s;
        }
        .pax-form-grid select:focus,
        .pax-form-grid input:focus {
            border-color: #33aeff;
        }
        .pax-form-grid select option {
            background: #1a1a2e;
        }
        .pax-form-grid select {
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='%2333aeff' viewBox='0 0 16 16'%3E%3Cpath d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 14px center;
            padding-right: 36px;
            cursor: pointer;
        }
        .pax-form-grid input::placeholder {
            color: rgba(255,255,255,0.35);
        }

        .contact-section {
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 16px;
            padding: 24px;
            margin-top: 20px;
        }
        .contact-section h3 {
            font-size: 1rem;
            font-weight: 700;
            margin-bottom: 18px;
        }
        .contact-section h3 i {
            color: #33aeff;
            margin-right: 8px;
        }
        .contact-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }
        .contact-grid input {
            width: 100%;
            padding: 12px 14px;
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 10px;
            color: white;
            font-size: 0.95rem;
            font-family: inherit;
            outline: none;
            transition: border-color 0.3s;
        }
        .contact-grid input:focus {
            border-color: #33aeff;
        }
        .contact-grid input::placeholder {
            color: rgba(255,255,255,0.35);
        }

        /* -----------------------------------------------
           STEP 4 — SUMMARY
        ----------------------------------------------- */
        .summary-title {
            font-size: 1.4rem;
            font-weight: 700;
            text-align: center;
            margin-bottom: 30px;
        }
        .summary-title i {
            color: #55efc4;
            margin-right: 10px;
        }

        .summary-section {
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 16px;
        }
        .summary-section h3 {
            font-size: 0.95rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: rgba(255,255,255,0.6);
            margin-bottom: 16px;
            padding-bottom: 10px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }
        .summary-section h3 i {
            color: #33aeff;
            margin-right: 8px;
        }

        .summary-flight-row {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 12px 0;
        }
        .summary-flight-row + .summary-flight-row {
            border-top: 1px solid rgba(255,255,255,0.06);
        }
        .summary-flight-row .sfr-label {
            font-size: 0.78rem;
            color: rgba(255,255,255,0.5);
            text-transform: uppercase;
            font-weight: 700;
            min-width: 60px;
        }
        .summary-flight-row .sfr-time {
            font-size: 1.1rem;
            font-weight: 800;
        }
        .summary-flight-row .sfr-arrow {
            color: #33aeff;
            font-size: 1rem;
        }
        .summary-flight-row .sfr-route {
            font-size: 0.85rem;
            color: rgba(255,255,255,0.7);
        }
        .summary-flight-row .sfr-date {
            font-size: 0.85rem;
            color: rgba(255,255,255,0.5);
            margin-left: auto;
        }

        .summary-pax-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .summary-pax-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 8px 12px;
            background: rgba(255,255,255,0.04);
            border-radius: 8px;
        }
        .summary-pax-item i {
            color: #33aeff;
        }
        .summary-pax-item .pax-type-badge {
            font-size: 0.7rem;
            padding: 2px 8px;
            border-radius: 10px;
            background: rgba(0,98,230,0.2);
            color: #33aeff;
            font-weight: 600;
        }

        .price-breakdown {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .price-row {
            display: flex;
            justify-content: space-between;
            font-size: 0.95rem;
        }
        .price-row.discount {
            color: #55efc4;
        }
        .price-row.total {
            padding-top: 14px;
            border-top: 2px solid rgba(255,255,255,0.15);
            font-size: 1.3rem;
            font-weight: 800;
        }
        .price-row.total .price-value {
            color: #33aeff;
        }

        .confirm-btn {
            display: block;
            width: 100%;
            max-width: 500px;
            margin: 30px auto 0;
            padding: 18px 40px;
            background: linear-gradient(135deg, #00b894, #55efc4);
            color: #1a1a2e;
            border: none;
            border-radius: 14px;
            font-size: 1.15rem;
            font-weight: 800;
            cursor: pointer;
            transition: all 0.3s;
            letter-spacing: 0.5px;
        }
        .confirm-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(0,184,148,0.4);
        }
        .confirm-btn i {
            margin-right: 10px;
        }

        /* -----------------------------------------------
           LOADING SPINNER
        ----------------------------------------------- */
        .loading-flights {
            text-align: center;
            padding: 60px 20px;
        }
        .loading-flights .spinner {
            width: 50px;
            height: 50px;
            border: 3px solid rgba(255,255,255,0.1);
            border-top-color: #33aeff;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
            margin: 0 auto 20px;
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        .loading-flights p {
            color: rgba(255,255,255,0.6);
            font-size: 0.95rem;
        }

        /* -----------------------------------------------
           RESPONSIVE
        ----------------------------------------------- */
        @media (max-width: 768px) {
            .flight-hero {
                padding: 100px 20px 30px;
            }
            .flight-hero h1 {
                font-size: 2rem;
            }
            .booking-container {
                margin: 15px 12px 40px;
                padding: 20px 16px 30px;
                border-radius: 16px;
            }
            .search-grid,
            .search-grid.three-cols {
                grid-template-columns: 1fr;
            }
            .passenger-row {
                grid-template-columns: 1fr;
            }
            .flight-card {
                grid-template-columns: 1fr;
                gap: 12px;
                text-align: center;
            }
            .flight-time, .flight-price {
                text-align: center;
            }
            .flight-path {
                min-width: unset;
            }
            .pax-form-grid {
                grid-template-columns: 1fr;
            }
            .contact-grid {
                grid-template-columns: 1fr;
            }
            .summary-flight-row {
                flex-wrap: wrap;
                gap: 8px;
            }
            .nav-buttons {
                flex-direction: column-reverse;
            }
            .nav-buttons .btn {
                justify-content: center;
            }

            .stepper {
                gap: 0;
            }
            .step-label {
                font-size: 0.65rem;
            }
        }

        @media (max-width: 480px) {
            .flight-hero h1 {
                font-size: 1.6rem;
            }
            .step-circle {
                width: 36px;
                height: 36px;
                font-size: 0.85rem;
            }
        }

    /* --- Custom Select Dropdowns --- */
    .custom-select{position:relative;width:100%}
    .custom-select>select{display:none}
    .cs-display{
        padding:14px 40px 14px 16px;
        background:rgba(255,255,255,0.06);
        border:1px solid rgba(255,255,255,0.1);
        border-radius:12px;
        color:#fff;
        font-size:0.95rem;
        font-family:inherit;
        cursor:pointer;
        transition:border-color 0.3s,box-shadow 0.3s;
        background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='%2333aeff' viewBox='0 0 16 16'%3E%3Cpath d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/%3E%3C/svg%3E");
        background-repeat:no-repeat;
        background-position:right 14px center;
        background-size:12px;
        user-select:none;
        white-space:nowrap;overflow:hidden;text-overflow:ellipsis;
    }
    .custom-select.open .cs-display{border-color:#33aeff;box-shadow:0 0 0 3px rgba(51,174,255,0.15)}
    .cs-display.placeholder{color:rgba(255,255,255,0.4)}
    .cs-panel{
        position:absolute;top:calc(100% + 6px);left:0;right:0;
        background:linear-gradient(135deg,#1a1a2e 0%,#16213e 100%);
        border:1px solid rgba(255,255,255,0.12);border-radius:12px;
        max-height:260px;overflow-y:auto;z-index:1000;
        opacity:0;transform:translateY(-8px);pointer-events:none;
        transition:opacity 0.25s ease,transform 0.25s ease;
        box-shadow:0 12px 40px rgba(0,0,0,0.5);padding:6px 0;
    }
    .custom-select.open .cs-panel{opacity:1;transform:translateY(0);pointer-events:all}
    .cs-option{
        padding:10px 16px;color:rgba(255,255,255,0.85);cursor:pointer;
        transition:background 0.15s,color 0.15s,padding-left 0.15s;
        font-size:0.92rem;border-radius:6px;margin:2px 6px;
    }
    .cs-option:hover{background:rgba(51,174,255,0.12);color:#fff;padding-left:20px}
    .cs-option.selected{background:rgba(51,174,255,0.18);color:#33aeff}
    .cs-group{
        padding:10px 16px 4px;font-size:0.72rem;color:rgba(255,255,255,0.35);
        font-weight:700;text-transform:uppercase;letter-spacing:1px;
        border-top:1px solid rgba(255,255,255,0.06);margin-top:4px;
    }
    .cs-group:first-child{border-top:none;margin-top:0}
    .cs-panel::-webkit-scrollbar{width:5px}
    .cs-panel::-webkit-scrollbar-track{background:transparent}
    .cs-panel::-webkit-scrollbar-thumb{background:rgba(255,255,255,0.12);border-radius:3px}
    .cs-panel::-webkit-scrollbar-thumb:hover{background:rgba(255,255,255,0.2)}
    .pax-form-grid .cs-display{padding:12px 36px 12px 14px;font-size:0.95rem;border-radius:10px}
    .pax-form-grid .cs-option{padding:8px 14px;font-size:0.9rem}
    .pax-form-grid .cs-panel{border-radius:10px}
    @media(max-width:600px){
        .cs-panel{max-height:200px}
    }
    </style>
</head>
<body>

    <!-- Background Image -->
    <div class="bg-image"></div>
    <div class="bg-overlay"></div>

    <!-- Header / Navbar -->
    <header class="navbar">
        <div class="logo" style="display: flex; align-items: center; gap: 15px;">
            <a href="../../index.php?page=portfolio" title="Retour au Portfolio" style="color: white; text-decoration: none; display: flex; align-items: center; padding: 8px 15px; background: rgba(255,255,255,0.1); border-radius: 8px; transition: all 0.3s ease;" onmouseover="this.style.background='rgba(255,255,255,0.2)'" onmouseout="this.style.background='rgba(255,255,255,0.1)'">
                <i class="fa-solid fa-arrow-left" style="margin-right: 8px;"></i>
                <span style="font-size: 0.9rem;">Portfolio</span>
            </a>
            <span style="font-weight: 800; font-size: 1.8rem; color: white; letter-spacing: 1px;">EARTH TRAVEL</span>
        </div>
        
        <nav class="nav-links">
            <a href="news.php">News</a>
            <a href="vols.php" class="active">Vols</a>
            <a href="croisieres.php">Croisières</a>
            <a href="contact_view.php">Contact</a>
        </nav>

        <div class="nav-actions">
            <a href="panier.php" title="Voir mon panier" style="color: white; text-decoration: none; position: relative; margin-right: 20px;">
                <i class="fa-solid fa-cart-shopping" style="font-size: 1.2rem;"></i>
                <span id="cart-count" style="background: #f1c40f; color: #333; border-radius: 50%; padding: 2px 6px; font-size: 0.7rem; position: absolute; top: -8px; right: -8px; font-weight: bold;">
                    <?php echo isset($_SESSION['panier']) ? count($_SESSION['panier']) : 0; ?>
                </span>
            </a>
            <!-- Inbox -->
            <div class="inbox-wrapper">
                <button class="inbox-btn" id="inboxBtn" title="Boîte de réception">
                    <i class="fa-solid fa-bell"></i>
                    <span class="inbox-badge" id="inboxBadge">0</span>
                </button>
                <div class="inbox-dropdown" id="inboxDropdown">
                    <div class="inbox-header"><h4><i class="fa-solid fa-inbox" style="margin-right:8px;"></i>Notifications</h4><span id="inboxCountLabel"></span></div>
                    <div id="inboxList"></div>
                </div>
            </div>
            <div class="user-greeting">
                <?php if(isset($_SESSION['user'])): ?>
                        <i class="fa-solid fa-circle" style="color: #2ecc71; font-size: 10px; margin-right: 5px;"></i>
                        <a href="dashboard.php" style="color: white; text-decoration: none; font-weight: 700;">Hello, <?php echo htmlspecialchars($_SESSION['user']); ?> !</a>
                <?php else: ?>
                    <i class="fa-solid fa-circle" style="color: #e74c3c; font-size: 10px; margin-right: 5px;"></i>
                    <a href="login.php">Hello, Sign In !</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <?php include 'includes/promo_inbox.php'; ?>

    <!-- Hero Section -->
    <div class="flight-hero">
        <h1>?? Réservez votre vol</h1>
        <p>Comparez et réservez au meilleur prix avec Earth Airways</p>
    </div>

    <!-- Booking Container -->
    <div class="booking-container">

        <!-- Progress Stepper -->
        <div class="stepper">
            <div class="step active" data-step="1">
                <div class="step-circle"><i class="fa-solid fa-magnifying-glass"></i></div>
                <div class="step-label">Recherche</div>
            </div>
            <div class="step" data-step="2">
                <div class="step-circle"><i class="fa-solid fa-plane"></i></div>
                <div class="step-label">Vols</div>
            </div>
            <div class="step" data-step="3">
                <div class="step-circle"><i class="fa-solid fa-user"></i></div>
                <div class="step-label">Passagers</div>
            </div>
            <div class="step" data-step="4">
                <div class="step-circle"><i class="fa-solid fa-check-circle"></i></div>
                <div class="step-label">Confirmation</div>
            </div>
        </div>

        <!-- -------------------------------------------
             STEP 1 — RECHERCHE
        ------------------------------------------- -->
        <div class="step-content active" id="step1">
            <h2 class="search-section-title">
                <i class="fa-solid fa-magnifying-glass-location"></i> Où souhaitez-vous aller ?
            </h2>

            <!-- Trip Type Toggle -->
            <div class="trip-toggle">
                <button class="active" data-type="round" onclick="setTripType('round', this)">
                    <i class="fa-solid fa-repeat"></i> Aller-retour
                </button>
                <button data-type="oneway" onclick="setTripType('oneway', this)">
                    <i class="fa-solid fa-arrow-right-long"></i> Aller simple
                </button>
            </div>

            <!-- Origin / Destination -->
            <div class="search-grid" style="position: relative;">
                <div class="field-group">
                    <label><i class="fa-solid fa-plane-departure"></i> Départ</label>
                    <select id="origin">
                        <option value="CDG">Paris Charles de Gaulle (CDG)</option>
                        <option value="ORY">Paris Orly (ORY)</option>
                        <option value="LYS">Lyon Saint-Exupéry (LYS)</option>
                        <option value="MRS">Marseille Provence (MRS)</option>
                        <option value="NCE">Nice Côte d'Azur (NCE)</option>
                        <option value="TLS">Toulouse Blagnac (TLS)</option>
                        <option value="BOD">Bordeaux Mérignac (BOD)</option>
                        <option value="NTE">Nantes Atlantique (NTE)</option>
                        <option value="PTP">Pointe-à-Pitre (PTP)</option>
                        <option value="FDF">Fort-de-France (FDF)</option>
                    </select>

                </div>
                <div class="field-group">
                    <label><i class="fa-solid fa-plane-arrival"></i> Destination</label>
                    <select id="destination">
                        <option value="">— Choisir une destination —</option>
                        <optgroup label="Europe">
                            <option value="LHR">Londres Heathrow (LHR)</option>
                            <option value="FCO">Rome Fiumicino (FCO)</option>
                            <option value="BCN">Barcelone El Prat (BCN)</option>
                            <option value="JTR">Santorin (JTR)</option>
                            <option value="IST">Istanbul (IST)</option>
                            <option value="PRG">Prague (PRG)</option>
                            <option value="CPH">Copenhague (CPH)</option>
                            <option value="KEF">Reykjavik Keflavik (KEF)</option>
                            <option value="LIS">Lisbonne (LIS)</option>
                            <option value="AMS">Amsterdam Schiphol (AMS)</option>
                            <option value="VCE">Venise Marco Polo (VCE)</option>
                        </optgroup>
                        <optgroup label="Afrique &amp; Moyen-Orient">
                            <option value="RAK">Marrakech (RAK)</option>
                            <option value="DXB">Dubaï (DXB)</option>
                            <option value="CMN">Casablanca (CMN)</option>
                            <option value="TUN">Tunis Carthage (TUN)</option>
                            <option value="ALG">Alger (ALG)</option>
                            <option value="CAI">Le Caire (CAI)</option>
                            <option value="DSS">Dakar (DSS)</option>
                            <option value="ABJ">Abidjan (ABJ)</option>
                            <option value="NBO">Nairobi (NBO)</option>
                            <option value="CPT">Le Cap (CPT)</option>
                            <option value="AUH">Abu Dhabi (AUH)</option>
                            <option value="DOH">Doha (DOH)</option>
                            <option value="JED">Djeddah (JED)</option>
                            <option value="AMM">Amman (AMM)</option>
                            <option value="TLV">Tel Aviv (TLV)</option>
                        </optgroup>
                        <optgroup label="Asie &amp; Océanie">
                            <option value="NRT">Tokyo Narita (NRT)</option>
                            <option value="DPS">Bali Denpasar (DPS)</option>
                            <option value="ICN">Séoul Incheon (ICN)</option>
                            <option value="MLE">Maldives Malé (MLE)</option>
                            <option value="SYD">Sydney (SYD)</option>
                        </optgroup>
                        <optgroup label="Amériques">
                            <option value="JFK">New York JFK (JFK)</option>
                            <option value="EZE">Buenos Aires (EZE)</option>
                            <option value="GIG">Rio de Janeiro (GIG)</option>
                            <option value="CUN">Cancún (CUN)</option>
                        </optgroup>
                        <optgroup label="Spécial">
                            <option value="RVN">Rovaniemi — Laponie (RVN)</option>
                        </optgroup>
                    </select>
                </div>
            </div>

            <!-- Dates -->
            <div class="search-grid" id="date-grid">
                <div class="field-group">
                    <label><i class="fa-regular fa-calendar"></i> Date de départ</label>
                    <input type="date" id="departDate" min="">
                </div>
                <div class="field-group" id="returnDateGroup">
                    <label><i class="fa-regular fa-calendar-check"></i> Date de retour</label>
                    <input type="date" id="returnDate" min="">
                </div>
            </div>

            <!-- Passengers + Class -->
            <div style="margin-top: 4px;">
                <label style="display:block; font-size:0.75rem; font-weight:700; text-transform:uppercase; letter-spacing:1px; color:rgba(255,255,255,0.6); margin-bottom:14px;">
                    <i class="fa-solid fa-users" style="margin-right:6px; color:#33aeff;"></i> Passagers & Classe
                </label>
                <div class="passenger-row">
                    <div class="pax-counter">
                        <div class="pax-info">
                            <div class="pax-label">Adultes</div>
                            <div class="pax-sub">18 ans et plus</div>
                        </div>
                        <div class="pax-controls">
                            <button class="pax-btn" onclick="changePax('adults', -1)">-</button>
                            <span class="pax-count" id="adultsCount">1</span>
                            <button class="pax-btn" onclick="changePax('adults', 1)">+</button>
                        </div>
                    </div>
                    <div class="pax-counter">
                        <div class="pax-info">
                            <div class="pax-label">Jeunes</div>
                            <div class="pax-sub">11 — 17 ans</div>
                        </div>
                        <div class="pax-controls">
                            <button class="pax-btn" onclick="changePax('youth', -1)">-</button>
                            <span class="pax-count" id="youthCount">0</span>
                            <button class="pax-btn" onclick="changePax('youth', 1)">+</button>
                        </div>
                    </div>
                    <div class="pax-counter">
                        <div class="pax-info">
                            <div class="pax-label">Enfants</div>
                            <div class="pax-sub">3 — 11 ans</div>
                        </div>
                        <div class="pax-controls">
                            <button class="pax-btn" onclick="changePax('children', -1)">-</button>
                            <span class="pax-count" id="childrenCount">0</span>
                            <button class="pax-btn" onclick="changePax('children', 1)">+</button>
                        </div>
                    </div>
                    <div class="pax-counter">
                        <div class="pax-info">
                            <div class="pax-label">Seniors</div>
                            <div class="pax-sub">60 ans et plus</div>
                        </div>
                        <div class="pax-controls">
                            <button class="pax-btn" onclick="changePax('seniors', -1)">-</button>
                            <span class="pax-count" id="seniorsCount">0</span>
                            <button class="pax-btn" onclick="changePax('seniors', 1)">+</button>
                        </div>
                    </div>
                </div>
                <div class="field-group" style="max-width: 350px;">
                    <label><i class="fa-solid fa-gem"></i> Classe de voyage</label>
                    <select id="travelClass">
                        <option value="economique" data-mult="1">Économique — inclus</option>
                        <option value="premium" data-mult="1.35">Premium Economy — +35%</option>
                        <option value="affaires" data-mult="2.2">Affaires — +120%</option>
                        <option value="premiere" data-mult="3.8">Première Classe — +280%</option>
                    </select>
                </div>
            </div>

            <!-- Search Button -->
            <button class="search-btn" id="searchBtn" onclick="searchFlights()" disabled>
                <i class="fa-solid fa-magnifying-glass"></i> Rechercher des vols
            </button>
        </div>

        <!-- -------------------------------------------
             STEP 2 — VOLS DISPONIBLES
        ------------------------------------------- -->
        <div class="step-content" id="step2">
            <div class="flights-header">
                <h2><i class="fa-solid fa-plane"></i> Vols disponibles</h2>
                <span class="route-info" id="routeInfo"></span>
            </div>

            <div id="flightsContainer">
                <!-- Generated by JS -->
            </div>

            <div class="nav-buttons">
                <button class="btn btn-secondary" onclick="goToStep(1)">
                    <i class="fa-solid fa-arrow-left"></i> Modifier la recherche
                </button>
                <button class="btn btn-primary" id="nextBtn2" disabled onclick="goToStep(3)">
                    Continuer <i class="fa-solid fa-arrow-right"></i>
                </button>
            </div>
        </div>

        <!-- -------------------------------------------
             STEP 3 — PASSAGERS
        ------------------------------------------- -->
        <div class="step-content" id="step3">
            <h2 class="pax-form-title">
                <i class="fa-solid fa-user-pen"></i> Informations des passagers
            </h2>

            <div id="passengerForms">
                <!-- Generated by JS -->
            </div>

            <div class="contact-section">
                <h3><i class="fa-solid fa-envelope"></i> Coordonnées de contact</h3>
                <div class="contact-grid">
                    <input type="email" id="contactEmail" placeholder="Adresse e-mail" oninput="validatePassengerForms()">
                    <input type="tel" id="contactPhone" placeholder="Numéro de téléphone" oninput="validatePassengerForms()">
                </div>
            </div>

            <div class="nav-buttons">
                <button class="btn btn-secondary" onclick="goToStep(2)">
                    <i class="fa-solid fa-arrow-left"></i> Retour
                </button>
                <button class="btn btn-primary" id="nextBtn3" disabled onclick="goToStep(4)">
                    Continuer <i class="fa-solid fa-arrow-right"></i>
                </button>
            </div>
        </div>

        <!-- -------------------------------------------
             STEP 4 — RÉCAPITULATIF
        ------------------------------------------- -->
        <div class="step-content" id="step4">
            <h2 class="summary-title">
                <i class="fa-solid fa-clipboard-check"></i> Récapitulatif de votre réservation
            </h2>

            <!-- Flight details -->
            <div class="summary-section" id="summaryFlights">
                <h3><i class="fa-solid fa-plane"></i> Détails du vol</h3>
                <div id="summaryFlightRows"></div>
            </div>

            <!-- Passengers -->
            <div class="summary-section">
                <h3><i class="fa-solid fa-users"></i> Passagers</h3>
                <div class="summary-pax-list" id="summaryPaxList"></div>
            </div>

            <!-- Price breakdown -->
            <div class="summary-section">
                <h3><i class="fa-solid fa-receipt"></i> Détail du prix</h3>
                <div class="price-breakdown" id="priceBreakdown"></div>
            </div>

            <div class="nav-buttons" style="justify-content:center;">
                <button class="btn btn-secondary" onclick="goToStep(3)">
                    <i class="fa-solid fa-arrow-left"></i> Modifier
                </button>
            </div>

            <button class="confirm-btn" onclick="confirmBooking()">
                <i class="fa-solid fa-check-circle"></i> Confirmer la réservation
            </button>
        </div>

    </div><!-- /booking-container -->

    <script>
    /* --- Custom Select Dropdown Component --- */
    class CustomSelect {
        constructor(el){
            if(el._cs) return;
            el._cs = this;
            this.sel = el;
            this.build();
            this.bind();
        }
        build(){
            this.wrap = document.createElement('div');
            this.wrap.className = 'custom-select';
            this.display = document.createElement('div');
            this.display.className = 'cs-display';
            this.display.tabIndex = 0;
            this.panel = document.createElement('div');
            this.panel.className = 'cs-panel';
            this.sel.parentNode.insertBefore(this.wrap, this.sel);
            this.wrap.appendChild(this.display);
            this.wrap.appendChild(this.panel);
            this.wrap.appendChild(this.sel);
            this.refresh();
        }
        refresh(){
            this.panel.innerHTML = '';
            Array.from(this.sel.children).forEach(child => {
                if(child.tagName === 'OPTGROUP'){
                    const g = document.createElement('div');
                    g.className = 'cs-group';
                    g.textContent = child.label;
                    this.panel.appendChild(g);
                    Array.from(child.children).forEach(opt => this._addOpt(opt));
                } else if(child.tagName === 'OPTION'){
                    this._addOpt(child);
                }
            });
            this._updateDisplay();
        }
        _addOpt(opt){
            const item = document.createElement('div');
            item.className = 'cs-option' + (opt.value === this.sel.value ? ' selected' : '');
            item.textContent = opt.textContent;
            item.dataset.value = opt.value;
            item.addEventListener('click', () => {
                this.sel.value = opt.value;
                this.sel.dispatchEvent(new Event('change',{bubbles:true}));
                this.sel.dispatchEvent(new Event('input',{bubbles:true}));
                this.panel.querySelectorAll('.cs-option').forEach(o => o.classList.remove('selected'));
                item.classList.add('selected');
                this._updateDisplay();
                this.close();
            });
            this.panel.appendChild(item);
        }
        _updateDisplay(){
            const opt = this.sel.selectedOptions[0];
            if(opt){
                this.display.textContent = opt.textContent;
                this.display.classList.toggle('placeholder', !opt.value);
            }
        }
        close(){ this.wrap.classList.remove('open'); }
        open(){ this.wrap.classList.add('open'); }
        toggle(){ this.wrap.classList.contains('open') ? this.close() : this.open(); }
        bind(){
            this.display.addEventListener('click', e => {
                e.stopPropagation();
                document.querySelectorAll('.custom-select.open').forEach(w => {
                    if(w !== this.wrap) w.classList.remove('open');
                });
                this.toggle();
            });
            this.panel.addEventListener('click', e => e.stopPropagation());
            this.display.addEventListener('keydown', e => {
                if(e.key === 'Enter' || e.key === ' '){ e.preventDefault(); this.toggle(); }
                else if(e.key === 'Escape') this.close();
            });
        }
        static init(scope){
            (scope || document).querySelectorAll('select').forEach(sel => {
                if(!sel._cs) new CustomSelect(sel);
            });
        }
    }
    document.addEventListener('click', () => {
        document.querySelectorAll('.custom-select.open').forEach(w => w.classList.remove('open'));
    });

    /* ---------------------------------------------------
       DATA
    --------------------------------------------------- */
    const DESTINATIONS = {
        LHR: { city:'Londres', country:'Royaume-Uni', base:120, duration:[1.25,1.75], zone:'europe' },
        FCO: { city:'Rome', country:'Italie', base:140, duration:[2,2.5], zone:'europe' },
        BCN: { city:'Barcelone', country:'Espagne', base:130, duration:[1.75,2.25], zone:'europe' },
        JTR: { city:'Santorin', country:'Grèce', base:280, duration:[3,3.75], zone:'europe' },
        IST: { city:'Istanbul', country:'Turquie', base:210, duration:[3.25,4], zone:'europe' },
        PRG: { city:'Prague', country:'Tchéquie', base:110, duration:[1.75,2.25], zone:'europe' },
        CPH: { city:'Copenhague', country:'Danemark', base:195, duration:[2,2.5], zone:'europe' },
        KEF: { city:'Reykjavik', country:'Islande', base:320, duration:[3.5,4.5], zone:'europe' },
        LIS: { city:'Lisbonne', country:'Portugal', base:125, duration:[2.5,3], zone:'europe' },
        AMS: { city:'Amsterdam', country:'Pays-Bas', base:145, duration:[1.25,1.75], zone:'europe' },
        VCE: { city:'Venise', country:'Italie', base:160, duration:[1.75,2.25], zone:'europe' },
        RAK: { city:'Marrakech', country:'Maroc', base:180, duration:[3,3.75], zone:'africa' },
        DXB: { city:'Dubaï', country:'EAU', base:380, duration:[6.5,7.5], zone:'mideast' },
        CMN: { city:'Casablanca', country:'Maroc', base:160, duration:[2.75,3.5], zone:'africa' },
        TUN: { city:'Tunis', country:'Tunisie', base:150, duration:[2.25,3], zone:'africa' },
        ALG: { city:'Alger', country:'Algérie', base:170, duration:[2.25,3], zone:'africa' },
        CAI: { city:'Le Caire', country:'Égypte', base:290, duration:[4.5,5.5], zone:'africa' },
        DSS: { city:'Dakar', country:'Sénégal', base:350, duration:[5.5,6.5], zone:'africa' },
        ABJ: { city:'Abidjan', country:'Côte d\'Ivoire', base:380, duration:[6,7], zone:'africa' },
        NBO: { city:'Nairobi', country:'Kenya', base:450, duration:[8,9.5], zone:'africa' },
        CPT: { city:'Le Cap', country:'Afrique du Sud', base:520, duration:[11,13], zone:'africa' },
        AUH: { city:'Abu Dhabi', country:'EAU', base:390, duration:[6.5,7.5], zone:'mideast' },
        DOH: { city:'Doha', country:'Qatar', base:400, duration:[6.5,7.5], zone:'mideast' },
        JED: { city:'Djeddah', country:'Arabie Saoudite', base:370, duration:[5.5,6.5], zone:'mideast' },
        AMM: { city:'Amman', country:'Jordanie', base:310, duration:[4.5,5.5], zone:'mideast' },
        TLV: { city:'Tel Aviv', country:'Israël', base:280, duration:[4.25,5], zone:'mideast' },
        NRT: { city:'Tokyo', country:'Japon', base:680, duration:[11.5,13], zone:'asia' },
        DPS: { city:'Bali', country:'Indonésie', base:550, duration:[15,17], zone:'asia' },
        ICN: { city:'Séoul', country:'Corée du Sud', base:640, duration:[11,12.5], zone:'asia' },
        MLE: { city:'Malé', country:'Maldives', base:890, duration:[10,12], zone:'asia' },
        SYD: { city:'Sydney', country:'Australie', base:950, duration:[21,24], zone:'oceania' },
        JFK: { city:'New York', country:'USA', base:450, duration:[8,9.5], zone:'americas' },
        EZE: { city:'Buenos Aires', country:'Argentine', base:720, duration:[13,15], zone:'americas' },
        GIG: { city:'Rio de Janeiro', country:'Brésil', base:680, duration:[11.5,13], zone:'americas' },
        CUN: { city:'Cancún', country:'Mexique', base:520, duration:[10.5,12], zone:'americas' },
        RVN: { city:'Rovaniemi', country:'Laponie', base:480, duration:[4,5.5], zone:'europe' }
    };

    const ORIGINS = {
        CDG: 'Paris CDG', ORY: 'Paris Orly', LYS: 'Lyon',
        MRS: 'Marseille', NCE: 'Nice', TLS: 'Toulouse',
        BOD: 'Bordeaux', NTE: 'Nantes', PTP: 'Pointe-à-Pitre', FDF: 'Fort-de-France'
    };

    const DEST_IMAGES = {
        LHR:'https://images.unsplash.com/photo-1513635269975-59663e0ac1ad?q=80&w=300',
        FCO:'https://images.unsplash.com/photo-1552832230-c0197dd311b5?q=80&w=300',
        BCN:'https://images.unsplash.com/photo-1583422409516-2895a77efded?q=80&w=300',
        JTR:'https://images.unsplash.com/photo-1613395877344-13d4a8e0d49e?q=80&w=300',
        IST:'https://images.unsplash.com/photo-1524231757912-21f4fe3a7200?q=80&w=300',
        PRG:'https://images.unsplash.com/photo-1541849546-216549ae216d?q=80&w=300',
        CPH:'https://images.unsplash.com/photo-1513622470522-26c3c8a854bc?q=80&w=300',
        KEF:'https://images.unsplash.com/photo-1504893524553-b855bce32c67?q=80&w=300',
        LIS:'https://images.unsplash.com/photo-1555881400-74d7acaacd8b?q=80&w=300',
        AMS:'https://images.unsplash.com/photo-1534351590666-13e3e96b5017?q=80&w=300',
        VCE:'https://images.unsplash.com/photo-1523906834658-6e24ef2386f9?q=80&w=300',
        RAK:'https://images.unsplash.com/photo-1597212618440-806262de4f6b?q=80&w=300',
        DXB:'https://images.unsplash.com/photo-1512453979798-5ea266f8880c?q=80&w=300',
        NRT:'https://images.unsplash.com/photo-1540959733332-eab4deabeeaf?q=80&w=300',
        DPS:'https://images.unsplash.com/photo-1537996194471-e657df975ab4?q=80&w=300',
        ICN:'https://images.unsplash.com/photo-1517154421773-0529f29ea451?q=80&w=300',
        MLE:'https://images.unsplash.com/photo-1514282401047-d79a71a590e8?q=80&w=300',
        SYD:'https://images.unsplash.com/photo-1506973035872-a4ec16b8e8d9?q=80&w=300',
        JFK:'https://images.unsplash.com/photo-1496442226666-8d4d0e62e6e9?q=80&w=300',
        EZE:'https://images.unsplash.com/photo-1589909202802-8f4aadce1849?q=80&w=300',
        GIG:'https://images.unsplash.com/photo-1483729558449-99ef09a8c325?q=80&w=300',
        CUN:'https://images.unsplash.com/photo-1568402102990-bc541580b59f?q=80&w=300',
        RVN:'https://images.unsplash.com/photo-1483728642387-6c3bdd6c93e5?q=80&w=300'
    };

    /* ---------------------------------------------------
       STATE
    --------------------------------------------------- */
    let currentStep = 1;
    let tripType = 'round';
    let adults = 1;
    let youth = 0;
    let children = 0;
    let seniors = 0;
    let generatedFlights = { outbound: [], return: [] };
    let selectedOutbound = null;
    let selectedReturn = null;

    /* ---------------------------------------------------
       INIT
    --------------------------------------------------- */
    (function init() {
        // Set min dates
        const today = new Date();
        const fmt = d => d.toISOString().split('T')[0];
        document.getElementById('departDate').min = fmt(today);
        document.getElementById('returnDate').min = fmt(today);

        // Default depart = today + 14 days
        const def = new Date(today);
        def.setDate(def.getDate() + 14);
        document.getElementById('departDate').value = fmt(def);
        const defR = new Date(def);
        defR.setDate(defR.getDate() + 7);
        document.getElementById('returnDate').value = fmt(defR);

        // Listeners for validation
        ['origin','destination','departDate','returnDate'].forEach(id => {
            document.getElementById(id).addEventListener('change', validateSearch);
        });

        // Depart date change ? update return min
        document.getElementById('departDate').addEventListener('change', function() {
            const rd = document.getElementById('returnDate');
            rd.min = this.value;
            if (rd.value && rd.value < this.value) rd.value = this.value;
            validateSearch();
        });

        updatePaxButtons();
        validateSearch();
    })();

    CustomSelect.init();

    /* ---------------------------------------------------
       TRIP TYPE
    --------------------------------------------------- */
    function setTripType(type, btn) {
        tripType = type;
        document.querySelectorAll('.trip-toggle button').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        document.getElementById('returnDateGroup').style.display = type === 'round' ? '' : 'none';
        validateSearch();
    }



    /* ---------------------------------------------------
       PASSENGERS
    --------------------------------------------------- */
    function changePax(type, delta) {
        if (type === 'adults') {
            adults = Math.max(1, Math.min(9, adults + delta));
            document.getElementById('adultsCount').textContent = adults;
        } else if (type === 'youth') {
            youth = Math.max(0, Math.min(9, youth + delta));
            document.getElementById('youthCount').textContent = youth;
        } else if (type === 'children') {
            children = Math.max(0, Math.min(9, children + delta));
            document.getElementById('childrenCount').textContent = children;
        } else if (type === 'seniors') {
            seniors = Math.max(0, Math.min(9, seniors + delta));
            document.getElementById('seniorsCount').textContent = seniors;
        }
        updatePaxButtons();
    }

    function updatePaxButtons() {
        const btns = document.querySelectorAll('.pax-counter');
        // Adults
        btns[0].querySelector('.pax-btn:first-child').disabled = adults <= 1;
        btns[0].querySelector('.pax-btn:last-child').disabled = adults >= 9;
        // Youth
        btns[1].querySelector('.pax-btn:first-child').disabled = youth <= 0;
        btns[1].querySelector('.pax-btn:last-child').disabled = youth >= 9;
        // Children
        btns[2].querySelector('.pax-btn:first-child').disabled = children <= 0;
        btns[2].querySelector('.pax-btn:last-child').disabled = children >= 9;
        // Seniors
        btns[3].querySelector('.pax-btn:first-child').disabled = seniors <= 0;
        btns[3].querySelector('.pax-btn:last-child').disabled = seniors >= 9;
    }

    /* ---------------------------------------------------
       VALIDATE SEARCH
    --------------------------------------------------- */
    function validateSearch() {
        const dest = document.getElementById('destination').value;
        const depart = document.getElementById('departDate').value;
        const ret = document.getElementById('returnDate').value;
        let valid = dest && depart;
        if (tripType === 'round') valid = valid && ret;
        document.getElementById('searchBtn').disabled = !valid;
    }

    /* ---------------------------------------------------
       GENERATE FLIGHTS
    --------------------------------------------------- */
    function generateFlightOptions(originCode, destCode, date, isReturn) {
        const dest = DESTINATIONS[destCode];
        if (!dest) return [];

        const classMult = parseFloat(document.getElementById('travelClass').selectedOptions[0].dataset.mult);
        const basePrice = Math.round(dest.base * classMult);
        const [minH, maxH] = dest.duration;

        const flights = [];
        const numFlights = dest.zone === 'europe' ? 4 : 3;

        // Seed-like generation based on date + dest
        const dateSeed = date.split('-').join('');

        const departureTimes = dest.zone === 'europe'
            ? ['06:15','09:40','14:20','18:50']
            : ['07:30','13:15','22:00'];

        for (let i = 0; i < numFlights; i++) {
            const depTime = departureTimes[i];
            const [dh, dm] = depTime.split(':').map(Number);

            // Duration varies per flight
            const durationH = minH + (maxH - minH) * (i / numFlights);
            const totalMin = Math.round(durationH * 60);
            const arrH = Math.floor((dh * 60 + dm + totalMin) / 60) % 24;
            const arrM = (dm + totalMin) % 60;
            const arrTime = `${String(arrH).padStart(2,'0')}:${String(arrM).padStart(2,'0')}`;

            // Stops
            let stops = 0;
            if (dest.zone !== 'europe' && durationH > 10 && i > 0) stops = 1;
            if (dest.zone === 'oceania') stops = i === 0 ? 1 : 2;

            // Price variation
            const priceVar = 1 + (i - 1) * 0.08;
            const price = Math.round(basePrice * priceVar);

            const durationStr = `${Math.floor(totalMin/60)}h${String(totalMin%60).padStart(2,'0')}`;

            const flightNum = `ET${100 + parseInt(dateSeed.slice(-3)) % 900 + i * 10}`;

            flights.push({
                id: `${isReturn ? 'R' : 'O'}-${i}`,
                flightNum,
                depTime,
                arrTime,
                duration: durationStr,
                stops,
                price,
                originCode: isReturn ? destCode : originCode,
                destCode: isReturn ? originCode : destCode,
                date
            });
        }

        return flights;
    }

    /* ---------------------------------------------------
       SEARCH FLIGHTS
    --------------------------------------------------- */
    function searchFlights() {
        const originCode = document.getElementById('origin').value;
        const destCode = document.getElementById('destination').value;
        const departDate = document.getElementById('departDate').value;
        const returnDate = document.getElementById('returnDate').value;

        // Show loading
        goToStep(2);
        const container = document.getElementById('flightsContainer');
        container.innerHTML = `
            <div class="loading-flights">
                <div class="spinner"></div>
                <p>Recherche des meilleurs vols...</p>
            </div>`;

        // Simulate search delay
        setTimeout(() => {
            generatedFlights.outbound = generateFlightOptions(originCode, destCode, departDate, false);
            generatedFlights.return = tripType === 'round'
                ? generateFlightOptions(originCode, destCode, returnDate, true)
                : [];

            selectedOutbound = null;
            selectedReturn = null;
            renderFlights();
        }, 1200);

        // Update route info
        const dest = DESTINATIONS[destCode];
        document.getElementById('routeInfo').textContent =
            `${ORIGINS[originCode]} ? ${dest.city}, ${dest.country}`;
    }

    /* ---------------------------------------------------
       RENDER FLIGHTS
    --------------------------------------------------- */
    function renderFlights() {
        const container = document.getElementById('flightsContainer');
        const departDate = document.getElementById('departDate').value;
        const returnDate = document.getElementById('returnDate').value;

        let html = '';

        // Format date nicely
        const fmtDate = (d) => new Date(d + 'T00:00:00').toLocaleDateString('fr-FR', {weekday:'long',day:'numeric',month:'long',year:'numeric'});

        // Outbound flights
        html += `<div class="flight-direction-label">
            <i class="fa-solid fa-plane-departure"></i> Vol aller — ${fmtDate(departDate)}
        </div>`;

        generatedFlights.outbound.forEach(f => {
            html += renderFlightCard(f, 'outbound');
        });

        // Return flights
        if (tripType === 'round' && generatedFlights.return.length) {
            html += `<div class="flight-direction-label" style="margin-top:30px;">
                <i class="fa-solid fa-plane-arrival"></i> Vol retour — ${fmtDate(returnDate)}
            </div>`;

            generatedFlights.return.forEach(f => {
                html += renderFlightCard(f, 'return');
            });
        }

        container.innerHTML = html;

        // Add click listeners
        container.querySelectorAll('.flight-card').forEach(card => {
            card.addEventListener('click', function() {
                selectFlight(this.dataset.id, this.dataset.dir);
            });
        });

        checkFlightSelection();
    }

    function renderFlightCard(f, direction) {
        const originName = ORIGINS[f.originCode] || DESTINATIONS[f.originCode]?.city || f.originCode;
        const destName = DESTINATIONS[f.destCode]?.city || ORIGINS[f.destCode] || f.destCode;
        const stopsText = f.stops === 0 ? 'Direct' : f.stops + ' escale' + (f.stops > 1 ? 's' : '');
        const stopsClass = f.stops > 0 ? 'has-stop' : '';

        return `
        <div class="flight-card" data-id="${f.id}" data-dir="${direction}" data-price="${f.price}">
            <div class="flight-time">
                <div class="time">${f.depTime}</div>
                <div class="airport">${f.originCode}</div>
                <div class="flight-airline">Earth Airways</div>
                <div class="flight-number">${f.flightNum}</div>
            </div>
            <div class="flight-path">
                <div class="duration">${f.duration}</div>
                <div class="path-line"></div>
                <div class="stops ${stopsClass}">${stopsText}</div>
            </div>
            <div class="flight-time">
                <div class="time">${f.arrTime}</div>
                <div class="airport">${f.destCode}</div>
            </div>
            <div class="flight-price">
                <div class="price">${f.price.toLocaleString('fr-FR')} €</div>
                <div class="price-sub">par personne</div>
            </div>
        </div>`;
    }

    /* ---------------------------------------------------
       SELECT FLIGHT
    --------------------------------------------------- */
    function selectFlight(id, direction) {
        // Deselect others in same direction
        document.querySelectorAll(`.flight-card[data-dir="${direction}"]`)
            .forEach(c => c.classList.remove('selected'));
        
        const card = document.querySelector(`.flight-card[data-id="${id}"]`);
        card.classList.add('selected');

        const price = parseInt(card.dataset.price);
        if (direction === 'outbound') {
            selectedOutbound = { id, price, ...findFlight(id, 'outbound') };
        } else {
            selectedReturn = { id, price, ...findFlight(id, 'return') };
        }

        checkFlightSelection();
    }

    function findFlight(id, dir) {
        const list = dir === 'outbound' ? generatedFlights.outbound : generatedFlights.return;
        return list.find(f => f.id === id) || {};
    }

    function checkFlightSelection() {
        const needReturn = tripType === 'round';
        const valid = selectedOutbound && (!needReturn || selectedReturn);
        document.getElementById('nextBtn2').disabled = !valid;
    }

    /* ---------------------------------------------------
       PASSENGER FORMS
    --------------------------------------------------- */
    function generatePassengerForms() {
        const container = document.getElementById('passengerForms');
        const total = adults + youth + children + seniors;
        let html = '';

        for (let i = 0; i < total; i++) {
            let category = 'Adulte';
            let badge = 'Adulte (18+)';
            let icon = 'user';
            if (i >= adults + youth + children) {
                category = 'Senior';
                badge = 'Senior (60+)';
                icon = 'user-gear';
            } else if (i >= adults + youth) {
                category = 'Enfant';
                badge = 'Enfant (3-11)';
                icon = 'child';
            } else if (i >= adults) {
                category = 'Jeune';
                badge = 'Jeune (11-17)';
                icon = 'child';
            }
            const number = i - (category === 'Adulte' ? 0 : category === 'Jeune' ? adults : category === 'Enfant' ? adults + youth : adults + youth + children) + 1;

            html += `
            <div class="passenger-card">
                <h3><i class="fa-solid fa-${icon}"></i> Passager ${i+1} — ${category} ${number} <span class="pax-badge">${badge}</span></h3>
                <div class="pax-form-grid">
                    <select class="pax-civility" oninput="validatePassengerForms()">
                        <option value="">Civilité</option>
                        <option value="M.">M.</option>
                        <option value="Mme">Mme</option>
                    </select>
                    <input type="text" class="pax-firstname" placeholder="Prénom" oninput="validatePassengerForms()">
                    <input type="text" class="pax-lastname" placeholder="Nom" oninput="validatePassengerForms()">
                </div>
            </div>`;
        }

        container.innerHTML = html;
        CustomSelect.init(container);
    }

    function validatePassengerForms() {
        const civilities = document.querySelectorAll('.pax-civility');
        const firstnames = document.querySelectorAll('.pax-firstname');
        const lastnames = document.querySelectorAll('.pax-lastname');
        const email = document.getElementById('contactEmail').value.trim();
        const phone = document.getElementById('contactPhone').value.trim();

        let valid = email.length > 3 && phone.length > 5;
        civilities.forEach((c, i) => {
            if (!c.value || !firstnames[i].value.trim() || !lastnames[i].value.trim()) valid = false;
        });

        document.getElementById('nextBtn3').disabled = !valid;
    }

    /* ---------------------------------------------------
       SUMMARY
    --------------------------------------------------- */
    function buildSummary() {
        const destCode = document.getElementById('destination').value;
        const originCode = document.getElementById('origin').value;
        const dest = DESTINATIONS[destCode];
        const departDate = document.getElementById('departDate').value;
        const returnDate = document.getElementById('returnDate').value;

        const fmtD = d => new Date(d + 'T00:00:00')
            .toLocaleDateString('fr-FR', {day:'numeric',month:'long',year:'numeric'});

        // Flight details
        let flightHTML = `
        <div class="summary-flight-row">
            <span class="sfr-label">ALLER</span>
            <span class="sfr-time">${selectedOutbound.depTime}</span>
            <span class="sfr-arrow"><i class="fa-solid fa-arrow-right"></i></span>
            <span class="sfr-time">${selectedOutbound.arrTime}</span>
            <span class="sfr-route">${ORIGINS[originCode]} ? ${dest.city}</span>
            <span class="sfr-date">${fmtD(departDate)}</span>
        </div>`;

        if (tripType === 'round' && selectedReturn) {
            flightHTML += `
            <div class="summary-flight-row">
                <span class="sfr-label">RETOUR</span>
                <span class="sfr-time">${selectedReturn.depTime}</span>
                <span class="sfr-arrow"><i class="fa-solid fa-arrow-right"></i></span>
                <span class="sfr-time">${selectedReturn.arrTime}</span>
                <span class="sfr-route">${dest.city} ? ${ORIGINS[originCode]}</span>
                <span class="sfr-date">${fmtD(returnDate)}</span>
            </div>`;
        }

        document.getElementById('summaryFlightRows').innerHTML = flightHTML;

        // Passengers
        const civilities = document.querySelectorAll('.pax-civility');
        const firstnames = document.querySelectorAll('.pax-firstname');
        const lastnames = document.querySelectorAll('.pax-lastname');
        let paxHTML = '';
        civilities.forEach((c, i) => {
            let category = 'Adulte';
            if (i >= adults + youth + children) category = 'Senior';
            else if (i >= adults + youth) category = 'Enfant';
            else if (i >= adults) category = 'Jeune';
            paxHTML += `
            <div class="summary-pax-item">
                <i class="fa-solid fa-${category === 'Adulte' ? 'user' : 'child'}"></i>
                <span>${c.value} ${firstnames[i].value} ${lastnames[i].value}</span>
                <span class="pax-type-badge">${category}</span>
            </div>`;
        });
        document.getElementById('summaryPaxList').innerHTML = paxHTML;

        // Price breakdown
        const classLabel = document.getElementById('travelClass').selectedOptions[0].text;
        const outPrice = selectedOutbound.price;
        const retPrice = selectedReturn ? selectedReturn.price : 0;
        const perAdult = outPrice + retPrice;
        const perYouth = Math.round(perAdult * 0.85);
        const perChild = Math.round(perAdult * 0.7);
        const perSenior = Math.round(perAdult * 0.8);

        let priceHTML = '';
        priceHTML += `<div class="price-row">
            <span>${adults} adulte${adults>1?'s':''} × ${perAdult.toLocaleString('fr-FR')} € (${classLabel})</span>
            <span>${(adults * perAdult).toLocaleString('fr-FR')} €</span>
        </div>`;

        if (youth > 0) {
            priceHTML += `<div class="price-row">
                <span>${youth} jeune${youth>1?'s':''} × ${perYouth.toLocaleString('fr-FR')} € (-15%)</span>
                <span>${(youth * perYouth).toLocaleString('fr-FR')} €</span>
            </div>`;
        }

        if (children > 0) {
            priceHTML += `<div class="price-row">
                <span>${children} enfant${children>1?'s':''} × ${perChild.toLocaleString('fr-FR')} € (-30%)</span>
                <span>${(children * perChild).toLocaleString('fr-FR')} €</span>
            </div>`;
        }

        if (seniors > 0) {
            priceHTML += `<div class="price-row">
                <span>${seniors} senior${seniors>1?'s':''} × ${perSenior.toLocaleString('fr-FR')} € (-20%)</span>
                <span>${(seniors * perSenior).toLocaleString('fr-FR')} €</span>
            </div>`;
        }

        const totalPrice = adults * perAdult + youth * perYouth + children * perChild + seniors * perSenior;
        priceHTML += `<div class="price-row total">
            <span>Total</span>
            <span class="price-value">${totalPrice.toLocaleString('fr-FR')} €</span>
        </div>`;

        document.getElementById('priceBreakdown').innerHTML = priceHTML;
    }

    /* ---------------------------------------------------
       NAVIGATION
    --------------------------------------------------- */
    function goToStep(n) {
        // Mark completed up to n
        for (let i = 1; i <= 4; i++) {
            const stepEl = document.querySelector(`.step[data-step="${i}"]`);
            const content = document.getElementById(`step${i}`);
            stepEl.classList.remove('active','completed');
            content.classList.remove('active');
            if (i < n) stepEl.classList.add('completed');
            if (i === n) {
                stepEl.classList.add('active');
                content.classList.add('active');
            }
        }
        currentStep = n;

        // Step-specific actions
        if (n === 3) generatePassengerForms();
        if (n === 4) buildSummary();

        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    /* ---------------------------------------------------
       CONFIRM BOOKING
    --------------------------------------------------- */
    function confirmBooking() {
        const destCode = document.getElementById('destination').value;
        const originCode = document.getElementById('origin').value;
        const dest = DESTINATIONS[destCode];
        const classLabel = document.getElementById('travelClass').selectedOptions[0].text;
        const departDate = document.getElementById('departDate').value;
        const returnDate = document.getElementById('returnDate').value;

        const outPrice = selectedOutbound.price;
        const retPrice = selectedReturn ? selectedReturn.price : 0;
        const perAdult = outPrice + retPrice;
        const perYouth = Math.round(perAdult * 0.85);
        const perChild = Math.round(perAdult * 0.7);
        const perSenior = Math.round(perAdult * 0.8);
        const totalPrice = adults * perAdult + youth * perYouth + children * perChild + seniors * perSenior;

        const typeLabel = tripType === 'round' ? 'Aller-retour' : 'Aller simple';

        // Build form submission to cart
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = 'ajouter_panier.php';

        const fields = {
            'id': 'vol_' + destCode + '_' + Date.now(),
            'nom': `Vol ${ORIGINS[originCode]} ? ${dest.city} (${typeLabel})`,
            'prix': totalPrice,
            'img': DEST_IMAGES[destCode] || 'https://images.unsplash.com/photo-1436491865332-7a61a109cc05?q=80&w=300',
            'type_voyage': `Vol ${classLabel}`,
            'ville_depart': `${ORIGINS[originCode]} (${originCode})`,
            'date_depart': tripType === 'round'
                ? `${departDate} ? ${returnDate}`
                : departDate,
            'quantite': 1
        };

        for (const [key, value] of Object.entries(fields)) {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = key;
            input.value = value;
            form.appendChild(input);
        }

        document.body.appendChild(form);
        form.submit();
    }
    </script>

<?php include 'chatbot_widget.php'; ?>
<script src="js/responsive-nav.js" defer></script>
</body>
</html>

