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


INSERT INTO clubs (club_name, description, club_email, club_phone, club_president) 
VALUES ("Ski Club", "A club for those who love to ski.", "Skiclub@iu.edu", "6304885757", "John Smith"),
("Chess Club", "A club for those who love to play chess.", "Chessclub@iu.edu", "6304995858", "Samantha Jones"),
("Boxing Club", "A club for those who love to box.", "Boxingclub@iu.edu", "6305005959", "George Smith"),
("Guitar Club", "A club for those who love to play the guitar.", "Guitarclub@iu.edu", "6305116000", "Paul Harold"),
("Lifting Club", "A club for those who love to life.", "Liftingclub@iu.edu", "6305126050", "Arnold Piazza"),
("Math Club", "A club for those who love math.", "Mathclub@iu.edu", "6305226250", "Emma Hurts"),
("Golf Club", "A club for those who love to golf.", "Golfclub@iu.edu", "6305556757", "Jack Woods"),
("Cooking Club", "A club for those who love to cook.", "Cookingclub@iu.edu", "6306007000", "Andrew Ramsey"),
("Art Club", "A club for those who love art.", "Artclub@iu.edu", "6307508000", "Sarah Lisa"),
("Football Club", "A club for those who love footbal.", "Footballclub@iu.edu", "6305126111", "Ben Johnson");

INSERT INTO event (event_name, event_description, event_date, event_location)
VALUES ("Ski Club Recruitment", "Come learn more about what Ski Club offers.", 2025-03-26, "IMU"),
("Chess Club Recruitment", "Come learn more about what Chess Club offers.", 2025-03-10, "Ballantine"),
("Boxing Club Recruitment", "Come learn more about what Boxing Club offers.", 2025-03-14, "SRSC"),
("Guitar Club Recruitment", "Come learn more about what Guitar Club offers.", 2025-04-06, "Jacobs"),
("Lifting Club Recruitment", "Come learn more about what Lifting Club offers.", 2025-03-07, "SRSC"),
("Math Club Recruitment", "Come learn more about what Math Club offers.", 2025-04-18, "Ballantine"),
("Golf Club Recruitment", "Come learn more about what Golf Club offers.", 2025-03-29, "Fieldhouse"),
("Cooking Club Recruitment", "Come learn more about what Cooking Club offers.", 2025-03-04, "Ballantine"),
("Art Club Recruitment", "Come learn more about what Art Club offers.", 2025-03-18, "IMU"),
("Football Club Recruitment", "Come learn more about what Football Club offers.", 2025-04-07, "IMU");




