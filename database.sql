CREATE DATABASE banque;
USE banque;


CREATE TABLE client(
    num_compte INT AUTO_INCREMENT PRIMARY KEY,
    nomclient VARCHAR(30) NOT NULL,
    solde DECIMAL(10,2) NOT NULL DEFAULT 0
) ENGINE=InnoDB AUTO_INCREMENT=10;


CREATE TABLE versement(
    num_versement INT AUTO_INCREMENT PRIMARY KEY,
    num_cheque INT NOT NULL UNIQUE,
    num_compte INT NOT NULL,
    montant DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (num_compte) REFERENCES client(num_compte)
    -- FOREIGN KEY (num_compte) REFERENCES client(num_compte) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=100;
ALTER TABLE versement ADD COLUMN action_by VARCHAR(20);



CREATE TABLE audit_versement(
    id INT AUTO_INCREMENT PRIMARY KEY,
    type_action VARCHAR(20) NOT NULL,
    date_operation DATETIME NOT NULL,
    num_versement INT NOT NULL,
    num_compte INT NOT NULL,
    nomclient VARCHAR(20) NOT NULL,
    montant_ancien DECIMAL(10,2) NOT NULL,
    montant_nouv DECIMAL(10,2) NOT NULL,
    users VARCHAR(20) NOT NULL
) ENGINE=InnoDB;



CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(20) NOT NULL,
    username VARCHAR(20) NOT NULL,
    password VARCHAR(10) NOT NULL
) ENGINE=InnoDB;

INSERT INTO users (name, username, password) VALUES
('Jean Dupont', 'admin', '1234'),
('Marie Rakoto', 'admin', '2345'),
('Paul Martin', 'viewer', '3456'),
('Alice Bernard', 'viewer', '4567');


INSERT INTO client (nomclient) VALUES
('Rakoto' ),
('Rabe' ),
('Rasoa' );




DELIMITER //

CREATE TRIGGER before_insert_versement
BEFORE INSERT ON versement
FOR EACH ROW
BEGIN

DECLARE dernier_cheque INT;

SELECT IFNULL(MAX(num_cheque),109)
INTO dernier_cheque
FROM versement;

SET NEW.num_cheque = dernier_cheque + 1;

END//

DELIMITER ;



DELIMITER $$

CREATE TRIGGER insert_versement
AFTER INSERT ON versement
FOR EACH ROW
BEGIN

DECLARE ancien_montant DECIMAL(10,2);

-- récupérer le dernier montant avant le nouveau versement
SELECT IFNULL(
    (SELECT montant
     FROM versement
     WHERE num_compte = NEW.num_compte
       AND num_versement < NEW.num_versement
     ORDER BY num_versement DESC
     LIMIT 1),
0)
INTO ancien_montant;

-- mise à jour du solde
UPDATE client
SET solde = solde + NEW.montant
WHERE num_compte = NEW.num_compte;

-- insertion audit
INSERT INTO audit_versement
(type_action,date_operation,num_versement,num_compte,nomclient,montant_ancien,montant_nouv,users)

SELECT
'INSERT',
NOW(),
NEW.num_versement,
c.num_compte,
c.nomclient,
ancien_montant,
NEW.montant,
-- ancien_montant + NEW.montant,
NEW.action_by
FROM client c
WHERE c.num_compte = NEW.num_compte;

END$$

DELIMITER ;



DELIMITER $$

CREATE TRIGGER update_versement
AFTER UPDATE ON versement
FOR EACH ROW
BEGIN

UPDATE client SET solde = solde + NEW.montant - OLD.montant WHERE num_compte = NEW.num_compte;

INSERT INTO audit_versement 
(type_action,date_operation,num_versement,num_compte,nomclient,montant_ancien,montant_nouv,users)

SELECT
'UPDATE',
NOW(),
NEW.num_versement,
c.num_compte,
c.nomclient,
OLD.montant,
NEW.montant,
NEW.action_by
FROM client c
WHERE c.num_compte=NEW.num_compte;

END$$

DELIMITER ;



DELIMITER $$

CREATE TRIGGER delete_versement
AFTER DELETE ON versement
FOR EACH ROW
BEGIN

UPDATE client
SET solde = solde - OLD.montant
WHERE num_compte = OLD.num_compte;

INSERT INTO audit_versement
(type_action,date_operation,num_versement,num_compte,nomclient,montant_ancien,montant_nouv,users)

SELECT
'DELETE',
NOW(),
OLD.num_versement,
c.num_compte,
c.nomclient,
OLD.montant,
0,
OLD.action_by
FROM client c
WHERE c.num_compte=OLD.num_compte;

END$$

DELIMITER ;

