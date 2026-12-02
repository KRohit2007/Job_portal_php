-- =====================================================================
--  JobCode — MySQL database (PHP + MySQL integration)
--  Import in phpMyAdmin, or open http://localhost/<project>/install/
--  Re-importing resets the data (tables are dropped and recreated).
-- =====================================================================
CREATE DATABASE IF NOT EXISTS jobcode CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE jobcode;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS career_checklist, saved_jobs, coding_submissions, coding_problems,
    event_participants, events, reviews, applications, jobs, companies, profiles, users;
SET FOREIGN_KEY_CHECKS = 1;

-- 1. Users (seeker / employer / admin)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('seeker','employer','admin') DEFAULT 'seeker',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. Seeker profiles (1 : 1 with users)
CREATE TABLE profiles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNIQUE NOT NULL,
    phone VARCHAR(30),
    headline VARCHAR(180),
    location VARCHAR(150),
    skills TEXT,
    education TEXT,
    experience TEXT,
    resume_path VARCHAR(255),
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 3. Companies (owned by an employer account)
CREATE TABLE companies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    name VARCHAR(150) NOT NULL,
    industry VARCHAR(120),
    location VARCHAR(150),
    description TEXT,
    website VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- 4. Jobs
CREATE TABLE jobs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    company_id INT NOT NULL,
    title VARCHAR(180) NOT NULL,
    location VARCHAR(150) NOT NULL,
    job_type VARCHAR(40) NOT NULL,
    min_salary DECIMAL(10,2) DEFAULT 0,
    max_salary DECIMAL(10,2) DEFAULT 0,
    skills TEXT,
    description TEXT,
    status ENUM('active','closed','pending') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE,
    INDEX idx_jobs_status (status, created_at)
) ENGINE=InnoDB;

-- 5. Applications (seeker -> job), status managed by the employer
CREATE TABLE applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    job_id INT NOT NULL,
    cover_note TEXT,
    status ENUM('Applied','Under Review','Shortlisted','Interview','Hired','Rejected') DEFAULT 'Applied',
    applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_application (user_id, job_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (job_id) REFERENCES jobs(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 6. Saved / bookmarked jobs
CREATE TABLE saved_jobs (
    user_id INT NOT NULL,
    job_id INT NOT NULL,
    saved_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id, job_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (job_id) REFERENCES jobs(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 7. Company reviews
CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    company_id INT NOT NULL,
    user_id INT NOT NULL,
    rating TINYINT NOT NULL,
    review TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 8. Events (hackathons, competitions, quizzes)
CREATE TABLE events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(180) NOT NULL,
    event_type VARCHAR(50) NOT NULL,
    description TEXT,
    event_date DATE NOT NULL,
    prize_amount DECIMAL(12,2) DEFAULT 0,
    status ENUM('active','closed') DEFAULT 'active'
) ENGINE=InnoDB;

-- 9. Event participation + leaderboard score
CREATE TABLE event_participants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_id INT NOT NULL,
    user_id INT NOT NULL,
    score INT DEFAULT 0,
    joined_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_participant (event_id, user_id),
    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 10. Coding problems (check_keywords = basic automatic check, separated by |)
CREATE TABLE coding_problems (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(180) NOT NULL,
    description TEXT NOT NULL,
    topic VARCHAR(80),
    difficulty VARCHAR(30),
    example TEXT,
    check_keywords VARCHAR(255)
) ENGINE=InnoDB;

-- 11. Coding submissions
CREATE TABLE coding_submissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    problem_id INT NOT NULL,
    user_id INT NOT NULL,
    language VARCHAR(30) DEFAULT 'PHP',
    code TEXT,
    status VARCHAR(40),
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (problem_id) REFERENCES coding_problems(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 12. Career Toolkit checklist progress (saved per user)
CREATE TABLE career_checklist (
    user_id INT NOT NULL,
    item_key VARCHAR(40) NOT NULL,
    completed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id, item_key),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =====================================================================
--  Demo data
--  admin@jobcode.com / admin123        (admin)
--  hr@technova.com   / employer123     (employer, TechNova)
--  hr@pixelcraft.com / employer123     (employer, PixelCraft)
--  rohit@jobcode.com / seeker123       (job seeker)
-- =====================================================================
INSERT INTO users (id, name, email, password, role) VALUES
(1, 'JobCode Admin', 'admin@jobcode.com', '$2y$10$rx/Aagie7bprsDoxxIoIn.efThop7x7mgaJzAkTgO4WUXlk44TD5.', 'admin'),
(2, 'Priya Nair (TechNova HR)', 'hr@technova.com', '$2y$10$WC9Cvmq/yz8k.ozCc3GCz.G4a.u.DhXPFp.WaD78Ic.TSPKI/8Tc6', 'employer'),
(3, 'Arjun Mehta (PixelCraft HR)', 'hr@pixelcraft.com', '$2y$10$WC9Cvmq/yz8k.ozCc3GCz.G4a.u.DhXPFp.WaD78Ic.TSPKI/8Tc6', 'employer'),
(4, 'K Rohit', 'rohit@jobcode.com', '$2y$10$xl3EK5ZMIRtKjYuuPE4wguCTbO8znVgbZZKkcCv3Lb.q4LubnalRC', 'seeker'),
(5, 'Ananya Sharma', 'ananya@jobcode.com', '$2y$10$xl3EK5ZMIRtKjYuuPE4wguCTbO8znVgbZZKkcCv3Lb.q4LubnalRC', 'seeker'),
(6, 'Vikram Reddy', 'vikram@jobcode.com', '$2y$10$xl3EK5ZMIRtKjYuuPE4wguCTbO8znVgbZZKkcCv3Lb.q4LubnalRC', 'seeker'),
(7, 'Sneha Patel', 'sneha@jobcode.com', '$2y$10$xl3EK5ZMIRtKjYuuPE4wguCTbO8znVgbZZKkcCv3Lb.q4LubnalRC', 'seeker');

INSERT INTO profiles (user_id, phone, headline, location, skills, education, experience) VALUES
(4, '+91 98765 43210', 'B.Tech CSE Student | PHP & MySQL Developer', 'Visakhapatnam, Andhra Pradesh', 'PHP, MySQL, HTML, CSS, JavaScript', 'B.Tech Computer Science, GITAM University (2024–2028)', 'Built JobCode, a PHP + MySQL career platform. Participated in college coding contests.'),
(5, '+91 91234 56780', 'Data Science Enthusiast | Python, SQL', 'Hyderabad, Telangana', 'Python, SQL, Excel, Power BI', 'B.Sc Data Science (2023–2026)', 'Internship project on sales dashboards.'),
(6, '+91 99887 76655', 'Full Stack Learner | React, Node, PHP', 'Bengaluru, Karnataka', 'JavaScript, React, Node.js, PHP', 'B.Tech IT (2022–2026)', 'Freelance websites for local businesses.'),
(7, '', 'UI/UX Designer in training', 'Vijayawada, Andhra Pradesh', 'Figma, UI Design, HTML, CSS', 'B.Des Interaction Design (2023–2027)', '');

INSERT INTO companies (id, user_id, name, industry, location, description, website) VALUES
(1, 2, 'TechNova', 'Software & Cloud', 'Bengaluru', 'Technology company working on web applications, cloud products and digital services.', 'https://example.com'),
(2, 3, 'PixelCraft', 'Design & Product', 'Hyderabad', 'Design and product development company focused on modern digital experiences.', 'https://example.com'),
(3, NULL, 'DataBridge Analytics', 'Data & AI', 'Remote', 'Analytics consultancy helping companies make decisions with data.', 'https://example.com');

INSERT INTO jobs (id, company_id, title, location, job_type, min_salary, max_salary, skills, description, status, created_at) VALUES
(1, 1, 'Full Stack PHP Developer', 'Bengaluru / Hybrid', 'Full-time', 6, 10, 'PHP, MySQL, HTML, CSS, JavaScript', 'Develop and maintain web applications using PHP and MySQL. Work with the product team on new features.', 'active', DATE_SUB(NOW(), INTERVAL 1 DAY)),
(2, 3, 'Data Analyst Intern', 'Remote', 'Internship', 3, 5, 'SQL, Excel, Python', 'Assist the analytics team with reports, dashboards and data preparation.', 'active', DATE_SUB(NOW(), INTERVAL 3 DAY)),
(3, 2, 'UI/UX Designer', 'Hyderabad / Onsite', 'Full-time', 5, 9, 'Figma, UI Design, UX Research', 'Design user-friendly interfaces and collaborate with developers.', 'active', DATE_SUB(NOW(), INTERVAL 6 DAY)),
(4, 1, 'PHP Developer Intern', 'Vijayawada', 'Internship', 2, 4, 'PHP, MySQL, JavaScript', 'Work with the development team on practical web development tasks.', 'active', DATE_SUB(NOW(), INTERVAL 10 DAY)),
(5, 2, 'Frontend Developer', 'Hyderabad / Hybrid', 'Full-time', 5, 8, 'HTML, CSS, JavaScript, React', 'Build responsive interfaces from Figma designs and improve page performance.', 'active', DATE_SUB(NOW(), INTERVAL 14 DAY)),
(6, 3, 'Junior Data Engineer', 'Remote', 'Full-time', 6, 11, 'SQL, Python, ETL', 'Build and maintain data pipelines and reporting tables.', 'active', DATE_SUB(NOW(), INTERVAL 20 DAY)),
(7, 1, 'QA Tester (Part-time)', 'Bengaluru / Remote', 'Part-time', 2, 3, 'Manual Testing, SQL, Bug Reporting', 'Test new releases of web applications and report issues clearly.', 'active', DATE_SUB(NOW(), INTERVAL 35 DAY)),
(8, 1, 'Cloud Support Associate', 'Bengaluru', 'Full-time', 4, 6, 'Linux, Networking, AWS', 'Support customers with cloud hosting issues.', 'closed', DATE_SUB(NOW(), INTERVAL 60 DAY));

INSERT INTO applications (user_id, job_id, cover_note, status, applied_at) VALUES
(4, 1, 'I built JobCode with PHP and MySQL and would love to work on real products.', 'Shortlisted', DATE_SUB(NOW(), INTERVAL 1 DAY)),
(4, 4, 'Interested in learning from the TechNova team.', 'Under Review', DATE_SUB(NOW(), INTERVAL 5 DAY)),
(5, 2, 'Strong in SQL and Excel dashboards.', 'Interview', DATE_SUB(NOW(), INTERVAL 2 DAY)),
(6, 1, 'Full stack experience with PHP and Node.', 'Applied', DATE_SUB(NOW(), INTERVAL 1 DAY)),
(7, 3, 'Portfolio available on request.', 'Applied', DATE_SUB(NOW(), INTERVAL 4 DAY)),
(6, 5, 'React projects in my portfolio.', 'Rejected', DATE_SUB(NOW(), INTERVAL 9 DAY));

INSERT INTO saved_jobs (user_id, job_id) VALUES (4, 3), (4, 6);

INSERT INTO reviews (company_id, user_id, rating, review) VALUES
(1, 5, 5, 'Very clear interview process and friendly team. Feedback was shared within a week.'),
(1, 6, 4, 'Good learning culture for freshers. The technical round focused on PHP and SQL basics.'),
(2, 7, 4, 'Design-focused team that values a good portfolio.');

INSERT INTO events (id, title, event_type, description, event_date, prize_amount) VALUES
(1, 'JobCode HackFest', 'Hackathon', 'Build a useful solution for a real-world problem and get noticed by participating employers.', DATE_ADD(CURDATE(), INTERVAL 19 DAY), 50000),
(2, 'CodeSprint Challenge', 'Coding Competition', 'Solve programming problems and compete on the JobCode leaderboard.', DATE_ADD(CURDATE(), INTERVAL 34 DAY), 25000),
(3, 'Tech Career Quiz', 'Quiz', 'A quick technology and aptitude quiz for students and freshers.', DATE_ADD(CURDATE(), INTERVAL 44 DAY), 10000);

INSERT INTO event_participants (event_id, user_id, score) VALUES
(1, 4, 88), (1, 5, 92), (1, 6, 75), (2, 5, 64), (2, 6, 81), (3, 7, 70);

INSERT INTO coding_problems (id, title, description, topic, difficulty, example, check_keywords) VALUES
(1, 'Reverse a String', 'Write a program that reverses the given string without changing the characters.', 'Strings', 'Easy', 'Input: hello\nOutput: olleh', 'strrev|reverse|[::-1]|for|while'),
(2, 'Find Maximum Number', 'Find the largest number in an array of integers.', 'Arrays', 'Easy', 'Input: 4 8 2 9\nOutput: 9', 'max|for|foreach|while|>'),
(3, 'Count Vowels', 'Count the number of vowels present in a given string.', 'Strings', 'Easy', 'Input: JobCode\nOutput: 3', 'aeiou|a,e,i,o,u|vowel|preg_match|count'),
(4, 'Check Palindrome', 'Check whether a given word reads the same forwards and backwards.', 'Strings', 'Medium', 'Input: level\nOutput: true', 'strrev|reverse|[::-1]|==='),
(5, 'FizzBuzz', 'Print numbers 1 to N; print Fizz for multiples of 3, Buzz for 5 and FizzBuzz for both.', 'Loops', 'Easy', 'Input: 5\nOutput: 1 2 Fizz 4 Buzz', '%|Fizz'),
(6, 'Second Largest Element', 'Find the second largest distinct number in an array.', 'Arrays', 'Medium', 'Input: 10 5 20 8\nOutput: 10', 'sort|rsort|max|for|foreach');

INSERT INTO coding_submissions (problem_id, user_id, language, code, status, submitted_at) VALUES
(1, 4, 'PHP', '<?php\n$s = trim(fgets(STDIN));\necho strrev($s);', 'Accepted', DATE_SUB(NOW(), INTERVAL 2 DAY)),
(2, 4, 'PHP', '<?php\n$a = array_map(\'intval\', explode(\' \', trim(fgets(STDIN))));\necho max($a);', 'Accepted', DATE_SUB(NOW(), INTERVAL 1 DAY)),
(3, 4, 'PHP', 'echo 3;', 'Wrong Answer', DATE_SUB(NOW(), INTERVAL 1 DAY)),
(1, 5, 'Python', 's = input()\nprint(s[::-1])', 'Accepted', DATE_SUB(NOW(), INTERVAL 3 DAY)),
(5, 5, 'Python', 'for i in range(1, n+1):\n    print("FizzBuzz" if i % 15 == 0 else i)', 'Accepted', DATE_SUB(NOW(), INTERVAL 2 DAY)),
(2, 5, 'Python', 'print(max(map(int, input().split())))', 'Accepted', DATE_SUB(NOW(), INTERVAL 2 DAY)),
(1, 6, 'JavaScript', 'console.log(s.split("").reverse().join(""));', 'Accepted', DATE_SUB(NOW(), INTERVAL 4 DAY));

INSERT INTO career_checklist (user_id, item_key) VALUES (4, 'profile'), (4, 'resume'), (4, 'projects');
