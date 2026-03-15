<?php
$pdo = getDbConnection();

// Данные о владельце
$ownerStmt = $pdo->query('SELECT * FROM owner LIMIT 1');
$owner = $ownerStmt->fetch();

// Избранные проекты (только 3 для главной)
$projectsStmt = $pdo->query(
    'SELECT * FROM projects WHERE is_featured = 1 ORDER BY sort_order ASC LIMIT 3'
);
$featuredProjects = $projectsStmt->fetchAll();

// Подсчёт статистики
$stats = [];
$stats['projects'] = $pdo->query('SELECT COUNT(*) FROM projects')->fetchColumn();
$stats['experience_years'] = $pdo->query(
    'SELECT MIN(YEAR(start_date)) FROM experience'
)->fetchColumn();
$stats['experience_years'] = $stats['experience_years']
    ? (date('Y') - $stats['experience_years'])
    : 5;
$stats['skills'] = $pdo->query('SELECT COUNT(*) FROM skills')->fetchColumn();
?>

<!-- =================== ГЕРОЙ =================== -->
<section class="hero">
    <div class="container">
        <div class="hero-inner">
            <div class="hero-content">
                <p class="hero-subtitle">&#128075; Привет, меня зовут</p>
                <h1 class="hero-title">
                    <?= $owner ? e($owner['full_name']) : 'Разработчик' ?><br>
                    <span class="highlight"><?= $owner ? e($owner['title']) : 'Full-Stack Developer' ?></span>
                </h1>
                <p class="hero-bio"><?= $owner ? e($owner['bio']) : '' ?></p>

                <div class="hero-buttons">
                    <a href="/?page=portfolio" class="btn btn-primary">
                        <i class="fas fa-briefcase"></i> Мои проекты
                    </a>
                    <a href="/?page=contact" class="btn btn-outline">
                        <i class="fas fa-paper-plane"></i> Связаться
                    </a>
                </div>

                <div class="hero-stats">
                    <div class="stat">
                        <span class="stat-number"><?= $stats['experience_years'] ?>+</span>
                        <span class="stat-label">Лет опыта</span>
                    </div>
                    <div class="stat">
                        <span class="stat-number"><?= $stats['projects'] ?>+</span>
                        <span class="stat-label">Проектов</span>
                    </div>
                    <div class="stat">
                        <span class="stat-number"><?= $stats['skills'] ?>+</span>
                        <span class="stat-label">Технологий</span>
                    </div>
                </div>
            </div>

            <div class="hero-image">
                <div class="avatar-wrapper">
                    <?php if ($owner && $owner['avatar_url'] && file_exists(__DIR__ . '/../' . $owner['avatar_url'])): ?>
                        <img src="/<?= e($owner['avatar_url']) ?>" alt="<?= e($owner['full_name']) ?>" class="avatar-img">
                    <?php else: ?>
                        <div class="avatar-placeholder">
                            <i class="fas fa-user"></i>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- =================== ИЗБРАННЫЕ ПРОЕКТЫ =================== -->
<?php if (!empty($featuredProjects)): ?>
<section class="section section-alt">
    <div class="container">
        <div class="section-header">
            <span class="section-label">Портфолио</span>
            <h2 class="section-title">Избранные проекты</h2>
            <p class="section-desc">Несколько проектов, которыми я особенно горжусь</p>
        </div>

        <div class="projects-grid">
            <?php foreach ($featuredProjects as $project): ?>
                <?php
                $icons = ['Web' => '&#127760;', 'API' => '&#128202;', 'Tools' => '&#128296;'];
                $icon = $icons[$project['category']] ?? '&#128187;';
                $techList = array_map('trim', explode(',', $project['technologies']));
                ?>
                <div class="project-card">
                    <div class="project-image">
                        <?php if ($project['image_url'] && file_exists(__DIR__ . '/../' . $project['image_url'])): ?>
                            <img src="/<?= e($project['image_url']) ?>" alt="<?= e($project['title']) ?>">
                        <?php else: ?>
                            <?= $icon ?>
                        <?php endif; ?>
                        <?php if ($project['is_featured']): ?>
                            <span class="project-badge">&#11088; Избранное</span>
                        <?php endif; ?>
                    </div>
                    <div class="project-body">
                        <p class="project-category"><?= e($project['category']) ?></p>
                        <h3 class="project-title"><?= e($project['title']) ?></h3>
                        <p class="project-desc"><?= e($project['short_description']) ?></p>
                        <div class="project-tech">
                            <?php foreach (array_slice($techList, 0, 4) as $tech): ?>
                                <span class="tech-tag"><?= e($tech) ?></span>
                            <?php endforeach; ?>
                        </div>
                        <div class="project-links">
                            <?php if ($project['project_url'] && $project['project_url'] !== '#'): ?>
                                <a href="<?= e($project['project_url']) ?>" class="project-link project-link-demo" target="_blank">
                                    <i class="fas fa-external-link-alt"></i> Демо
                                </a>
                            <?php endif; ?>
                            <?php if ($project['github_url']): ?>
                                <a href="<?= e($project['github_url']) ?>" class="project-link project-link-github" target="_blank">
                                    <i class="fab fa-github"></i> GitHub
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div style="text-align:center; margin-top:40px;">
            <a href="/?page=portfolio" class="btn btn-primary">
                <i class="fas fa-folder-open"></i> Все проекты
            </a>
        </div>
    </div>
</section>
<?php endif; ?>
