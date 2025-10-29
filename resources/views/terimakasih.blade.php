<x-app-layout> {{-- Menggunakan layout app.blade.php --}}

    {{-- Judul Halaman Spesifik --}}
    <x-slot name="title">
        Pesanan Diterima - PenjahitKu
    </x-slot>

     {{-- Slot CSS Tambahan (Gaya untuk menengahkan) --}}
    <x-slot name="styles">
        <style>
             /* Section utama dibuat flex untuk menengahkan box */
             .thank-you-section {
                flex-grow: 1; /* Ambil sisa tinggi */
                display: flex;
                justify-content: center;
                align-items: center;
                text-align: center;
                padding: 3rem 1.5rem; /* Padding atas/bawah dan samping */
            }
            /* Box konten */
            .thank-you-box {
                background: var(--white-color);
                padding: 3rem; /* Padding internal box */
                border-radius: 8px;
                box-shadow: 0 4px 15px rgba(0,0,0,0.1);
                border: 1px solid var(--grey-color);
                max-width: 600px; /* Batasi lebar box */
                width: 100%;
            }
            /* Ikon centang */
            .thank-you-box .icon { /* Ganti i jadi class .icon */
                font-size: 4rem;
                color: var(--primary-color);
                margin-bottom: 1.5rem;
            }
            /* Judul */
            .thank-you-box h1 {
                font-size: 2.5rem; /* Ukuran font judul */
                color: var(--dark-color);
                margin-bottom: 1rem;
                font-weight: 600; /* Tambah ketebalan */
            }
            /* Paragraf pesan */
            .thank-you-box p {
                font-size: 1.2rem; /* Ukuran font pesan */
                color: #555;
                margin-bottom: 2rem;
            }
            /* Pastikan tombol menggunakan style .btn */
        </style>
    </x-slot>

    {{-- Konten Utama Halaman Terima Kasih --}}
    {{-- Gunakan div dengan class thank-you-section --}}
    <div class="thank-you-section">
        <div class="thank-you-box">
            {{-- Ganti i jadi div dengan class icon --}}
            <div class="icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <h1>Terima Kasih!</h1>

            {{-- Baca Flash Session dari Backend --}}
            @if (session('lastOrder'))
                @php $orderData = session('lastOrder'); @endphp
                <p id="thank-you-message">
                    Pesanan Anda #{{ $orderData['orderId'] }} telah berhasil kami terima.<br>
                    Total belanja Anda: <strong>Rp {{ number_format($orderData['totalPrice'], 0, ',', '.') }}</strong>
                </p>
            @else
                <p id="thank-you-message">Pesanan Anda telah berhasil kami buat.<br>Tim kami akan segera memprosesnya.</p>
            @endif

            {{-- Tombol kembali (gunakan class .btn .btn-primary) --}}
            <a href="{{ route('home') }}" class="btn btn-primary">Kembali ke Beranda</a>
        </div>
    </div>

    {{-- Slot JavaScript Tambahan (Hanya update counter) --}}
    <x-slot name="scripts">
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                 // Update counter header menjadi 0
                 const cartCountEl = document.getElementById('cart-count-header');
                 if(cartCountEl) cartCountEl.textContent = 0;
            });
        </script>
    </x-slot>

</x-app-layout>