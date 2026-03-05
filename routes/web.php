<?php


use App\Livewire\CustomersManagement\CreateCustomer;
use App\Livewire\CustomersManagement\CustomerEdit;
use App\Livewire\CustomersManagement\Customers;
use App\Livewire\CustomersManagement\CustomerShow;
use App\Livewire\CustomersManagement\ShowCustomer;
use App\Livewire\MailTemplates\Form;
use App\Livewire\MailTemplates\Index;
use App\Livewire\MailTemplates\Preview;
use App\Livewire\Settings\AsignPermission;
use App\Livewire\Settings\ManagePermissions;
use App\Livewire\Settings\ManageRoles;
use App\Livewire\Settings\PlanAndPricing;
use App\Livewire\Settings\PlanList;
use App\Livewire\Settings\RolePermissionManager;
use App\Livewire\UserManagement\UserCreate;
use App\Livewire\UserManagement\UserEdit;
use App\Livewire\UserManagement\Users;
use App\Livewire\UserManagement\UserShow;
use App\Livewire\AthleteManagement\Athletes;
use App\Livewire\AthleteManagement\CreateAthlete;
use App\Livewire\AthleteManagement\Registration;
use App\Livewire\AthleteManagement\RegistrationList;
use App\Livewire\AthleteManagement\RegistrationView;
use App\Livewire\TeamManagement\Teams;
use App\Livewire\TeamManagement\CreateTeam;
use App\Livewire\Master\FightMaster;
use App\Livewire\Master\CreateFightMaster;
use App\Livewire\Master\EditFightMaster;
use App\Livewire\TournamentManagement\Tournaments;
use App\Livewire\TournamentManagement\CreateTournament;

use Illuminate\Support\Facades\Route;

//Route::view('/', 'login');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');


Route::middleware(['auth'])->group(function () {

    Route::get('/roles', ManageRoles::class)->name('roles');
    Route::get('/permissions', ManagePermissions::class)->name('permissions');
    Route::get('permissions/{roleId}/asign-permissions', AsignPermission::class)->name('permissions.asign');


    Route::prefix('plan-and-pricing')->group(function () {
        Route::get('/', PlanList::class)->name('plans');
        Route::get('/create', PlanAndPricing::class)->name('plans.create');
        Route::get('/edit/{id}', PlanAndPricing::class)->name('plans.edit');
    });

    Route::prefix('customers')->group(function () {
        Route::get('/', Customers::class)->name('customers');
        Route::get('/create', CreateCustomer::class)->name('customer.create');
        Route::get('/{id}', CustomerShow::class)->name('customer.show');
        Route::get('/{id}/edit', CustomerEdit::class)->name('customer.edit');
    });


    Route::prefix('users')->group(function () {
        Route::get('/', Users::class)->name('users');
        Route::get('/create', UserCreate::class)->middleware(['permission:Create User'])->name('user.create');
        Route::get('/{id}', UserShow::class)->name('user.show');
        Route::get('/{id}/edit', UserEdit::class)->name('user.edit');
    });


    Route::get('/paypal/success', function () {
        return redirect()->route('login')
            ->with('success', 'Payment successful. Subscription pending activation.');
    })->name('paypal.success');

    Route::get('/paypal/cancel', function () {
        return redirect()->route('register')
            ->with('error', 'Payment cancelled.');
    })->name('paypal.cancel');


    Route::get('/admin/mail-templates', Index::class)->name('mail-templates.index');
    Route::get('/admin/mail-templates/create', Form::class)->name('mail-templates.create');
    Route::get('/admin/mail-templates/{id}/edit', Form::class)->name('mail-templates.edit');
    Route::get('/admin/mail-templates/{id}/preview', Preview::class)->name('mail-templates.preview');

    Route::prefix('athlete')->group(function () {
        Route::get('/', Athletes::class)->name('athlete');
        Route::get('/create/{id}', CreateAthlete::class)->name('athlete.create');
        Route::get('/registration', Registration::class)->name('athlete.registration');
        Route::get('/athlete/registration/list', RegistrationList::class)->name('athlete.registration.list');
        Route::get('/athlete/registration/view/{id}', RegistrationView::class)->name('athlete.registration.view');
        Route::get('/{id}', UserShow::class)->name('athlete.show');
        Route::get('/{id}/edit', UserEdit::class)->name('athlete.edit');
    });

    Route::prefix('teams')->group(function () {
        Route::get('/', Teams::class)->name('teams');
        Route::get('/teams/create', CreateTeam::class)->name('teams.create');
        Route::get('/teams/show/{id}', CreateTeam::class)->name('teams.show');
        Route::get('/teams/edit/{id}', CreateTeam::class)->name('teams.edit');
    });

    Route::prefix('master')->group(function () {
        Route::get('/', FightMaster::class)->name('fight.master');
        Route::get('/create', CreateFightMaster::class)->name('fight.master.create');
        Route::get('/edit/{id}', EditFightMaster::class)->name('fight.master.edit');
    });

    Route::prefix('tournaments')->group(function () {
        Route::get('/', Tournaments::class)->name('tournaments.index');
        Route::get('/create', CreateTournament::class)->name('tournaments.create');
    });

});


require __DIR__ . '/auth.php';
