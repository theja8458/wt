-- Lab Program 8: Oracle Database Table Definitions

CREATE TABLE users (
    User_id VARCHAR2(50) NOT NULL PRIMARY KEY,
    Password VARCHAR2(50) NOT NULL
);

CREATE TABLE book_catalogue (
    book_id NUMBER NOT NULL PRIMARY KEY,
    title VARCHAR2(100) NOT NULL,
    author VARCHAR2(100),
    published_year NUMBER
);

