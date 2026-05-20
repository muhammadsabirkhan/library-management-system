-- Create Database
CREATE DATABASE IF NOT EXISTS lms_db;
USE lms_db;

-- 1. Category Table
CREATE TABLE category (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL
);

-- 2. Publisher Table
CREATE TABLE publisher (
    publisher_id INT AUTO_INCREMENT PRIMARY KEY,
    publisher_name VARCHAR(150) NOT NULL,
    publication_language VARCHAR(50),
    publication_type VARCHAR(50)
);

-- 3. Location Table
CREATE TABLE location (
    location_id INT AUTO_INCREMENT PRIMARY KEY,
    shelf_no VARCHAR(50) NOT NULL,
    shelf_name VARCHAR(100),
    floor_no INT
);

-- 4. Author Table
CREATE TABLE author (
    author_id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL
);

-- 5. Book Table
CREATE TABLE book (
    book_id INT AUTO_INCREMENT PRIMARY KEY,
    isbn_code VARCHAR(20) UNIQUE NOT NULL,
    book_title VARCHAR(255) NOT NULL,
    category_id INT,
    publisher_id INT,
    publication_year YEAR,
    book_edition VARCHAR(50),
    copies_total INT DEFAULT 0,
    copies_available INT DEFAULT 0,
    location_id INT,
    FOREIGN KEY (category_id) REFERENCES category(category_id) ON DELETE SET NULL,
    FOREIGN KEY (publisher_id) REFERENCES publisher(publisher_id) ON DELETE SET NULL,
    FOREIGN KEY (location_id) REFERENCES location(location_id) ON DELETE SET NULL
);

-- 6. Book_Author Mapping Table
CREATE TABLE book_author (
    book_id INT,
    author_id INT,
    PRIMARY KEY (book_id, author_id),
    FOREIGN KEY (book_id) REFERENCES book(book_id) ON DELETE CASCADE,
    FOREIGN KEY (author_id) REFERENCES author(author_id) ON DELETE CASCADE
);

-- 7. Member_Status Table
CREATE TABLE member_status (
    active_status_id INT AUTO_INCREMENT PRIMARY KEY,
    account_type VARCHAR(50) NOT NULL,
    account_status ENUM('Active', 'Inactive', 'Suspended', 'Expired') DEFAULT 'Active',
    membership_start_date DATE NOT NULL,
    membership_end_date DATE NOT NULL
);

-- 8. Member Table
CREATE TABLE member (
    member_id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    city VARCHAR(100),
    mobile_no VARCHAR(20),
    email_id VARCHAR(150) UNIQUE,
    date_of_birth DATE,
    active_status_id INT,
    FOREIGN KEY (active_status_id) REFERENCES member_status(active_status_id) ON DELETE SET NULL
);

-- 9. Library Staff Table (Added username & password_hash for Auth)
CREATE TABLE library_staff (
    issued_by_id INT AUTO_INCREMENT PRIMARY KEY,
    staff_name VARCHAR(150) NOT NULL,
    staff_designation VARCHAR(100),
    username VARCHAR(50) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL
);

-- 10. Book_Issue Table
CREATE TABLE book_issue (
    issue_id INT AUTO_INCREMENT PRIMARY KEY,
    book_id INT,
    member_id INT,
    issue_date DATE NOT NULL,
    return_date DATE NOT NULL,
    issue_status ENUM('Issued', 'Returned', 'Overdue', 'Lost') DEFAULT 'Issued',
    issued_by_id INT,
    FOREIGN KEY (book_id) REFERENCES book(book_id) ON DELETE CASCADE,
    FOREIGN KEY (member_id) REFERENCES member(member_id) ON DELETE CASCADE,
    FOREIGN KEY (issued_by_id) REFERENCES library_staff(issued_by_id) ON DELETE SET NULL
);

-- 11. Book_Request_Status Table
CREATE TABLE book_request_status (
    available_status_id INT AUTO_INCREMENT PRIMARY KEY,
    available_status VARCHAR(50) NOT NULL,
    nearest_available_date DATE
);

-- 12. Book_Request Table
CREATE TABLE book_request (
    request_id INT AUTO_INCREMENT PRIMARY KEY,
    book_id INT,
    member_id INT,
    request_date DATE NOT NULL,
    available_status_id INT,
    FOREIGN KEY (book_id) REFERENCES book(book_id) ON DELETE CASCADE,
    FOREIGN KEY (member_id) REFERENCES member(member_id) ON DELETE CASCADE,
    FOREIGN KEY (available_status_id) REFERENCES book_request_status(available_status_id) ON DELETE SET NULL
);

-- 13. Fine_Due Table
CREATE TABLE fine_due (
    fine_id INT AUTO_INCREMENT PRIMARY KEY,
    member_id INT,
    issue_id INT,
    fine_date DATE NOT NULL,
    fine_total DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (member_id) REFERENCES member(member_id) ON DELETE CASCADE,
    FOREIGN KEY (issue_id) REFERENCES book_issue(issue_id) ON DELETE CASCADE
);

-- 14. Fine_Payment Table
CREATE TABLE fine_payment (
    fine_payment_id INT AUTO_INCREMENT PRIMARY KEY,
    member_id INT,
    payment_date DATE NOT NULL,
    payment_amount DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (member_id) REFERENCES member(member_id) ON DELETE CASCADE
);

-- Insert Default Admin User (Password is 'adminpassword123')
INSERT INTO library_staff (staff_name, staff_designation, username, password_hash) 
VALUES ('Super Admin', 'Head Librarian', 'admin', '$2y$10$eO0V6j4L7XnI0PZc4U8h9.r5Q7xG2aL/u4pT7d7U9F6yZ5N/uD2C6');