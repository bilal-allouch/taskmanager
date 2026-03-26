-- --------------------------------------------------------
-- TaskManager Database Schema
-- --------------------------------------------------------

CREATE DATABASE IF NOT EXISTS taskmanager
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE taskmanager;

-- ----------------------------
-- Table: categories
-- ----------------------------
CREATE TABLE categories (
    id          INT AUTO_INCREMENT NOT NULL,
    name        VARCHAR(100) NOT NULL,
    CONSTRAINT categories_pk PRIMARY KEY (id)
) ENGINE=InnoDB;

-- ----------------------------
-- Table: users
-- ----------------------------
CREATE TABLE users (
    id          INT AUTO_INCREMENT NOT NULL,
    first_name  VARCHAR(50) NOT NULL,
    last_name   VARCHAR(50) NOT NULL,
    email       VARCHAR(100) NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL,
    role        ENUM('user', 'admin') NOT NULL DEFAULT 'user',
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT users_pk PRIMARY KEY (id)
) ENGINE=InnoDB;

-- ----------------------------
-- Table: tasks
-- ----------------------------
CREATE TABLE tasks (
    id          INT AUTO_INCREMENT NOT NULL,
    user_id     INT NOT NULL,
    category_id INT NOT NULL,
    title       VARCHAR(255) NOT NULL,
    description TEXT,
    status      ENUM('todo', 'in_progress', 'done') NOT NULL DEFAULT 'todo',
    priority    ENUM('low', 'medium', 'high') NOT NULL DEFAULT 'medium',
    due_date    DATE,
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT tasks_pk PRIMARY KEY (id),
    CONSTRAINT tasks_user_fk FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT tasks_category_fk FOREIGN KEY (category_id) REFERENCES categories(id)
) ENGINE=InnoDB;

-- ----------------------------
-- Table: files
-- ----------------------------
CREATE TABLE files (
    id          INT AUTO_INCREMENT NOT NULL,
    task_id     INT NOT NULL,
    file_name   VARCHAR(255) NOT NULL,
    file_path   VARCHAR(255) NOT NULL,
    file_size   INT NOT NULL,
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT files_pk PRIMARY KEY (id),
    CONSTRAINT files_task_fk FOREIGN KEY (task_id) REFERENCES tasks(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ----------------------------
-- Default categories
-- ----------------------------
INSERT INTO categories (name) VALUES
    ('Work'),
    ('Personal'),
    ('Studies'),
    ('Health'),
    ('Other');