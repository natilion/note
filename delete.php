<?php

if (!defined('APP')) {
    http_response_code(403);
    exit;
}

$pdo = get_pdo();

echo '<h2 class="page-title">🗑️ Управление контактами</h2>';

$notification = '';

if (isset($_GET['contact_id'])) {
    $contact_id = (int)$_GET['contact_id'];
    
    $contact_query = $pdo->prepare("SELECT last_name, first_name, middle_name FROM contacts WHERE id = :contact_id");
    $contact_query->execute([':contact_id' => $contact_id]);
    $contact_data = $contact_query->fetch();

    if ($contact_data) {
        $contact_fullname = trim(
            $contact_data['last_name'] . ' ' . 
            $contact_data['first_name'] . ' ' . 
            $contact_data['middle_name']
        );

        $delete_query = $pdo->prepare("DELETE FROM contacts WHERE id = :contact_id");
        $delete_query->execute([':contact_id' => $contact_id]);

        $notification = '<div class="message success">Контакт <strong>"' . htmlspecialchars($contact_fullname) . '"</strong> был успешно удалён из базы данных.</div>';
    } else {
        $notification = '<div class="message error">Ошибка: указанный контакт не существует в системе.</div>';
    }
}

echo $notification;

$contacts_query = $pdo->query("
    SELECT id, last_name, first_name, middle_name
    FROM contacts
    ORDER BY last_name ASC, first_name ASC
");
$all_contacts = $contacts_query->fetchAll();

if (empty($all_contacts)) {
    echo '<div class="empty-state">
            <div class="empty-icon">📝</div>
            <h3>База контактов пуста</h3>
            <p>В системе пока нет контактов для управления</p>
          </div>';
    return;
}
?>

<style>
    .delete-container {
        max-width: 800px;
        margin: 0 auto;
    }

    .page-title {
        color: #2c3e50;
        font-size: 2em;
        margin-bottom: 30px;
        text-align: center;
        font-weight: 300;
        border-bottom: 2px solid #e74c3c;
        padding-bottom: 10px;
    }

    .message {
        padding: 15px 20px;
        margin-bottom: 25px;
        border-radius: 8px;
        font-weight: 500;
        text-align: center;
        animation: fadeIn 0.5s ease-in;
    }

    .message.success {
        background: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }

    .message.error {
        background: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }

    .contacts-list {
        background: #f8f9fa;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .list-title {
        color: #2c3e50;
        font-size: 1.3em;
        margin-bottom: 20px;
        text-align: center;
        font-weight: 600;
    }

    .contacts-grid {
        display: grid;
        gap: 12px;
    }

    .contact-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px 20px;
        background: white;
        border-radius: 8px;
        border-left: 4px solid #e74c3c;
        transition: all 0.3s ease;
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    }

    .contact-item:hover {
        transform: translateX(5px);
        box-shadow: 0 4px 12px rgba(231, 76, 60, 0.15);
        border-left-color: #c0392b;
    }

    .contact-name {
        font-weight: 500;
        color: #2c3e50;
        font-size: 1.1em;
    }

    .delete-link {
        background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
        color: white;
        padding: 8px 20px;
        border-radius: 6px;
        text-decoration: none;
        font-weight: 500;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
        font-size: 14px;
    }

    .delete-link:hover {
        background: linear-gradient(135deg, #c0392b 0%, #a93226 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(231, 76, 60, 0.3);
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

    .warning-note {
        background: #fff3cd;
        border: 1px solid #ffeaa7;
        color: #856404;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 25px;
        text-align: center;
        font-weight: 500;
    }

    .confirmation-dialog {
        background: white;
        border: 2px solid #e74c3c;
        border-radius: 10px;
        padding: 25px;
        margin: 20px 0;
        text-align: center;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    }

    .confirmation-text {
        font-size: 1.2em;
        margin-bottom: 20px;
        color: #2c3e50;
        font-weight: 500;
    }

    .confirmation-buttons {
        display: flex;
        gap: 15px;
        justify-content: center;
        flex-wrap: wrap;
    }

    .confirm-btn {
        background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
        color: white;
        padding: 12px 30px;
        border: none;
        border-radius: 6px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .confirm-btn:hover {
        background: linear-gradient(135deg, #c0392b 0%, #a93226 100%);
        transform: translateY(-2px);
    }

    .cancel-btn {
        background: linear-gradient(135deg, #95a5a6 0%, #7f8c8d 100%);
        color: white;
        padding: 12px 30px;
        border: none;
        border-radius: 6px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .cancel-btn:hover {
        background: linear-gradient(135deg, #7f8c8d 0%, #6c7b7d 100%);
        transform: translateY(-2px);
    }

    @media (max-width: 768px) {
        .contacts-list {
            padding: 20px;
        }
        
        .contact-item {
            flex-direction: column;
            gap: 12px;
            text-align: center;
        }
        
        .delete-link {
            width: 100%;
            text-align: center;
        }
        
        .page-title {
            font-size: 1.7em;
        }
        
        .confirmation-buttons {
            flex-direction: column;
        }
        
        .confirm-btn,
        .cancel-btn {
            width: 100%;
        }
    }

    @media (max-width: 480px) {
        .contacts-list {
            padding: 15px;
        }
        
        .page-title {
            font-size: 1.5em;
        }
        
        .contact-name {
            font-size: 1em;
        }
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .fade-in {
        animation: fadeIn 0.5s ease-in;
    }
</style>

<div class="delete-container fade-in">
    <div class="warning-note">
        ⚠️ Внимание: операция удаления контакта является необратимой!
    </div>

    <?php if (isset($_GET['confirm_deletion']) && $_GET['confirm_deletion'] === 'yes' && isset($_GET['contact_id'])): ?>
        <?php
        $contact_id = (int)$_GET['contact_id'];
        $contact_query = $pdo->prepare("SELECT last_name, first_name, middle_name FROM contacts WHERE id = :contact_id");
        $contact_query->execute([':contact_id' => $contact_id]);
        $contact_data = $contact_query->fetch();
        
        if ($contact_data):
            $contact_fullname = trim(
                $contact_data['last_name'] . ' ' . 
                $contact_data['first_name'] . ' ' . 
                $contact_data['middle_name']
            );
        ?>
            <div class="confirmation-dialog">
                <div class="confirmation-text">
                    Подтвердите удаление контакта:<br>
                    <strong>"<?php echo htmlspecialchars($contact_fullname); ?>"</strong>
                </div>
                <div class="confirmation-buttons">
                    <a href="index.php?page=delete&contact_id=<?php echo $contact_id; ?>" class="confirm-btn">
                        ✅ Подтвердить удаление
                    </a>
                    <a href="index.php?page=delete" class="cancel-btn">
                        ❌ Отменить операцию
                    </a>
                </div>
            </div>
        <?php endif; ?>
    
    <?php else: ?>
        <div class="contacts-list">
            <h3 class="list-title">Доступные контакты для удаления:</h3>
            
            <div class="contacts-grid">
                <?php foreach ($all_contacts as $contact): ?>
                    <?php
                    $delete_url = 'index.php?page=delete&confirm_deletion=yes&contact_id=' . (int)$contact['id'];
                    $contact_display_name = trim(
                        $contact['last_name'] . ' ' . 
                        $contact['first_name'] . ' ' . 
                        $contact['middle_name']
                    );
                    ?>
                    <div class="contact-item">
                        <span class="contact-name"><?php echo htmlspecialchars($contact_display_name); ?></span>
                        <a href="<?php echo $delete_url; ?>" class="delete-link">
                           🗑️ Удалить контакт
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</div>