<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Data Karyawan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#3B82F6',
                        secondary: '#6366F1',
                        dark: '#1F2937',
                        light: '#F9FAFB',
                        success: '#10B981',
                        warning: '#F59E0B',
                        danger: '#EF4444',
                        info: '#06B6D4',
                    }
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: #F3F4F6;
        }
        
        .sidebar {
            width: 250px;
            transition: all 0.3s ease;
            overflow-x: hidden;
        }
        
        .sidebar.collapsed {
            width: 70px;
        }
        
        .main-content {
            margin-left: 250px;
            transition: all 0.3s ease;
        }
        
        .main-content.expanded {
            margin-left: 70px;
        }
        
        .dashboard-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .dashboard-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }
        
        @media (max-width: 768px) {
            .sidebar {
                width: 70px;
            }
            
            .sidebar.mobile-expanded {
                width: 250px;
                z-index: 50;
            }
            
            .main-content {
                margin-left: 70px;
            }
            
            .main-content.mobile-expanded {
                margin-left: 250px;
            }
        }
        
        .chart-container {
            position: relative;
            height: 250px;
        }
        
        .notification-dot {
            position: absolute;
            top: -5px;
            right: -5px;
            width: 12px;
            height: 12px;
            background-color: #EF4444;
            border-radius: 50%;
        }
        
        .sidebar-tooltip {
            position: relative;
        }
        
        .sidebar-tooltip .tooltip-text {
            visibility: hidden;
            width: 120px;
            background-color: black;
            color: #fff;
            text-align: center;
            border-radius: 6px;
            padding: 5px;
            position: absolute;
            z-index: 1;
            top: 50%;
            left: 105%;
            transform: translateY(-50%);
            opacity: 0;
            transition: opacity 0.3s;
            font-size: 12px;
        }
        
        .sidebar-tooltip:hover .tooltip-text {
            visibility: visible;
            opacity: 1;
        }
        
        .sidebar.collapsed .menu-text {
            display: none;
        }
        
        .sidebar:not(.collapsed) .sidebar-tooltip .tooltip-text {
            display: none;
        }
        
        .sidebar.collapsed .top-section {
            display: flex;
            justify-content: center;
            padding: 1rem 0;
        }

        .sidebar.collapsed .logo-icon {
            display: none;
        }

        .sidebar.collapsed .profile-section {
            display: none;
        }

        .sidebar.collapsed .menu-title {
            display: none;
        }

        .sidebar.collapsed .toggle-button {
            margin: 0 auto;
        }

        .sidebar.collapsed .top-section .flex.items-center {
            display: none;
        }
        
        /* CSS untuk dropdown - TAMBAHAN BARU */
        .dropdown-menu {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease-out;
            background-color: #f9fafb;
        }
        
        .dropdown-menu.open {
            max-height: 500px;
        }
        
        .dropdown-item {
            padding-left: 3.5rem;
            font-size: 0.875rem;
            border-left: 3px solid transparent;
        }
        
        .dropdown-item:hover {
            border-left-color: #3B82F6;
            background-color: #eff6ff;
        }
        
        .rotate-90 {
            transform: rotate(90deg);
        }
        
        .transition-transform {
            transition: transform 0.3s ease;
        }
        
        /* CSS untuk menu aktif */
        .menu-active {
            color: #3B82F6;
            background-color: #eff6ff;
            border-right: 4px solid #3B82F6;
        }
        
        .submenu-active {
            color: #3B82F6;
            background-color: #eff6ff;
            border-left-color: #3B82F6;
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="flex">
        