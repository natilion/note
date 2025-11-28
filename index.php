<?php
define('APP', true);

require_once 'config.php';
require_once 'menu.php';

$requested_page = $_GET['page'] ?? 'view';
$available_pages = ['view', 'add', 'edit', 'delete'];

$current_page = in_array($requested_page, $available_pages) ? $requested_page : 'view';

$sort_type = $_GET['sort'] ?? 'created';
$page_number = max(1, (int)($_GET['p'] ?? 1));
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Записная книжка</title>
    <link rel="stylesheet" href="./assets/css/style.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .header h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
            font-weight: 300;
        }

        .header .subtitle {
            font-size: 1.1em;
            opacity: 0.9;
        }

        .navigation {
            background: #34495e;
            padding: 0;
        }

        .nav-menu {
            list-style: none;
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
        }

        .nav-menu li {
            margin: 0;
        }

        .nav-menu a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 20px 30px;
            transition: all 0.3s ease;
            border-bottom: 3px solid transparent;
            font-weight: 500;
        }

        .nav-menu a:hover {
            background: rgba(255,255,255,0.1);
            border-bottom-color: #3498db;
        }

        .nav-menu a.active {
            background: rgba(52, 152, 219, 0.2);
            border-bottom-color: #3498db;
        }

        .content {
            padding: 40px;
            min-height: 500px;
            animation: fadeIn 0.5s ease-in;
        }

        .divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, #bdc3c7, transparent);
            margin: 20px 0;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 768px) {
            .nav-menu {
                flex-direction: column;
            }
            
            .nav-menu a {
                padding: 15px 20px;
                text-align: center;
            }
            
            .content {
                padding: 20px;
            }
            
            .header h1 {
                font-size: 2em;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 10px;
            }
            
            .header {
                padding: 20px;
            }
            
            .header h1 {
                font-size: 1.8em;
            }
            
            .content {
                padding: 15px;
            }
        }

        .text-center {
            text-align: center;
        }

        .mb-20 {
            margin-bottom: 20px;
        }

        .mt-20 {
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Записная книжка</h1>
        </div>

        <nav class="navigation">
            <?php 
            $menu = get_menu();
            $menu = str_replace(
                ['<ul>', '<li>', '<a href="?page=', '<a href="?page=view&amp;'],
                ['<ul class="nav-menu">', '<li>', '<a class="' . ($current_page === 'view' ? 'active' : '') . '" href="?page=', '<a class="' . ($current_page === 'view' ? 'active' : '') . '" href="?page=view&amp;'],
                $menu
            );
            
            $menu = preg_replace('/<a href="\?page=' . $current_page . '([^"]*)">/', '<a class="active" href="?page=' . $current_page . '$1">', $menu);
            
            echo $menu;
            ?>
        </nav>

        <div class="content">
            <?php
            $page_files = [
                'add' => 'add.php',
                'edit' => 'edit.php', 
                'delete' => 'delete.php',
                'view' => 'viewer.php'
            ];

            $page_file = $page_files[$current_page] ?? 'viewer.php';
            
            if ($current_page === 'view') {
                require_once $page_file;
                echo render_viewer($sort_type, $page_number);
            } else {
                require $page_file;
            }
            ?>
        </div>
    </div>
</body>
</html>