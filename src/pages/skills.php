<?php
$pdo = getDbConnection();

// Получаем навыки, сгруппированные по категориям
$skillsStmt = $pdo->query('SELECT * FROM skills ORDER BY category, sort_order ASC');
$allSkills = $skillsStmt->fetchAll();

$groupedSkills = [];
foreach ($allSkills as $skill) {
    $groupedSkills[$skill['category']][] = $skill;
}

$categoryIcons = [
    'Backend'  => 'fas fa-server',
    'Frontend' => 'fas fa-desktop',
    'DevOps'   => 'fas fa-cogs',
    'Mobile'   => 'fas fa-mobile-alt',
    'Database' => 'fas fa-database',
    'Other'    => 'fas fa-tools',
];
?>

<section class="section">
    <div class="container">
        <div class="section-header">
            <span class="section-label">Технологии</span>
            <h1 class="section-title">Мои навыки</h1>
            <p class="section-desc">Стек технологий, с которыми я работаю на профессиональном уровне</p>
        </div>

        <div class="skills-categories">
            <?php foreach ($groupedSkills as $category => $skills): ?>
                <div class="skills-category-card">
                    <h3 class="category-title">
                        <i class="<?= $categoryIcons[$category] ?? 'fas fa-code' ?>"></i>
                        <?= e($category) ?>
                    </h3>

                    <?php foreach ($skills as $skill): ?>
                        <div class="skill-item">
                            <div class="skill-header">
                                <span class="skill-name">
                                    <?php if ($skill['icon_class']): ?>
                                        <i class="<?= e($skill['icon_class']) ?>"></i>
                                    <?php endif; ?>
                                    <?= e($skill['name']) ?>
                                </span>
                                <span class="skill-level"><?= (int)$skill['level'] ?>%</span>
                            </div>
                            <div class="skill-bar">
                                <div class="skill-fill"
                                     data-level="<?= (int)$skill['level'] ?>"
                                     style="width: 0%;"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if (empty($groupedSkills)): ?>
            <div style="text-align:center; padding:60px 20px; color:var(--text-light);">
                <i class="fas fa-code" style="font-size:3rem; margin-bottom:1rem; display:block;"></i>
                <p>Навыки пока не добавлены.</p>
            </div>
        <?php endif; ?>
    </div>
</section>
