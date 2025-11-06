CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE,
    password VARCHAR(255)
);

INSERT INTO users (username, password) VALUES
('admin', '$2y$10$HSc3XyeWbJdN5LOIxoXahOXAWip3wECSAg5ZHz9FPxFxOpZzLwBGW'); -- password = admin123
