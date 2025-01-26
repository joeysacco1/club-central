CREATE TABLE users (
    users_id INT  AUTO_INCREMENT PRIMARY KEY,
    users_name VARCHAR(100) NOT NULL,
    users_email VARCHAR(200) NOT NULL,
    users_password VARCHAR(20) NOT NULL

);

CREATE TABLE interests  (
    interests_id INT  AUTO_INCREMENT PRIMARY KEY,
    interest_names VARCHAR(20) NOT NULL

);
--changed original ERD to handle user interests in seperate table 
CREATE TABLE user_interests (
    userinterests_id INT AUTO_INCREMENT PRIMARY KeY;
    users_id INT NOT NULL, 
    interests_id INT NOT NULL, 
    FOREIGN KEY (users_id) REFERENCES users(users_id), 
    FOREIGN KEY (interests_id) REFERENCES interests(interests_id)
);

CREATE TABLE clubs (
    club_id INT PRIMARY KEY AUTO_INCREMENT,
    club_name VARCHAR(30),
    description VARCHAR(250),
    club_email VARCHAR(50),
    club_phone VARCHAR(20) NOT NULL,
    club_president VARCHAR(25)
);

CREATE TABLE event (
    event_id INT PRIMARY KEY AUTO_INCREMENT,
    club_id INT FOREIGN KEY REFERENCES clubs(club_id),
    event_name VARCHAR(20),
    event_description VARCHAR(250),
    event_date DATE,
    event_location varchar(20)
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
-- interests subject to change as we add more clubs 
INSERT INTO interests (iterest_names)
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
  



