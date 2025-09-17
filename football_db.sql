CREATE DATABASE IF NOT EXISTS football_db;
USE football_db;

CREATE TABLE IF NOT EXISTS footballers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    country VARCHAR(100),
    club VARCHAR(100),
    goals INT
);

INSERT INTO footballers (name, country, club, goals)
VALUES 
('Lionel Messi', 'Argentina', 'Inter Miami', 820),
('Cristiano Ronaldo', 'Portugal', 'Al-Nassr', 850),
('Kylian Mbappé', 'France', 'PSG', 250);

INSERT INTO footballers (name, country, club, goals)
VALUES
('Erling Haaland', 'Norway', 'Manchester City', 200),
('Neymar Jr', 'Brazil', 'Al-Hilal', 450),
('Harry Kane', 'England', 'Bayern Munich', 320),
('Robert Lewandowski', 'Poland', 'Barcelona', 550),
('Karim Benzema', 'France', 'Al-Ittihad', 430),
('Mohamed Salah', 'Egypt', 'Liverpool', 310),
('Luka Modrić', 'Croatia', 'Real Madrid', 140),
('Kevin De Bruyne', 'Belgium', 'Manchester City', 130),
('Son Heung-min', 'South Korea', 'Tottenham Hotspur', 220),
('Zlatan Ibrahimović', 'Sweden', 'Retired', 570),
('Luis Suárez', 'Uruguay', 'Inter Miami', 500),
('Sadio Mané', 'Senegal', 'Al-Nassr', 250),
('Antoine Griezmann', 'France', 'Atlético Madrid', 230);
