<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hayven Motors - Professional Car Selling System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary: #e11d48;
            --secondary: #64748b;
            --accent: #f59e0b;
            --success: #10b981;
            --danger: #ef4444;
            --bg: #f8fafc;
            --card-bg: #ffffff;
            --text: #1e293b;
            --text-light: #64748b;
            --border: #e2e8f0;
            --shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
        }

        @keyframes floatingEntry {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes shimmer {
            to {
                background-position: 200% center;
            }
        }

        .shimmer-text {
            background: linear-gradient(to right, #ef4444 20%, #4ade80 50%, #ffffff 80%); 
            background-size: 200% auto; 
            color: transparent; 
            -webkit-background-clip: text; 
            background-clip: text; 
            animation: shimmer 4s linear infinite; 
            font-weight: bold;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: var(--bg);
            color: var(--text);
            line-height: 1.5;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
            animation: floatingEntry 0.6s ease-out forwards;
        }

        .navbar .container {
            animation: none;
        }

        /* Navbar */
        .navbar {
            background-color: var(--card-bg);
            border-bottom: 1px solid var(--border);
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .navbar .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .nav-links {
            display: flex;
            gap: 1.5rem;
            align-items: center;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--text);
            font-weight: 500;
            font-size: 0.95rem;
            transition: color 0.2s;
        }

        .nav-links a:hover {
            color: var(--primary);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            padding: 0.5rem 1.25rem;
            border-radius: 0.5rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s;
            cursor: pointer;
            border: none;
            font-size: 0.95rem;
        }

        .btn-primary {
            background: linear-gradient(180deg, #f43f5e 0%, #e11d48 100%);
            color: white;
            box-shadow: 0 2px 4px rgba(225, 29, 72, 0.2);
        }

        .btn-primary:hover {
            background: linear-gradient(180deg, #e11d48 0%, #be123c 100%);
            box-shadow: 0 4px 12px rgba(225, 29, 72, 0.4);
        }

        .btn-outline {
            border: 1px solid var(--border);
            background-color: transparent;
            color: var(--text);
        }

        .btn-outline:hover {
            background-color: var(--bg);
        }

        /* Hero */
        .hero {
            padding: 4rem 0;
            text-align: center;
            background: linear-gradient(135deg, #fff1f2 0%, #ffe4e6 100%);
            border-bottom: 1px solid var(--border);
        }

        .hero h1 {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 1rem;
            color: #881337;
        }

        .hero p {
            color: var(--text-light);
            font-size: 1.125rem;
            max-width: 600px;
            margin: 0 auto 2rem;
        }

        /* Cards */
        .card {
            background-color: var(--card-bg);
            border-radius: 0.75rem;
            border: 1px solid var(--border);
            overflow: hidden;
            transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow);
        }

        /* Badge */
        .badge {
            display: inline-block;
            padding: 0.25rem 0.5rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .badge-primary { background: #ffe4e6; color: #9f1239; }
        .badge-success { background: #dcfce7; color: #166534; }
        .badge-warning { background: #fef9c3; color: #854d0e; }
        .badge-danger { background: #fee2e2; color: #991b1b; }

        /* Notification Badge */
        .notif-badge {
            background-color: var(--danger);
            color: white;
            font-size: 0.7rem;
            padding: 0.1rem 0.4rem;
            border-radius: 50%;
            position: relative;
            top: -10px;
            left: -5px;
        }

        /* Footer Info */
        .footer-info {
            background-color: #1e293b;
            color: white;
            padding: 3rem 0;
            margin-top: 4rem;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <a href="<?php echo getBaseUrl(); ?>index.php" class="logo">
                <i class="fas fa-car-side"></i> Hayven Motors
            </a>
            <div class="nav-links">
                <a href="<?php echo getBaseUrl(); ?>index.php">Browse Cars</a>
                <?php if (isLoggedIn()): ?>
                    <?php if (hasRole('admin')): ?>
                        <a href="<?php echo getBaseUrl(); ?>admin/dashboard.php">Admin Panel</a>
                    <?php elseif (hasRole('sales_manager')): ?>
                        <a href="<?php echo getBaseUrl(); ?>staff/sales_manager/dashboard.php">Sales Panel</a>
                    <?php elseif (hasRole('inventory_manager')): ?>
                        <a href="<?php echo getBaseUrl(); ?>staff/inventory_manager/dashboard.php">Inventory Panel</a>
                    <?php elseif (hasRole('support')): ?>
                        <a href="<?php echo getBaseUrl(); ?>staff/support/dashboard.php">Support Panel</a>
                    <?php elseif (hasRole('seller')): ?>
                        <a href="<?php echo getBaseUrl(); ?>client/sellers/dashboard.php">My Listings</a>
                    <?php elseif (hasRole('buyer')): ?>
                        <a href="<?php echo getBaseUrl(); ?>client/buyers/dashboard.php">My Enquiries</a>
                    <?php endif; ?>
                    
                    <a href="<?php echo getBaseUrl(); ?>messaging/messages.php">
                        Messages
                        <?php 
                        $unread = getUnreadMessagesCount($pdo, $_SESSION['user_id']);
                        if ($unread > 0) echo "<span class='notif-badge'>$unread</span>";
                        ?>
                    </a>
                    <a href="<?php echo getBaseUrl(); ?>auth/logout.php" class="btn btn-outline">Logout</a>
                <?php else: ?>
                    <a href="<?php echo getBaseUrl(); ?>auth/login.php">Login</a>
                    <a href="<?php echo getBaseUrl(); ?>auth/register.php" class="btn btn-primary">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
