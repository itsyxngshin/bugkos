<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;
use Inertia\Inertia;

class RegisteredUserController extends Controller
{
    public function create()
        {
            // Renders the Portal and slides the overlay to show the Sign In form
            return Inertia::render('Auth/Portal', [
                'intendedState' => 'register'
            ]);
        }

    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => ['required', \Illuminate\Validation\Rules\Password::defaults()],
            'birthday' => 'required|date',
            'account_type' => 'required|in:bu_student,individual',
            'college_id' => 'required_if:account_type,bu_student|nullable|exists:colleges,id',
            'industry' => 'required_if:account_type,individual|nullable|string',
            'interests' => 'array',
        ]);

        \Illuminate\Support\Facades\DB::transaction(function () use ($request) {
            $user = User::create([
                'role_id' => 4, // Default to 'individual' role ID
                'email' => $request->email,
                'password' => $request->password,
            ]);

            Profile::create([
                'user_id' => $user->id,
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'birthday' => $request->birthday,
                'account_type' => $request->account_type,
                'college_id' => $request->account_type === 'bu_student' ? $request->college_id : null,
                'industry' => $request->account_type === 'individual' ? $request->industry : null,
                'interests' => $request->interests ?? [],
            ]);

            \Illuminate\Support\Facades\Auth::login($user);
        });

        return redirect()->route('dashboard');
    }
}
