DROP DATABASE IF EXISTS pweb_php_5025241136;
CREATE DATABASE pweb_php_5025241136
CHARACTER SET utf8mb4
COLLATE utf8mb4_general_ci;

USE pweb_php_5025241136;

CREATE TABLE Agama (
    id INT NOT NULL,
    nama VARCHAR(20) NOT NULL,
    PRIMARY KEY (id)
);

CREATE TABLE Siswa (
    id INT NOT NULL AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL,
    alamat VARCHAR(255) NOT NULL,
    kelamin ENUM('L', 'P') NOT NULL,
    agama_id int NOT NULL,
    PRIMARY KEY (id)
);

ALTER TABLE Siswa
ADD CONSTRAINT FK_agama_id
FOREIGN KEY (agama_id) REFERENCES Agama(id);

INSERT INTO Agama (id, nama)
VALUES 
(1, "Islam"),
(2, "Kristen"),
(3, "Katolik"),
(4, "Hindu"),
(5, "Buddha"),
(6, "Khonghucu"),
(7, "Kepercayaan");

INSERT INTO Siswa (nama, alamat, kelamin, agama_id)
VALUES
("Wahyu", "Sunflowerfield Road 18", "L", (SELECT id FROM Agama WHERE nama = "Islam")),
("Johnny Doe John", "Stumpfield Road 01", "L", (SELECT id FROM Agama WHERE nama = "Kristen")),
("Jenny Doe Jane", "Rosefield Road 27, Smallant, TEknik Tieeakan Nektinea Juj Nibasi sdbaUB", "P", (SELECT id FROM Agama WHERE nama = "Katolik"));