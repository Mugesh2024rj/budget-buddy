-- Budget Buddy Database Schema
-- Run this file once to set up the database

CREATE DATABASE IF NOT EXISTS baetdb;
USE baetdb;

CREATE TABLE IF NOT EXISTS login_info (
    id        INT AUTO_INCREMENT PRIMARY KEY,
    username  VARCHAR(100) UNIQUE NOT NULL,
    firstname VARCHAR(100),
    lastname  VARCHAR(100),
    email     VARCHAR(150) UNIQUE,
    password  VARCHAR(255) NOT NULL,
    role      ENUM('admin','user') DEFAULT 'user'
);

CREATE TABLE IF NOT EXISTS category_list (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    category    VARCHAR(100) UNIQUE NOT NULL,
    description TEXT,
    status      TINYINT(1) DEFAULT 1,
    datecreated DATE
);

CREATE TABLE IF NOT EXISTS budget_management (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    category    VARCHAR(100),
    description TEXT,
    amount      DECIMAL(15,2),
    username    VARCHAR(100),
    datecreated DATE
);

CREATE TABLE IF NOT EXISTS expense_management (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    category    VARCHAR(100),
    description TEXT,
    amount      DECIMAL(15,2),
    username    VARCHAR(100),
    datecreated DATETIME
);

CREATE TABLE IF NOT EXISTS income_split_templates (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    admin_username VARCHAR(100),
    template_name  VARCHAR(150),
    category_name  VARCHAR(100),
    percentage     DECIMAL(5,2),
    created_at     DATETIME DEFAULT CURRENT_TIMESTAMP
);
