<?php

if (!defined('APP')) {
    http_response_code(403);
    exit;
}

function get_menu()
{
    $page = isset($_GET['page']) ? $_GET['page'] : 'view';
    $sort = isset($_GET['sort']) ? $_GET['sort'] : 'created';

    $pages = [
        'view'   => '👁️ Просмотр',
        'add'    => '➕ Добавление',
        'edit'   => '✏️ Редактирование', 
        'delete' => '🗑️ Удаление',
    ];

    if (!in_array($page, array_keys($pages), true)) {
        $page = 'view';
    }

    ob_start();
    ?>

    <style>
        .main-menu {
            display: flex;
            gap: 5px;
            margin-bottom: 20px;
            flex-wrap: wrap;
            background: linear-gradient(135deg, #34495e 0%, #2c3e50 100%);
            padding: 0;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .menu-link {
            flex: 1;
            min-width: 120px;
            padding: 15px 20px;
            text-decoration: none;
            color: white;
            text-align: center;
            font-weight: 500;
            transition: all 0.3s ease;
            border-bottom: 3px solid transparent;
            background: rgba(255,255,255,0.05);
        }

        .menu-link:hover {
            background: rgba(52, 152, 219, 0.3);
            border-bottom-color: #3498db;
        }

        .menu-link.active {
            background: rgba(52, 152, 219, 0.5);
            border-bottom-color: #3498db;
            font-weight: 600;
        }

        .submenu-container {
            background: linear-gradient(135deg, #ecf0f1 0%, #bdc3c7 100%);
            padding: 15px 25px;
            border-radius: 8px;
            margin-bottom: 25px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
        }

        .submenu-title {
            color: #2c3e50;
            font-size: 1.1em;
            margin-bottom: 12px;
            font-weight: 600;
            text-align: center;
        }

        .submenu {
            display: flex;
            gap: 10px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .submenu-link {
            padding: 10px 20px;
            text-decoration: none;
            color: #2c3e50;
            background: white;
            border-radius: 6px;
            font-weight: 500;
            transition: all 0.3s ease;
            border: 2px solid transparent;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }

        .submenu-link:hover {
            border-color: #3498db;
            color: #3498db;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(52, 152, 219, 0.2);
        }

        .submenu-link.active {
            background: #3498db;
            color: white;
            border-color: #2980b9;
            font-weight: 600;
        }

        @media (max-width: 768px) {
            .main-menu {
                flex-direction: column;
                gap: 0;
            }
            
            .menu-link {
                min-width: auto;
                padding: 12px 15px;
                border-bottom: 1px solid rgba(255,255,255,0.1);
                border-left: 3px solid transparent;
            }
            
            .menu-link.active {
                border-left-color: #3498db;
                border-bottom-color: transparent;
            }
            
            .submenu {
                flex-direction: column;
                align-items: center;
            }
            
            .submenu-link {
                width: 100%;
                max-width: 250px;
                text-align: center;
            }
        }

        @media (max-width: 480px) {
            .menu-link {
                padding: 10px 12px;
                font-size: 0.9em;
            }
            
            .submenu-container {
                padding: 12px 15px;
            }
            
            .submenu-link {
                padding: 8px 15px;
                font-size: 0.9em;
            }
        }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .slide-down {
            animation: slideDown 0.3s ease-out;
        }
    </style>

    <nav class="main-menu slide-down">
        <?php foreach ($pages as $key => $label): ?>
            <?php
            $class = 'menu-link';
            if ($page === $key) {
                $class .= ' active';
            }
            ?>
            <a class="<?php echo $class; ?>" href="index.php?page=<?php echo $key; ?>">
                <?php echo htmlspecialchars($label); ?>
            </a>
        <?php endforeach; ?>
    </nav>

    <?php if ($page === 'view'): ?>
        <?php
        $sortItems = [
            'created'   => '📅 По дате добавления',
            'last_name' => '👤 По фамилии', 
            'birthdate' => '🎂 По дате рождения',
        ];
        ?>
        
        <div class="submenu-container slide-down">
            <div class="submenu-title">Сортировка записей:</div>
            <div class="submenu">
                <?php foreach ($sortItems as $key => $label): ?>
                    <?php
                    $class = 'submenu-link';
                    if ($sort === $key) {
                        $class .= ' active';
                    }
                    ?>
                    <a class="<?php echo $class; ?>" href="index.php?page=view&sort=<?php echo $key; ?>">
                        <?php echo htmlspecialchars($label); ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <?php
    return ob_get_clean();
}