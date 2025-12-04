<?php

namespace App\Actions\Fortify;
use App\Http\Requests\StoreUserRequest;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
        $request = new StoreUserRequest();

        // Valide le tableau $input avec les règles et messages de la Form Request
        Validator::make($input, $request->rules(), $request->messages())->validate();

        // Crée l'utilisateur
        return User::create([
            'name' => $input['prenom'] . ' ' . $input['nom'],
            'nom' => $input['nom'],
            'prenom' => $input['prenom'],
            'email' => $input['email'],
            'password' => Hash::make($input['password']),
        ]);
    }
}
