-- School Management System - database script (SRS TBD-9)
CREATE DATABASE IF NOT EXISTS school_managment CHARACTER SET utf8mb4;
USE school_managment;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_name VARCHAR(250) NOT NULL,
  email VARCHAR(250) NOT NULL,
  password VARCHAR(250) NOT NULL          -- bcrypt hash (SEC-1)
);

CREATE TABLE IF NOT EXISTS student_info (
  id INT AUTO_INCREMENT PRIMARY KEY,
  first_name VARCHAR(250) NOT NULL,
  last_name VARCHAR(250) NOT NULL,
  email VARCHAR(250) NOT NULL,
  age INT NOT NULL,
  user_id INT NOT NULL                    -- user who added the student (BR-2)
);

CREATE TABLE IF NOT EXISTS teachers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  first_name VARCHAR(250) NOT NULL,
  second_name VARCHAR(250) NOT NULL,
  email VARCHAR(250) NOT NULL
);

CREATE TABLE IF NOT EXISTS classroom (
  id INT AUTO_INCREMENT PRIMARY KEY,
  class_name VARCHAR(250) NOT NULL,
  capacity INT NOT NULL,
  subject VARCHAR(250) NOT NULL
);

-- New in this version: staff (non-teaching and administrative employees)
CREATE TABLE IF NOT EXISTS staff (
  id INT AUTO_INCREMENT PRIMARY KEY,
  first_name VARCHAR(100) NOT NULL,
  last_name VARCHAR(100) NOT NULL,
  email VARCHAR(250) NOT NULL,
  phone VARCHAR(30) NOT NULL DEFAULT '',
  position VARCHAR(120) NOT NULL,
  department VARCHAR(80) NOT NULL,
  hire_date DATE NOT NULL,
  status ENUM('active','on_leave','inactive') NOT NULL DEFAULT 'active'
);
