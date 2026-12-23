<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Auth\Events\Registered;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Support\Facades\Password;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class LoginController extends Controller
{
    /**
     * Handle an authentication attempt.
     */


    public function deconnexion(Request $request) {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }

    public function loginPage()
    {
        $user = Auth::user();
        return view('login.login', compact('user'));
    }

    public function login(Request $request): RedirectResponse
    {

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials,true)) {
            $request->session()->regenerate();
            return redirect('/');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function registerPage()
    {
        return view('login.register');
    }

    public function register(Request $request)
    {
        Auth::logout();

        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'prenoms' => 'nullable|string|max:255',
            'pronoms' => 'nullable|string|max:100',
            'date_naissance' => 'nullable|date',
            'email' => 'required|string|email|max:255|unique:users,email|ends_with:@etu.imt-nord-europe.fr',
            'address' => 'nullable|string|max:255',
            'num_tel' => 'nullable|string|max:20',
            'password' => 'required|string|min:8|confirmed',
            'accept_cgu' => 'required|accepted',
        ]);

        // Création de l'utilisateur
        $user = User::create([
            'nom' => $validated['nom'],
            'prenom' => $validated['prenom'],
            'prenoms' => $validated['prenoms'] ?? null,
            'pronoms' => $validated['pronoms'] ?? null,
            'date_naissance' => $validated['date_naissance'] ?? null,
            'email' => $validated['email'],
            'address' => $validated['address'] ?? null,
            'num_tel' => $validated['num_tel'] ?? null,
            'password' => Hash::make($validated['password']),
        ]);

        event(new Registered($user));

        // Connexion automatique
        Auth::login($user, true);

        return redirect('/');
    }



    public function recoveryPage()
    {
        $user = Auth::user();
        return view('login.recovery', compact('user'));
    }

    public function recovery(Request $request): RedirectResponse
    {

        $credentials = $request->validate([
            'email' => ['required', 'email'],
        ]);

        $user = User::where("email",$request['email'])->first();;
        if($user){
            $status = Password::sendResetLink(['email' => $request->email]);
            return redirect()->route('login')->with('success', 'Un email a été envoyé');
        }else{
            return redirect()->route('login')->withErrors([
                'email' => "Ce compte n'existe pas",
            ])->onlyInput('email');
        }
    }

    public function resetPasswordPage(Request $request)
    {
        // Récupérer le token de réinitialisation depuis l'URL
        $token = $request->query('token');
        $email = $request->query('email');
        // Afficher la vue de réinitialisation du mot de passe en passant le token
        return view('login.reset_password', ['token' => $token, 'email' => $email]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                ])->setRememberToken(Str::random(60));

                $user->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            $user = User::where('email', $request->email)->firstOrFail();
            Auth::login($user,true);

            // Régénération de la session
            $request->session()->regenerate();
            return redirect()->route('accueil')
                ->with('status', 'Mot de passe mis à jour avec succès');
        }

        return back()->withErrors([
            'email' => __($status),
        ]);
    }

    public function verification() {

        $user = Auth::user();

        if(!Auth::check()){
            return 'non auth';
        }
        $user->sendEmailVerificationNotification();

        return 'Email de vérification envoyé';
    }
    public function verification_retour(EmailVerificationRequest $request) {
        $request->fulfill();

        return redirect('/');
    }
}
