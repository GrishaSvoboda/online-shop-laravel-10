<?php

namespace App\Http\Controllers;

use App\Classes\Basket;
use App\Models\Sku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BasketController extends Controller
{
    public function basket()
    {
        $order = (new Basket())->getOrder();
        return view('basket', compact('order'));
    }

    public function basketConfirm(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|digits:10',
            'email' => 'nullable|email|max:255',
        ], [
            'name.required' => 'Укажите ваше имя',
            'phone.required' => 'Введите номер телефона',
            'phone.digits' => 'Номер телефона должен состоять ровно из 10 цифр после +7',
            'email.email' => 'Введите корректный e-mail',
        ]);

        $basket = new Basket();
        $email = Auth::check() ? Auth::user()->email : ($request->email ?: 'guest@shop.local');
        $phone = '+7' . $request->phone;

        $basket->saveOrder($request->name, $phone, $email);

        return redirect()->route('index');
    }

    public function basketPlace()
    {
        $basket = new Basket();
        $order = $basket->getOrder();
        if (!$basket->countAvailable()) {
            return redirect()->route('basket');
        }
        return view('order', compact('order'));
    }

    public function basketAdd(Sku $skus)
    {
        (new Basket(true))->addSku($skus);

        return redirect()->route('basket');
    }

    public function basketRemove(Sku $skus)
    {
        (new Basket())->removeSku($skus);

        return redirect()->route('basket');
    }
}
