CREATE DATABASE IF NOT EXISTS news_aggregator
    DEFAULT CHARACTER SET utf8mb4
    DEFAULT COLLATE utf8mb4_unicode_ci;

USE news_aggregator;

CREATE USER IF NOT EXISTS 'news_user'@'%' IDENTIFIED BY 'news_password';

GRANT SELECT, INSERT, UPDATE, DELETE ON news_aggregator.* TO 'news_user'@'%';
FLUSH PRIVILEGES;

CREATE TABLE IF NOT EXISTS channels (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    link VARCHAR(1024),
    language VARCHAR(2),
    copyright VARCHAR(1024),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS news (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    channel_id BIGINT UNSIGNED NOT NULL,
    guid VARCHAR(512) NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    link VARCHAR(1024),
    category VARCHAR(100) NOT NULL,
    pub_date DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    UNIQUE KEY uq_guid (guid(191)),
    INDEX idx_pub_date (pub_date DESC),
    INDEX idx_category_pub (category, pub_date DESC),
    CONSTRAINT fk_channel_id FOREIGN KEY (channel_id) REFERENCES channels(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS media_news (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    url VARCHAR(1024) NOT NULL,
    type VARCHAR(1024) NOT NULL,
    news_id BIGINT UNSIGNED NOT NULL,
    CONSTRAINT fk_news_id FOREIGN KEY (news_id) REFERENCES news(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
