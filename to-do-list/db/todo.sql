create table tasks(
    task_id int primary key auto_increment,
    task_name varchar(250),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    email varchar(250),
    is_done tinyint default 0,
    reminder_date date null

);