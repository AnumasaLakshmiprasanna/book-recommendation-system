-- Database dump for Book Recommendation System
CREATE TABLE IF NOT EXISTS users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100),
 email VARCHAR(100) UNIQUE,
 password VARCHAR(255),
 favorite_genres VARCHAR(255)
);

CREATE TABLE IF NOT EXISTS genres (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100)
);

CREATE TABLE IF NOT EXISTS books (
 id INT AUTO_INCREMENT PRIMARY KEY,
 title VARCHAR(255),
 author VARCHAR(255),
 genre VARCHAR(100),
 description TEXT,
 file_path VARCHAR(255)
);

-- Preloaded genres
INSERT INTO genres (name) VALUES ('Fiction'), ('Science'), ('Mystery'), ('Romance'), ('Fantasy'), ('History'), ('Biography'), ('Technology'), ('Self-help'), ('Poetry');

-- Sample books (3 per genre)
INSERT INTO books (title, author, genre, description) VALUES
('Fictional Tales','P. Kumar','Fiction','Short stories exploring human emotions.'),
('The Lost World','A. Author','Fiction','An adventurous tale of discovery.'),
('Dreams of Dawn','S. Writer','Fiction','A contemporary fiction about hope.'),
('The Science of Everything','John Doe','Science','A clear introduction to many scientific ideas.'),
('Quantum Universe','I. Researcher','Science','Explains quantum mechanics for beginners.'),
('Space Explorers','N. Astro','Science','A journey through space exploration.'),
('The Hidden Truth','Jane Smith','Mystery','A page-turning mystery with unexpected twists.'),
('Whispers in the Dark','D. Noir','Mystery','A detective solves a cold case.'),
('Case of the Vanished Key','L. Sleuth','Mystery','A puzzling short mystery story.'),
('Love in Paris','Amelia Hart','Romance','A warm romantic tale set in Paris.'),
('Endless Love','R. Heart','Romance','A romantic drama across years.'),
('Heartstrings','K. Love','Romance','Short romantic vignettes.'),
('Worlds of Fantasy','K. L. Morgan','Fantasy','An epic fantasy adventure across many realms.'),
('The Dragon''s Curse','F. Mage','Fantasy','A classic dragon tale.'),
('Mystic Realms','P. Sorcerer','Fantasy','Stories of magic and wonder.'),
('History Unveiled','R. K. Sharma','History','A readable walkthrough of major historical events.'),
('The Ancient Empire','H. Scholar','History','History insights from ancient times.'),
('Wars and Wonders','T. Historian','History','An analysis of major wars.'),
('My Life Story','L. Fernandes','Biography','An inspiring life journey.'),
('Journey of a Visionary','V. Leader','Biography','Biography of an innovator.'),
('Against All Odds','B. Survivor','Biography','A story of overcoming challenges.'),
('Tech Tomorrow','A. Gupta','Technology','Explores future tech trends and their impact.'),
('AI Revolution','S. Bot','Technology','How AI is changing the world.'),
('The Digital Mind','M. Code','Technology','Understanding computing trends.'),
('Guide to Self Growth','M. Patel','Self-help','Practical tips for personal development.'),
('Mindset Mastery','E. Coach','Self-help','Strategies for improving mindset.'),
('Power of Focus','D. Sharp','Self-help','Techniques to improve concentration.'),
('Poems of Life','S. Rao','Poetry','A collection of short, touching poems.'),
('Echoes of the Soul','R. Poet','Poetry','Poems about life and reflection.'),
('Whispers of Time','T. Verse','Poetry','A modern poetry collection.');

-- Sample user (demo) - set password to 'password123' using PHP's password_hash
-- After importing, you can create demo user via register page or run below SQL with proper hash
-- INSERT INTO users (name,email,password,favorite_genres) VALUES ('Demo User','user@example.com','<HASH_HERE>','Fiction,Science');
