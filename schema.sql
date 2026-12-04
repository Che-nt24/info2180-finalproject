-- Dolphin CRM - INFO2180 Project 2
-- Run with:  mysql -u root -p < schema.sql   (or import it in phpMyAdmin)

DROP DATABASE IF EXISTS dolphin_crm;
CREATE DATABASE dolphin_crm CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE dolphin_crm;

CREATE TABLE users (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    firstname   VARCHAR(64)  NOT NULL,
    lastname    VARCHAR(64)  NOT NULL,
    password    VARCHAR(255) NOT NULL,
    email       VARCHAR(255) NOT NULL UNIQUE,
    role        VARCHAR(16)  NOT NULL DEFAULT 'Member',   
    created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE contacts (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    title        VARCHAR(8)   NOT NULL,                     
    firstname    VARCHAR(64)  NOT NULL,
    lastname     VARCHAR(64)  NOT NULL,
    email        VARCHAR(255) NOT NULL,
    telephone    VARCHAR(32)  NOT NULL,
    company      VARCHAR(128) NOT NULL,
    type         VARCHAR(16)  NOT NULL,     
    assigned_to  INT          NULL,
    created_by   INT          NOT NULL,
    created_at   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (assigned_to) REFERENCES users(id),
    FOREIGN KEY (created_by)  REFERENCES users(id)
);

CREATE TABLE notes (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    contact_id  INT      NOT NULL,
    comment     TEXT     NOT NULL,
    created_by  INT      NOT NULL,
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (contact_id) REFERENCES contacts(id),
    FOREIGN KEY (created_by) REFERENCES users(id)
);

-- Default administrator: admin@project2.com / password123
-- The hash below was generated with PHP: password_hash('password123', PASSWORD_DEFAULT)
INSERT INTO users (firstname, lastname, password, email, role)
VALUES ('Admin', 'User', '$2y$10$SKJbKPKlul/hAx5gbfmWaeHCduYGRDDshtkv/WR2/u65/8KDYSBXi', 'admin@project2.com', 'Admin');
