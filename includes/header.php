<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['staff_id'])) {
    header("Location: /library-management-system/modules/auth/login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LMS Admin Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700&family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <style>
        :root {
            --sidebar-bg: #1e293b; /* Deep rich indigo/slate */
            --sidebar-hover: #334155;
            --accent-gold: #d97706; /* Elegant golden accent */
            --bg-light: #f8fafc;
            --text-main: #334155;
            --font-heading: 'Merriweather', serif;
            --font-body: 'Nunito', sans-serif;
        }

        body { 
            overflow-x: hidden; 
            background-color: var(--bg-light);
            font-family: var(--font-body);
            color: var(--text-main);
        }

        h1, h2, h3, h4, h5, h6, .navbar-brand {
            font-family: var(--font-heading);
            font-weight: 700;
            color: #0f172a;
        }

        /* Sleek Sidebar Styling */
        #sidebar-wrapper { 
            min-height: 100vh; 
            margin-left: -16rem; 
            transition: margin 0.3s ease-in-out; 
            background: var(--sidebar-bg); 
            box-shadow: 4px 0 10px rgba(0,0,0,0.1);
            z-index: 1000;
        }
        #sidebar-wrapper .sidebar-heading { 
            padding: 1.5rem 1.25rem; 
            font-size: 1.3rem; 
            background: rgba(0,0,0,0.15);
            letter-spacing: 1px;
            color: #f8fafc;
            border-bottom: 1px solid rgba(255,255,255,0.05) !important;
        }
        #sidebar-wrapper .list-group { width: 16rem; padding-top: 10px; }
        
        .nav-link { 
            color: #cbd5e1; 
            padding: 12px 20px;
            margin: 4px 15px;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-weight: 600;
            border: none;
            background: transparent;
        }
        .nav-link i { width: 25px; transition: transform 0.3s ease; }
        .nav-link:hover { 
            color: #fff; 
            background: var(--sidebar-hover); 
            transform: translateX(5px);
        }
        .nav-link:hover i { color: var(--accent-gold); }
        .nav-link.active { 
            color: #fff; 
            background: linear-gradient(135deg, var(--accent-gold) 0%, #b45309 100%); 
            box-shadow: 0 4px 10px rgba(217, 119, 6, 0.3);
        }
        .nav-link.active i { color: #fff; }

        #page-content-wrapper { min-width: 100vw; transition: all 0.3s ease-in-out; }
        body.sb-sidenav-toggled #sidebar-wrapper { margin-left: 0; }
        
        @media (min-width: 768px) {
            #sidebar-wrapper { margin-left: 0; }
            #page-content-wrapper { min-width: 0; width: 100%; }
            body.sb-sidenav-toggled #sidebar-wrapper { margin-left: -16rem; }
        }

        /* Top Navbar Styling */
        .navbar {
            background: #fff !important;
            box-shadow: 0 2px 15px rgba(0,0,0,0.05);
            padding: 15px 20px;
        }
        #sidebarToggle {
            background: var(--bg-light);
            color: var(--text-main);
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            transition: all 0.2s ease;
        }
        #sidebarToggle:hover { background: #e2e8f0; color: #000; }

        /* Card Enhancements (The "Lift" Effect) */
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 20px rgba(0,0,0,0.1);
        }

        /* Table Enhancements */
        .table-responsive { border-radius: 10px; overflow: hidden; box-shadow: 0 0 15px rgba(0,0,0,0.03); }
        .table-dark { background-color: var(--sidebar-bg); }
        .table-hover tbody tr:hover { background-color: #f1f5f9; }

        /* Buttons & Inputs */
        .btn { border-radius: 8px; font-weight: 600; padding: 8px 16px; }
        .form-control, .form-select { border-radius: 8px; border: 1px solid #cbd5e1; padding: 10px 15px; }
        .form-control:focus, .form-select:focus { border-color: var(--accent-gold); box-shadow: 0 0 0 0.25rem rgba(217, 119, 6, 0.25); }
    </style>
</head>
<body>
    <div class="d-flex" id="wrapper">