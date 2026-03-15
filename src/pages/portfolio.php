<?php
$pdo = getDbConnection();

// Получить все категории для фильтра
$catsStmt = $pdo->query('SELECT DISTINCT category FROM projects ORDER BY category');
$categories = $catsStmt->fetchAll(PDO::FETCH_COLUMN);

// Получить все проекты
$projectsStmt = $pdo->query('SELECT * FROM projects ORDER BY sort_order ASC, created_at DESC');
$projects = $projectsStmt->fetchAll();

$icons = ['Web' => '&#127760;', 'API' => '&#128202;', 'Tools' => '&#128296;'];
?>

<section class="section">
    <div class="container">
        <div class="section-header">
            <span class="section-label">Работы</span>
            <h1 class="section-title">Портфолио</h1>
            <p class="section-desc">Проекты, которые я разработал — от идеи до готового продукта</p>
        </div>

        <!-- Фильтры по категории -->
        <?php if (!empty($categories)): ?>
        <div class="filter-bar">
            <button class="filter-btn active" data-filter="all">Все</button>
            <?php foreach ($categories as $cat): ?>
                <button class="filter-btn" data-filter="<?= e($cat) ?>"><?= e($cat) ?></button>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <!-- Сетка проектов -->
        <div class="projects-grid">
            <?php foreach ($projects as $project): ?>
                <?php
                $icon = $icons[$project['category']] ?? '&#128187;';
                $techList = array_map('trim', explode(',', $project['technologies']));
                ?>
                <div class="project-card" data-category="<?= e($project['category']) ?>">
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
                            <?php foreach (array_slice($techList, 0, 5) as $tech): ?>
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

        <?php if (empty($projects)): ?>
            <div style="text-align:center; padding:60px 20px; color:var(--text-light);">
                <i class="fas fa-folder-open" style="font-size:3rem; margin-bottom:1rem; display:block;"></i>
                <p>Проекты пока не добавлены.</p>
            </div>
        <?php endif; ?>
    </div>
</section>
