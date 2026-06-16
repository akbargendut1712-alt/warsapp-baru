<?php 
 
namespace App\Http\Controllers; 
 
use App\Models\Customer; 
use App\Models\Order; 
use App\Models\OrderItem; 
use App\Models\Kategori; 
use App\Models\Produk; 
use Illuminate\Support\Facades\Auth; 
use Illuminate\Http\Request; 
use Symfony\Contracts\Service\Attribute\Required; 
use Illuminate\Support\Facades\Http; 
use Midtrans\Snap; 
use Midtrans\Config; 
 
class OrderController extends Controller 
{
    public function statusProses() 
    { 
        //backend 
        $order = Order::whereIn('status', ['Paid', 'Kirim'])->orderBy('id', 'desc')->get(); 
        return view('backend.v_pesanan.proses', [ 
            'judul' => 'Pesanan', 
            'subJudul' => 'Pesanan Proses', 
            'index' => $order 
        ]); 
    } 
 
    public function statusSelesai() 
    { 
        //backend 
        $order = Order::where('status', 'Selesai')->orderBy('id', 'desc')->get(); 
        return view('backend.v_pesanan.selesai', [ 
            'subJudul' => 'Pesanan Proses', 
            'judul' => 'Data Transaksi', 
            'index' => $order 
        ]); 
    } 
 
    public function statusDetail($id) 
    { 
        $order = Order::findOrFail($id); 
        return view('backend.v_pesanan.detail', [ 
            'subJudul' => 'Pesanan Proses', 
            'judul' => 'Data Transaksi', 
            'order' => $order, 
        ]); 
    } 
 
    public function statusUpdate(Request $request, string $id) 
    { 
        $order = Order::findOrFail($id); 
        $rules = [ 
            'alamat' => 'required', 
        ]; 
        if ($request->status != $order->status) { 
            $rules['status'] = 'required'; 
        } 
        if ($request->noresi != $order->noresi) { 
            $rules['noresi'] = 'required'; 
        } 
        if ($request->pos != $order->pos) { 
            $rules['pos'] = 'required'; 
        } 
        $validatedData = $request->validate($rules); 
        Order::where('id', $id)->update($validatedData); 
        return redirect()->route('pesanan.proses')->with('success', 'Data berhasil diperbaharui'); 
    } 
 
    public function addToCart(Request $request, $id) 
    { 
        $quantity = (int) $request->input('quantity', 1);
        $quantity = $quantity > 0 ? $quantity : 1;

        $customer = Customer::firstOrCreate(
            ['user_id' => Auth::id()],
            ['google_id' => null, 'google_token' => null]
        );

        $produk = Produk::findOrFail($id); 

        $order = Order::firstOrCreate( 
            ['customer_id' => $customer->id, 'status' => 'pending'], 
            ['total_harga' => 0] 
        ); 

        $orderItem = OrderItem::firstOrCreate(
             ['order_id' => $order->id, 'produk_id' => $produk->id], 
            ['quantity' => $quantity, 'harga' => $produk->harga] 
        ); 

        if (!$orderItem->wasRecentlyCreated) { 
            $orderItem->quantity += $quantity; 
            $orderItem->save(); 
        } 

        $order->total_harga += $produk->harga * $quantity; 
        $order->save(); 

        return redirect()->route('order.cart')->with('success', 'Produk berhasil ditambahkan ke keranjang'); 
    } 
 
    public function viewCart() 
    { 
        // Ensure user is authenticated and is a customer
        if (!Auth::check()) {
            return redirect()->route('auth.redirect')->with('msgError', 'Silahkan login terlebih dahulu');
        }

        $customer = Customer::where('user_id', Auth::id())->first(); 
        if (!$customer) {
            return redirect()->route('beranda')->with('msgError', 'Data customer tidak ditemukan');
        }

        $order = Order::where('customer_id', $customer->id)->where('status', 'pending')->first(); 
        if ($order) { 
            $order->load('orderItems.produk'); 
        } 
        return view('v_order.cart', compact('order')); 
    } 
 
    public function updateCart(Request $request, $id) 
    { 
        $customer = Customer::where('user_id', Auth::id())->first(); 
        $order = Order::where('customer_id', $customer->id)->where('status', 'pending')->first(); 
        if ($order) { 
            $orderItem = $order->orderItems()->where('id', $id)->first(); 
            if ($orderItem) { 
                $quantity = $request->input('quantity'); 
                if ($quantity > $orderItem->produk->stok) { 
                    return redirect()->route('order.cart')->with('error', 'Jumlah produk melebihi stok yang tersedia'); 
                } 
                $order->total_harga -= $orderItem->harga * $orderItem->quantity; 
                $orderItem->quantity = $quantity; 
                $orderItem->save(); 
                $order->total_harga += $orderItem->harga * $orderItem->quantity; 
                $order->save(); 
            } 
        } 
        return redirect()->route('order.cart')->with('success', 'Jumlah produk berhasil diperbarui'); 
    } 
 
    public function checkout() 
    { 
        $customer = Customer::where('user_id', Auth::id())->first(); 
        $order = Order::where('customer_id', $customer->id)->where('status', 'pending')->first(); 
        //kurangi stok 
        if ($order) { 
            foreach ($order->orderItems as $item) { 
                $produk = $item->produk; 
                if ($produk->stok >= $item->quantity) { 
                    $produk->stok -= $item->quantity; 
                    $produk->save(); 
                } else { 
                    return redirect()->route('order.cart')->with('error', 'Stok produk ' . $produk->nama_produk . ' tidak mencukupi');
                     } 
            } 
            $order->status = 'completed'; 
            $order->save(); 
        } 
        return redirect()->route('order.history')->with('success', 'Checkout berhasil'); 
    } 
 
    public function orderHistory() 
    { 
        // Ensure user is authenticated
        if (!Auth::check()) {
            return redirect()->route('auth.redirect')->with('msgError', 'Silahkan login terlebih dahulu');
        }

        $customer = Customer::where('user_id', Auth::id())->first(); 
        if (!$customer) {
            return redirect()->route('beranda')->with('msgError', 'Data customer tidak ditemukan');
        }

        // $orders = Order::where('customer_id', $customer->id)->where('status', 'completed')->get(); 
        $statuses = ['Paid', 'Kirim', 'Selesai']; 
        $orders = Order::where('customer_id', $customer->id) 
            ->whereIn('status', $statuses) 
            ->orderBy('id', 'desc') 
            ->get(); 
        return view('v_order.history', compact('orders')); 
    } 
 
    public function removeFromCart(Request $request, $id) 
    { 
        $customer = Customer::where('user_id', Auth::id())->first(); 
        $order = Order::where('customer_id', $customer->id)->where('status', 'pending')->first(); 
 
        if ($order) { 
            $orderItem = OrderItem::where('order_id', $order->id)->where('produk_id', $id)->first(); 

            if ($orderItem) { 
                $order->total_harga -= $orderItem->harga * $orderItem->quantity; 
                $orderItem->delete(); 
 
                if ($order->total_harga <= 0) { 
                    $order->delete(); 
                } else { 
                    $order->save(); 
                } 
            } 
        } 
        return redirect()->route('order.cart')->with('success', 'Produk berhasil dihapus dari keranjang'); 
    } 
 
    // ongkir 
    public function getProvinces() 
    { 
        $response = Http::withHeaders([ 
            'key' => env('RAJAONGKIR_API_KEY') 
        ])->get(env('RAJAONGKIR_BASE_URL') . '/province'); 
 
        return response()->json($response->json()); 
    } 
 
    public function getCities(Request $request) 
    { 
        $provinceId = $request->input('province_id'); 
        $response = Http::withHeaders([ 
            'key' => env('RAJAONGKIR_API_KEY') 
        ])->get(env('RAJAONGKIR_BASE_URL') . '/city', [ 
            'province' => $provinceId 
        ]); 
 
        return response()->json($response->json());
        } 
 
    public function getCost(Request $request) 
    { 
        $origin = $request->input('origin'); 
        $destination = $request->input('destination'); 
        $weight = $request->input('weight'); 
        $courier = $request->input('courier'); 
 
        $response = Http::withHeaders([ 
            'key' => env('RAJAONGKIR_API_KEY') 
        ])->post(env('RAJAONGKIR_BASE_URL') . '/cost', [ 
            'origin' => $origin, 
            'destination' => $destination, 
            'weight' => $weight, 
            'courier' => $courier, 
        ]); 
 
        return response()->json($response->json()); 
    } 
 
    public function selectShipping(Request $request) 
    { 
        $customer = Customer::where('user_id', Auth::id())->first(); 
        $order = Order::where('customer_id', $customer->id)->where('status', 'pending')->first(); 
        if (!$order || $order->orderItems->count() == 0) { 
            return redirect()->route('order.cart')->with('error', 'Keranjang belanja kosong.'); 
        } 
        return view('v_order.select_shipping', compact('order')); 
    } 
 
    public function updateongkir(Request $request) 
    { 
        $customer = Customer::where('user_id', Auth::id())->first();;; 
        $order = Order::where('customer_id', $customer->id)->where('status', 'pending')->first(); 
 
        if ($order) { 
            // Simpan data ongkir ke dalam order 
            $order->kurir = $request->input('kurir'); 
            $order->layanan_ongkir = $request->input('layanan_ongkir'); 
            $order->biaya_ongkir = $request->input('biaya_ongkir'); 
            $order->estimasi_ongkir = $request->input('estimasi_ongkir'); 
            $order->total_berat = $request->input('total_berat'); 
            $order->alamat = $request->input('alamat') . ', <br>' . $request->input('city_name') . ', <br>' . $request->input('province_name'); 
            $order->pos = $request->input('pos'); 
            $order->save(); 
            return redirect()->route('order.selectpayment'); 
        } 
 
        return back()->with('error', 'Gagal menyimpan data ongkir'); 
    } 
 
public function paymentToken(Request $request)
    {
        // Ensure user is authenticated
        if (!Auth::check()) {
            return response()->json(['error' => 'Anda harus login terlebih dahulu'], 401);
        }

        $user = Auth::user();
        $customer = Customer::where('user_id', $user->id)->first();

        if (!$customer) {
            return response()->json(['error' => 'Data customer tidak ditemukan'], 404);
        }

        $order = Order::where('customer_id', $customer->id)->where('status', 'pending')->first();

        if (!$order || $order->orderItems->count() === 0) {
            return response()->json(['error' => 'Keranjang belanja tidak ditemukan atau kosong.'], 404);
        }

        $order->load('orderItems.produk');
        $order->biaya_ongkir = $order->biaya_ongkir ?? 0;

        $totalHarga = 0;
        foreach ($order->orderItems as $item) {
            $totalHarga += $item->harga * $item->quantity;
        }

        $tax = round($totalHarga * 0.1);
        $grossAmount = $totalHarga + $tax + $order->biaya_ongkir;

        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = false;
        Config::$isSanitized = true;
        Config::$is3ds = true;

        $orderId = $order->id . '-' . time();
        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => (int) $grossAmount,
            ],
            'customer_details' => [
                'first_name' => $user->nama,
                'email' => $user->email,
                'phone' => $user->hp,
            ],
        ];

        try {
            $snapToken = Snap::getSnapToken($params);
        } catch (\Exception $e) {
            \Log::error('Failed to generate Midtrans snap token: ' . $e->getMessage(), [
                'order_id' => $order->id,
                'user_id' => $user->id,
            ]);

            return response()->json([
                'error' => 'Gagal membuat token pembayaran. Silakan coba lagi nanti.',
            ], 500);
        }

        return response()->json([
            'snapToken' => $snapToken,
            'totalHarga' => $totalHarga,
            'tax' => $tax,
            'totalBayar' => $grossAmount,
        ]);
    }

    public function selectPayment() 
    { 
        // Ensure user is authenticated
        if (!Auth::check()) {
            return redirect()->route('auth.redirect')->with('msgError', 'Silahkan login terlebih dahulu');
        }

        $user = Auth::user();
        $customer = Customer::where('user_id', $user->id)->first();

        if (!$customer) {
            return redirect()->route('beranda')->with('msgError', 'Data customer tidak ditemukan');
        }

        $order = Order::where('customer_id', $customer->id)->where('status', 'pending')->first(); 
        if (!$order || $order->orderItems->count() === 0) {
            return redirect()->route('order.cart')->with('error', 'Keranjang belanja tidak ditemukan atau kosong.');
        }

        $order->load('orderItems.produk');
        $order->biaya_ongkir = $order->biaya_ongkir ?? 0;

        // Pastikan total_price sudah dihitung dengan benar
        $totalHarga = 0;
        foreach ($order->orderItems as $item) {
            $totalHarga += $item->harga * $item->quantity;
        }

        $tax = round($totalHarga * 0.1);
        $grossAmount = $totalHarga + $tax + $order->biaya_ongkir;

        // Midtrans configuration
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = false;
        Config::$isSanitized = true;
        Config::$is3ds = true;

        // Generate unique order_id
        $orderId = $order->id . '-' . time();

        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => (int) $grossAmount,
            ],
            'customer_details' => [
                'first_name' => $user->nama,
                'email' => $user->email,
                'phone' => $user->hp,
            ],
        ];

        $snapToken = Snap::getSnapToken($params);
        return view('v_order.select_payment', [
            'order' => $order,
            'snapToken' => $snapToken,
            'totalHarga' => $totalHarga,
            'tax' => $tax,
            'totalBayar' => $grossAmount,
        ]);
    }

    public function callback(Request $request) 
    { 
        dd($request->all()); 
        $serverKey = config('midtrans.server_key'); 
        $hashed = hash("sha512", $request->order_id . $request->status_code . $request->gross_amount . $serverKey); 
        if ($hashed == $request->signature_key) { 
            $order = Order::find($request->order_id); 
            if ($order) { 
                $order->update(['status' => 'Paid']); 
            } 
        } 
    } 
 
    public function complete() 
    { 
        // Logika untuk halaman setelah pembayaran berhasil 
        // return view('v_order.complete'); 
        return redirect()->route('order.history')->with('success', 'Checkout berhasil'); 
    } 
 
    public function formOrderProses() 
    { 
        return view('backend.v_pesanan.formproses', [ 
            'judul' => 'Laporan', 
            'subJudul' => 'Laporan Pesanan Proses', 
        ]); 
        } 
 
    public function cetakOrderProses(Request $request) 
    { 
        // Menambahkan aturan validasi 
        $request->validate([ 
            'tanggal_awal' => 'required|date', 
            'tanggal_akhir' => 'required|date|after_or_equal:tanggal_awal', 
        ], [ 
            'tanggal_awal.required' => 'Tanggal Awal harus diisi.', 
            'tanggal_akhir.required' => 'Tanggal Akhir harus diisi.', 
            'tanggal_akhir.after_or_equal' => 'Tanggal Akhir harus lebih besar atau sama dengan Tanggal Awal.', 
        ]); 
 
        $tanggalAwal = $request->input('tanggal_awal'); 
        $tanggalAkhir = $request->input('tanggal_akhir'); 
 
        $order = Order::whereIn('status', ['Paid', 'Kirim'])->orderBy('id', 'desc')->get(); 
        return view('backend.v_pesanan.cetakproses', [ 
            'judul' => 'Laporan', 
            'subJudul' => 'Laporan Pesanan Proses', 
            'tanggalAwal' => $tanggalAwal, 
            'tanggalAkhir' => $tanggalAkhir, 
            'cetak' => $order 
        ]); 
    } 
 
    public function formOrderSelesai() 
    { 
        return view('backend.v_pesanan.formselesai', [ 
            'judul' => 'Laporan', 
            'subJudul' => 'Laporan Pesanan Selesai', 
        ]); 
    } 
 
    public function cetakOrderSelesai(Request $request) 
    { 
        // Menambahkan aturan validasi 
        $request->validate([ 
            'tanggal_awal' => 'required|date', 
            'tanggal_akhir' => 'required|date|after_or_equal:tanggal_awal', 
        ], [ 
            'tanggal_awal.required' => 'Tanggal Awal harus diisi.', 
            'tanggal_akhir.required' => 'Tanggal Akhir harus diisi.', 
            'tanggal_akhir.after_or_equal' => 'Tanggal Akhir harus lebih besar atau sama dengan Tanggal Awal.', 
        ]); 
 
        $tanggalAwal = $request->input('tanggal_awal'); 
        $tanggalAkhir = $request->input('tanggal_akhir'); 
 
        $order = Order::where('status', 'Selesai') 
            ->whereBetween('created_at', [$tanggalAwal, $tanggalAkhir]) 
            ->orderBy('id', 'desc') 
            ->get(); 
 
        $totalPendapatan = $order->sum(function ($row) { 
            return $row->total_harga + $row->biaya_ongkir; 
        }); 
 
        return view('backend.v_pesanan.cetakselesai', [ 
            'judul' => 'Laporan', 
            'subJudul' => 'Laporan Pesanan Selesai', 
            'tanggalAwal' => $tanggalAwal, 
            'tanggalAkhir' => $tanggalAkhir, 
            'cetak' => $order, 
            'totalPendapatan' => $totalPendapatan 
        ]); 
    } 
 
    public function invoiceBackend($id) 
    { 
        $order = Order::findOrFail($id); 
        return view('backend.v_pesanan.invoice', [ 
            'subJudul' => 'Pesanan Proses', 
            'judul' => 'Data Transaksi', 
            'order' => $order, 
        ]); 
    } 
 
    public function invoiceFrontend($id) 
    { 
        $order = Order::findOrFail($id); 
        return view('backend.v_pesanan.invoice', [ 
            'subJudul' => 'Pesanan Proses', 
            'judul' => 'Data Transaksi', 
            'order' => $order, 
        ]); 
    } 
}