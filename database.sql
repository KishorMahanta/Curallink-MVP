-- CuraLink Database Schema
CREATE DATABASE IF NOT EXISTS curalink_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE curalink_db;

-- Patients Table
CREATE TABLE IF NOT EXISTS patients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    phone VARCHAR(20),
    date_of_birth DATE,
    medical_condition TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Researchers Table
CREATE TABLE IF NOT EXISTS researchers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    institution VARCHAR(255),
    specialization VARCHAR(255),
    bio TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Clinical Trials Table
CREATE TABLE IF NOT EXISTS clinical_trials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    status ENUM('recruiting', 'active', 'completed') DEFAULT 'recruiting',
    start_date DATE,
    end_date DATE,
    location VARCHAR(255),
    researcher_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (researcher_id) REFERENCES researchers(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Publications Table
CREATE TABLE IF NOT EXISTS publications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    authors TEXT,
    abstract TEXT,
    publication_date DATE,
    journal VARCHAR(255),
    doi VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Experts Table
CREATE TABLE IF NOT EXISTS experts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    title VARCHAR(255),
    specialization VARCHAR(255),
    institution VARCHAR(255),
    bio TEXT,
    image_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Forum Topics Table
CREATE TABLE IF NOT EXISTS forum_topics (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT,
    author_name VARCHAR(255),
    author_type ENUM('patient', 'researcher') DEFAULT 'patient',
    replies_count INT DEFAULT 0,
    views_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Favorites Table
CREATE TABLE IF NOT EXISTS favorites (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_type ENUM('patient', 'researcher') NOT NULL,
    user_id INT NOT NULL,
    item_type ENUM('trial', 'publication', 'expert', 'forum') NOT NULL,
    item_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_favorite (user_type, user_id, item_type, item_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert Sample Data
INSERT INTO experts (name, title, specialization, institution, bio, image_url) VALUES
('Dr. Sarah Johnson', 'Chief Medical Officer', 'Oncology', 'Johns Hopkins Hospital', 'Leading cancer research specialist with 20+ years of experience.', 'https://via.placeholder.com/200'),
('Dr. Michael Chen', 'Research Director', 'Cardiology', 'Mayo Clinic', 'Expert in cardiovascular disease and clinical trials.', 'https://via.placeholder.com/200'),
('Dr. Emily Williams', 'Professor', 'Neurology', 'Stanford Medical Center', 'Pioneering work in neurological disorders and treatments.', 'https://via.placeholder.com/200'),
('Dr. Robert Davis', 'Senior Researcher', 'Immunology', 'Cleveland Clinic', 'Specializing in autoimmune diseases and immunotherapy.', 'https://via.placeholder.com/200');

INSERT INTO publications (title, authors, abstract, publication_date, journal, doi) VALUES
('Breakthrough in Cancer Immunotherapy', 'Johnson S., Chen M.', 'This study presents novel findings in cancer immunotherapy approaches that show promising results in Phase II trials.', '2024-11-01', 'Nature Medicine', '10.1038/nm.2024.001'),
('Cardiovascular Health in Modern Society', 'Chen M., Williams E.', 'Comprehensive analysis of cardiovascular disease trends and prevention strategies in contemporary populations.', '2024-10-15', 'The Lancet', '10.1016/lancet.2024.002'),
('Neurological Pathways in Alzheimer\'s', 'Williams E., Davis R.', 'Exploration of neurological mechanisms underlying Alzheimer\'s disease progression.', '2024-09-20', 'JAMA Neurology', '10.1001/jama.2024.003');

INSERT INTO clinical_trials (title, description, status, start_date, end_date, location, researcher_id) VALUES
('Phase III Cancer Treatment Study', 'Advanced clinical trial testing new cancer treatment methodologies with improved patient outcomes.', 'recruiting', '2024-12-01', '2026-12-01', 'Johns Hopkins Hospital, Baltimore, MD', NULL),
('Cardiovascular Prevention Program', 'Large-scale study examining cardiovascular disease prevention through lifestyle interventions.', 'active', '2024-01-15', '2025-12-31', 'Mayo Clinic, Rochester, MN', NULL),
('Neurological Disease Research', 'Investigation of novel treatments for progressive neurological conditions.', 'recruiting', '2024-11-01', '2026-06-30', 'Stanford Medical Center, Stanford, CA', NULL);

INSERT INTO forum_topics (title, content, author_name, author_type, replies_count, views_count) VALUES
('Tips for Managing Treatment Side Effects', 'I wanted to share some strategies that have helped me manage side effects during my treatment journey...', 'Anonymous Patient', 'patient', 12, 245),
('Latest Research in Immunotherapy', 'Discussing the recent breakthroughs in immunotherapy and their potential applications...', 'Dr. Research', 'researcher', 8, 189),
('Support Group - Finding Hope', 'A space to share experiences and find support during difficult times...', 'Community Member', 'patient', 25, 412);