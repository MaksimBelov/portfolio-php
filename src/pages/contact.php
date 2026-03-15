<?php
$pdo = getDbConnection();
$owner = $pdo->query('SELECT * FROM owner LIMIT 1')->fetch();

$success = false;
$error   = '';

// Обработка отправки формы
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name']    ?? '');
    $email   = trim($_POST['email']   ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    // Валидация
    if (empty($name) || strlen($name) < 2) {
        $error = 'Пожалуйста, укажите ваше имя (минимум 2 символа).';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Пожалуйста, укажите корректный email адрес.';
    } elseif (empty($message) || strlen($message) < 10) {
        $error = 'Сообщение должно содержать не менее 10 символов.';
    } else {
        // Сохранение в базу данных
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)'
            );
            $stmt->execute([$name, $email, $subject, $message]);
            $success = true;
        } catch (PDOException $e) {
            error_log('Ошибка сохранения сообщения: ' . $e->getMessage());
            $error = 'Произошла ошибка при отправке. Попробуйте позже.';
        }
    }
}
?>

<section class="section">
    <div class="container">
        <div class="section-header">
            <span class="section-label">Контакты</span>
            <h1 class="section-title">Напишите мне</h1>
            <p class="section-desc">Готов обсудить ваш проект или ответить на любые вопросы</p>
        </div>

        <div class="contact-grid">
            <!-- Контактная информация -->
            <div class="contact-info">
                <h2>Давайте пообщаемся!</h2>
                <p>
                    Я открыт для новых проектов, интересных предложений и сотрудничества.
                    Оставьте сообщение, и я отвечу в течение 24 часов.
                </p>

                <div class="contact-items">
                    <?php if ($owner && $owner['email']): ?>
                    <div class="contact-item">
                        <div class="contact-icon"><i class="fas fa-envelope"></i></div>
                        <div>
                            <p class="contact-label">Email</p>
                            <p class="contact-value">
                                <a href="mailto:<?= e($owner['email']) ?>"><?= e($owner['email']) ?></a>
                            </p>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if ($owner && $owner['phone']): ?>
                    <div class="contact-item">
                        <div class="contact-icon"><i class="fas fa-phone"></i></div>
                        <div>
                            <p class="contact-label">Телефон</p>
                            <p class="contact-value"><?= e($owner['phone']) ?></p>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if ($owner && $owner['location']): ?>
                    <div class="contact-item">
                        <div class="contact-icon"><i class="fas fa-map-marker-alt"></i></div>
                        <div>
                            <p class="contact-label">Местоположение</p>
                            <p class="contact-value"><?= e($owner['location']) ?></p>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if ($owner && $owner['telegram_url']): ?>
                    <div class="contact-item">
                        <div class="contact-icon"><i class="fab fa-telegram-plane"></i></div>
                        <div>
                            <p class="contact-label">Telegram</p>
                            <p class="contact-value">
                                <a href="<?= e($owner['telegram_url']) ?>" target="_blank">Написать в Telegram</a>
                            </p>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if ($owner && $owner['github_url']): ?>
                    <div class="contact-item">
                        <div class="contact-icon"><i class="fab fa-github"></i></div>
                        <div>
                            <p class="contact-label">GitHub</p>
                            <p class="contact-value">
                                <a href="<?= e($owner['github_url']) ?>" target="_blank">Мой профиль на GitHub</a>
                            </p>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Форма обратной связи -->
            <div class="contact-form-card">
                <h3><i class="fas fa-paper-plane" style="color:var(--primary);"></i> Отправить сообщение</h3>

                <?php if ($success): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i>
                        Спасибо! Ваше сообщение отправлено. Я свяжусь с вами в ближайшее время.
                    </div>
                <?php endif; ?>

                <?php if ($error): ?>
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"></i> <?= e($error) ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="/?page=contact" novalidate>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="name">Ваше имя *</label>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                class="form-control"
                                placeholder="Иван Иванов"
                                value="<?= e($_POST['name'] ?? '') ?>"
                                required
                            >
                        </div>
                        <div class="form-group">
                            <label for="email">Email адрес *</label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                class="form-control"
                                placeholder="ivan@example.com"
                                value="<?= e($_POST['email'] ?? '') ?>"
                                required
                            >
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="subject">Тема сообщения</label>
                        <input
                            type="text"
                            id="subject"
                            name="subject"
                            class="form-control"
                            placeholder="Предложение о сотрудничестве"
                            value="<?= e($_POST['subject'] ?? '') ?>"
                        >
                    </div>

                    <div class="form-group">
                        <label for="message">Сообщение *</label>
                        <textarea
                            id="message"
                            name="message"
                            class="form-control"
                            placeholder="Расскажите о вашем проекте или задайте вопрос..."
                            required
                        ><?= e($_POST['message'] ?? '') ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width:100%;">
                        <i class="fas fa-paper-plane"></i> Отправить сообщение
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
