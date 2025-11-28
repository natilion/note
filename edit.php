<?php

if (!defined('APP')) {
    http_response_code(403);
    exit;
}

$pdo = get_pdo();

?>

<h2 class="page-title">✏️ Редактирование записи</h2>

<?php

$message = '';

$stmt = $pdo->query("
    SELECT id, last_name, first_name
    FROM contacts
    ORDER BY last_name ASC, first_name ASC
");

$contacts = $stmt->fetchAll();

if (!$contacts) {
    echo '<div class="empty-state">
            <div class="empty-icon">📝</div>
            <h3>Записей пока нет</h3>
            <p>Добавьте первую запись в записную книжку</p>
          </div>';
    return;
}

$currentId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$ids = [];
foreach ($contacts as $c) {
    $ids[] = (int)$c['id'];
}

if (!in_array($currentId, $ids, true)) {
    $currentId = (int)$contacts[0]['id'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postId = isset($_POST['id']) ? (int)$_POST['id'] : 0;

    if (in_array($postId, $ids, true)) {
        $currentId = $postId;

        $fields = [
            'last_name',
            'first_name',
            'middle_name',
            'gender',
            'birthdate',
            'phone',
            'address',
            'email',
            'comment',
        ];

        $values = [];
        foreach ($fields as $f) {
            $values[$f] = isset($_POST[$f]) ? trim($_POST[$f]) : '';
        }

        if ($values['last_name'] === '' || $values['first_name'] === '') {
            $message = '<div class="message error">Ошибка: фамилия и имя обязательны.</div>';
        } else {
            $gender = $values['gender'];
            if ($gender !== 'M' && $gender !== 'F') {
                $gender = null;
            }

            try {
                $stmt = $pdo->prepare("
                    UPDATE contacts
                    SET
                        last_name   = :last_name,
                        first_name  = :first_name,
                        middle_name = :middle_name,
                        gender      = :gender,
                        birthdate   = :birthdate,
                        phone       = :phone,
                        address     = :address,
                        email       = :email,
                        comment     = :comment
                    WHERE id = :id
                ");

                $stmt->execute([
                    ':last_name'   => $values['last_name'],
                    ':first_name'  => $values['first_name'],
                    ':middle_name' => $values['middle_name'],
                    ':gender'      => $gender,
                    ':birthdate'   => $values['birthdate'] ?: null,
                    ':phone'       => $values['phone'],
                    ':address'     => $values['address'],
                    ':email'       => $values['email'],
                    ':comment'     => $values['comment'],
                    ':id'          => $currentId,
                ]);

                $message = '<div class="message success">Запись успешно обновлена.</div>';
            } catch (PDOException $e) {
                $message = '<div class="message error">Ошибка: не удалось обновить запись.</div>';
            }
        }
    }
}

$stmt = $pdo->prepare("SELECT * FROM contacts WHERE id = :id");
$stmt->execute([':id' => $currentId]);
$current = $stmt->fetch();

if (!$current) {
    echo '<div class="message error">Запись не найдена.</div>';
    return;
}
?>

<style>
    .edit-container {
        max-width: 1000px;
        margin: 0 auto;
    }

    .page-title {
        color: #2c3e50;
        font-size: 2em;
        margin-bottom: 30px;
        text-align: center;
        font-weight: 300;
        border-bottom: 2px solid #f39c12;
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

    .contacts-selector {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 10px;
        margin-bottom: 25px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }

    .selector-title {
        color: #2c3e50;
        font-size: 1.2em;
        margin-bottom: 15px;
        text-align: center;
        font-weight: 600;
    }

    .contacts-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 10px;
        max-height: 200px;
        overflow-y: auto;
        padding: 10px;
        background: white;
        border-radius: 8px;
        border: 2px solid #e1e8ed;
    }

    .contact-item {
        padding: 10px 15px;
        background: #ecf0f1;
        border-radius: 6px;
        text-decoration: none;
        color: #2c3e50;
        font-weight: 500;
        transition: all 0.3s ease;
        text-align: center;
        border: 2px solid transparent;
    }

    .contact-item:hover {
        background: #3498db;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(52, 152, 219, 0.3);
    }

    .contact-item.current-item {
        background: #f39c12;
        color: white;
        border-color: #e67e22;
        font-weight: 600;
    }

    .edit-form-container {
        background: #f8f9fa;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .form-group {
        display: grid;
        grid-template-columns: 1fr 2fr;
        gap: 20px;
        align-items: center;
        margin-bottom: 20px;
        padding: 15px;
        background: white;
        border-radius: 8px;
        border-left: 4px solid #f39c12;
        transition: all 0.3s ease;
    }

    .form-group:focus-within {
        border-left-color: #e67e22;
        box-shadow: 0 2px 8px rgba(243, 156, 18, 0.2);
    }

    .form-group.full-width {
        grid-template-columns: 1fr;
        text-align: center;
    }

    .form-label {
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 5px;
    }

    .form-label.required::after {
        content: '*';
        color: #e74c3c;
        margin-left: 4px;
    }

    .form-input,
    .form-select,
    .form-textarea {
        width: 100%;
        padding: 12px 15px;
        border: 2px solid #e1e8ed;
        border-radius: 6px;
        font-size: 16px;
        transition: all 0.3s ease;
        background: white;
    }

    .form-input:focus,
    .form-select:focus,
    .form-textarea:focus {
        outline: none;
        border-color: #f39c12;
        box-shadow: 0 0 0 3px rgba(243, 156, 18, 0.1);
    }

    .form-textarea {
        min-height: 100px;
        resize: vertical;
        font-family: inherit;
    }

    .form-button {
        background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%);
        color: white;
        border: none;
        padding: 15px 40px;
        font-size: 18px;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s ease;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .form-button:hover {
        background: linear-gradient(135deg, #e67e22 0%, #d35400 100%);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(243, 156, 18, 0.4);
    }

    .form-button:active {
        transform: translateY(0);
    }

    .current-contact-info {
        background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);
        border: 1px solid #f39c12;
        color: #856404;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 20px;
        text-align: center;
        font-weight: 600;
        font-size: 1.1em;
    }

    @media (max-width: 768px) {
        .form-group {
            grid-template-columns: 1fr;
            gap: 10px;
            text-align: left;
        }

        .edit-form-container {
            padding: 20px;
        }

        .contacts-grid {
            grid-template-columns: 1fr;
            max-height: 300px;
        }

        .page-title {
            font-size: 1.7em;
        }

        .form-button {
            width: 100%;
            padding: 15px 20px;
        }
    }

    @media (max-width: 480px) {
        .edit-form-container {
            padding: 15px;
        }

        .contacts-selector {
            padding: 15px;
        }

        .page-title {
            font-size: 1.5em;
        }

        .form-input,
        .form-select,
        .form-textarea {
            padding: 10px 12px;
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

<div class="edit-container fade-in">
    <?php echo $message; ?>

    <div class="contacts-selector">
        <div class="selector-title">📋 Выберите запись для редактирования:</div>
        <div class="contacts-grid">
            <?php foreach ($contacts as $c): ?>
                <?php
                $cls = 'contact-item';
                if ((int)$c['id'] === $currentId) {
                    $cls .= ' current-item';
                }
                $href = 'index.php?page=edit&id=' . (int)$c['id'];
                ?>
                <a class="<?php echo $cls; ?>" href="<?php echo $href; ?>">
                    <?php echo htmlspecialchars($c['last_name'] . ' ' . $c['first_name']); ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="current-contact-info">
        ✨ Редактирование: <strong><?php echo htmlspecialchars($current['last_name'] . ' ' . $current['first_name']); ?></strong>
    </div>

    <form method="post" class="edit-form-container">
        <input type="hidden" name="id" value="<?php echo (int)$currentId; ?>">

        <div class="form-group">
            <label for="last_name" class="form-label required">Фамилия</label>
            <input
                type="text"
                name="last_name"
                id="last_name"
                class="form-input"
                value="<?php echo htmlspecialchars($current['last_name']); ?>"
                required
            >
        </div>

        <div class="form-group">
            <label for="first_name" class="form-label required">Имя</label>
            <input
                type="text"
                name="first_name"
                id="first_name"
                class="form-input"
                value="<?php echo htmlspecialchars($current['first_name']); ?>"
                required
            >
        </div>

        <div class="form-group">
            <label for="middle_name" class="form-label">Отчество</label>
            <input
                type="text"
                name="middle_name"
                id="middle_name"
                class="form-input"
                value="<?php echo htmlspecialchars($current['middle_name']); ?>"
            >
        </div>

        <div class="form-group">
            <label for="gender" class="form-label">Пол</label>
            <select name="gender" id="gender" class="form-select">
                <option value="">-- не выбран --</option>
                <option value="M" <?php if ($current['gender'] === 'M') echo 'selected'; ?>>Мужской</option>
                <option value="F" <?php if ($current['gender'] === 'F') echo 'selected'; ?>>Женский</option>
            </select>
        </div>

        <div class="form-group">
            <label for="birthdate" class="form-label">Дата рождения</label>
            <input
                type="date"
                name="birthdate"
                id="birthdate"
                class="form-input"
                value="<?php echo htmlspecialchars($current['birthdate']); ?>"
            >
        </div>

        <div class="form-group">
            <label for="phone" class="form-label">Телефон</label>
            <input
                type="text"
                name="phone"
                id="phone"
                class="form-input"
                value="<?php echo htmlspecialchars($current['phone']); ?>"
            >
        </div>

        <div class="form-group">
            <label for="address" class="form-label">Адрес</label>
            <input
                type="text"
                name="address"
                id="address"
                class="form-input"
                value="<?php echo htmlspecialchars($current['address']); ?>"
            >
        </div>

        <div class="form-group">
            <label for="email" class="form-label">E-mail</label>
            <input
                type="email"
                name="email"
                id="email"
                class="form-input"
                value="<?php echo htmlspecialchars($current['email']); ?>"
            >
        </div>

        <div class="form-group">
            <label for="comment" class="form-label">Комментарий</label>
            <textarea 
                name="comment" 
                id="comment" 
                class="form-textarea"
            ><?php echo htmlspecialchars($current['COMMENT']); ?></textarea>
        </div>

        <div class="form-group full-width">
            <button type="submit" class="form-button">💾 Сохранить изменения</button>
        </div>
    </form>
</div>