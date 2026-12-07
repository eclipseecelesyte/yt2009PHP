CREATE DATABASE IF NOT EXISTS yt2009 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE yt2009;

CREATE TABLE IF NOT EXISTS users(
 id INT AUTO_INCREMENT PRIMARY KEY,
 username VARCHAR(50) NOT NULL UNIQUE,
 email VARCHAR(255) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 avatar VARCHAR(500) DEFAULT NULL,
 bio TEXT,
 channel_name VARCHAR(120) DEFAULT NULL,
 join_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 last_login DATETIME DEFAULT NULL,
 is_active TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS videos(
 id INT AUTO_INCREMENT PRIMARY KEY,
 user_id INT NOT NULL,
 title VARCHAR(255) NOT NULL,
 description TEXT,
 category VARCHAR(100) NOT NULL DEFAULT 'Entertainment',
 tags TEXT,
 file_path VARCHAR(500) NOT NULL,
 thumbnail VARCHAR(500) DEFAULT NULL,
 duration VARCHAR(20) NOT NULL DEFAULT '0:00',
 views INT NOT NULL DEFAULT 0,
 rating_sum DECIMAL(10,2) NOT NULL DEFAULT 0,
 rating_count INT NOT NULL DEFAULT 0,
 created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 is_public TINYINT(1) NOT NULL DEFAULT 1,
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,
 INDEX idx_user(user_id),
 INDEX idx_created(created_at),
 INDEX idx_category(category)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS comments(
 id INT AUTO_INCREMENT PRIMARY KEY,
 video_id INT NOT NULL,
 user_id INT NOT NULL,
 content TEXT NOT NULL,
 created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(video_id) REFERENCES videos(id) ON DELETE CASCADE,
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,
 INDEX idx_video(video_id),
 INDEX idx_created(created_at)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS subscriptions(
 id INT AUTO_INCREMENT PRIMARY KEY,
 subscriber_id INT NOT NULL,
 channel_id INT NOT NULL,
 created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 UNIQUE KEY unique_sub(subscriber_id,channel_id),
 FOREIGN KEY(subscriber_id) REFERENCES users(id) ON DELETE CASCADE,
 FOREIGN KEY(channel_id) REFERENCES users(id) ON DELETE CASCADE,
 INDEX idx_channel(channel_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS favorites(
 id INT AUTO_INCREMENT PRIMARY KEY,
 user_id INT NOT NULL,
 video_id INT NOT NULL,
 created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 UNIQUE KEY unique_fav(user_id,video_id),
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,
 FOREIGN KEY(video_id) REFERENCES videos(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS video_ratings(
 id INT AUTO_INCREMENT PRIMARY KEY,
 video_id INT NOT NULL,
 user_id INT NOT NULL,
 rating DECIMAL(2,1) NOT NULL,
 created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 UNIQUE KEY unique_rating(video_id,user_id),
 FOREIGN KEY(video_id) REFERENCES videos(id) ON DELETE CASCADE,
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT IGNORE INTO users(username,email,password_hash,channel_name,bio)VALUES('demo','demo@local','$2y$10$92IXUNpkjO0rOPT5byMi.Ye14SbE0x0Z1yZ0x0Z1yZ0x0Z1yZ0x0Z','Demo Channel','This is a demo channel for the yt2009 PHP revival.');

INSERT IGNORE INTO videos(user_id,title,description,category,tags,file_path,thumbnail,duration,views,rating_sum,rating_count)VALUES(1,'My first video','Hello world! This is my first upload on yt2009 revival.','Entertainment','hello, first, demo','uploads/sample.mp4','thumbnails/sample.jpg','0:45',1234,450,100),(1,'PHP and MySQL in 2009','Retro web development with PHP and MySQL.','Howto','php, mysql, retro, 2009','uploads/sample2.mp4','thumbnails/sample2.jpg','2:30',567,320,80);
