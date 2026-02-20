# Digital Safety – Plateforme Intégrée de Gestion HSE & Sécurité Industrielle

> Une solution logicielle avancée pour le pilotage de la Santé, Sécurité et Environnement (HSE).

## 2️⃣ Présentation générale

### Objectif du projet
Digital Safety est une plateforme robuste conçue pour centraliser et automatiser la gestion des processus HSE au sein des environnements industriels et académiques. Le projet vise à transformer la gestion traditionnelle de la sécurité en un système prédictif et réactif, facilitant le suivi des incidents et la mise en conformité réglementaire.

### Problématique métier
Les organisations font face à des défis majeurs dans la collecte en temps réel des données de sécurité, l'analyse des risques critiques et la réactivité en cas d'urgence. Le manque de centralisation des documents et la difficulté de suivi des interventions augmentent les risques opérationnels.

### Valeur ajoutée
- **Centralisation** : Un point d'accès unique pour les rapports, les analyses de risques et les documents HSE.
- **Réactivité Mobile** : Remontée immédiate des incidents via une application dédiée.
- **Intelligence Artificielle** : Assistance intelligente via un chatbot pour l'aide à la décision et la consultation documentaire.
- **Conformité** : Génération automatisée de rapports PDF (HSE, Projets, Risques) pour l'audit et le suivi.

---

## 3️⃣ Fonctionnalités principales

### 🛠️ Gestion des Opérations HSE
- **Suivi des Incidents** : Déclarations en temps réel avec niveaux de criticité.
- **Analyse des Risques** : Évaluation structurée et validation des analyses de risques.
- **Gestion des Urgences** : Workflow complet d'intervention et de suivi post-urgence.
- **Sensibilisation** : Planification et suivi des sessions de sensibilisation à la sécurité.

### 🤖 Intelligence & Aide à la Décision
- **Chatbot IA** : Assistant conversationnel intégré pour répondre aux questions techniques et suggérer des actions de sécurité.
- **Dashboard Dynamique** : Visualisation des KPIs (Indicateurs Clés de Performance) : incidents critiques, tâches en retard, taux de validation des analyses.

### 📱 Mobilité & Accessibilité
- **Interface Mobile** : Saisie terrain simplifiée (Upload de photos, géolocalisation des sites).
- **Gestion des Tâches** : Attribution et mise à jour des statuts des tâches de sécurité en temps réel.

---

## 4️⃣ Architecture du projet

```text
Digital_Safety/
├── app/                # Cœur logique Laravel (Models, Controllers, Services)
├── bootstrap/          # Configuration de l'autoloader
├── config/             # Fichiers de configuration système
├── database/           # Migrations, Seeders et Factories
├── public/             # Assets statiques et entry point
├── resources/          # Templates Blade, CSS (Tailwind), JS
├── routes/             # Définitions des APIs et routes Web
├── storage/            # Logs, documents générés (PDF) et uploads
└── W-PROJET-MOBILE/    # Composants de l'application mobile (Expo/React Native)
```

---

## 5️⃣ Technologies & outils

### Backend & Web
- **Langage** : PHP 8.1+
- **Framework** : Laravel 10
- **Base de données** : MySQL
- **Moteur de Templates** : Blade / Vite
- **Reporting** : DomPDF

### Frontend & Mobile
- **Structure** : Tailwind CSS / Bootstrap 5
- **Mobile** : Expo / React Native
- **Langage** : TypeScript

### Outils & Services
- **Sécurité** : Laravel Passport / Sanctum (API Auth)
- **IA** : Intégration API OpenAI (Chatbot)
- **Environnement** : Docker (Sail disponible) / Node.js (npm)

---

## 6️⃣ État d’avancement du projet

Le projet est actuellement en phase de **finalisation avancée**.

| Module | Statut | Maturité |
| :--- | :---: | :---: |
| Backend & API | ✅ Terminé | Production ready |
| Dashboard Web | ✅ Terminé | Complet |
| Interface Mobile | 🔄 En cours | Beta |
| Chatbot IA | ✅ Terminé | Fonctionnel |
| Reporting PDF | ✅ Terminé | Opérationnel |

---

## 7️⃣ Installation & exécution

### Prérequis
- PHP 8.1+
- Composer
- Node.js & npm
- MySQL Server

### Étapes d'installation

1. **Clonage du projet**
   ```bash
   git clone https://github.com/ELODM/digital-safety.git
   cd digital-safety/Digital_Safety
   ```

2. **Installation des dépendances**
   ```bash
   composer install
   npm install
   ```

3. **Configuration de l'environnement**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   *Note : Configurez vos accès base de données et votre clé OpenAI dans le fichier `.env`.*

4. **Migration de la base de données**
   ```bash
   php artisan migrate --seed
   ```

5. **Lancement de l'application**
   ```bash
   php artisan serve
   # Dans un autre terminal
   npm run dev
   ```

---

## 8️⃣ Utilisation du projet

### Cas d'usage : Signalement d'un Incident Critique
1. Un agent terrain détecte une anomalie.
2. Il utilise l'application mobile (ou interface web) pour créer un incident.
3. Le **Dashboard HSE** affiche l'alerte instantanément.
4. Une **Analyse de Risque** peut être générée et validée par le superviseur.
5. Un rapport PDF global peut être exporté pour les réunions de direction.

---

## 9️⃣ Bonnes pratiques & choix techniques

- **Sécurité** : Utilisation de Laravel Passport pour sécuriser les échanges API avec la partie mobile.
- **Performance** : Utilisation du chargement eager (Eager Loading) pour optimiser les requêtes SQL sur les statistiques du dashboard.
- **Maintenabilité** : Architecture MVC stricte respectant les conventions Laravel pour faciliter l'évolution du code.
- **UX/UI** : Design épuré et professionnel utilisant Tailwind CSS pour une meilleure adaptabilité aux différents écrans.

---

## 🔟 Améliorations futures (Roadmap)
- **Mode Hors-ligne** : Synchronisation locale pour l'application mobile en zone sans réseau.
- **Analytique Avancée** : Intégration de modèles PowerBI pour des analyses statistiques plus poussées.
- **Notifications Push** : Alertes temps réel sur mobile pour les incidents de criticité "Critique".

---


