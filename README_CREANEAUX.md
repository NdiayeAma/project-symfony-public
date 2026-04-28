# Système de Réservation de Créneaux de Retrait

## Vue d'ensemble

Ce système permet aux utilisateurs de réserver un créneau de retrait pour leurs matériaux commandés. Il s'intègre dans le workflow existant de commande.

## Workflow complet

1. **Sélection des matériaux** → Panier
2. **Prestations logistiques** → Choix des services (aide au chargement, livraison, etc.)
3. **Sélection du créneau** → Date et heure de retrait ← **NOUVEAU**
4. **Finalisation** → Confirmation et envoi d'email

## Fonctionnalités

### Créneaux disponibles
- **Jours :** Mardis et Jeudis uniquement
- **Horaires :** 9h-10h, 10h-11h, 11h-12h, 12h-13h, 13h-14h, 14h-15h, 15h-16h
- **Durée :** 1 heure par créneau
- **Capacité :** 1 personne par créneau
- **Limite :** Nombre limité de créneaux par jour

### Lieu de retrait
- **Centre de collecte ReUp**
- 123 Avenue des Matériaux, 75001 Paris
- Métro : Ligne 1 - Station "Matériaux"

## Modifications apportées

### 1. Entité Reservation
Ajout des champs :
- `dateRetrait` : Date du retrait
- `heureRetrait` : Heure du créneau
- `lieuRetrait` : Lieu de retrait
- `statutRetrait` : Statut de la réservation de créneau

### 2. Nouvelle page
- **Template :** `templates/filiere/selection_creneau.html.twig`
- **Route :** `/selection-creneau`
- **Contrôleur :** `FiliereController::selectionCreneau()`

### 3. Modifications existantes
- **Prestations logistiques :** Bouton modifié pour rediriger vers la sélection de créneau
- **Workflow :** Ajout de l'étape 3/3

## Utilisation

### Pour l'utilisateur
1. Sélectionner les matériaux dans le panier
2. Choisir les prestations logistiques
3. **Sélectionner une date (mardi ou jeudi)**
4. **Sélectionner une heure disponible**
5. Finaliser la commande

### Pour l'administrateur
- Les créneaux sont automatiquement gérés
- Pas de validation manuelle requise
- Système extensible pour d'autres points de retrait

## Extensibilité

### Ajout de nouveaux points de retrait
1. Modifier l'entité `Reservation` pour ajouter un champ `pointRetrait`
2. Créer une entité `PointRetrait` si nécessaire
3. Modifier le template pour afficher les points disponibles
4. Adapter la logique de sélection

### Ajout de nouveaux créneaux
1. Modifier le tableau des heures dans le JavaScript
2. Adapter la logique de validation
3. Mettre à jour la base de données si nécessaire

## Base de données

### Migration nécessaire
```bash
php bin/console doctrine:migrations:diff
php bin/console doctrine:migrations:migrate
```

### Nouveaux champs
```sql
ALTER TABLE reservation ADD date_retrait DATE NULL;
ALTER TABLE reservation ADD heure_retrait VARCHAR(10) NULL;
ALTER TABLE reservation ADD lieu_retrait VARCHAR(255) NULL;
ALTER TABLE reservation ADD statut_retrait VARCHAR(50) NULL;
```

## Tests

### Test de la page
1. Aller sur `/prestations-logistiques`
2. Sélectionner des prestations
3. Cliquer sur "Continuer vers la sélection du créneau"
4. Vérifier l'affichage des dates (mardis/jeudis)
5. Sélectionner une date puis une heure
6. Finaliser la commande

### Test des validations
- Vérifier que seuls les mardis et jeudis sont affichés
- Vérifier que les heures sont bien formatées
- Vérifier que la finalisation nécessite une date et une heure

## Sécurité

- Vérification de l'authentification utilisateur
- Validation des données côté serveur
- Protection CSRF intégrée
- Vérification des permissions utilisateur

## Maintenance

### Logs
- Les réservations de créneaux sont tracées dans la base
- Emails de confirmation envoyés automatiquement
- Gestion des erreurs avec messages utilisateur

### Monitoring
- Vérifier la disponibilité des créneaux
- Surveiller l'utilisation des créneaux
- Gérer les conflits de réservation si nécessaire
