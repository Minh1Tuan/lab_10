-- Week 10: create the database, the user table and the first record
CREATE DATABASE IF NOT EXISTS week10;
USE week10;

CREATE TABLE IF NOT EXISTS user (
    username VARCHAR(50)  NOT NULL PRIMARY KEY,
    password VARCHAR(255) NOT NULL,
    email    VARCHAR(100) NOT NULL
);

INSERT INTO user (username, password, email)
VALUES ('Tuan', '105943126', 'i_love_web_development@swinburne.com');
