<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ExtraController;
use App\Http\Middleware\NonBloque;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\RdvController;
use App\Models\Medecin;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect(auth()->check() ? '/dashboard' : '/register'));

Route::middleware(['auth', NonBloque::class])->group(function () {
    Route::get('/rdv', [RdvController::class, 'accueil']);
    Route::get('/rdv/gestion', [RdvController::class, 'index']);
    Route::post('/rdv', [RdvController::class, 'store']);
    Route::patch('/rdv/{reservation}/annuler', [RdvController::class, 'annuler']);
    Route::patch('/rdv/{reservation}/deplacer', [RdvController::class, 'deplacer']);
    Route::post('/admin/medecins', [AdminController::class, 'ajouterMedecin']);
    Route::delete('/admin/medecins/{medecin}', [AdminController::class, 'supprimerMedecin']);
    Route::get('/admin/export', [AdminController::class, 'export']);
    Route::get('/profil', [ProfilController::class, 'profil']);
    Route::put('/profil', [ProfilController::class, 'enregistrer']);
    Route::get('/planning', [ProfilController::class, 'planning']);
    Route::patch('/planning/{reservation}', [ProfilController::class, 'noter']);
    Route::put('/admin/medecins/{medecin}', [AdminController::class, 'horaires']);
    Route::patch('/rdv/{reservation}/payer', [ProfilController::class, 'payer']);
    Route::patch('/rdv/{reservation}/avis', [ProfilController::class, 'avis']);
    Route::get('/rdv/{reservation}/ordonnance', [ProfilController::class, 'ordonnance']);
    Route::patch('/notifications', [RdvController::class, 'vu']);
    Route::post('/admin/medecins/{medecin}/conges', [AdminController::class, 'conge']);
    Route::get('/rdv/{reservation}/echanges', [ExtraController::class, 'echanges']);
    Route::post('/rdv/{reservation}/messages', [ExtraController::class, 'message']);
    Route::post('/documents', [ExtraController::class, 'envoyer']);
    Route::get('/documents/{document}', [ExtraController::class, 'telecharger']);
    Route::post('/attentes', [ExtraController::class, 'attendre']);
    Route::get('/rdv/{reservation}/recu', [ExtraController::class, 'recu']);
    Route::patch('/admin/patients/{user}', [ExtraController::class, 'bloquer']);
    Route::get('/dashboard', function () {
        $u = auth()->user();
        if ($u->is_admin) {
            return redirect('/admin');
        }
        return redirect(Medecin::where('user_id', $u->id)->exists() ? '/planning' : '/rdv');
    })->name('dashboard');
    Route::patch('/admin/validation/{medecin}', [AdminController::class, 'valider']);
    Route::get('/admin', [AdminController::class, 'index']);
    Route::get('/admin/gestion', [AdminController::class, 'gestion']);
    Route::post('/admin/services', [AdminController::class, 'ajouter']);
    Route::put('/admin/services/{service}', [AdminController::class, 'modifier']);
    Route::delete('/admin/services/{service}', [AdminController::class, 'supprimer']);
    Route::patch('/admin/rdv/{reservation}', [AdminController::class, 'statut']);
});
