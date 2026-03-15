<?php
$pdo = getDbConnection();

$ownerStmt = $pdo->query('SELECT * FROM owner LIMIT 1');
$owner = $ownerStmt->fetch();

$experienceStmt = $pdo->query(
    'SELECT * FROM experience ORDER BY sort_order ASC, start_date DESC'
);
$experiences = $experienceStmt->fetchAll();

$educationStmt = $pdo->query(
    'SELECT * FROM education ORDER BY sort_order ASC, start_year DESC'
);
$educations = $educationStmt->fetchAll();
?>

<section class="section">
    <div class="container">
        <div class="section-header">
            <span class="section-label">О себе</span>
            <h1 class="section-title">Кто я такой?</h1>
            <p class="section-desc">Немного о моём пути, опыте и ценностях</p>
        </div>

        <div class="about-grid">
            <!-- Фото и контакты -->
            <div class="about-photo">
                <?php if ($owner && $owner['avatar_url'] && file_exists(__DIR__ . '/../' . $owner['avatar_url'])): ?>
                    <img src="/<?= e($owner['avatar_url']) ?>" alt="<?= e($owner['full_name']) ?>" class="about-avatar">
                <?php else: ?>
                    <div class="about-avatar-placeholder">
                        <i class="fas fa-user"></i>
                    </div>
                <?php endif; ?>

                <?php if ($owner): ?>
                    <div class="about-name"><?= e($owner['full_name']) ?></div>
                    <span class="about-role-badge"><?= e($owner['title']) ?></span>

                    <div class="social-links">
                        <?php if ($owner['github_url']): ?>
                            <a href="<?= e($owner['github_url']) ?>" class="social-link" target="_blank" title="GitHub">
                                <i class="fab fa-github"></i>
                            </a>
                        <?php endif; ?>
                        <?php if ($owner['linkedin_url']): ?>
                            <a href="<?= e($owner['linkedin_url']) ?>" class="social-link" target="_blank" title="LinkedIn">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                        <?php endif; ?>
                        <?php if ($owner['telegram_url']): ?>
                            <a href="<?= e($owner['telegram_url']) ?>" class="social-link" target="_blank" title="Telegram">
                                <i class="fab fa-telegram-plane"></i>
                            </a>
                        <?php endif; ?>
                        <?php if ($owner['email']): ?>
                            <a href="mailto:<?= e($owner['email']) ?>" class="social-link" title="Email">
                                <i class="fas fa-envelope"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Текст и биография -->
            <div class="about-text">
                <h2>Привет! Я <?= $owner ? e($owner['full_name']) : 'разработчик' ?></h2>
                <p><?= $owner ? e($owner['bio']) : '' ?></p>

                <?php if ($owner): ?>
                <div class="info-grid">
                    <?php if ($owner['location']): ?>
                    <div class="info-item">
                        <span class="info-label"><i class="fas fa-map-marker-alt"></i> Местоположение</span>
                        <span class="info-value"><?= e($owner['location']) ?></span>
                    </div>
                    <?php endif; ?>
                    <?php if ($owner['email']): ?>
                    <div class="info-item">
                        <span class="info-label"><i class="fas fa-envelope"></i> Email</span>
                        <span class="info-value">
                            <a href="mailto:<?= e($owner['email']) ?>"><?= e($owner['email']) ?></a>
                        </span>
                    </div>
                    <?php endif; ?>
                    <?php if ($owner['phone']): ?>
                    <div class="info-item">
                        <span class="info-label"><i class="fas fa-phone"></i> Телефон</span>
                        <span class="info-value"><?= e($owner['phone']) ?></span>
                    </div>
                    <?php endif; ?>
                    <div class="info-item">
                        <span class="info-label"><i class="fas fa-circle"></i> Статус</span>
                        <span class="info-value" style="color:#16a34a;">
                            <i class="fas fa-circle" style="font-size:0.6rem; color:#16a34a;"></i>
                            Открыт к предложениям
                        </span>
                    </div>
                </div>
                <?php endif; ?>

                <a href="/?page=contact" class="btn btn-primary">
                    <i class="fas fa-paper-plane"></i> Написать мне
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Опыт работы -->
<?php if (!empty($experiences)): ?>
<section class="section section-alt">
    <div class="container">
        <div class="section-header">
            <span class="section-label">Карьера</span>
            <h2 class="section-title">Опыт работы</h2>
        </div>
        <div style="max-width:800px; margin:0 auto;">
            <div class="timeline">
                <?php foreach ($experiences as $exp): ?>
                    <?php
                    $startYear = date('Y', strtotime($exp['start_date']));
                    $endYear   = $exp['is_current'] ? 'наст. вр.' : ($exp['end_date'] ? date('Y', strtotime($exp['end_date'])) : '');
                    ?>
                    <div class="timeline-item">
                        <p class="timeline-period"><?= $startYear ?> — <?= $endYear ?></p>
                        <h3 class="timeline-title"><?= e($exp['position']) ?></h3>
                        <p class="timeline-org">
                            <i class="fas fa-building"></i> <?= e($exp['company']) ?>
                            <?php if ($exp['location']): ?>
                                &nbsp;&bull;&nbsp;<i class="fas fa-map-marker-alt"></i> <?= e($exp['location']) ?>
                            <?php endif; ?>
                        </p>
                        <?php if ($exp['description']): ?>
                            <p class="timeline-desc"><?= e($exp['description']) ?></p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Образование -->
<?php if (!empty($educations)): ?>
<section class="section">
    <div class="container">
        <div class="section-header">
            <span class="section-label">Образование</span>
            <h2 class="section-title">Образование и сертификаты</h2>
        </div>
        <div style="max-width:800px; margin:0 auto;">
            <div class="timeline">
                <?php foreach ($educations as $edu): ?>
                    <div class="timeline-item">
                        <p class="timeline-period">
                            <?= $edu['start_year'] ?> —
                            <?= $edu['is_current'] ? 'наст. вр.' : ($edu['end_year'] ?? '') ?>
                        </p>
                        <h3 class="timeline-title"><?= e($edu['degree']) ?></h3>
                        <p class="timeline-org">
                            <i class="fas fa-graduation-cap"></i> <?= e($edu['institution']) ?>
                            <?php if ($edu['field_of_study']): ?>
                                &nbsp;&bull;&nbsp; <?= e($edu['field_of_study']) ?>
                            <?php endif; ?>
                        </p>
                        <?php if ($edu['description']): ?>
                            <p class="timeline-desc"><?= e($edu['description']) ?></p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>
