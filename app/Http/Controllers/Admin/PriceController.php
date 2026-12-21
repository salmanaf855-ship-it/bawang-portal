<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Price;
use App\Models\PriceHistory;
use Illuminate\Http\Request;

class PriceController extends Controller
{
    // ============ HARGA UTAMA ============

    public function index()
    {
        $prices = Price::ordered()->get();
        return view('admin.prices.index', compact('prices'));
    }

    public function create()
    {
        $price = new Price();
        return view('admin.prices.form', compact('price'));
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        $data['updated_at_custom'] = now();

        $price = Price::create($data);

        // Catat ke riwayat
        PriceHistory::create([
            'price_id'     => $price->id,
            'product_name' => $price->name,
            'price'        => $price->price,
            'unit'         => $price->unit,
            'description'  => 'Penambahan harga baru',
            'recorded_at'  => now()->toDateString(),
        ]);

        return redirect()
            ->route('admin.prices.index')
            ->with('success', 'Harga berhasil ditambahkan.');
    }

    public function edit(Price $price)
    {
        return view('admin.prices.form', compact('price'));
    }

    public function update(Request $request, Price $price)
    {
        $data = $this->validateData($request);
        $oldPrice = $price->price;
        $data['updated_at_custom'] = now();

        $price->update($data);

        // Catat riwayat kalau harga berubah
        if ((string) $oldPrice !== (string) $price->price) {
            PriceHistory::create([
                'price_id'     => $price->id,
                'product_name' => $price->name,
                'price'        => $price->price,
                'unit'         => $price->unit,
                'description'  => 'Perubahan harga',
                'recorded_at'  => now()->toDateString(),
            ]);
        }

        return redirect()
            ->route('admin.prices.index')
            ->with('success', 'Harga berhasil diperbarui.');
    }

    public function destroy(Price $price)
    {
        $price->delete();

        return redirect()
            ->route('admin.prices.index')
            ->with('success', 'Harga berhasil dihapus.');
    }

    // ============ RIWAYAT HARGA ============

    public function historyIndex()
    {
        $histories = PriceHistory::orderByDesc('recorded_at')
            ->orderByDesc('id')
            ->paginate(15);

        return view('admin.prices.history', compact('histories'));
    }

    public function historyCreate()
    {
        $history = new PriceHistory();
        $prices = Price::ordered()->get();

        return view('admin.prices.history-form', compact('history', 'prices'));
    }

    public function historyStore(Request $request)
    {
        $data = $this->validateHistory($request);

        PriceHistory::create($data);

        return redirect()
            ->route('admin.prices.history')
            ->with('success', 'Riwayat harga berhasil ditambahkan.');
    }

    public function historyEdit(PriceHistory $history)
    {
        $prices = Price::ordered()->get();

        return view('admin.prices.history-form', compact('history', 'prices'));
    }

    public function historyUpdate(Request $request, PriceHistory $history)
    {
        $data = $this->validateHistory($request);

        $history->update($data);

        return redirect()
            ->route('admin.prices.history')
            ->with('success', 'Riwayat harga berhasil diperbarui.');
    }

    public function historyDestroy(PriceHistory $history)
    {
        $history->delete();

        return redirect()
            ->route('admin.prices.history')
            ->with('success', 'Riwayat harga berhasil dihapus.');
    }

    // ============ VALIDATION ============

    private function validateData(Request $request): array
    {
        return $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'category'    => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'unit'        => ['required', 'string', 'max:50'],
            'price'       => ['nullable', 'numeric', 'min:0'],
            'is_active'   => ['nullable', 'boolean'],
        ]) + [
            'is_active' => $request->boolean('is_active'),
        ];
    }

    private function validateHistory(Request $request): array
    {
        return $request->validate([
            'price_id'     => ['nullable', 'exists:prices,id'],
            'product_name' => ['required', 'string', 'max:255'],
            'price'        => ['required', 'numeric', 'min:0'],
            'unit'         => ['required', 'string', 'max:50'],
            'description'  => ['nullable', 'string'],
            'recorded_at'  => ['required', 'date'],
        ]);
    }
}
