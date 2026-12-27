<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    use RegistersUsers;

    protected function redirectTo()
    {
        if (Auth::user()->isAdmin()) {
            return route('home');
        }

        return route('index');
    }

    public function __construct()
    {
        $this->middleware('guest');
    }

    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:5', 'confirmed'],
        ], [
            'required' => 'Поле :attribute обязательно для заполнения.',
            'string' => 'Поле :attribute должно быть строкой.',
            'email' => 'Введите корректный E-Mail адрес.',
            'max' => 'Поле :attribute не должно превышать :max символов.',
            'unique' => 'Пользователь с таким E-Mail уже зарегистрирован.',
            'min' => 'Пароль должен содержать минимум :min символов.',
            'confirmed' => 'Пароли не совпадают.',
        ], [
            'name' => 'Имя',
            'email' => 'E-Mail',
            'password' => 'Пароль',
        ]);
    }

    protected function create(array $data)
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);
    }
}
