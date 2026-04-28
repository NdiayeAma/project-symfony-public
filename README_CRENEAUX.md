# 🕐 Système de Créneaux de Retrait

## 📋 Vue d'ensemble

Système de réservation de créneaux horaires pour le retrait de matériaux, uniquement les **mardis et jeudis** des **3 prochaines semaines**.

## 🏗️ Architecture

### **Service CreneauService** (`src/Service/CreneauService.php`)
- Génère les dates disponibles (3 mardis + 3 jeudis)
- Vérifie la disponibilité des créneaux en temps réel
- Limite : **1 personne par créneau**

### **Contrôleur FiliereController**
- Gère la sélection des créneaux
- Valide les sélections utilisateur
- Met à jour les réservations

### **CRUD Admin (ReservationCrudController)**
- Gestion des créneaux depuis l'interface d'administration
- Filtres sur les dates, heures et statuts de retrait
- Modification des créneaux par les administrateurs
- **Actions automatiques sur les statuts de retrait** :
  - **Valider** → `statutRetrait = 'Confirmé'`
  - **Supprimer** → `statutRetrait = 'Annulé'` (libère le créneau)
  - **Collecter** → `statutRetrait = 'Terminé'` (libère le créneau)

### **Formulaires (ReservationType)**
- Champs pour la gestion des créneaux
- Validation des dates et heures
- Gestion des statuts de retrait

### **Template** (`templates/filiere/selection_creneau.html.twig`)
- Interface de sélection des dates et créneaux
- Utilise les données réelles de la base de données

### **Mails automatiques**
- Confirmation de réservation avec détails du créneau
- Refus de réservation avec informations de créneau
- Mail de prestations enrichi avec informations de créneau

## 🔧 Installation

### **1. Migration de la base de données**
```bash
php bin/console doctrine:migrations:migrate
```

### **2. Vérifier la structure**
```sql
-- Vérifier que les colonnes sont ajoutées
DESCRIBE reservation;  -- MySQL
\d reservation;        -- PostgreSQL
```

## 📊 Créneaux disponibles

- **Heures** : 9h-10h, 10h-11h, 11h-12h, 14h-15h, 15h-16h, 16h-17h
- **Limite** : 1 personne par créneau
- **Jours** : Mardis et jeudis uniquement
- **Période** : 3 prochaines semaines

## 🚀 Fonctionnement

1. **Sélection des prestations** → 
   - **Si livraison sélectionnée** : Finalisation directe + email
   - **Si retrait en magasin** : Stockage en session
2. **Sélection du créneau** → 
   - **Si livraison** : Étape sautée (pas nécessaire)
   - **Si retrait** : Vérification en base de données
3. **Finalisation** → Mise à jour de la base + email de confirmation adapté

## ✅ Points clés

- ✅ Vérification en temps réel depuis la base de données
- ✅ Pas de simulation aléatoire
- ✅ Créneaux exclusifs (1 personne maximum)
- ✅ Validation côté serveur robuste
- ✅ Interface utilisateur intuitive
- ✅ **Logique intelligente** : Pas de créneau si livraison sélectionnée
- ✅ **Workflow optimisé** : Livraison = finalisation directe (pas d'étape créneau)
- ✅ **Emails adaptés** : Sujet et contenu selon le type de prestation

## 🔍 Test

1. Aller sur la page des prestations logistiques
2. Sélectionner des prestations
3. Cliquer sur "Continuer vers la sélection du créneau"
4. Vérifier que les dates et créneaux s'affichent

Le système est prêt pour la production ! 🎉
