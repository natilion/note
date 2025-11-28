<?php

if (!defined('APP')) {
    http_response_code(403);
    exit;
}

function render_viewer($sort_type, $current_page)
{
    $pdo = get_pdo();
    $items_per_page = 10;

    // Определяем порядок сортировки через массив
    $sorting_options = [
        'last_name' => 'last_name ASC, first_name ASC',
        'birthdate' => 'birthdate ASC', 
        'created' => 'id ASC'
    ];
    
    $order_clause = $sorting_options[$sort_type] ?? $sorting_options['created'];
    if (!array_key_exists($sort_type, $sorting_options)) {
        $sort_type = 'created';
    }

    // Получаем общее количество записей
    $count_query = $pdo->query('SELECT COUNT(*) FROM contacts');
    $total_records = (int)$count_query->fetchColumn();

    if ($total_records === 0) {
        return '<div class="empty-state">
                    <div class="empty-icon">📝</div>
                    <h3>Записей пока нет</h3>
                    <p>Добавьте первую запись в записную книжку</p>
                </div>';
    }

    // Рассчитываем пагинацию
    $total_pages = (int)ceil($total_records / $items_per_page);
    $current_page = max(1, min($current_page, $total_pages));
    $offset_value = ($current_page - 1) * $items_per_page;

    // Получаем данные для текущей страницы
    $data_query = "SELECT * FROM contacts ORDER BY $order_clause LIMIT :limit OFFSET :offset";
    $data_statement = $pdo->prepare($data_query);
    $data_statement->bindValue(':limit', $items_per_page, PDO::PARAM_INT);
    $data_statement->bindValue(':offset', $offset_value, PDO::PARAM_INT);
    $data_statement->execute();
    $contacts_data = $data_statement->fetchAll();

    ob_start();
    ?>
    
    <style>
        .viewer-container {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }

        .sort-controls {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
            flex-wrap: wrap;
            align-items: center;
        }

        .sort-label {
            font-weight: 600;
            color: #2c3e50;
        }

        .sort-option {
            background: white;
            padding: 8px 16px;
            border-radius: 6px;
            text-decoration: none;
            color: #34495e;
            border: 2px solid #e1e8ed;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .sort-option:hover {
            border-color: #3498db;
            color: #3498db;
        }

        .sort-option.active {
            background: #3498db;
            color: white;
            border-color: #3498db;
        }

        .contacts-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }

        .contacts-table th {
            background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
            color: white;
            padding: 15px 12px;
            text-align: left;
            font-weight: 600;
            font-size: 0.95em;
            border: none;
        }

        .contacts-table td {
            padding: 12px;
            border-bottom: 1px solid #ecf0f1;
            color: #2c3e50;
            vertical-align: top;
        }

        .contacts-table tr:last-child td {
            border-bottom: none;
        }

        .contacts-table tr:hover {
            background: #f8f9fa;
        }

        .gender-male {
            color: #3498db;
            font-weight: 600;
        }

        .gender-female {
            color: #e84393;
            font-weight: 600;
        }

        .email-cell {
            word-break: break-all;
        }

        .comment-cell {
            max-width: 200px;
            word-wrap: break-word;
            line-height: 1.4;
        }

        .pagination {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin-top: 25px;
            flex-wrap: wrap;
        }

        .page-link {
            display: inline-block;
            padding: 10px 16px;
            background: white;
            border: 2px solid #e1e8ed;
            border-radius: 6px;
            text-decoration: none;
            color: #34495e;
            font-weight: 500;
            transition: all 0.3s ease;
            min-width: 45px;
            text-align: center;
        }

        .page-link:hover {
            border-color: #3498db;
            color: #3498db;
            transform: translateY(-2px);
        }

        .page-link.active {
            background: #3498db;
            color: white;
            border-color: #3498db;
        }

        .stats-info {
            text-align: center;
            color: #7f8c8d;
            margin-bottom: 20px;
            font-style: italic;
        }

        .empty-state {
            text-align: center;
            padding: 50px 20px;
            background: #f8f9fa;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .empty-icon {
            font-size: 4em;
            margin-bottom: 20px;
            opacity: 0.7;
        }

        .empty-state h3 {
            color: #2c3e50;
            margin-bottom: 10px;
            font-weight: 300;
        }

        .empty-state p {
            color: #7f8c8d;
            font-size: 1.1em;
        }

        @media (max-width: 1200px) {
            .contacts-table {
                font-size: 0.9em;
            }
            
            .contacts-table th,
            .contacts-table td {
                padding: 10px 8px;
            }
        }

        @media (max-width: 768px) {
            .viewer-container {
                padding: 15px;
            }
            
            .contacts-table {
                display: block;
                overflow-x: auto;
            }
            
            .sort-controls {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .page-link {
                padding: 8px 12px;
                min-width: 40px;
            }
        }

        @media (max-width: 480px) {
            .contacts-table {
                font-size: 0.8em;
            }
            
            .contacts-table th,
            .contacts-table td {
                padding: 8px 6px;
            }
            
            .page-link {
                padding: 6px 10px;
                min-width: 35px;
            }
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .fade-in {
            animation: fadeIn 0.5s ease-in;
        }
    </style>

    <div class="viewer-container fade-in">
        <div class="stats-info">
            Всего записей: <?php echo $total_records; ?> | Страница <?php echo $current_page; ?> из <?php echo $total_pages; ?>
        </div>

        <div class="sort-controls">
            <span class="sort-label">Сортировка:</span>
            <a href="index.php?page=view&sort=created&p=<?php echo $current_page; ?>" 
               class="sort-option <?php echo $sort_type === 'created' ? 'active' : ''; ?>">
               📅 По дате создания
            </a>
            <a href="index.php?page=view&sort=last_name&p=<?php echo $current_page; ?>" 
               class="sort-option <?php echo $sort_type === 'last_name' ? 'active' : ''; ?>">
               👤 По фамилии
            </a>
            <a href="index.php?page=view&sort=birthdate&p=<?php echo $current_page; ?>" 
               class="sort-option <?php echo $sort_type === 'birthdate' ? 'active' : ''; ?>">
               🎂 По дате рождения
            </a>
        </div>

        <table class="contacts-table">
            <thead>
                <tr>
                    <th>Фамилия</th>
                    <th>Имя</th>
                    <th>Отчество</th>
                    <th>Пол</th>
                    <th>Дата рождения</th>
                    <th>Телефон</th>
                    <th>Адрес</th>
                    <th>E-mail</th>
                    <th>Комментарий</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($contacts_data as $contact): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($contact['last_name']); ?></strong></td>
                        <td><?php echo htmlspecialchars($contact['first_name']); ?></td>
                        <td><?php echo htmlspecialchars($contact['middle_name']); ?></td>
                        <td>
                            <?php if ($contact['gender'] === 'M'): ?>
                                <span class="gender-male">♂ М</span>
                            <?php elseif ($contact['gender'] === 'F'): ?>
                                <span class="gender-female">♀ Ж</span>
                            <?php else: ?>
                                <span style="color: #95a5a6;">—</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($contact['birthdate']): ?>
                                <?php echo date('d.m.Y', strtotime($contact['birthdate'])); ?>
                            <?php else: ?>
                                <span style="color: #95a5a6;">—</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo htmlspecialchars($contact['phone'] ?: '—'); ?></td>
                        <td><?php echo htmlspecialchars($contact['address'] ?: '—'); ?></td>
                        <td class="email-cell">
                            <?php if ($contact['email']): ?>
                                <?php echo htmlspecialchars($contact['email']); ?>
                            <?php else: ?>
                                <span style="color: #95a5a6;">—</span>
                            <?php endif; ?>
                        </td>
                        <td class="comment-cell">
                            <?php if ($contact['COMMENT']): ?>
                                <?php echo nl2br(htmlspecialchars($contact['COMMENT'])); ?>
                            <?php else: ?>
                                <span style="color: #95a5a6;">—</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <?php if ($total_pages > 1): ?>
            <div class="pagination">
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <?php
                    $class = 'page-link';
                    if ($i === $current_page) {
                        $class .= ' active';
                    }
                    $href = 'index.php?page=view&sort=' . $sort_type . '&p=' . $i;
                    ?>
                    <a class="<?php echo $class; ?>" href="<?php echo $href; ?>">
                        <?php echo $i; ?>
                    </a>
                <?php endfor; ?>
            </div>
        <?php endif; ?>
    </div>

    <?php
    return ob_get_clean();
}