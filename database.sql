-- =====================================================================
--  Firewall Rule Checker - Database Schema
--  Assignment 1 - Junior Network Security Administrator
-- =====================================================================
--  How to use:
--    1. Open phpMyAdmin (http://localhost/phpmyadmin)
--    2. Go to the "Import" tab and choose this file, OR
--    3. Paste this whole script into the SQL tab and click "Go".
-- =====================================================================

CREATE DATABASE IF NOT EXISTS firewall_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci;

USE firewall_db;

-- ---------------------------------------------------------------------
-- Table: firewall_rules  (the predefined allow/block list)
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS firewall_rules;
CREATE TABLE firewall_rules (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    port_number   INT NOT NULL,
    service_name  VARCHAR(50) NOT NULL,
    action        ENUM('ALLOW','BLOCK') NOT NULL,
    UNIQUE KEY uq_port (port_number)
);

-- Predefined firewall rules from the assignment
INSERT INTO firewall_rules (port_number, service_name, action) VALUES
    (20,  'FTP Data',    'ALLOW'),
    (21,  'FTP Control', 'ALLOW'),
    (22,  'SSH',         'ALLOW'),
    (25,  'SMTP',        'ALLOW'),
    (53,  'DNS',         'ALLOW'),
    (80,  'HTTP',        'ALLOW'),
    (110, 'POP3',        'ALLOW'),
    (143, 'IMAP',        'ALLOW'),
    (443, 'HTTPS',       'ALLOW');

-- ---------------------------------------------------------------------
-- Table: firewall_logs  (records every check performed)
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS firewall_logs;
CREATE TABLE firewall_logs (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    port_number   INT NOT NULL,
    service_name  VARCHAR(50) NOT NULL,
    decision      ENUM('ALLOW','BLOCK') NOT NULL,
    checked_at    DATETIME NOT NULL
);
