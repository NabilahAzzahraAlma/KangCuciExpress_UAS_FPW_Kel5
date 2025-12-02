<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>{{ config('app.name', 'Kangcuci Laundry') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* Palette & utilities */
        :root {
            --green: #4CAF50;
            --accent: #FFC107;
            --muted: #6b7280;
            --card: #ffffff;
            --bg: #f7fcf7;
        }

        html,
        body {
            height: 100%
        }

        body {
            background: var(--bg);
            font-family: ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        .rounded-lg {
            border-radius: 0.75rem
        }

        .shadow-sm {
            box-shadow: 0 6px 18px rgba(15, 23, 42, 0.06)
        }

        .btn-primary {
            background: var(--green);
            color: white;
            padding: .75rem 1.25rem;
            border-radius: 999px;
            display: inline-block;
            font-weight: 700
        }

        .btn-ghost {
            background: transparent;
            border: 1px solid rgba(0, 0, 0, 0.06);
            padding: .5rem .9rem;
            border-radius: .5rem
        }

        /* layout */
        .grid-2 {
            display: grid;
            gap: 1.5rem;
            grid-template-columns: 1fr;
        }

        @media(min-width:992px) {
            .grid-2 {
                grid-template-columns: 1fr 1fr
            }
        }

        .grid-4 {
            display: grid;
            gap: 1rem;
            grid-template-columns: repeat(2, 1fr)
        }

        @media(min-width:768px) {
            .grid-4 {
                grid-template-columns: repeat(4, 1fr)
            }
        }

        .text-muted {
            color: var(--muted)
        }

        .label-pill {
            display: inline-block;
            padding: .35rem .6rem;
            border-radius: 999px;
            background: rgba(76, 175, 80, 0.12);
            color: var(--green);
            font-weight: 600;
            font-size: .9rem
        }

        /* list */
        .check {
            color: var(--green);
            font-weight: 700;
            margin-right: .6rem
        }

        /* layanan card */
        .card {
            background: var(--card);
            padding: 1rem;
            border-radius: 0.75rem;
            text-align: center;
            border: 1px solid rgba(0, 0, 0, 0.04)
        }

        .card:hover {
            transform: translateY(-6px);
            box-shadow: 0 10px 30px rgba(37, 99, 235, 0.06);
            transition: all .25s
        }

        /* footer */
        footer {
            background: var(--green);
            color: white;
            padding: 2rem 0;
            margin-top: 2rem;
            border-top-left-radius: 1rem;
            border-top-right-radius: 1rem
        }
    </style>
</head>

<body>

    <div class="container" style="padding-top:2rem; padding-bottom:3rem">
        <!-- NAVBAR -->
        <header style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.25rem">
            <div style="display:flex;align-items:center;gap:.6rem">
                <!-- inline svg logo -->
                <img src="{{ asset('img/logo.png') }}" alt="Kang Cuci Laundry Logo" class="h-9 w-auto" />
                <div style="font-weight:800;font-size:1.25rem;color:var(--green)">Kangcuci</div>
            </div>

            <nav style="display:flex;gap:1rem;align-items:center">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn-ghost">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="btn-ghost">Log in</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn-primary" style="display:inline-block">Daftar
                                Sekarang</a>
                        @endif
                    @endauth
                @endif
            </nav>
        </header>

        <!-- HERO -->
        <section
            style="background:linear-gradient(180deg,#f0fff0 0%, #ffffff 90%);border-radius:1rem;padding:2rem;margin-bottom:1.5rem;display:flex;gap:1.5rem;align-items:center">
            <div style="flex:1;min-width:250px">
                <h1 style="font-size:2.2rem;margin:0 0 .6rem 0;line-height:1.04">Layanan <span
                        style="color:var(--green)">Laundry Terbaik</span> di Kota Anda</h1>
                <p class="text-muted" style="margin:0 0 1rem">Pakaian bersih, rapi, dan wangi tanpa repot. Kami jemput &
                    antar — fast, safe, and friendly.</p>
                <div style="display:flex;gap:.75rem;align-items:center">
                    <a href="{{ route('register') }}" class="btn-primary">Pesan Sekarang</a>
                    <a href="https://wa.me/6281213917124" class="btn-ghost" target="_blank" rel="noopener noreferrer">
                        Hubungi via WhatsApp: 081213917124
                    </a>
                </div>


                <div style="display:flex;gap:1rem;margin-top:1.25rem;flex-wrap:wrap">
                    <span class="label-pill">Harga 7.000 / KG</span>
                    <span class="text-muted" style="font-size:.95rem">Gratis jemput & antar • Sehari beres (ketentuan
                        berlaku)</span>
                </div>
            </div>
        </section>

        <!-- SEPARATOR with subtle divider -->
        <div style="display:flex;align-items:center;gap:1rem;margin:1rem 0">
            <div style="flex:1;height:1px;background:rgba(0,0,0,0.06)"></div>
            <div style="font-weight:700;color:var(--muted);font-size:.95rem">Layanan Unggulan</div>
            <div style="flex:1;height:1px;background:rgba(0,0,0,0.06)"></div>
        </div>

        <!-- FEATURES ROW -->
        <section style="display:grid;grid-template-columns:repeat(1,1fr);gap:1rem;margin-bottom:1.25rem">
            <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:1rem">
                <!-- Feature 1 -->
                <div class="card" style="display:flex;flex-direction:column;align-items:center;padding:1.2rem">
                    <!-- inline SVG icon (reliable) -->
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" style="margin-bottom:.6rem">
                        <path d="M3 12h18" stroke="#4CAF50" stroke-width="1.6" stroke-linecap="round" />
                        <path d="M7 7h10v10H7z" stroke="#4CAF50" stroke-width="1.6" stroke-linejoin="round" />
                    </svg>
                    <div style="font-weight:700">Sehari Beres</div>
                    <div class="text-muted" style="font-size:.95rem;margin-top:.4rem">Opsional expres tanpa biaya
                        tambahan (ketentuan)</div>
                </div>

                <!-- Feature 2 -->
                <div class="card" style="display:flex;flex-direction:column;align-items:center;padding:1.2rem">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" style="margin-bottom:.6rem">
                        <path d="M3 7h18" stroke="#2563EB" stroke-width="1.6" stroke-linecap="round" />
                        <path d="M6 10l3 3 9-9" stroke="#2563EB" stroke-width="1.6" stroke-linecap="round"
                            stroke-linejoin="round" />
                    </svg>
                    <div style="font-weight:700">Gratis Antar Jemput</div>
                    <div class="text-muted" style="font-size:.95rem;margin-top:.4rem">Jemput & antar area terdekat</div>
                </div>

                <!-- Feature 3 -->
                <div class="card" style="display:flex;flex-direction:column;align-items:center;padding:1.2rem">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" style="margin-bottom:.6rem">
                        <circle cx="12" cy="12" r="9" stroke="#F59E0B" stroke-width="1.6" />
                        <path d="M8 12h8" stroke="#F59E0B" stroke-width="1.6" stroke-linecap="round" />
                    </svg>
                    <div style="font-weight:700">Bersih & Wangi</div>
                    <div class="text-muted" style="font-size:.95rem;margin-top:.4rem">Parfum pilihan, hasil wangi
                        tahan lama</div>
                </div>
            </div>
        </section>

        <!-- PROMO / BROCHURE STYLE SECTION -->
        <section class="rounded-lg shadow-sm"
            style="background:white;padding:1rem;margin-bottom:1.5rem;display:grid;grid-template-columns:1fr;gap:1rem">
            <div style="display:flex;gap:1rem;align-items:center;flex-wrap:wrap">
                <div style="flex:1;min-width:240px">
                    <div style="font-size:1.4rem;font-weight:800;margin-bottom:.4rem">PROMO SERVICE</div>
                    <div class="text-muted" style="margin-bottom:.6rem">Sehari beres, gratis antar jemput, bersih &
                        rapi. 1 pelanggan = 1 mesin. Pilih parfum sesuai selera.</div>

                    <ul style="list-style:none;padding:0;margin:0">
                        <li style="display:flex;align-items:flex-start;margin-bottom:.5rem"><span
                                class="check">✔</span><span class="text-muted">Sehari beres tanpa harga
                                express</span></li>
                        <li style="display:flex;align-items:flex-start;margin-bottom:.5rem"><span
                                class="check">✔</span><span class="text-muted">Gratis antar jemput</span></li>
                        <li style="display:flex;align-items:flex-start;margin-bottom:.5rem"><span
                                class="check">✔</span><span class="text-muted">Bersih, wangi, rapih</span></li>
                        <li style="display:flex;align-items:flex-start;"><span class="check">✔</span><span
                                class="text-muted">1 pelanggan 1 mesin (tidak dicampur)</span></li>
                    </ul>

                    <div style="margin-top:1rem">
                        <a href="{{ route('register') }}" class="btn-primary" style="margin-right:.6rem">Buat
                            Pesanan</a>
                        <a href="https://wa.me/6281213917124" class="btn-ghost" target="_blank">Chat WA</a>
                    </div>
                </div>

                <!-- HERO IMAGE (brosur uploaded) -->
                <div style="flex:0 0 340px;display:flex;justify-content:center">
                    <!-- using the local uploaded image path per your request -->
                    <img src="{{ asset('img/brosur.jpg') }}" alt="brosur kangcuci"
                        style="width:270px;border-radius:12px;object-fit:cover;box-shadow:0 12px 30px rgba(2,6,23,.08)"
                        onerror="this.style.display='none'">
                </div>
            </div>
        </section>

        <!-- KATEGORI & LAYANAN GRID (cards with reliable icon fallback) -->
        <section style="margin-bottom:1.5rem">
            <h2 style="margin-bottom:.75rem;font-size:1.25rem;font-weight:800">Semua Layanan</h2>

            <div class="grid-4">
                @php
                    $layanan = [
                        [
                            'nama' => 'Sepatu',
                            'img' => 'https://img.icons8.com/color/96/shoes.png',
                            'desc' => 'Cuci sepatu kain/kanvas/mesh.',
                        ],
                        [
                            'nama' => 'Baju',
                            'img' => 'https://img.icons8.com/color/96/t-shirt.png',
                            'desc' => 'Baju harian hingga premium.',
                        ],
                        [
                            'nama' => 'Kiloan',
                            'img' => 'https://img.icons8.com/color/96/scale.png',
                            'desc' => 'Sistem per kilo, cuci-lipat-setrika.',
                        ],
                        [
                            'nama' => 'Boneka',
                            'img' => 'https://img.icons8.com/color/96/teddy-bear.png',
                            'desc' => 'Boneka kecil hingga besar.',
                        ],
                        [
                            'nama' => 'Bed Cover',
                            'img' => 'https://img.icons8.com/color/96/bed.png',
                            'desc' => 'Bed cover, duvet, blanket.',
                        ],
                        [
                            'nama' => 'Gorden',
                            'img' => 'https://img.icons8.com/color/96/towel.png',
                            'desc' => 'Gorden rumah ukuran kecil-besar.',
                        ],
                        [
                            'nama' => 'Tas',
                            'img' => 'https://img.icons8.com/color/96/backpack.png',
                            'desc' => 'Tas ransel & handbag.',
                        ],
                        [
                            'nama' => 'Jas',
                            'img' => asset('img/suit.png'),
                            'desc' => 'Dry-clean jas & formal.',
                        ],
                    ];
                @endphp

                @foreach ($layanan as $item)
                    <label class="card"
                        style="cursor:pointer;display:flex;flex-direction:column;align-items:center">
                        <input type="checkbox" name="layanan[]" value="{{ $item['nama'] }}" style="display:none">
                        <!-- image with fallback: try link first, if fails user device will show no-img but it's acceptable -->
                        <img src="{{ $item['img'] }}" alt="{{ $item['nama'] }}"
                            style="width:64px;height:64px;object-fit:contain;margin-bottom:.6rem"
                            onerror="this.style.display='none'">
                        <div style="font-weight:700">{{ $item['nama'] }}</div>
                        <div class="text-muted" style="font-size:.9rem;margin-top:.35rem;text-align:center">
                            {{ $item['desc'] }}</div>
                    </label>
                @endforeach
            </div>
        </section>

        <!-- SEPARATOR -->
        <div style="height:1px;background:rgba(0,0,0,0.04);margin:1.5rem 0"></div>

        <!-- TESTIMONIALS -->
        <!-- TESTIMONIALS - DINAMIS DARI DATABASE -->
        <section>
            <h3 style="font-weight:800;margin-bottom:.75rem">Apa Kata Pelanggan</h3>
            
            @php
                // Ambil komplain yang sudah selesai (status = 'selesai')
                $testimonials = App\Models\Complaint::with('user')
                    ->where('status', 'selesai')
                    ->latest()
                    ->take(6) // Tampilkan maksimal 6 testimonial
                    ->get();
                
                // Warna background random untuk avatar
                $colors = ['#e8f6ef', '#eef8ff', '#fff6e6', '#ffe8f0', '#f0e8ff', '#e8f9ff'];
            @endphp

            @if($testimonials->count() > 0)
                <div style="display:grid;grid-template-columns:repeat(1,1fr);gap:1rem">
                    @foreach($testimonials as $index => $testimonial)
                        <div style="display:flex;gap:1rem;align-items:flex-start;padding:1rem;background:rgba(255,255,255,0.6);border-radius:8px;border:1px solid rgba(0,0,0,0.05)">
                            <!-- Avatar dengan Initial User -->
                            <div style="width:52px;height:52px;border-radius:999px;background:{{ $colors[$index % 6] }};display:flex;align-items:center;justify-content:center;font-weight:700;font-size:1.2rem;flex-shrink:0">
                                {{ strtoupper(substr($testimonial->user->name ?? 'A', 0, 1)) }}
                            </div>
                            <div style="flex:1">
                                <div style="font-weight:700;font-size:1rem">{{ $testimonial->user->name ?? 'Anonymous' }}</div>
                                <div style="font-size:0.85rem;color:#666;margin-bottom:0.35rem;font-weight:600">
                                    {{ $testimonial->title }}
                                </div>
                                <div class="text-muted" style="font-size:0.95rem;line-height:1.5">
                                    "{{ Str::limit($testimonial->message, 150) }}"
                                </div>
                                <div style="font-size:0.8rem;color:#aaa;margin-top:0.5rem;font-style:italic">
                                    ✅ {{ $testimonial->created_at->diffForHumans() }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <!-- Fallback: Testimonial Default jika belum ada komplain selesai -->
                <div style="display:grid;grid-template-columns:repeat(1,1fr);gap:1rem">
                    <div style="display:flex;gap:1rem;align-items:flex-start">
                        <div style="width:52px;height:52px;border-radius:999px;background:#e8f6ef;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:1.2rem">R</div>
                        <div>
                            <div style="font-weight:700">Rina</div>
                            <div class="text-muted">"Laundry terbaik! Cepat, rapi, dan aromanya awet sampai seminggu!"</div>
                        </div>
                    </div>

                    <div style="display:flex;gap:1rem;align-items:flex-start">
                        <div style="width:52px;height:52px;border-radius:999px;background:#eef8ff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:1.2rem">B</div>
                        <div>
                            <div style="font-weight:700">Teh Uri</div>
                            <div class="text-muted">"Cpet slesai, Rapi, Wangi, Bersih. Pelayanan nya ramah. Loundry nya recomnd bngt deh"</div>
                        </div>
                    </div>

                    <div style="display:flex;gap:1rem;align-items:flex-start">
                        <div style="width:52px;height:52px;border-radius:999px;background:#fff6e6;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:1.2rem">S</div>
                        <div>
                            <div style="font-weight:700">Anggita Larasati</div>
                            <div class="text-muted">"Pelayanan ramah, hasil cucian bersih, rapih gratis ongkir pula. Auto jd langganan ini mah"</div>
                        </div>
                    </div>
                </div>
            @endif
        </section>

    </div>

    <!-- FOOTER -->
    <footer>
        <div class="container" style="display:flex;flex-direction:column;align-items:center;gap:.75rem">
            <div style="font-weight:800;font-size:1.1rem">Hubungi Kami</div>
            <div class="text-muted" style="color:rgba(255,255,255,0.9)">Instagram: <a
                    href="https://www.instagram.com/laundrykangcuci/"
                    style="color:white;text-decoration:underline">@laundrykangcuci</a> • WA: <a
                    href="https://wa.me/6281213917124" class="whatsapp-link" target="_blank">
                    Hubungi via WhatsApp: 081213917124
                </a></div>
            <div style="font-size:.85rem;color:rgba(255,255,255,0.85)">© {{ date('Y') }} Kangcuci Laundry. All
                rights reserved.</div>
        </div>
    </footer>

    <script>
        // small interaction for layanan-card checkbox toggle (visual only)
        document.querySelectorAll('label.card').forEach(l => {
            l.addEventListener('click', function(e) {
                // prevent double click on links
                const input = this.querySelector('input[type="checkbox"]');
                if (input) {
                    input.checked = !input.checked;
                    this.style.borderColor = input.checked ? "rgba(59,130,246,0.9)" : "";
                    this.style.background = input.checked ? "rgba(59,130,246,0.06)" : "";
                }
            });
        });
    </script>

</body>

</html>
