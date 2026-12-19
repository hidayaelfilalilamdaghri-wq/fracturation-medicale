# Fracturation Medicale  Projet 07 (Laravel REST API)

Application web academique de gestion de facturation medicale developpee en equipe de 4 etudiants avec **Laravel**, **Eloquent ORM**, **MySQL** (`laravel_db`) et une **API REST**.

## Modules (10 tables)
- `patients`
- `medecins`
- `prestations`
- `consultations`
- `assurances`
- `couvertures_patient`
- `factures`
- `lignes_facture`
- `paiements`
- `remboursements`

## Installation locale (pour les membres du groupe)
1. `git clone https://github.com/hidayaelfilalilamdaghri-wq/fracturation-medicale.git`
2. `cd fracturation-medicale`
3. `composer install`
4. Copier `.env.example` vers `.env`, configurer `laravel_db`, puis `php artisan key:generate`
5. `php artisan migrate`
6. `php artisan serve`

## Endpoints API principaux
Base URL : `http://127.0.0.1:8000/api`
- `patients`, `medecins`, `prestations`, `consultations`, `assurances`
- `couvertures-patient`, `factures`, `lignes-facture`, `paiements`, `remboursements`
