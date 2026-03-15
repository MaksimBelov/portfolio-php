-- База данных для сайта-портфолио
-- Инициализационный SQL-скрипт

SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;

USE portfolio_db;

-- Таблица с информацией о владельце портфолио
CREATE TABLE IF NOT EXISTS owner (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(255) NOT NULL,
    title VARCHAR(255) NOT NULL,
    bio TEXT NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(50),
    location VARCHAR(255),
    github_url VARCHAR(255),
    linkedin_url VARCHAR(255),
    telegram_url VARCHAR(255),
    avatar_url VARCHAR(255),
    resume_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Таблица навыков
CREATE TABLE IF NOT EXISTS skills (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category VARCHAR(100) NOT NULL,
    name VARCHAR(100) NOT NULL,
    level INT NOT NULL DEFAULT 50 COMMENT 'Уровень владения от 0 до 100',
    icon_class VARCHAR(100),
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Таблица проектов портфолио
CREATE TABLE IF NOT EXISTS projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    short_description VARCHAR(500) NOT NULL,
    full_description TEXT,
    technologies VARCHAR(500),
    image_url VARCHAR(255),
    project_url VARCHAR(255),
    github_url VARCHAR(255),
    category VARCHAR(100),
    is_featured TINYINT(1) DEFAULT 0,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Таблица опыта работы
CREATE TABLE IF NOT EXISTS experience (
    id INT AUTO_INCREMENT PRIMARY KEY,
    company VARCHAR(255) NOT NULL,
    position VARCHAR(255) NOT NULL,
    description TEXT,
    start_date DATE NOT NULL,
    end_date DATE,
    is_current TINYINT(1) DEFAULT 0,
    location VARCHAR(255),
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Таблица образования
CREATE TABLE IF NOT EXISTS education (
    id INT AUTO_INCREMENT PRIMARY KEY,
    institution VARCHAR(255) NOT NULL,
    degree VARCHAR(255) NOT NULL,
    field_of_study VARCHAR(255),
    start_year INT NOT NULL,
    end_year INT,
    is_current TINYINT(1) DEFAULT 0,
    description TEXT,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Таблица контактных сообщений
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    subject VARCHAR(255),
    message TEXT NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Начальные данные (seed data)
-- ============================================================

INSERT INTO owner (full_name, title, bio, email, phone, location, github_url, linkedin_url, telegram_url, avatar_url) VALUES (
    'Алексей Петров',
    'Full-Stack разработчик',
    'Опытный Full-Stack разработчик с более чем 5-летним опытом создания веб-приложений. Специализируюсь на разработке масштабируемых серверных систем и современных пользовательских интерфейсов. Люблю решать сложные задачи и создавать продукты, которые приносят реальную пользу пользователям.',
    'aleksey.petrov@example.com',
    '+7 (999) 123-45-67',
    'Санкт-Петербург, Россия',
    'https://github.com/alekseypetrov',
    'https://linkedin.com/in/alekseypetrov',
    'https://t.me/alekseypetrov',
    'images/avatar.jpg'
);

INSERT INTO skills (category, name, level, icon_class, sort_order) VALUES
('Backend', 'PHP', 90, 'fab fa-php', 1),
('Backend', 'Python', 80, 'fab fa-python', 2),
('Backend', 'Node.js', 75, 'fab fa-node-js', 3),
('Backend', 'MySQL', 85, 'fas fa-database', 4),
('Backend', 'PostgreSQL', 75, 'fas fa-database', 5),
('Backend', 'Redis', 65, 'fas fa-server', 6),
('Frontend', 'HTML5', 95, 'fab fa-html5', 7),
('Frontend', 'CSS3', 90, 'fab fa-css3-alt', 8),
('Frontend', 'JavaScript', 85, 'fab fa-js', 9),
('Frontend', 'React', 70, 'fab fa-react', 10),
('Frontend', 'Vue.js', 65, 'fab fa-vuejs', 11),
('DevOps', 'Docker', 80, 'fab fa-docker', 12),
('DevOps', 'Git', 90, 'fab fa-git-alt', 13),
('DevOps', 'Linux', 75, 'fab fa-linux', 14),
('DevOps', 'Nginx', 70, 'fas fa-server', 15);

INSERT INTO projects (title, short_description, full_description, technologies, image_url, project_url, github_url, category, is_featured, sort_order) VALUES
(
    'Интернет-магазин',
    'Полнофункциональный интернет-магазин с корзиной, системой заказов и панелью администратора.',
    'Разработан с нуля интернет-магазин для продажи электроники. Реализована полная цепочка от выбора товара до оформления заказа. Включает систему управления каталогом, корзину покупок, интеграцию с платёжным шлюзом, систему уведомлений и административную панель для управления заказами.',
    'PHP, MySQL, JavaScript, Bootstrap, Stripe API',
    'images/project1.jpg',
    '#',
    'https://github.com/alekseypetrov/shop',
    'Web',
    1,
    1
),
(
    'CRM-система',
    'Система управления взаимоотношениями с клиентами для малого бизнеса.',
    'CRM-система, разработанная для автоматизации работы отдела продаж. Включает модули управления клиентами, сделками, задачами и отчётами. Система позволяет отслеживать статус клиентов на каждом этапе воронки продаж, автоматически назначать задачи менеджерам и формировать аналитические отчёты.',
    'PHP, MySQL, Vue.js, REST API, Chart.js',
    'images/project2.jpg',
    '#',
    'https://github.com/alekseypetrov/crm',
    'Web',
    1,
    2
),
(
    'Блог-платформа',
    'Многопользовательская платформа для ведения блогов с системой комментариев и тегов.',
    'Блог-платформа с поддержкой нескольких авторов, системой категорий и тегов, комментариями, поиском по контенту. Реализована пагинация, RSS-лента, SEO-оптимизация, а также административная панель для модерации контента.',
    'PHP, MySQL, Markdown, Bootstrap',
    'images/project3.jpg',
    '#',
    'https://github.com/alekseypetrov/blog',
    'Web',
    0,
    3
),
(
    'REST API для мобильного приложения',
    'Серверная часть мобильного приложения для отслеживания личных финансов.',
    'Разработан REST API для мобильного приложения управления личными финансами. API предоставляет endpoints для работы со счетами, транзакциями, категориями расходов и доходов, а также формирования финансовых отчётов. Реализована JWT-аутентификация, rate limiting и документация через Swagger.',
    'PHP (Slim Framework), MySQL, JWT, Swagger',
    'images/project4.jpg',
    '#',
    'https://github.com/alekseypetrov/finance-api',
    'API',
    1,
    4
),
(
    'Система управления задачами',
    'Kanban-доска для командной работы над проектами.',
    'Веб-приложение для управления задачами в команде по методологии Kanban. Поддерживает создание досок, колонок и карточек задач, перетаскивание drag-and-drop, комментирование, прикрепление файлов, уведомления в реальном времени через WebSocket.',
    'PHP, MySQL, JavaScript, WebSocket, Drag-and-Drop API',
    'images/project5.jpg',
    '#',
    'https://github.com/alekseypetrov/taskboard',
    'Web',
    0,
    5
),
(
    'Парсер данных',
    'Автоматизированная система сбора и анализа данных с веб-сайтов.',
    'Система автоматического сбора данных о ценах конкурентов с нескольких маркетплейсов. Включает планировщик задач, очередь обработки, систему хранения исторических данных и дашборд для визуализации изменений цен. Позволяет отслеживать динамику цен и получать уведомления при изменениях.',
    'PHP, Python, MySQL, cron, Chart.js',
    'images/project6.jpg',
    '#',
    'https://github.com/alekseypetrov/parser',
    'Tools',
    0,
    6
);

INSERT INTO experience (company, position, description, start_date, end_date, is_current, location, sort_order) VALUES
(
    'ООО «ТехСолюшнс»',
    'Senior PHP Developer',
    'Разработка и поддержка высоконагруженного e-commerce проекта. Оптимизация производительности базы данных, внедрение кэширования, код-ревью. Участие в архитектурных решениях и декомпозиции монолита на микросервисы.',
    '2022-01-01',
    NULL,
    1,
    'Москва (удалённо)',
    1
),
(
    'ИП Иванов',
    'PHP Developer',
    'Разработка CRM-системы для клиентов малого бизнеса. Создание REST API, интеграция с внешними сервисами (платёжные системы, SMS-шлюзы, email-рассылки). Работа в команде из 4 разработчиков по методологии Scrum.',
    '2020-03-01',
    '2021-12-31',
    0,
    'Санкт-Петербург',
    2
),
(
    'Фриланс',
    'Web-разработчик',
    'Разработка сайтов и веб-приложений под заказ. Создание корпоративных сайтов, лэндингов, интернет-магазинов. Работа с клиентами напрямую: сбор требований, дизайн, разработка, поддержка.',
    '2018-06-01',
    '2020-02-28',
    0,
    'Удалённо',
    3
);

INSERT INTO education (institution, degree, field_of_study, start_year, end_year, is_current, description, sort_order) VALUES
(
    'Национальный исследовательский университет ИТМО',
    'Бакалавр',
    'Информатика и вычислительная техника',
    2014,
    2018,
    0,
    'Специализация: разработка программного обеспечения. Дипломная работа: «Разработка системы мониторинга веб-приложений».',
    1
),
(
    'Coursera / Udemy',
    'Дополнительное образование',
    'Full-Stack разработка, DevOps',
    2019,
    NULL,
    1,
    'Непрерывное обучение: курсы по Docker, Kubernetes, React, современным практикам разработки.',
    2
);
