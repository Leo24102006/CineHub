<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Policies\UserPolicy;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password as RulesPassword;

#[UsePolicy(UserPolicy::class)]
class ProfilController extends Controller {
    /**
     * Afficher la liste des utilisateurs
     */
    public function index() {
        Gate::authorize('view-any', User::class);
        $users = User::all();

        return view('users.index', compact('users'));
    }



    /**
     * Afficher le formulaire de création
     */
    public function create() {
        return view('users.create');
    }

    /**
     * Afficher les détails d’un utilisateur
     */
    public function show(User $user) {
        return view('users.show', compact('user'));
    }

    /**
     * Afficher le formulaire d’édition
     */
    public function edit(User $user) {
        return view('users.edit', compact('user'));
    }

    /**
     */
    public function update(Request $request, User $user) {
        $validator = Validator::make($request->all(),[
            'nom' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email,' . $user->id],
            'role' => ['required', 'in:user,controleur,admin'],
            'password' => ['nullable', RulesPassword::defaults(), 'string', 'min:8', 'confirmed'],
        ], [
            'nom.required' => 'Le champ nom est obligatoire.',
            'prenom.required' => 'Le champ prénom est obligatoire.',
            'email.required' => 'Le champ email est obligatoire.',
            'email.email' => "Le champ email doit être une adresse email valide.",
            'email.unique' => "L'adresse email est déjà utilisée.",
            'password.min' => 'Le mot de passe doit contenir au moins :min caractères.',
            'password.confirmed' => 'Le mot de passe et la confirmation doivent être identiques.',
            'role.required' => 'Le champ rôle est obligatoire.',
            'role.in' => 'Le rôle doit être l\'un des suivants : user, controleur, admin.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $validated = $validator->validated();

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->role = $validated['role'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()->route('users.index')
            ->with(['alert.type' => 'success', 'alert.message' => 'Utilisateur mis à jour.']);
    }

    /**
     * Supprimer un utilisateur
     */
    public function destroy(User $user) {
        $user->delete();

        return redirect()->route('users.index')->with(['alert.type' => 'success', 'alert.message' => 'Utilisateur supprimé.']);
    }
}

