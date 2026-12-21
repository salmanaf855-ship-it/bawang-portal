<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Price;
use App\Models\PriceHistory;
use App\Models\Product;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function contact()
    {
        return view('pages.contact');
    }

    public function submitContact(Request $request)
    {
        $data = $request->validate([
            'name'    => ['required', 'string', 'max:100'],
            'phone'   => ['required', 'string', 'max:20'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:1500'],
        ]);

        Message::create($data);

        return redirect()
            ->route('contact')
            ->with('success', 'Pesan Anda berhasil dikirim. Kami akan segera menghubungi Anda.');
    }

    public function prices(Request $request)
    {
        $priceItems = Price::active()->ordered()->get();

        $perPage = 5;
        $priceHistory = PriceHistory::orderByDesc('recorded_at')
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();

        $latestUpdate = optional($priceItems->first())->updated_at_custom
            ?? optional($priceItems->first())->updated_at;

        return view('pages.prices', [
            'priceItems'     => $priceItems,
            'priceHistory'   => $priceHistory,
            'priceUpdatedAt' => $latestUpdate,
        ]);
    }

    public function products()
    {
        $products = Product::active()->ordered()->get();

        // Katalog varietas — hardcoded 7 varietas
        $varieties = [
            ['slug' => 'tajuk',        'name' => 'Tajuk',        'description' => 'Kenali benih Tajuk, karakteristik umbi, dan label musim panennya.'],
            ['slug' => 'bima-brebes',  'name' => 'Bima Brebes',  'description' => 'Kenali informasi benih bawang merah Bima Brebes.'],
            ['slug' => 'bauji',        'name' => 'Bauji',        'description' => 'Kenali karakteristik dan informasi benih Bauji.'],
            ['slug' => 'batu-ijo',     'name' => 'Batu Ijo',     'description' => 'Pelajari informasi dasar benih Batu Ijo.'],
            ['slug' => 'trisula',      'name' => 'Trisula',      'description' => 'Temukan informasi pengenalan benih Trisula.'],
            ['slug' => 'pancasona',    'name' => 'Pancasona',    'description' => 'Pelajari informasi dasar benih Pancasona.'],
            ['slug' => 'maja-cipanas', 'name' => 'Maja Cipanas', 'description' => 'Kenali benih Maja Cipanas melalui informasi identitasnya.'],
        ];

        return view('pages.products', [
            'products'  => $products,
            'varieties' => $varieties,
        ]);
    }
}
