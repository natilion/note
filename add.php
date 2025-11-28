<?php

if (!defined('APP')) {
    http_response_code(403);
    exit;
}

$pdo = get_pdo();

$notification = '';

$form_data = [
    'last_name'   => '',
    'first_name'  => '',
    'middle_name' => '',
    'gender'      => '',
    'birthdate'   => '',
    'phone'       => '',
    'address'     => '',
    'email'       => '',
    'comment'     => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($form_data as $key => $value) {
        $form_data[$key] = isset($_POST[$key]) ? trim($_POST[$key]) : '';
    }

    $is_valid = !empty($form_data['last_name']) && !empty($form_data['first_name']);
    
    if (!$is_valid) {
        $notification = '<div class="message error">Ошибка: фамилия и имя обязательны.</div>';
    } else {
        $gender_value = in_array($form_data['gender'], ['M', 'F']) ? $form_data['gender'] : null;
        
        try {
            $stmt = $pdo->prepare("
                INSERT INTO contacts
                    (last_name, first_name, middle_name, gender, birthdate, phone, address, email, comment)
                VALUES
                    (:last_name, :first_name, :middle_name, :gender, :birthdate, :phone, :address, :email, :comment)
            ");

            $stmt->execute([
                ':last_name'   => $form_data['last_name'],
                ':first_name'  => $form_data['first_name'],
                ':middle_name' => $form_data['middle_name'],
                ':gender'      => $gender_value,
                ':birthdate'   => !empty($form_data['birthdate']) ? $form_data['birthdate'] : null,
                ':phone'       => $form_data['phone'],
                ':address'     => $form_data['address'],
                ':email'       => $form_data['email'],
                ':comment'     => $form_data['comment'],
            ]);

            $notification = '<div class="message success">Контакт успешно создан!</div>';
            
            foreach ($form_data as $key => $value) {
                $form_data[$key] = '';
            }

        } catch (PDOException $e) {
            $notification = '<div class="message error">Ошибка при создании контакта.</div>';
        }
    }
}
?>

<style>
    .form-container {
        max-width: 800px;
        margin: 0 auto;
    }

    .page-title {
        color: #2c3e50;
        font-size: 2em;
        margin-bottom: 30px;
        text-align: center;
        font-weight: 300;
        border-bottom: 2px solid #3498db;
        padding-bottom: 10px;
    }

    .message {
        padding: 15px;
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

    .contact-form {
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
        border-left: 4px solid #3498db;
        transition: all 0.3s ease;
    }

    .form-group:focus-within {
        border-left-color: #2980b9;
        box-shadow: 0 2px 8px rgba(52, 152, 219, 0.2);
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

    .form-label::after {
        content: '';
        display: inline-block;
        width: 4px;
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
        border-color: #3498db;
        box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
    }

    .form-textarea {
        min-height: 100px;
        resize: vertical;
        font-family: inherit;
    }

    .form-button {
        background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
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
        background: linear-gradient(135deg, #2980b9 0%, #21618c 100%);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(52, 152, 219, 0.4);
    }

    .form-button:active {
        transform: translateY(0);
    }

    @media (max-width: 768px) {
        .form-group {
            grid-template-columns: 1fr;
            gap: 10px;
            text-align: left;
        }

        .contact-form {
            padding: 20px;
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
        .contact-form {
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
</style>

<div class="form-container">
    <h2 class="page-title">📝 Создание нового контакта</h2>

    <?php echo $notification; ?>

    <form method="post" class="contact-form">
        <div class="form-group">
            <label for="last_name" class="form-label required">Фамилия</label>
            <input
                type="text"
                name="last_name"
                id="last_name"
                class="form-input"
                value="<?php echo htmlspecialchars($form_data['last_name']); ?>"
                required
                placeholder="Введите фамилию"
            >
        </div>

        <div class="form-group">
            <label for="first_name" class="form-label required">Имя</label>
            <input
                type="text"
                name="first_name"
                id="first_name"
                class="form-input"
                value="<?php echo htmlspecialchars($form_data['first_name']); ?>"
                required
                placeholder="Введите имя"
            >
        </div>

        <div class="form-group">
            <label for="middle_name" class="form-label">Отчество</label>
            <input
                type="text"
                name="middle_name"
                id="middle_name"
                class="form-input"
                value="<?php echo htmlspecialchars($form_data['middle_name']); ?>"
                placeholder="Введите отчество (необязательно)"
            >
        </div>

        <div class="form-group">
            <label for="gender" class="form-label">Пол</label>
            <select name="gender" id="gender" class="form-select">
                <option value="">-- выберите пол --</option>
                <option value="M" <?php echo $form_data['gender'] === 'M' ? 'selected' : ''; ?>>Мужской</option>
                <option value="F" <?php echo $form_data['gender'] === 'F' ? 'selected' : ''; ?>>Женский</option>
            </select>
        </div>

        <div class="form-group">
            <label for="birthdate" class="form-label">Дата рождения</label>
            <input
                type="date"
                name="birthdate"
                id="birthdate"
                class="form-input"
                value="<?php echo htmlspecialchars($form_data['birthdate']); ?>"
            >
        </div>

        <div class="form-group">
            <label for="phone" class="form-label">Номер телефона</label>
            <input
                type="tel"
                name="phone"
                id="phone"
                class="form-input"
                value="<?php echo htmlspecialchars($form_data['phone']); ?>"
                placeholder="+7 (XXX) XXX-XX-XX"
            >
        </div>

        <div class="form-group">
            <label for="address" class="form-label">Адрес проживания</label>
            <input
                type="text"
                name="address"
                id="address"
                class="form-input"
                value="<?php echo htmlspecialchars($form_data['address']); ?>"
                placeholder="Город, улица, дом"
            >
        </div>

        <div class="form-group">
            <label for="email" class="form-label">Электронная почта</label>
            <input
                type="email"
                name="email"
                id="email"
                class="form-input"
                value="<?php echo htmlspecialchars($form_data['email']); ?>"
                placeholder="example@mail.ru"
            >
        </div>

        <div class="form-group">
            <label for="comment" class="form-label">Дополнительная информация</label>
            <textarea 
                name="comment" 
                id="comment" 
                class="form-textarea"
                placeholder="Любая дополнительная информация о контакте..."
            ><?php echo htmlspecialchars($form_data['comment']); ?></textarea>
        </div>

        <div class="form-group full-width">
            <button type="submit" class="form-button">✅ Создать контакт</button>
        </div>
    </form>
</div>