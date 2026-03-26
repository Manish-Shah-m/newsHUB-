-- =============================================
-- Article Blog System - Database Schema
-- Database Name: article
-- =============================================

CREATE DATABASE IF NOT EXISTS `article` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `article`;

-- =============================================
-- Table: admins
-- =============================================
CREATE TABLE `admins` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL UNIQUE,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- Table: categories
-- =============================================
CREATE TABLE `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL UNIQUE,
  `description` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- Table: articles
-- =============================================
CREATE TABLE `articles` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL UNIQUE,
  `content` text NOT NULL,
  `excerpt` varchar(500),
  `featured_image` varchar(255),
  `category_id` int(11) NOT NULL,
  `author_id` int(11) NOT NULL,
  `views` int(11) DEFAULT 0,
  `status` enum('draft','published') DEFAULT 'published',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `category_id` (`category_id`),
  KEY `author_id` (`author_id`),
  CONSTRAINT `articles_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  CONSTRAINT `articles_ibfk_2` FOREIGN KEY (`author_id`) REFERENCES `admins` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- Insert Default Admin
-- Email: admin@article.com
-- Password: admin123 (hashed using PASSWORD_DEFAULT)
-- =============================================
INSERT INTO `admins` (`name`, `email`, `password`) VALUES
('Admin User', 'admin@article.com', 'admin123');

-- =============================================
-- Insert Sample Categories
-- =============================================
INSERT INTO `categories` (`name`, `slug`, `description`) VALUES
('Technology', 'technology', 'Latest news and updates from the tech world'),
('Business', 'business', 'Business trends, startups, and market insights'),
('Sports', 'sports', 'Sports news, events, and analysis'),
('Entertainment', 'entertainment', 'Movies, music, and celebrity news'),
('Health', 'health', 'Health tips, medical research, and wellness');

-- =============================================
-- Insert Sample Articles
-- =============================================
INSERT INTO `articles` (`title`, `slug`, `content`, `excerpt`, `featured_image`, `category_id`, `author_id`, `views`, `status`) VALUES
('The Future of Artificial Intelligence in 2024', 'future-of-ai-2024', 
'<p>Artificial Intelligence continues to evolve at an unprecedented pace. In 2024, we are witnessing breakthrough innovations in machine learning, natural language processing, and computer vision.</p><p>Major tech companies are investing billions in AI research, leading to smarter assistants, better automation, and revolutionary applications across industries.</p><p>From healthcare diagnostics to autonomous vehicles, AI is reshaping how we live and work. This article explores the key trends and predictions for AI in the coming years.</p>', 
'Exploring the latest trends and innovations in artificial intelligence technology and its impact on various industries.', 
'ai-future.jpg', 1, 1, 125, 'published'),

('Top 10 Startup Ideas for 2024', 'top-10-startup-ideas-2024', 
'<p>The entrepreneurial landscape is constantly changing. Here are the top 10 startup ideas that show great promise in 2024:</p><p>1. AI-powered personalization tools<br>2. Sustainable fashion platforms<br>3. Remote work collaboration tools<br>4. Health-tech solutions<br>5. EdTech innovations</p><p>Each of these sectors offers unique opportunities for innovative founders looking to make an impact.</p>', 
'Discover the most promising startup opportunities and business ideas for aspiring entrepreneurs in 2024.', 
'startup-ideas.jpg', 2, 1, 89, 'published'),

('Olympic Games 2024: What to Expect', 'olympic-games-2024', 
'<p>The upcoming Olympic Games promise to be one of the most exciting sporting events of the decade. Athletes from around the world are preparing to compete at the highest level.</p><p>New sports have been added to the roster, and records are expected to be broken. This comprehensive guide covers everything you need to know about the games.</p>', 
'A comprehensive preview of the upcoming Olympic Games including key events, athletes to watch, and predictions.', 
'olympics-2024.jpg', 3, 1, 234, 'published'),

('The Rise of Streaming Services', 'rise-of-streaming-services', 
'<p>The entertainment industry has undergone a massive transformation with the rise of streaming platforms. Netflix, Disney+, Amazon Prime, and others have changed how we consume content.</p><p>Traditional cable TV is declining while on-demand streaming continues to grow. This shift has implications for content creators, distributors, and consumers alike.</p>', 
'How streaming platforms are revolutionizing the entertainment industry and changing viewer habits worldwide.', 
'streaming.jpg', 4, 1, 156, 'published'),

('10 Simple Ways to Improve Your Mental Health', 'improve-mental-health', 
'<p>Mental health is just as important as physical health. Here are 10 evidence-based strategies to boost your mental wellbeing:</p><p>1. Practice mindfulness meditation<br>2. Maintain regular exercise<br>3. Get adequate sleep<br>4. Connect with loved ones<br>5. Limit social media use</p><p>Implementing these simple habits can lead to significant improvements in your overall mental health and quality of life.</p>', 
'Evidence-based tips and strategies for maintaining good mental health and emotional wellbeing in daily life.', 
'mental-health.jpg', 5, 1, 198, 'published');

-- =============================================
-- End of Schema
-- =============================================