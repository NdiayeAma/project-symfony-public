-- Migration pour ajouter les champs de créneau de retrait
-- À exécuter sur votre base de données

-- Ajout des nouveaux champs à la table reservation
ALTER TABLE reservation ADD date_retrait DATE NULL COMMENT 'Date du créneau de retrait';
ALTER TABLE reservation ADD heure_retrait VARCHAR(10) NULL COMMENT 'Heure du créneau (ex: 9h-10h)';
ALTER TABLE reservation ADD lieu_retrait VARCHAR(255) NULL COMMENT 'Lieu de retrait';
ALTER TABLE reservation ADD statut_retrait VARCHAR(50) NULL COMMENT 'Statut de la réservation de créneau';

-- Ajout d'index pour optimiser les requêtes
CREATE INDEX idx_reservation_date_retrait ON reservation(date_retrait);
CREATE INDEX idx_reservation_heure_retrait ON reservation(heure_retrait);
CREATE INDEX idx_reservation_statut_retrait ON reservation(statut_retrait);

-- Mise à jour des commentaires de la table
ALTER TABLE reservation COMMENT = 'Table des réservations avec gestion des créneaux de retrait';

-- Vérification de la structure
DESCRIBE reservation;
