-- =========================================================
-- Citizen Voice System - Database Schema
-- Version: 1.0
-- Description: Complete MySQL database for the Citizen Voice
--              complaint and transparency platform.
-- =========================================================

CREATE DATABASE IF NOT EXISTS citizen_voice CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE citizen_voice;

-- ---------------------------------------------------------
-- 1. Departments
-- ---------------------------------------------------------
CREATE TABLE departments (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    icon        VARCHAR(50)  DEFAULT 'bi-building',
    created_at  TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO departments (name, description, icon) VALUES
('Road',        'Road construction, repair, and maintenance',         'bi-signpost-2'),
('Electricity', 'Power supply, outages, and electrical hazards',      'bi-lightning'),
('Water',       'Water supply, drainage, and sewage issues',          'bi-droplet'),
('Corruption',  'Bribery, fraud, and misuse of public funds',         'bi-shield-exclamation'),
('Education',   'Schools, colleges, and educational infrastructure',  'bi-mortarboard'),
('Health',      'Hospitals, clinics, and public health concerns',     'bi-heart-pulse'),
('Environment', 'Pollution, waste management, and green initiatives', 'bi-tree'),
('Transport',   'Public transport, traffic, and road safety',         'bi-bus-front');

-- ---------------------------------------------------------
-- 2. Users (Citizens)
-- ---------------------------------------------------------
CREATE TABLE users (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    full_name  VARCHAR(150) NOT NULL,
    email      VARCHAR(255) NOT NULL UNIQUE,
    phone      VARCHAR(20),
    password   VARCHAR(255) NOT NULL,
    address    TEXT,
    state      VARCHAR(100),
    city       VARCHAR(100),
    avatar     VARCHAR(255) DEFAULT 'default-avatar.png',
    role       ENUM('citizen','admin') DEFAULT 'citizen',
    is_active  TINYINT(1)   DEFAULT 1,
    created_at TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP    DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Default admin account (password: Admin@123)
INSERT INTO users (full_name, email, phone, password, address, state, city, role)
VALUES ('System Admin', 'admin@citizenvoice.gov', '9999999999',
        '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
        'Government Office', 'Delhi', 'New Delhi', 'admin');

-- ---------------------------------------------------------
-- 3. Complaints
-- ---------------------------------------------------------
CREATE TABLE complaints (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    complaint_id  VARCHAR(20)  NOT NULL UNIQUE,
    user_id       INT          NOT NULL,
    department_id INT          NOT NULL,
    title         VARCHAR(255) NOT NULL,
    description   TEXT         NOT NULL,
    location      VARCHAR(255),
    priority      ENUM('low','medium','high','critical') DEFAULT 'medium',
    status        ENUM('pending','under_review','in_progress','resolved','rejected') DEFAULT 'pending',
    is_anonymous  TINYINT(1)   DEFAULT 0,
    created_at    TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
    updated_at    TIMESTAMP    DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id)       REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE CASCADE,
    INDEX idx_status     (status),
    INDEX idx_department (department_id),
    INDEX idx_user       (user_id)
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- 4. Complaint Files (images / videos)
-- ---------------------------------------------------------
CREATE TABLE complaint_files (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    complaint_id INT          NOT NULL,
    file_name    VARCHAR(255) NOT NULL,
    file_path    VARCHAR(500) NOT NULL,
    file_type    VARCHAR(50),
    file_size    INT,
    uploaded_at  TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (complaint_id) REFERENCES complaints(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- 5. Admin Responses
-- ---------------------------------------------------------
CREATE TABLE admin_responses (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    complaint_id INT  NOT NULL,
    admin_id     INT  NOT NULL,
    response     TEXT NOT NULL,
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (complaint_id) REFERENCES complaints(id) ON DELETE CASCADE,
    FOREIGN KEY (admin_id)     REFERENCES users(id)      ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- 6. Notifications
-- ---------------------------------------------------------
CREATE TABLE notifications (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    user_id      INT          NOT NULL,
    title        VARCHAR(255) NOT NULL,
    message      TEXT         NOT NULL,
    type         ENUM('status_change','admin_response','resolved','info') DEFAULT 'info',
    is_read      TINYINT(1)   DEFAULT 0,
    reference_id INT,
    created_at   TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_read (user_id, is_read)
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- 7. Development Ideas
-- ---------------------------------------------------------
CREATE TABLE ideas (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    user_id     INT          NOT NULL,
    title       VARCHAR(255) NOT NULL,
    description TEXT         NOT NULL,
    category    VARCHAR(100),
    status      ENUM('submitted','under_review','approved','implemented') DEFAULT 'submitted',
    created_at  TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP    DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- 8. Votes (for ideas)
-- ---------------------------------------------------------
CREATE TABLE votes (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    idea_id    INT NOT NULL,
    user_id    INT NOT NULL,
    vote_type  ENUM('like','dislike') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_vote (idea_id, user_id),
    FOREIGN KEY (idea_id) REFERENCES ideas(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- 9. Budget Transparency
-- ---------------------------------------------------------
CREATE TABLE budget_reports (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    department_id   INT            NOT NULL,
    fiscal_year     VARCHAR(20)    NOT NULL,
    allocated_budget DECIMAL(15,2) NOT NULL,
    spent_budget    DECIMAL(15,2)  DEFAULT 0,
    project_name    VARCHAR(255),
    project_status  ENUM('planned','ongoing','completed','cancelled') DEFAULT 'planned',
    description     TEXT,
    published_by    INT,
    created_at      TIMESTAMP      DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE CASCADE,
    FOREIGN KEY (published_by)  REFERENCES users(id)       ON DELETE SET NULL
) ENGINE=InnoDB;
