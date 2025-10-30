<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Wilaya; // Ajoutez l'importation du modèle Wilaya
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{ 
    /**
     * Display the registration view.
     */


     public function create(): View
     {
         // Récupérer toutes les wilayas
         $wilayas = Wilaya::all();
         
         // Passer les wilayas à la vue
         return view('auth.register', compact('wilayas'));
     }


    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
       // Validation des données
    $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'lastname' => ['required', 'string', 'max:255'],  // Champ pour le prénom
        'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
        'phone' => ['required', 'string', 'max:20'],  // Champ pour le téléphone
        // Validation pour l'id de la wilaya et de la commune
        'wilaya' => ['required', 'exists:wilayas,id'],  // Vérifie que l'id de la wilaya existe
        'commune_id' => ['required', 'exists:communes,id'],  // Vérifie que l'id de la commune existe
        'niveau' => ['required', 'string', 'in:ابتدائي,متوسط,ثانوي'],  // Champ pour le niveau
        'etablissement' => ['required', 'string', 'max:255'],  // Champ pour le nom de l'etablissement
        'password' => ['required', 'confirmed', Rules\Password::defaults()],
        'occupation' => ['required']
    ]);

    // Création de l'utilisateur avec les nouveaux champs
    $user = User::create([
        'name' => $request->name,
        'lastname' => $request->lastname,  // Prénom
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'phone' => $request->phone,  // Téléphone
        'wilaya_id' => $request->wilaya,  // Enregistrer l'id de la wilaya
        'commune_id' => $request->commune_id,  // Enregistrer l'id de la commune
        'niveau' => $request->niveau,  // Niveau
        'etablissement' => $request->etablissement,  // Entreprise
    ]);

    if ($request->occupation == 'student') {
        $user->assignRole('student');
    }
    if ($request->occupation == 'teacher') {
        $user->assignRole('teacher');
    }

    // Événement pour l'enregistrement
    event(new Registered($user));

    // Connexion de l'utilisateur
    Auth::login($user);

    // Redirection après inscription
    return redirect(RouteServiceProvider::HOME);

}}