CREATE DATABASE task_app;

USE task_app;

CREATE TABLE tasks_records (
    id INT(11) NOT NULL AUTO_INCREMENT,
    task_title TEXT DEFAULT NULL,
    task_desc TEXT DEFAULT NULL,
    task_status TEXT DEFAULT NULL,
    PRIMARY KEY (id)
);

INSERT INTO tasks_records (task_title, task_desc, task_status)
VALUES
('Study PHP', 'Study PHP all day long', 'Done'),
('Do Laundry', 'Wash 1 week worth of laundry', 'In Progress'),
('Rest', 'Rest after a week of hell', 'Pending');

