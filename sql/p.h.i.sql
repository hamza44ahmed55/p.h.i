-- Schema for the p.h.i login.
-- Import this file, then add users with hashed passwords (see the bottom).

CREATE DATABASE IF NOT EXISTS hamza;
USE hamza;

CREATE TABLE IF NOT EXISTS Users (
    UserID INT AUTO_INCREMENT PRIMARY KEY,
    Username VARCHAR(50) NOT NULL,
    Email VARCHAR(100) NOT NULL,
    Password VARCHAR(255) NOT NULL
);

-- To add a user, generate the hash first:
--   php -r "echo password_hash('THE_PASSWORD', PASSWORD_DEFAULT), PHP_EOL;"
-- then paste it where <hash> is:
-- INSERT INTO Users (Username, Email, Password)
-- VALUES ('name', 'mail@example.com', '<hash>');
--
-- Rows created before this change hold plain passwords. Re-hash each one the
-- same way and update its Password column.
