CREATE DATABASE IF NOT EXISTS roadrules_kz CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE roadrules_kz;
CREATE TABLE users(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(120) NOT NULL,email VARCHAR(190) UNIQUE NOT NULL,password VARCHAR(255) NOT NULL,role ENUM('admin','client') DEFAULT 'client',created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE categories(id INT AUTO_INCREMENT PRIMARY KEY,name_kz VARCHAR(150),name_ru VARCHAR(150),name_en VARCHAR(150),description VARCHAR(255));
CREATE TABLE questions(id INT AUTO_INCREMENT PRIMARY KEY,category_id INT NOT NULL,question_text TEXT NOT NULL,option_a VARCHAR(500) NOT NULL,option_b VARCHAR(500) NOT NULL,option_c VARCHAR(500) NOT NULL,option_d VARCHAR(500),correct_option ENUM('A','B','C','D') NOT NULL,FOREIGN KEY(category_id) REFERENCES categories(id) ON DELETE CASCADE);
CREATE TABLE answers(id INT AUTO_INCREMENT PRIMARY KEY,question_id INT NOT NULL,answer_text VARCHAR(500),is_correct TINYINT DEFAULT 0,FOREIGN KEY(question_id) REFERENCES questions(id) ON DELETE CASCADE);
CREATE TABLE test_results(id INT AUTO_INCREMENT PRIMARY KEY,user_id INT NOT NULL,category_name VARCHAR(150),score INT,total INT,percentage DECIMAL(5,2),created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE);
CREATE TABLE documents(id INT AUTO_INCREMENT PRIMARY KEY,title VARCHAR(180),description VARCHAR(255),file_path VARCHAR(255),created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
INSERT INTO categories(name_kz,name_ru,name_en,description) VALUES
('Жол белгілері','Дорожные знаки','Road signs','Ескерту және тыйым салу белгілері'),
('Қиылыстар','Перекрёстки','Intersections','Қиылыстардан өту'),
('Бағдаршам','Светофор','Traffic lights','Бағдаршам сигналдары'),
('Жылдамдық','Скорость','Speed limits','Жылдамдық режимі'),
('Тоқтау және тұрақ','Остановка и стоянка','Stopping and parking','Тоқтау және тұрақ'),
('Маневр','Маневрирование','Maneuvers','Бұрылу және жолақ ауыстыру');
INSERT INTO questions(category_id,question_text,option_a,option_b,option_c,option_d,correct_option) VALUES
(3,'Бағдаршамның қызыл сигналы нені білдіреді?','Жүруге рұқсат','Қозғалысқа тыйым салынады','Тек оңға бұрылу','Жылдамдықты азайту','B'),
(1,'Ескерту белгілері көбіне қандай пішінде болады?','Үшбұрыш','Дөңгелек','Төртбұрыш','Сегізбұрыш','A'),
(2,'Тең дәрежелі реттелмейтін қиылыста кімге жол беріледі?','Сол жақтан келгенге','Оң жақтан келгенге','Жылдам көлікке','Үлкен көлікке','B'),
(4,'Елді мекен ішінде жалпы белгіленген ең жоғары жылдамдық қандай?','40 км/сағ','50 км/сағ','60 км/сағ','90 км/сағ','C'),
(5,'Жаяу жүргіншілер өткелінде тоқтауға бола ма?','Әрқашан болады','Тек түнде','Тыйым салынады','Авариялық шаммен','C'),
(6,'Бұрылу алдында жүргізуші не істеуі керек?','Бағыт көрсеткішін қосу','Дыбыс сигналын басу','Жылдамдықты арттыру','Фараны өшіру','A');
