<?php

use App\Http\Controllers\Api\AssuranceController;
use App\Http\Controllers\Api\ConsultationController;
use App\Http\Controllers\Api\CouverturePatientController;
use App\Http\Controllers\Api\FactureController;
use App\Http\Controllers\Api\LigneFactureController;
use App\Http\Controllers\Api\MedecinController;
use App\Http\Controllers\Api\PaiementController;
use App\Http\Controllers\Api\PatientController;
use App\Http\Controllers\Api\PrestationController;
use App\Http\Controllers\Api\RemboursementController;
use Illuminate\Support\Facades\Route;

Route::apiResources([
    'patients' => PatientController::class,
    'medecins' => MedecinController::class,
    'prestations' => PrestationController::class,
    'consultations' => ConsultationController::class,
    'assurances' => AssuranceController::class,
    'couvertures-patient' => CouverturePatientController::class,
    'factures' => FactureController::class,
    'lignes-facture' => LigneFactureController::class,
    'paiements' => PaiementController::class,
    'remboursements' => RemboursementController::class,
]);