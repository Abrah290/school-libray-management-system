CREATE DATABASE IF NOT EXISTS school_library_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE school_library_db;

CREATE TABLE IF NOT EXISTS books (
  book_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  author VARCHAR(150) NOT NULL,
  category VARCHAR(80) NOT NULL,
  isbn VARCHAR(30) NOT NULL UNIQUE,
  publication_year SMALLINT UNSIGNED NOT NULL,
  quantity INT UNSIGNED NOT NULL,
  available_copies INT UNSIGNED NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_books_title (title),
  INDEX idx_books_category (category),
  CONSTRAINT chk_books_quantity CHECK (quantity >= 0),
  CONSTRAINT chk_books_available CHECK (available_copies >= 0),
  CONSTRAINT chk_books_available_lte_quantity CHECK (available_copies <= quantity)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS students (
  student_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(150) NOT NULL,
  gender VARCHAR(20) NOT NULL,
  class VARCHAR(30) NOT NULL,
  phone VARCHAR(30) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_students_name (full_name),
  UNIQUE KEY uq_student_identity (full_name, gender, class)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS borrowings (
  borrowing_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  student_id INT UNSIGNED NOT NULL,
  book_id INT UNSIGNED NOT NULL,
  borrow_date DATE NOT NULL,
  due_date DATE NOT NULL,
  return_date DATE NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'Borrowed',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_borrowings_student FOREIGN KEY (student_id)
    REFERENCES students(student_id) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_borrowings_book FOREIGN KEY (book_id)
    REFERENCES books(book_id) ON UPDATE CASCADE ON DELETE RESTRICT,
  INDEX idx_borrowings_status (status),
  INDEX idx_borrowings_due_date (due_date)
) ENGINE=InnoDB;

INSERT INTO books (title, author, category, isbn, publication_year, quantity, available_copies) VALUES
('The River and the Source', 'Margaret A. Ogola', 'Fiction', '9789966468211', 1994, 5, 5),
('Mathematics for Secondary Schools', 'M. O. Onyango', 'Mathematics', '9781234567001', 2018, 8, 7),
('A Complete Biology Course', 'S. M. Njogu', 'Science', '9781234567002', 2020, 6, 5),
('Physics Made Simple', 'Peter O. Awuor', 'Science', '9781234567003', 2019, 5, 4),
('Chemistry Essentials', 'Jane K. Mwangi', 'Science', '9781234567004', 2021, 7, 7),
('Things Fall Apart', 'Chinua Achebe', 'Literature', '9780385474542', 1958, 4, 3),
('The Pearl', 'John Steinbeck', 'Literature', '9780140177370', 1947, 5, 5),
('History of East Africa', 'David K. Mutua', 'History', '9781234567005', 2017, 6, 6),
('Geography Today', 'Ruth N. Kamau', 'Geography', '9781234567006', 2022, 8, 8),
('English Grammar Workbook', 'Ann W. Otieno', 'Languages', '9781234567007', 2016, 10, 9);

INSERT INTO students (full_name, gender, class, phone) VALUES
('Amina Hassan', 'Female', 'Form 6A', '0712345001'),
('Brian Mwangi', 'Male', 'Form 6A', '0712345002'),
('Cynthia Wanjiku', 'Female', 'Form 6B', '0712345003'),
('David Kimani', 'Male', 'Form 6B', '0712345004'),
('Esther Njeri', 'Female', 'Form 6C', '0712345005'),
('Felix Otieno', 'Male', 'Form 6C', '0712345006'),
('Grace Achieng', 'Female', 'Form 5A', '0712345007'),
('Henry Kiptoo', 'Male', 'Form 5B', '0712345008'),
('Irene Muthoni', 'Female', 'Form 5C', '0712345009'),
('James Ouma', 'Male', 'Form 5A', '0712345010');

INSERT INTO borrowings (student_id, book_id, borrow_date, due_date, return_date, status) VALUES
(1, 2, '2026-11-10', '2026-11-24', NULL, 'Borrowed'),
(2, 3, '2026-11-15', '2026-11-29', NULL, 'Borrowed'),
(3, 4, '2026-12-01', '2026-12-15', NULL, 'Borrowed'),
(4, 6, '2026-10-20', '2026-11-03', '2026-11-01', 'Returned'),
(5, 10, '2026-12-10', '2026-12-24', NULL, 'Borrowed');
