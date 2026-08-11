
-- ============================================================
-- Document Hub - منصة الوثائق والقوالب
-- Database Schema
-- MySQL 8+
-- UTF-8MB4
-- ============================================================

CREATE DATABASE IF NOT EXISTS document_hub
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE document_hub;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;


-- ============================================================
-- DROP EXISTING TABLES
-- ============================================================

DROP TABLE IF EXISTS download_logs;
DROP TABLE IF EXISTS forms;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS users;


-- ============================================================
-- USERS
-- ============================================================

CREATE TABLE users (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,

    name VARCHAR(150) NOT NULL,

    email VARCHAR(190) NOT NULL,

    password VARCHAR(255) NOT NULL,

    role ENUM('admin', 'user')
        NOT NULL DEFAULT 'user',

    language ENUM('ar', 'fr', 'en')
        NOT NULL DEFAULT 'ar',

    created_at TIMESTAMP NOT NULL
        DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP NOT NULL
        DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (id),

    UNIQUE KEY uk_users_email (email),

    KEY idx_users_role (role),

    KEY idx_users_language (language),

    KEY idx_users_created_at (created_at)

) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


-- ============================================================
-- CATEGORIES
-- ============================================================

CREATE TABLE categories (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,

    name_ar VARCHAR(150) NOT NULL,

    name_fr VARCHAR(150) NOT NULL,

    name_en VARCHAR(150) NOT NULL,

    description_ar TEXT NULL,

    description_fr TEXT NULL,

    description_en TEXT NULL,

    icon VARCHAR(100) NULL,

    created_at TIMESTAMP NOT NULL
        DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP NOT NULL
        DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (id),

    KEY idx_categories_name_ar (name_ar),

    KEY idx_categories_name_fr (name_fr),

    KEY idx_categories_name_en (name_en),

    KEY idx_categories_created_at (created_at)

) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


-- ============================================================
-- FORMS / DOCUMENT TEMPLATES
-- ============================================================

CREATE TABLE forms (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,

    category_id BIGINT UNSIGNED NOT NULL,

    title_ar VARCHAR(255) NOT NULL,

    title_fr VARCHAR(255) NOT NULL,

    title_en VARCHAR(255) NOT NULL,

    description_ar TEXT NULL,

    description_fr TEXT NULL,

    description_en TEXT NULL,

    pdf_file VARCHAR(255) NULL,

    docx_file VARCHAR(255) NULL,

    downloads BIGINT UNSIGNED NOT NULL DEFAULT 0,

    views BIGINT UNSIGNED NOT NULL DEFAULT 0,

    rating DECIMAL(3,2) NOT NULL DEFAULT 0.00,

    featured TINYINT(1) NOT NULL DEFAULT 0,

    status ENUM('active', 'draft', 'archived')
        NOT NULL DEFAULT 'active',

    created_at TIMESTAMP NOT NULL
        DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP NOT NULL
        DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (id),

    CONSTRAINT fk_forms_category
        FOREIGN KEY (category_id)
        REFERENCES categories(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,

    KEY idx_forms_category_id (category_id),

    KEY idx_forms_featured (featured),

    KEY idx_forms_status (status),

    KEY idx_forms_downloads (downloads),

    KEY idx_forms_views (views),

    KEY idx_forms_rating (rating),

    KEY idx_forms_created_at (created_at),

    KEY idx_forms_title_ar (title_ar),

    KEY idx_forms_title_fr (title_fr),

    KEY idx_forms_title_en (title_en),

    FULLTEXT KEY ft_forms_search (
        title_ar,
        title_fr,
        title_en,
        description_ar,
        description_fr,
        description_en
    )

) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


-- ============================================================
-- DOWNLOAD LOGS
-- ============================================================

CREATE TABLE download_logs (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,

    user_id BIGINT UNSIGNED NULL,

    form_id BIGINT UNSIGNED NOT NULL,

    file_type ENUM('pdf', 'docx')
        NOT NULL,

    ip_address VARCHAR(45) NULL,

    user_agent VARCHAR(500) NULL,

    created_at TIMESTAMP NOT NULL
        DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (id),

    CONSTRAINT fk_download_logs_user
        FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE SET NULL
        ON UPDATE CASCADE,

    CONSTRAINT fk_download_logs_form
        FOREIGN KEY (form_id)
        REFERENCES forms(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    KEY idx_download_logs_user_id (user_id),

    KEY idx_download_logs_form_id (form_id),

    KEY idx_download_logs_file_type (file_type),

    KEY idx_download_logs_created_at (created_at),

    KEY idx_download_logs_ip (ip_address)

) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


-- ============================================================
-- SAMPLE ADMIN USER
-- ============================================================
--
-- Email:
-- admin@documenthub.local
--
-- Password:
-- Admin@123456
--
-- Password hash generated for PHP password_verify()
-- ============================================================

INSERT INTO users
(
    name,
    email,
    password,
    role,
    language
)
VALUES
(
    'Document Hub Administrator',
    'admin@documenthub.local',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC3QmY2dZVZ6cL0LxQ9W',
    'admin',
    'ar'
);


-- ============================================================
-- SAMPLE USERS
-- ============================================================

INSERT INTO users
(
    name,
    email,
    password,
    role,
    language
)
VALUES
(
    'Ahmed User',
    'ahmed@documenthub.local',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC3QmY2dZVZ6cL0LxQ9W',
    'user',
    'ar'
),
(
    'Marie Dupont',
    'marie@documenthub.local',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKo9llC3QmY2dZVZ6cL0LxQ9W',
    'user',
    'fr'
),
(
    'John Smith',
    'john@documenthub.local',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC3QmY2dZVZ6cL0LxQ9W',
    'user',
    'en'
);


-- ============================================================
-- CATEGORIES
-- ============================================================

INSERT INTO categories
(
    name_ar,
    name_fr,
    name_en,
    description_ar,
    description_fr,
    description_en,
    icon
)
VALUES

(
    'الوثائق الإدارية',
    'Documents administratifs',
    'Administrative Documents',

    'نماذج ووثائق إدارية جاهزة للاستخدام.',
    'Formulaires et documents administratifs prêts à utiliser.',
    'Ready-to-use administrative documents and forms.',

    'clipboard'
),

(
    'النماذج القانونية',
    'Formulaires juridiques',
    'Legal Forms',

    'نماذج ووثائق ذات استخدامات قانونية.',
    'Formulaires et documents à usage juridique.',
    'Legal forms and professional documents.',

    'scale'
),

(
    'النماذج التعليمية',
    'Formulaires éducatifs',
    'Educational Forms',

    'نماذج ووثائق خاصة بالطلاب والمؤسسات التعليمية.',
    'Documents destinés aux étudiants et établissements éducatifs.',
    'Documents for students and educational institutions.',

    'graduation-cap'
),

(
    'قوالب الأعمال',
    'Modèles professionnels',
    'Business Templates',

    'قوالب احترافية للشركات والمشاريع.',
    'Modèles professionnels pour entreprises et projets.',
    'Professional templates for businesses and projects.',

    'briefcase'
),

(
    'الوثائق الشخصية',
    'Documents personnels',
    'Personal Documents',

    'نماذج ووثائق شخصية للاستخدام اليومي.',
    'Documents personnels pour les besoins quotidiens.',
    'Personal documents for everyday needs.',

    'user'
),

(
    'الموارد البشرية',
    'Ressources humaines',
    'Human Resources',

    'نماذج خاصة بالموظفين والتوظيف وإدارة الموارد البشرية.',
    'Documents pour les employés, le recrutement et les RH.',
    'Documents for employees, recruitment and HR management.',

    'users'
),

(
    'المالية والمحاسبة',
    'Finance et comptabilité',
    'Finance & Accounting',

    'نماذج الفواتير والمصروفات والوثائق المالية.',
    'Factures, dépenses et documents financiers.',
    'Invoices, expenses and financial documents.',

    'calculator'
),

(
    'المراسلات',
    'Correspondance',
    'Correspondence',

    'خطابات ومراسلات رسمية جاهزة.',
    'Lettres et correspondances professionnelles.',
    'Professional letters and correspondence.',

    'mail'
);


-- ============================================================
-- SAMPLE FORMS
-- ============================================================

INSERT INTO forms
(
    category_id,

    title_ar,
    title_fr,
    title_en,

    description_ar,
    description_fr,
    description_en,

    pdf_file,
    docx_file,

    downloads,
    views,
    rating,

    featured,
    status
)
VALUES

(
    1,

    'طلب عطلة إدارية',
    'Demande de congé administratif',
    'Administrative Leave Request',

    'نموذج رسمي لطلب عطلة إدارية يمكن طباعته وتعبئته بسهولة.',
    'Formulaire officiel de demande de congé administratif prêt à imprimer.',
    'Official administrative leave request form ready to print and complete.',

    'administrative-leave-request.pdf',
    'administrative-leave-request.docx',

    1250,
    3420,
    4.80,

    1,
    'active'
),


(
    1,

    'طلب شهادة إدارية',
    'Demande de certificat administratif',
    'Administrative Certificate Request',

    'نموذج طلب للحصول على شهادة أو وثيقة إدارية.',
    'Formulaire de demande de certificat ou document administratif.',
    'Request form for obtaining an administrative certificate or document.',

    'administrative-certificate-request.pdf',
    'administrative-certificate-request.docx',

    980,
    2710,
    4.70,

    1,
    'active'
),


(
    2,

    'نموذج عقد اتفاق',
    'Modèle de contrat d’accord',
    'Agreement Contract Template',

    'قالب عام لعقد اتفاق بين طرفين.',
    'Modèle général de contrat d’accord entre deux parties.',
    'General agreement contract template between two parties.',

    'agreement-contract.pdf',
    'agreement-contract.docx',

    2140,
    5810,
    4.90,

    1,
    'active'
),


(
    2,

    'نموذج وكالة',
    'Modèle de procuration',
    'Power of Attorney Template',

    'نموذج عام للوكالة يمكن تعديله حسب الحاجة.',
    'Modèle général de procuration personnalisable.',
    'General customizable power of attorney template.',

    'power-of-attorney.pdf',
    'power-of-attorney.docx',

    1750,
    4380,
    4.60,

    1,
    'active'
),


(
    3,

    'طلب التسجيل الجامعي',
    'Demande d’inscription universitaire',
    'University Registration Form',

    'نموذج طلب التسجيل في مؤسسة جامعية.',
    'Formulaire de demande d’inscription universitaire.',
    'University registration application form.',

    'university-registration.pdf',
    'university-registration.docx',

    3100,
    8250,
    4.90,

    1,
    'active'
),


(
    3,

    'طلب شهادة مدرسية',
    'Demande de certificat scolaire',
    'School Certificate Request',

    'نموذج لطلب استخراج شهادة مدرسية.',
    'Formulaire pour demander un certificat scolaire.',
    'Form for requesting a school certificate.',

    'school-certificate.pdf',
    'school-certificate.docx',

    1430,
    3900,
    4.50,

    0,
    'active'
),


(
    4,

    'نموذج خطة عمل',
    'Modèle de business plan',
    'Business Plan Template',

    'قالب احترافي لإنشاء خطة عمل منظمة.',
    'Modèle professionnel pour créer un business plan structuré.',
    'Professional template for creating a structured business plan.',

    'business-plan.pdf',
    'business-plan.docx',

    2680,
    7020,
    4.90,

    1,
    'active'
),


(
    4,

    'نموذج عرض تجاري',
    'Modèle de proposition commerciale',
    'Business Proposal Template',

    'قالب عرض تجاري احترافي قابل للتعديل.',
    'Modèle de proposition commerciale professionnelle personnalisable.',
    'Professional customizable business proposal template.',

    'business-proposal.pdf',
    'business-proposal.docx',

    1120,
    3290,
    4.70,

    0,
    'active'
),


(
    5,

    'سيرة ذاتية احترافية',
    'CV professionnel',
    'Professional Resume Template',

    'قالب سيرة ذاتية حديث واحترافي.',
    'Modèle de CV moderne et professionnel.',
    'Modern professional resume template.',

    'professional-resume.pdf',
    'professional-resume.docx',

    5200,
    12400,
    4.95,

    1,
    'active'
),


(
    5,

    'طلب معلومات شخصية',
    'Formulaire d’informations personnelles',
    'Personal Information Form',

    'نموذج منظم لجمع البيانات والمعلومات الشخصية.',
    'Formulaire structuré pour recueillir des informations personnelles.',
    'Structured form for collecting personal information.',

    'personal-information.pdf',
    'personal-information.docx',

    750,
    2110,
    4.40,

    0,
    'active'
),


(
    6,

    'نموذج طلب توظيف',
    'Formulaire de demande d’emploi',
    'Job Application Form',

    'نموذج احترافي لطلبات التوظيف.',
    'Formulaire professionnel de candidature.',
    'Professional job application form.',

    'job-application.pdf',
    'job-application.docx',

    3670,
    9410,
    4.85,

    1,
    'active'
),


(
    6,

    'تقييم أداء الموظف',
    'Évaluation des performances',
    'Employee Performance Review',

    'نموذج لتقييم أداء الموظفين بشكل منظم.',
    'Formulaire structuré d’évaluation des performances des employés.',
    'Structured employee performance evaluation form.',

    'employee-performance.pdf',
    'employee-performance.docx',

    920,
    2840,
    4.60,

    0,
    'active'
),


(
    7,

    'نموذج فاتورة',
    'Modèle de facture',
    'Invoice Template',

    'قالب فاتورة احترافي للشركات والمشاريع.',
    'Modèle de facture professionnel pour entreprises et projets.',
    'Professional invoice template for businesses and projects.',

    'invoice.pdf',
    'invoice.docx',

    4380,
    10900,
    4.90,

    1,
    'active'
),


(
    7,

    'نموذج تقرير مصاريف',
    'Rapport de dépenses',
    'Expense Report Template',

    'نموذج منظم لتسجيل وتتبع المصاريف.',
    'Modèle structuré pour enregistrer et suivre les dépenses.',
    'Structured template for tracking and recording expenses.',

    'expense-report.pdf',
    'expense-report.docx',

    1180,
    3510,
    4.70,

    0,
    'active'
),


(
    8,

    'خطاب طلب رسمي',
    'Lettre de demande officielle',
    'Official Request Letter',

    'قالب خطاب رسمي قابل للتعديل والاستخدام في مختلف الجهات.',
    'Modèle de lettre officielle personnalisable.',
    'Customizable official request letter template.',

    'official-request-letter.pdf',
    'official-request-letter.docx',

    2310,
    6100,
    4.80,

    1,
    'active'
),


(
    8,

    'خطاب استقالة',
    'Lettre de démission',
    'Resignation Letter',

    'قالب احترافي لخطاب الاستقالة.',
    'Modèle professionnel de lettre de démission.',
    'Professional resignation letter template.',

    'resignation-letter.pdf',
    'resignation-letter.docx',

    1960,
    4870,
    4.75,

    0,
    'active'
);


-- ============================================================
-- SAMPLE DOWNLOAD LOGS
-- ============================================================

INSERT INTO download_logs
(
    user_id,
    form_id,
    file_type,
    ip_address,
    user_agent,
    created_at
)
VALUES

(
    2,
    1,
    'pdf',
    '127.0.0.1',
    'Mozilla/5.0',
    DATE_SUB(NOW(), INTERVAL 1 DAY)
),

(
    2,
    3,
    'docx',
    '127.0.0.1',
    'Mozilla/5.0',
    DATE_SUB(NOW(), INTERVAL 2 DAY)
),

(
    3,
    5,
    'pdf',
    '127.0.0.1',
    'Mozilla/5.0',
    DATE_SUB(NOW(), INTERVAL 3 DAY)
),

(
    4,
    9,
    'docx',
    '127.0.0.1',
    'Mozilla/5.0',
    DATE_SUB(NOW(), INTERVAL 4 DAY)
),

(
    NULL,
    13,
    'pdf',
    '127.0.0.1',
    'Mozilla/5.0',
    DATE_SUB(NOW(), INTERVAL 5 DAY)
);


-- ============================================================
-- RE-ENABLE FOREIGN KEY CHECKS
-- ============================================================

SET FOREIGN_KEY_CHECKS = 1;


-- ============================================================
-- VERIFICATION
-- ============================================================

SELECT
    'users' AS table_name,
    COUNT(*) AS total_records
FROM users

UNION ALL

SELECT
    'categories',
    COUNT(*)
FROM categories

UNION ALL

SELECT
    'forms',
    COUNT(*)
FROM forms

UNION ALL

SELECT
    'download_logs',
    COUNT(*)
FROM download_logs;

