-- Employee Time Tracking System - SQLite Schema
-- NO COMPLEX RELATIONS, KISS PRINCIPLE

PRAGMA foreign_keys = ON;

-- Users: both employees and admins
CREATE TABLE users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    email TEXT UNIQUE NOT NULL,
    password TEXT NOT NULL,
    name TEXT NOT NULL,
    role TEXT DEFAULT 'employee', -- employee / admin
    created_at TEXT DEFAULT CURRENT_TIMESTAMP
);

-- Time Entries: clock in / clock out
CREATE TABLE time_entries (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    clock_in TEXT NOT NULL,
    clock_out TEXT,
    total_seconds INTEGER DEFAULT 0,
    status TEXT DEFAULT 'active', -- active / completed
    FOREIGN KEY(user_id) REFERENCES users(id)
);

-- Breaks
CREATE TABLE breaks (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    time_entry_id INTEGER NOT NULL,
    start_time TEXT NOT NULL,
    end_time TEXT,
    total_seconds INTEGER DEFAULT 0,
    FOREIGN KEY(time_entry_id) REFERENCES time_entries(id)
);

-- Projects
CREATE TABLE projects (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    description TEXT
);

-- Project time logs
CREATE TABLE project_logs (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    project_id INTEGER NOT NULL,
    start_time TEXT NOT NULL,
    end_time TEXT,
    total_seconds INTEGER DEFAULT 0,
    FOREIGN KEY(user_id) REFERENCES users(id),
    FOREIGN KEY(project_id) REFERENCES projects(id)
);

-- Absence requests
CREATE TABLE absences (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    date TEXT NOT NULL,
    reason TEXT,
    status TEXT DEFAULT 'pending', -- pending / approved / rejected
    created_at TEXT DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY(user_id) REFERENCES users(id)
);

-- Incidents / correction requests
CREATE TABLE incidents (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    date TEXT NOT NULL,
    description TEXT NOT NULL,
    status TEXT DEFAULT 'pending', -- pending / approved / rejected
    created_at TEXT DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY(user_id) REFERENCES users(id)
);

-- Default admin user (password: admin123)
INSERT INTO users (email, password, name, role) 
VALUES ('admin@example.com', '$2y$10$tir43PfMR2JXQgIN3UHKuu9owugKPwMLkvbBAmv7yEK8ibhcd/9qu', 'Admin User', 'admin');

-- Default test employee (password: test123)
INSERT INTO users (email, password, name, role) 
VALUES ('employee@example.com', '$2y$10$HfWNRvVVR/Equ2tMNHVHj.MjsfmNutukQbnGxTF68NeQDjN56B.lq', 'Test Employee', 'employee');

-- Schedule per employee (simple fixed schedule)
CREATE TABLE IF NOT EXISTS schedules (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL UNIQUE,
    start_time TEXT NOT NULL DEFAULT '09:00',
    end_time TEXT NOT NULL DEFAULT '17:00',
    FOREIGN KEY(user_id) REFERENCES users(id)
);

-- Project assignments: which users can log time to which project
CREATE TABLE IF NOT EXISTS project_assignments (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    project_id INTEGER NOT NULL,
    FOREIGN KEY(user_id) REFERENCES users(id),
    FOREIGN KEY(project_id) REFERENCES projects(id)
);

-- Add schedule columns to users table
ALTER TABLE users ADD COLUMN schedule_start TEXT DEFAULT '09:00';
ALTER TABLE users ADD COLUMN schedule_end TEXT DEFAULT '17:00';

-- Demo projects
INSERT INTO projects (name, description) VALUES ('General Work', 'General working hours');
INSERT INTO projects (name, description) VALUES ('Development', 'Software development tasks');
INSERT INTO projects (name, description) VALUES ('Meeting', 'Meetings and calls');

-- Assign all projects to test user (employee@example.com)
INSERT INTO project_assignments (user_id, project_id) VALUES (2, 1);
INSERT INTO project_assignments (user_id, project_id) VALUES (2, 2);
INSERT INTO project_assignments (user_id, project_id) VALUES (2, 3);
