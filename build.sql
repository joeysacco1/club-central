

SET  FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS user_interests;
DROP TABLE IF EXISTS interests;
DROP TABLE IF EXISTS membership;
DROP TABLE IF EXISTS calendar;
DROP TABLE IF EXISTS rsvp;
DROP TABLE IF EXISTS event;
DROP TABLE IF EXISTS club_applications;
DROP TABLE IF EXISTS clubs;
DROP TABLE IF EXISTS users;

SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
    users_id INT  AUTO_INCREMENT PRIMARY KEY,
    users_name VARCHAR(100) NOT NULL,
    users_email VARCHAR(200) NOT NULL UNIQUE,
    users_password VARCHAR(255) NOT NULL

);

CREATE TABLE interests  (
    interests_id INT  AUTO_INCREMENT PRIMARY KEY,
    interest_names VARCHAR(50) NOT NULL

);
--changed original ERD to handle user interests in seperate table 
CREATE TABLE user_interests (
    userinterests_id INT AUTO_INCREMENT PRIMARY KEY,
    users_id INT NOT NULL, 
    interests_id INT NOT NULL, 
    FOREIGN KEY (users_id) REFERENCES users(users_id), 
    FOREIGN KEY (interests_id) REFERENCES interests(interests_id)
);

CREATE TABLE clubs (
    club_id INT PRIMARY KEY AUTO_INCREMENT,
    club_name VARCHAR(30),
    description VARCHAR(250),
    club_email VARCHAR(50) UNIQUE,
    club_password VARCHAR(255) NOT NULL,
    club_phone VARCHAR(20) NOT NULL,
    club_president VARCHAR(25),
    club_category VARCHAR(25)
);

CREATE TABLE event (
    event_id INT PRIMARY KEY AUTO_INCREMENT,
    club_id INT NOT NULL,
    event_name VARCHAR(100),
    event_description VARCHAR(250),
    event_date DATE,
    event_location varchar(20),
    FOREIGN KEY (club_id) REFERENCES clubs(club_id) ON DELETE CASCADE
);

CREATE TABLE rsvp (
    rsvp_id INT PRIMARY KEY AUTO_INCREMENT,
    event_id INT NOT NULL,
    users_id INT NOT NULL,
    rsvp_status VARCHAR(50) NOT NULL,
    FOREIGN KEY (event_id) REFERENCES event(event_id) ON DELETE CASCADE,
    FOREIGN KEY (users_id) REFERENCES users(users_id) ON DELETE CASCADE
);

CREATE TABLE calendar (
    calendar_id INT PRIMARY KEY AUTO_INCREMENT,
    event_id INT NOT NULL,
    event_datetime DATETIME NOT NULL,
    FOREIGN KEY (event_id) REFERENCES event(event_id) ON DELETE CASCADE
);

CREATE TABLE membership (
    membership_id INT AUTO_INCREMENT PRIMARY KEY,
    membership_status VARCHAR(50) NOT NULL,
    membership_start DATE NOT NULL,
    membership_end DATE,
    users_id INT NOT NULL,
    FOREIGN KEY (users_id) REFERENCES users(users_id)
);

CREATE TABLE club_applications (
    application_id INT AUTO_INCREMENT PRIMARY KEY,
    users_id INT NOT NULL,
    club_id INT NOT NULL,
    application_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    application_status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    FOREIGN KEY (users_id) REFERENCES users(users_id) ON DELETE CASCADE,
    FOREIGN KEY (club_id) REFERENCES clubs(club_id) ON DELETE CASCADE
);

CREATE TABLE favoriteclubs (
    users_id INT NOT NULL,
    club_id INT NOT NULL,
    club_name VARCHAR(30),
    description VARCHAR(250),
    club_email VARCHAR(50) UNIQUE,
    club_phone VARCHAR(20) NOT NULL,
    club_president VARCHAR(25),
    club_category VARCHAR(25),
    FOREIGN KEY (users_id) REFERENCES users(users_id) ON DELETE CASCADE,
    FOREIGN KEY (club_id) REFERENCES clubs(club_id) ON DELETE CASCADE,
    FOREIGN KEY (club_name) REFERENCES clubs(club_name) ON DELETE CASCADE,
    FOREIGN KEY (description) REFERENCES clubs(description) ON DELETE CASCADE,
    FOREIGN KEY (club_email) REFERENCES clubs(club_email) ON DELETE CASCADE,
    FOREIGN KEY (club_phone) REFERENCES clubs(club_phone) ON DELETE CASCADE,
    FOREIGN KEY (club_president) REFERENCES clubs(club_president) ON DELETE CASCADE,
    FOREIGN KEY (club_category) REFERENCES clubs(club_category) ON DELETE CASCADE
);

-- Example data created using generative AI in the users table 
INSERT INTO users (users_name, users_email, users_password)
Values ('John Doe', 'johndoe@example.com', 'password123'),
('Jane Smith', 'janesmith@example.com', 'qwerty456'),
('Mike Johnson', 'mikejohnson@example.com', 'abc123xyz'),
('Emily Davis', 'emilydavis@example.com', 'securepass789'),
('Chris Brown', 'chrisbrown@example.com', 'passw0rd!'),
('Sarah Wilson', 'sarahwilson@example.com', 'mypassword123'),
('David Lee', 'davidlee@example.com', 'hunter2'),
('Laura Taylor', 'laurataylor@example.com', 'letmein321'),
('Daniel Garcia', 'danielgarcia@example.com', 'password@123'),
('Sophia Martinez', 'sophiamartinez@example.com', 'welcome2025');

INSERT INTO membership (users_id, membership_status, membership_start, membership_end)
VALUES (1,'Active', '2025-01-01', '2026-01-01'),
(2,'Inactive', '2024-05-15', '2024-11-15'),
(3,'Pending', '2025-03-01', NULL),
(4,'Active', '2025-06-01', '2026-06-01'),
(5,'Expired', '2023-01-01', '2023-12-31'),
(6,'Active', '2024-07-01', '2025-07-01'),
(7,'Inactive', '2023-08-15', '2024-02-15'),
(8,'Pending', '2025-02-01', NULL),
(9,'Expired', '2022-05-01', '2022-12-31'),
(10,'Active', '2024-12-01', '2025-12-01'),
(6,'Inactive', '2024-03-01', '2024-09-01'),
(4,'Active', '2025-10-01', '2026-10-01'),
(3,'Expired', '2023-10-01', '2024-10-01'),
(8,'Pending', '2025-07-01', NULL),
(2,'Active', '2025-04-01', '2026-04-01');



-- interests subject to change as we add more clubs 
INSERT INTO interests (interest_names)
Values('Sports'),
('Outdoors'),
('Academic'),
('Recreational'),
('Fitness'),
('Technology'),
('Art'),
('Music'),
('Drama'),
('Gaming');

INSERT INTO user_interests (users_id, interests_id)
Values (1, 2), (1, 5), (1, 7), (1, 3),
(2, 1), (2, 4), (2, 7),
(3, 3), (3, 6), (3, 9), (3, 4),
(4, 8), (4, 2),(4, 6),
(5, 2), (5, 10),(5, 9),
(6, 1), (6, 6), (6, 8),(6, 10),
(7, 5), (7, 3),(7, 1),(7, 8),
(8, 7), (8, 9), (8, 10),(8, 5),
(9, 2), (9, 4), (9, 6),(9, 3),
(10, 1), (10, 5), (10, 8),(10, 6), (10, 9);

INSERT INTO clubs (club_name, description, club_email, club_password, club_phone, club_president, club_category) 
VALUES ("Ski Club", "A club for those who love to ski.", "Skiclub@iu.edu",'password123', "6304885757", "John Smith", "Sports"),
("Chess Club", "A club for those who love to play chess.", "Chessclub@iu.edu",'password123', "6304995858", "Samantha Jones", "Academic"),
("Boxing Club", "A club for those who love to box.", "Boxingclub@iu.edu",'password123', "6305005959", "George Smith", "Fitness"),
("Guitar Club", "A club for those who love to play the guitar.", "Guitarclub@iu.edu",'password123', "6305116000", "Paul Harold", "Music"),
("Lifting Club", "A club for those who love to lift.", "Liftingclub@iu.edu",'password123', "6305126050", "Arnold Piazza", "Fitness"),
("Math Club", "A club for those who love math.", "Mathclub@iu.edu", "6305226250",'password123', "Emma Hurts", "Academic"),
("Golf Club", "A club for those who love to golf.", "Golfclub@iu.edu", "6305556757",'password123', "Jack Woods", "Sports"),
("Cooking Club", "A club for those who love to cook.", "Cookingclub@iu.edu",'password123', "6306007000", "Andrew Ramsey", "Recreational"),
("Art Club", "A club for those who love art.", "Artclub@iu.edu",'password123', "6307508000", "Sarah Lisa", "Art"),
("Football Club", "A club for those who love football.", "Footballclub@iu.edu",'password123', "6305126111", "Ben Johnson", "Sports");

INSERT INTO event (club_id,event_name, event_description, event_date, event_location)
VALUES (1,"Ski Club Recruitment", "Come learn more about what Ski Club offers.", '2025-03-26', "IMU"),
(2,"Chess Club Recruitment", "Come learn more about what Chess Club offers.", '2025-03-10', "Ballantine"),
(3,"Boxing Club Recruitment", "Come learn more about what Boxing Club offers.", '2025-03-14', "SRSC"),
(4,"Guitar Club Recruitment", "Come learn more about what Guitar Club offers.", '2025-04-06', "Jacobs"),
(5,"Lifting Club Recruitment", "Come learn more about what Lifting Club offers.", '2025-03-07', "SRSC"),
(6,"Math Club Recruitment", "Come learn more about what Math Club offers.", '2025-04-18', "Ballantine"),
(7,"Golf Club Recruitment", "Come learn more about what Golf Club offers.", '2025-03-29', "Fieldhouse"),
(8,"Cooking Club Recruitment", "Come learn more about what Cooking Club offers.", '2025-03-04', "Ballantine"),
(9,"Art Club Recruitment", "Come learn more about what Art Club offers.", '2025-03-18', "IMU"),
(10,"Football Club Recruitment", "Come learn more about what Football Club offers.", '2025-04-07', "IMU");

INSERT INTO rsvp (event_id, users_id, rsvp_status)
VALUES 
(1, 1, 'Attending'), 
(1, 2, 'Not Attending'), 
(2, 3, 'Attending'), 
(3, 4, 'Interested'),
(4, 5, 'Attending'), 
(5, 6, 'Not Attending'), 
(6, 7, 'Attending'), 
(7, 8, 'Interested'),
(8, 9, 'Attending'), 
(9, 10, 'Not Attending');

INSERT INTO calendar (event_id, event_datetime)
VALUES 
(1, '2025-03-26 10:00:00'), 
(2, '2025-03-10 14:00:00'), 
(3, '2025-03-14 16:00:00'), 
(4, '2025-04-06 18:00:00'),
(5, '2025-03-07 12:00:00'), 
(6, '2025-04-18 15:00:00'), 
(7, '2025-03-29 13:00:00'), 
(8, '2025-03-04 11:00:00'),
(9, '2025-03-18 17:00:00'), 
(10, '2025-04-07 09:00:00');


  



