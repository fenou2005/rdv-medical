<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\Medecin;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Inertia\Inertia;

class RegisteredUserController extends Controller
{
    public function create()
    {
        return Inertia::render('Auth/Register');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'role' => 'required|in:patient,medecin',
            'name' => 'required|string|max:255',
            'email' => 'required|string|lowercase|email|max:255|unique:users',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'telephone' => 'nullable|string|max:20',
            'specialite' => 'required_if:role,medecin|nullable|string|max:100',
            'documents' => 'required_if:role,medecin|array|max:3',
            'documents.*' => 'file|mimes:pdf,jpg,jpeg,png|max:1024',
        ]);

        $user = DB::transaction(function () use ($data, $request) {
            $user = User::create(['name' => $data['name'], 'email' => $data['email'], 'password' => Hash::make($data['password'])]);
            $user->forceFill(['telephone' => $data['telephone'] ?? null])->save();
            if ($data['role'] === 'medecin') {
                Medecin::create(['user_id' => $user->id, 'nom' => 'Dr '.$user->name, 'specialite' => $data['specialite'], 'statut' => 'en attente']);
                foreach ($request->file('documents') as $f) {
                    Document::create(['user_id' => $user->id, 'nom' => $f->getClientOriginalName(), 'chemin' => $f->store('documents', 'local')]);
                }
            }
            return $user;
        });

        event(new Registered($user));
        Auth::login($user);

        return redirect('/dashboard');
    }
}
