@verbatim
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>RakitdiLabs</title>
<link rel="icon" href="/favicon.ico" sizes="48x48">
<link rel="icon" href="/favicon.svg" type="image/svg+xml">
<link rel="apple-touch-icon" href="/apple-touch-icon.png">
<meta name="description" content="RakitdiLabs bantu bikin aplikasi, website, sistem kantor, dashboard, dan chatbot AI untuk usaha Anda. Coba dulu prototipenya, cocok baru lanjut.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@500;600;700;800&display=swap">
<style>
/* VOICE  studio kecil yang percaya diri: tenang, langsung, tanpa jargon
   IDEA   meja kerja tukang rakit: tampilan aplikasi yang sudah jadi ditumpuk di atas meja gelap, lampu oranye
   PICTURE tumpukan tiga layar aplikasi buatan RakitdiLabs, miring di atas lingkaran oranye
   COLOUR tema ungu-magenta: hero gradasi #2E0B5E ke #F0405E, aksen pink-oranye, kuning #FFC93C untuk dekorasi, konten putih
   TYPE   Outfit untuk judul, Inter untuk teks
   LAYOUT laptop: judul kiri, tumpukan layar kanan; HP: judul, gambar, tombol */
:root{color-scheme:dark;--bg:#15120F;--panel:#1E1915;--line:#3B3129;--ink:#FBF7F2;--mute:#D8CABB;--acc:#FF8A4C;--paper:#FBF7F2;--pink:#15120F;--pmute:#5E554C}
*{box-sizing:border-box;min-width:0}
html{scroll-behavior:smooth;scroll-padding-top:76px}
body{margin:0;background:var(--bg);color:var(--ink);font:16px/1.6 Inter,system-ui,sans-serif;overflow-x:clip}
h1,h2,h3{font-family:Poppins,Inter,sans-serif;line-height:1.08;letter-spacing:-.02em;margin:0;text-wrap:balance}
p{margin:0}img{max-width:100%;display:block}a{color:inherit}
.w{max-width:1200px;margin:0 auto}
.band{padding:clamp(48px,7vw,96px) max(5vw,16px)}
.btn{display:inline-flex;align-items:center;gap:10px;min-height:48px;padding:0 22px;border-radius:12px;font-weight:700;text-decoration:none;border:2px solid var(--acc);cursor:pointer;font-size:16px;font-family:inherit}
.btn.p{background:var(--acc);color:#15120F}.btn.g{background:transparent;color:var(--ink)}
.btn:hover{filter:brightness(1.08)}.btn:focus-visible,a:focus-visible,button:focus-visible,input:focus-visible,select:focus-visible,textarea:focus-visible{outline:3px solid var(--acc);outline-offset:3px}
.e{display:none}html.en .e{display:revert}html.en .i{display:none}
h2{font-size:clamp(30px,4vw,44px)}
.lead{font-size:17px;color:var(--mute);max-width:62ch}
@media (prefers-reduced-motion:reduce){*,*::before,*::after{animation:none!important;transition:none!important}html{scroll-behavior:auto}}
</style>
<script defer src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/js/brands.min.js"></script>
<script defer src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/js/fontawesome.min.js"></script>
</head>
<body>

<style>
.nav{position:sticky;top:0;z-index:10;background:rgba(21,18,15,.92);backdrop-filter:blur(8px);border-bottom:1px solid var(--line);padding:0 max(5vw,16px)}
.nav .w{display:flex;align-items:center;gap:20px;min-height:68px;flex-wrap:wrap}
.logo{font:800 24px Poppins,sans-serif;letter-spacing:-.5px;text-decoration:none}.logo b{color:var(--acc);font-weight:800}
.links{display:flex;gap:22px;flex:1;flex-wrap:wrap}.links a{text-decoration:none;color:var(--mute);font-weight:600;font-size:15px}.links a:hover{color:var(--ink)}
.lang{display:flex;border:1.5px solid var(--line);border-radius:10px;overflow:hidden}
.lang button{background:none;border:0;color:var(--mute);font:700 14px Inter,sans-serif;padding:0 12px;min-height:40px;cursor:pointer}
.lang button[aria-pressed=true]{background:var(--acc);color:#15120F}
.nav .btn{min-height:42px;padding:0 16px;font-size:15px}
@media(max-width:1040px){.links{display:none}.nav .w{justify-content:space-between}.logo{flex:1}}
</style>
<header class="nav"><div class="w">
<a class="logo" href="#top">Rakitdi<b>Labs</b></a>
<nav class="links" aria-label="Menu">
<a href="#layanan"><span class="i">Layanan</span><span class="e">Services</span></a>
<a href="#karya"><span class="i">Portofolio</span><span class="e">Portfolio</span></a>
<a href="#kasus"><span class="i">Contoh Kasus</span><span class="e">Use Cases</span></a>
<a href="#cara"><span class="i">Cara Kerja</span><span class="e">Process</span></a>
<a href="#faq"><span class="i">Tanya Jawab</span><span class="e">FAQ</span></a>
<a href="#kontak"><span class="i">Kontak</span><span class="e">Contact</span></a>
</nav>
<div class="lang" role="group" aria-label="Bahasa / Language"><button id="l-id" aria-pressed="true">ID</button><button id="l-en" aria-pressed="false">EN</button></div>
<a class="btn p wa" href="https://wa.me/6283172181333" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i>WhatsApp</a>
</div></header>

<style>
.hero{display:grid;grid-template-columns:minmax(0,1.05fr) minmax(0,1fr);gap:clamp(24px,4vw,56px);align-items:center}
.hero h1{font-size:clamp(38px,5.6vw,64px);font-weight:800}
.hero h1 .k{color:var(--acc)}
.hero .lead{margin:14px 0 30px}
.role{display:inline-flex;margin-top:20px;font:700 15px Inter,sans-serif;color:#2A0A57;background:#FFC93C;border-radius:999px;padding:7px 16px}
.cta{display:flex;gap:12px;flex-wrap:wrap}
.trust{display:flex;gap:10px 22px;flex-wrap:wrap;margin-top:28px;color:var(--mute);font-size:15px;font-weight:600}
.trust>span{display:flex;align-items:center;gap:8px}.trust svg{flex:none}
.stack{position:relative;aspect-ratio:1.18;max-width:600px;width:100%;justify-self:center}
.stack .sun{position:absolute;width:62%;aspect-ratio:1;border-radius:50%;background:var(--acc);right:8%;top:10%}
.stack img{position:absolute;border-radius:14px;border:4px solid #2B231C;box-shadow:0 22px 44px rgba(0,0,0,.5);object-fit:cover;object-position:top left;transition:transform .5s}
.stack .a{left:0;top:12%;width:66%;aspect-ratio:1.6;transform:rotate(-6deg)}
.stack .b{right:0;top:0;width:58%;aspect-ratio:1.6;transform:rotate(5deg)}
.stack .c{left:20%;bottom:2%;width:64%;aspect-ratio:1.6;transform:rotate(-1deg)}
.stack:hover .a{transform:rotate(-8deg) translate(-8px,-6px)}.stack:hover .b{transform:rotate(7deg) translate(8px,-6px)}
.note{font-size:13px;color:var(--mute)}
@media(max-width:820px){.hero{grid-template-columns:minmax(0,1fr)}.stack{max-width:520px;order:2}.hero .txt{order:1}.hero .cta{order:3}}
</style>
<section class="band" id="top"><div class="w hero">
<div class="txt">
<h1><span class="i">Butuh sistem atau aplikasi? <span class="k">Kami buatkan.</span></span><span class="e">Need a system or an app? <span class="k">We build it.</span></span></h1>
<p class="role"><span class="i">Konsultan teknologi &amp; AI untuk bisnis</span><span class="e">Technology &amp; AI consultants for business</span></p>
<p class="lead"><span class="i">Excel di mana-mana, chat menumpuk, laporan selalu telat? Kami bantu cari sumber masalahnya, lalu buatkan aplikasi, website, sistem kantor, atau AI yang pas untuk usaha Anda. Coba dulu prototipenya, cocok baru lanjut.</span><span class="e">RakitdiLabs is both a consultancy and a build team. We help map your business problems, then build the apps, websites, office systems and AI solutions that replace scattered spreadsheets, overflowing chats and late reports. You try the prototype first, then decide.</span></p>
<div class="cta">
<a class="btn p wa" href="https://wa.me/6283172181333" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i><span class="i">Chat WhatsApp</span><span class="e">Chat on WhatsApp</span></a>
<a class="btn g" href="#kasus"><span class="i">Lihat contoh kasus</span><span class="e">See examples</span></a>
</div>
<div class="trust">
<span><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#FF8A4C" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 5 5 9-10"/></svg><span class="i">Coba prototipe dulu</span><span class="e">Try a prototype first</span></span>
<span><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#FF8A4C" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 5 5 9-10"/></svg><span class="i">Bayar bertahap</span><span class="e">Pay per stage</span></span>
<span><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#FF8A4C" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 5 5 9-10"/></svg><span class="i">Kode jadi milik Anda</span><span class="e">You own the code</span></span>
</div>
</div>
<div class="stack" aria-hidden="true">
<div class="sun"></div>
<img class="a" src="/img/hero-a.jpg" alt="">
<img class="b" src="/img/hero-b.jpg" alt="">
<img class="c" src="/img/hero-c.jpg" alt="">
</div>
</div></section>

<style>
.light{background:var(--paper);color:var(--pink)}
.light .lead{color:var(--pmute)}
.probs{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:16px;margin-top:36px}
.pr{background:#fff;border:1px solid #EADFD3;border-radius:18px;padding:22px;display:flex;flex-direction:column;gap:14px}
.pr .q{font:600 18px/1.3 Poppins,sans-serif}
.pr .arrow{display:flex;align-items:center;gap:8px;font-size:13px;font-weight:700;color:#B4471A}
.pr .s{font-size:15px;color:var(--pmute)}
@media(max-width:980px){.probs{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:560px){.probs{grid-template-columns:minmax(0,1fr)}}
</style>
<section class="band light"><div class="w">
<h2><span class="i">Pernah mengalami ini?</span><span class="e">Sound familiar?</span></h2>
<p class="lead" style="margin-top:14px"><span class="i">Mau toko, gudang, klinik, atau kontraktor, keluhannya sering mirip. Ini beberapa di antaranya.</span><span class="e">Shops, warehouses, clinics or contractors, the complaints are often alike. Here are a few.</span></p>
<div class="probs">
<div class="pr"><p class="q"><span class="i">Admin capek membalas pertanyaan yang itu-itu saja</span><span class="e">Admins answer the same chats all day</span></p><p class="arrow">→ <span class="i">Bot &amp; AI</span><span class="e">Bots &amp; AI</span></p><p class="s"><span class="i">Bot yang menjawab soal harga, stok, dan jadwal, sekalian mencatat pesanan.</span><span class="e">A bot answers prices, stock and schedules, then logs the order.</span></p></div>
<div class="pr"><p class="q"><span class="i">Stok di Excel beda dengan barang di gudang</span><span class="e">Spreadsheet stock never matches the warehouse</span></p><p class="arrow">→ <span class="i">Sistem bisnis / ERP</span><span class="e">Business system / ERP</span></p><p class="s"><span class="i">Stok otomatis berubah tiap ada transaksi, dan Anda diingatkan sebelum barang habis.</span><span class="e">Stock updates with every sale and warns before running out.</span></p></div>
<div class="pr"><p class="q"><span class="i">Baru ketahuan rugi pas akhir bulan</span><span class="e">Losses only show up at month end</span></p><p class="arrow">→ <span class="i">Dashboard &amp; laporan</span><span class="e">Dashboards &amp; reports</span></p><p class="s"><span class="i">Angka hari ini bisa dicek hari ini juga. Ringkasannya dikirim ke WhatsApp.</span><span class="e">Today's numbers today, with a summary sent to WhatsApp.</span></p></div>
<div class="pr"><p class="q"><span class="i">Pengajuan biaya tenggelam di grup chat</span><span class="e">Expense requests get lost in group chats</span></p><p class="arrow">→ <span class="i">Approval &amp; alur kerja</span><span class="e">Approvals &amp; workflows</span></p><p class="s"><span class="i">Cukup isi satu formulir. Jelas siapa yang harus menyetujui dan sudah sampai mana.</span><span class="e">One form, with a clear approver and status.</span></p></div>
<div class="pr"><p class="q"><span class="i">Orang cari info usaha Anda di internet, tapi tidak ketemu</span><span class="e">People search for your business and find nothing</span></p><p class="arrow">→ <span class="i">Website</span><span class="e">Websites</span></p><p class="s"><span class="i">Profil usaha, produk, harga, lokasi, dan kontak terkumpul di satu website.</span><span class="e">Your profile, products, prices, location and contacts on one website.</span></p></div>
<div class="pr"><p class="q"><span class="i">Laporan dari lapangan telat dan sering tidak lengkap</span><span class="e">Field reports arrive late and incomplete</span></p><p class="arrow">→ <span class="i">Aplikasi lapangan</span><span class="e">Field apps</span></p><p class="s"><span class="i">Staf mengisi dari HP, lengkap dengan foto dan lokasi. Kantor langsung bisa lihat.</span><span class="e">Staff report from their phones with photos and location. The office sees it right away.</span></p></div>
<div class="pr"><p class="q"><span class="i">Pesanan dari marketplace masih diketik ulang satu per satu</span><span class="e">Marketplace orders are still retyped one by one</span></p><p class="arrow">→ <span class="i">Integrasi &amp; API</span><span class="e">Integrations &amp; APIs</span></p><p class="s"><span class="i">Pesanan, pembayaran, dan stok masuk otomatis, tidak perlu diketik lagi.</span><span class="e">Orders, payments and stock sync between your apps.</span></p></div>
<div class="pr"><p class="q"><span class="i">Sistem sering error, pembuatnya susah dihubungi</span><span class="e">The system keeps failing and its builder is unreachable</span></p><p class="arrow">→ <span class="i">Perawatan sistem</span><span class="e">System maintenance</span></p><p class="s"><span class="i">Kami cek kondisinya, perbaiki, lalu bantu rawat ke depannya.</span><span class="e">We check it, fix it, then help look after it.</span></p></div>
</div>
<p class="fine"><span class="i">Masalah Anda belum ada di sini?</span><span class="e">Don't see your problem here?</span> <a href="https://wa.me/6283172181333" target="_blank" rel="noopener"><span class="i">Ceritakan saja lewat WhatsApp.</span><span class="e">Just tell us on WhatsApp.</span></a></p>
</div></section>

<style>
.groups{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px;margin-top:36px;align-items:start}
.grp{background:var(--panel);border:1px solid var(--line);border-radius:20px;padding:22px 24px 10px}
.grp h3{font-size:21px;display:flex;align-items:center;gap:12px;margin-bottom:8px}
.ic{width:40px;height:40px;border-radius:11px;background:var(--acc);display:grid;place-items:center;flex:none}
.sv{display:grid;grid-template-columns:88px minmax(0,1fr) auto;gap:14px;align-items:center;padding:12px 0;border-top:1px solid #332A22}
.sv img{width:88px;height:55px;border-radius:9px;object-fit:cover;object-position:top left;border:1px solid var(--line)}
.sv b{display:block;font:600 16px/1.3 Poppins,sans-serif}
.sv small{display:block;font-size:14px;color:var(--mute);line-height:1.4;margin-top:2px}
.pr2{text-align:right;white-space:nowrap}.pr2 i{display:block;font-style:normal;font-size:12px;color:#B9AA9A}.pr2 strong{font:700 18px Poppins,sans-serif;color:var(--acc)}
.fine{margin-top:20px;font-size:14px;color:var(--mute)}
@media(max-width:900px){.groups{grid-template-columns:minmax(0,1fr)}}
@media(max-width:440px){.sv{grid-template-columns:64px minmax(0,1fr)}.sv img{width:64px;height:40px}.pr2{grid-column:2;text-align:left}}
</style>
<section class="band" id="layanan"><div class="w">
<h2><span class="i">12 layanan, dari ide sampai perawatan</span><span class="e">12 services, from idea to upkeep</span></h2>
<p class="lead" style="margin-top:14px"><span class="i">Angka di bawah ini harga mulai. Harga pastinya tergantung kebutuhan Anda, dan semuanya kami tulis jelas di penawaran.</span><span class="e">Prices below are starting prices. The final price depends on your needs and is written clearly in our quote.</span></p>
<svg width="0" height="0" style="position:absolute" aria-hidden="true"><defs><linearGradient id="sig" gradientUnits="userSpaceOnUse" x1="2" y1="2" x2="22" y2="22"><stop offset="0" stop-color="#7B2FF7"/><stop offset="1" stop-color="#FF4D6D"/></linearGradient></defs></svg>
<div class="groups" id="groups"></div>
<p class="fine"><span class="i">Harga belum termasuk server, domain, dan biaya langganan layanan lain.</span><span class="e">Servers, domains and third-party subscriptions not included.</span></p>
</div></section>

<style>
.karya{display:grid;gap:clamp(36px,5vw,64px);margin-top:40px}
.kr{display:grid;grid-template-columns:minmax(0,1.35fr) minmax(0,1fr);gap:clamp(24px,4vw,52px);align-items:center}
.kr.rev .shot{order:2}
.shot{background:#2B231C;border-radius:16px;padding:0 8px 8px;box-shadow:0 24px 48px rgba(0,0,0,.45)}
.shot .bar{display:flex;gap:6px;padding:11px 6px}.shot .bar i{width:10px;height:10px;border-radius:50%;background:#4A3E33}
.shot img{width:100%;aspect-ratio:1.6;object-fit:cover;object-position:top left;border-radius:9px;background:#fff}
.kt .cat{font-size:14px;font-weight:700;color:var(--acc)}
.kt h3{font-size:clamp(24px,2.6vw,30px);margin:10px 0 14px}
.kt .ds{color:var(--mute);font-size:16.5px}
.chips{list-style:none;padding:0;margin:18px 0 0;display:flex;flex-wrap:wrap;gap:8px}
.chips li{font-size:13.5px;font-weight:600;border:1.5px solid var(--line);border-radius:999px;padding:6px 12px}
.chips.flow{counter-reset:tahap}.flow li{counter-increment:tahap}.flow li::before{content:counter(tahap) ". ";color:#E8325A}
.soon{aspect-ratio:1.6;display:grid;place-items:center;border-radius:9px;border:2px dashed #CBBBE8;background:#F8F4FF;color:#5F5878;font-weight:700}
@media(max-width:820px){.kr{grid-template-columns:minmax(0,1fr)}.kr.rev .shot{order:0}}
</style>
<section class="band" id="karya" style="border-top:1px solid var(--line)"><div class="w">
<h2><span class="i">Beberapa proyek tim kami</span><span class="e">Some of our team's projects</span></h2>
<p class="lead" style="margin-top:14px"><span class="i">Semua ini pernah digarap langsung oleh anggota tim kami. Demi privasi klien, nama, logo, dan datanya kami samarkan, dan sebagian gambar kami buat ulang sebagai ilustrasi.</span><span class="e">Real projects built by members of the RakitdiLabs team. Client names, logos and data are masked, and some screens are redrawn as illustrations.</span></p>
<div class="karya">
<article class="kr">
<div class="shot"><div class="bar"><i></i><i></i><i></i></div><img src="/img/shot-1.jpg" alt=""></div>
<div class="kt"><p class="cat"><span class="i">Sistem bisnis / ERP</span><span class="e">Business system / ERP</span></p><h3><span class="i">ERP untuk usaha dagang &amp; distribusi</span><span class="e">ERP for trading &amp; distribution</span></h3><p class="ds"><span class="i">ERP untuk usaha dagang yang belanja dari pemasok lokal dan impor, dibangun bertahap. Invoice dari pemasok dicek, dibuatkan PO, lalu diteruskan ke bagian keuangan. Ada juga daftar tugas harian dan asisten AI.</span><span class="e">A phased ERP for a business buying from local and overseas suppliers. Supplier invoices are checked, turned into POs and sent to finance, with a daily task list and an AI assistant.</span></p><ul class="chips"><li><span class="i">Pembelian &amp; invoice</span><span class="e">Purchasing &amp; invoices</span></li><li><span class="i">Penjualan</span><span class="e">Sales</span></li><li><span class="i">Laporan keuangan</span><span class="e">Financial reports</span></li><li><span class="i">Monitoring impor</span><span class="e">Import tracking</span></li><li><span class="i">Asisten AI</span><span class="e">AI assistant</span></li></ul></div>
</article>
<article class="kr rev">
<div class="shot"><div class="bar"><i></i><i></i><i></i></div><img src="/img/shot-2.jpg" alt=""></div>
<div class="kt"><p class="cat"><span class="i">Website &amp; otomasi</span><span class="e">Website &amp; automation</span></p><h3><span class="i">Website katalog yang sinkron dengan spreadsheet</span><span class="e">Catalog website synced with a spreadsheet</span></h3><p class="ds"><span class="i">Katalog online toko fashion yang mengambil harga dan stok langsung dari spreadsheet. Produk baru otomatis tayang di Instagram dan terkirim ke grup WhatsApp reseller, jadi admin cukup input sekali.</span><span class="e">A catalog website for a fashion store that reads prices and stock straight from a spreadsheet. New products are auto-posted to Instagram and sent to reseller WhatsApp groups, so the admin only updates data once.</span></p><ul class="chips"><li><span class="i">Katalog web</span><span class="e">Web catalog</span></li><li><span class="i">Sinkron spreadsheet</span><span class="e">Spreadsheet sync</span></li><li><span class="i">Auto-post Instagram</span><span class="e">Instagram auto-post</span></li><li><span class="i">Broadcast grup WA</span><span class="e">WhatsApp group broadcast</span></li></ul></div>
</article>
<article class="kr">
<div class="shot"><div class="bar"><i></i><i></i><i></i></div><img src="/img/shot-3.jpg" alt=""></div>
<div class="kt"><p class="cat"><span class="i">Dashboard &amp; integrasi</span><span class="e">Dashboard &amp; integration</span></p><h3><span class="i">Dashboard supply chain distributor</span><span class="e">Distributor supply-chain dashboard</span></h3><p class="ds"><span class="i">Dashboard untuk distributor barang konsumsi, dengan tampilan berbeda untuk pemilik, sales, purchasing, dan gudang. Isinya reseller yang perlu dihubungi, perkiraan PO, pengiriman antarkota, dan stock opname. Datanya diambil dari software akuntansi yang sudah dipakai.</span><span class="e">Role-based dashboards (owner, sales, purchasing, warehouse) for a consumer-goods distributor: resellers to call, PO forecasts, inter-city shipments and stock counts, pulling data from the accounting software already in use.</span></p><ul class="chips"><li><span class="i">Follow-up reseller</span><span class="e">Reseller follow-up</span></li><li><span class="i">Forecast PO</span><span class="e">PO forecast</span></li><li><span class="i">Pengiriman</span><span class="e">Shipments</span></li><li><span class="i">Stock opname</span><span class="e">Stock counts</span></li><li><span class="i">Integrasi akuntansi</span><span class="e">Accounting integration</span></li></ul></div>
</article>
<article class="kr rev">
<div class="shot"><div class="bar"><i></i><i></i><i></i></div><img src="/img/shot-4.jpg" alt=""></div>
<div class="kt"><p class="cat"><span class="i">Approval &amp; alur kerja</span><span class="e">Approvals &amp; workflows</span></p><h3><span class="i">Sistem BPM untuk brand consumer</span><span class="e">BPM system for a consumer brand</span></h3><p class="ds"><span class="i">Untuk memantau pekerjaan yang melibatkan banyak divisi, misalnya peluncuran produk dari brief sampai rilis. Kelihatan sudah sampai tahap mana, siapa yang pegang, siapa yang harus setuju, dan mana yang telat.</span><span class="e">Cross-team process tracking, such as a product launch from brief to release, with stages, owners, approvals and delay alerts.</span></p><ul class="chips"><li><span class="i">Tracking proses</span><span class="e">Process tracking</span></li><li><span class="i">Persetujuan</span><span class="e">Approvals</span></li><li><span class="i">Rekap KPI</span><span class="e">KPI recap</span></li><li><span class="i">BPM builder</span><span class="e">BPM builder</span></li></ul></div>
</article>
<article class="kr">
<div class="shot"><div class="bar"><i></i><i></i><i></i></div><img src="/img/shot-5.jpg" alt=""></div>
<div class="kt"><p class="cat"><span class="i">Dashboard &amp; bot</span><span class="e">Dashboard &amp; bots</span></p><h3><span class="i">Dashboard performa sales WhatsApp</span><span class="e">WhatsApp sales performance dashboard</span></h3><p class="ds"><span class="i">Untuk tim sales yang melayani calon pembeli lewat WhatsApp. Pemilik bisa lihat jumlah leads per hari, closing rate, chat yang telat dibalas, dan peringkat tiap sales.</span><span class="e">A dashboard for a sales team handling WhatsApp leads: daily leads, closing rate, late replies and a ranking per salesperson.</span></p><ul class="chips"><li><span class="i">Leads harian</span><span class="e">Daily leads</span></li><li><span class="i">Closing rate</span><span class="e">Closing rate</span></li><li><span class="i">Peringkat sales</span><span class="e">Sales ranking</span></li><li><span class="i">Rotasi chat</span><span class="e">Chat rotation</span></li></ul></div>
</article>
<article class="kr rev">
<div class="shot"><div class="bar"><i></i><i></i><i></i></div><img src="/img/shot-6.jpg" alt=""></div>
<div class="kt"><p class="cat"><span class="i">Sistem bisnis &amp; aplikasi lapangan</span><span class="e">Business system &amp; field app</span></p><h3><span class="i">Inventory &amp; stock opname ritel</span><span class="e">Retail inventory &amp; stock count</span></h3><p class="ds"><span class="i">Sistem stok, penjualan, dan pembelian untuk toko ritel. Stock opname cukup lewat HP, dan kalau ada selisih, otomatis masuk daftar penyesuaian yang tinggal disetujui admin.</span><span class="e">Stock, sales and purchasing for a retail store, with a phone app for stock counts. Count differences become stock adjustments awaiting admin approval.</span></p><ul class="chips"><li><span class="i">Rekap stok</span><span class="e">Stock recap</span></li><li><span class="i">Stock opname via HP</span><span class="e">Phone stock counts</span></li><li><span class="i">Hak akses &amp; OTP</span><span class="e">Roles &amp; OTP</span></li><li><span class="i">Sistem keuangan</span><span class="e">Finance system</span></li></ul></div>
</article>
<article class="kr">
<div class="shot"><div class="bar"><i></i><i></i><i></i></div><img src="/img/shot-7.jpg" alt=""></div>
<div class="kt"><p class="cat"><span class="i">Bot &amp; integrasi</span><span class="e">Bots &amp; integration</span></p><h3><span class="i">Bot Telegram untuk ERP distribusi</span><span class="e">Telegram bot for a distribution ERP</span></h3><p class="ds"><span class="i">Tim sales, pembelian, gudang, keuangan, dan driver cukup bekerja dari Telegram. Kirim pesan, foto, PDF, atau voice note, bot langsung menyusun draf SO serta mengecek stok, harga minimum, dan limit kredit.</span><span class="e">Sales, purchasing, warehouse, drivers and finance work from Telegram. The bot drafts sales orders from text, photos, PDFs or voice, then checks stock, minimum price and credit limit before passing them on.</span></p><ul class="chips"><li><span class="i">Bot per peran</span><span class="e">Role-based bot</span></li><li><span class="i">SO dari foto/suara</span><span class="e">SO from photo/voice</span></li><li><span class="i">Cek stok &amp; limit</span><span class="e">Stock &amp; credit checks</span></li><li><span class="i">Terhubung ke ERP</span><span class="e">Connected to ERP</span></li></ul></div>
</article>
<article class="kr rev">
<div class="shot"><div class="bar"><i></i><i></i><i></i></div><img src="/img/shot-8.jpg" alt=""></div>
<div class="kt"><p class="cat"><span class="i">Bot &amp; AI</span><span class="e">Bots &amp; AI</span></p><h3><span class="i">Asisten AI untuk operasional pabrik laundry</span><span class="e">AI assistant for laundry plant operations</span></h3><p class="ds"><span class="i">Manajer tinggal tanya pakai bahasa sehari-hari: cucian sudah sampai mana, armada mana yang belum balik, bagaimana hasil cuciannya, sampai perkiraan beban kerja besok. Pemakaian dan kualitas jawaban AI bisa dipantau lewat panel admin.</span><span class="e">An AI assistant where managers ask in plain language: laundry status, trucks not yet back, wash quality, even tomorrow's load forecast. Comes with an admin panel to monitor AI usage and answer quality.</span></p><ul class="chips"><li><span class="i">Chat AI</span><span class="e">AI chat</span></li><li><span class="i">Ringkasan harian</span><span class="e">Daily summary</span></li><li><span class="i">Prediksi beban</span><span class="e">Load forecast</span></li><li><span class="i">Pantau pemakaian AI</span><span class="e">AI usage monitoring</span></li></ul></div>
</article>
<article class="kr">
<div class="shot"><div class="bar"><i></i><i></i><i></i></div><img src="/img/shot-9.jpg" alt=""></div>
<div class="kt"><p class="cat"><span class="i">Aplikasi mobile</span><span class="e">Mobile app</span></p><h3><span class="i">Aplikasi member perjalanan wisata</span><span class="e">Travel member app</span></h3><p class="ds"><span class="i">Aplikasi untuk peserta tur, berisi jadwal harian, panduan tempat wisata, pengingat, dan kartu kedatangan. Tiket serta dokumen tetap bisa dibuka walau tidak ada sinyal. Sudah berupa prototipe lengkap dari awal sampai akhir perjalanan.</span><span class="e">An app for tour members: daily itinerary, tickets and documents that open without signal, place guides, reminders and arrival cards. A full prototype from onboarding to the end of the trip.</span></p><ul class="chips"><li><span class="i">Itinerary harian</span><span class="e">Daily itinerary</span></li><li><span class="i">Mode offline</span><span class="e">Offline mode</span></li><li><span class="i">Tiket &amp; dokumen</span><span class="e">Tickets &amp; documents</span></li><li><span class="i">Notifikasi</span><span class="e">Notifications</span></li></ul></div>
</article>
<article class="kr rev">
<div class="shot"><div class="bar"><i></i><i></i><i></i></div><img src="/img/shot-10.jpg" alt=""></div>
<div class="kt"><p class="cat"><span class="i">Website &amp; tiket online</span><span class="e">Website &amp; online ticketing</span></p><h3><span class="i">Sistem tiket untuk tempat wisata</span><span class="e">Ticketing system for a tourist attraction</span></h3><p class="ds"><span class="i">Pengunjung pilih paket, jumlah orang, dan tanggal lewat website. Pengelola mengatur harga hari biasa dan akhir pekan, memantau pesanan, dan mengecek tiket di gerbang dari satu halaman admin.</span><span class="e">Visitors pick a package, party size and date on the website. Staff set weekday and weekend prices, track orders and check tickets at the gate from one admin page.</span></p><ul class="chips"><li><span class="i">Tiket online</span><span class="e">Online tickets</span></li><li><span class="i">Harga hari biasa &amp; akhir pekan</span><span class="e">Weekday &amp; weekend pricing</span></li><li><span class="i">Check-in gerbang</span><span class="e">Gate check-in</span></li><li><span class="i">Pesanan rombongan</span><span class="e">Group bookings</span></li><li><span class="i">Laporan penjualan</span><span class="e">Sales reports</span></li></ul></div>
</article>
<article class="kr">
<div class="shot"><div class="bar"><i></i><i></i><i></i></div><div class="soon"><span class="i">Gambar menyusul</span><span class="e">Screenshot coming soon</span></div></div>
<div class="kt"><p class="cat"><span class="i">Sistem bisnis / ERP</span><span class="e">Business system / ERP</span></p><h3><span class="i">ERP manufaktur kayu</span><span class="e">Wood manufacturing ERP</span></h3><p class="ds"><span class="i">Satu sistem untuk alur pabrik yang panjang, dari beli bahan sampai barang dikirim. Komponen dilacak dengan scan QR di tiap proses mesin, perpindahan antarbagian tercatat lewat surat jalan, dan hasil QC kelihatan: mana yang lolos, mana yang ditolak.</span><span class="e">One system for a long factory flow, from buying material to shipping. Parts are tracked by QR scan at each machine step, moves between departments are recorded with delivery notes, and QC shows what passed and what was rejected.</span></p><ol class="chips flow"><li><span class="i">Pembelian bahan</span><span class="e">Material purchasing</span></li><li><span class="i">Stok gudang</span><span class="e">Warehouse stock</span></li><li><span class="i">Proses mesin</span><span class="e">Machining</span></li><li><span class="i">QC komponen</span><span class="e">Component QC</span></li><li><span class="i">Sub-perakitan</span><span class="e">Sub-assembly</span></li><li><span class="i">Perakitan utuh</span><span class="e">Final assembly</span></li><li><span class="i">Perapian &amp; QC</span><span class="e">Touch-up &amp; QC</span></li><li><span class="i">Amplas</span><span class="e">Sanding</span></li><li><span class="i">Finishing</span><span class="e">Finishing</span></li><li><span class="i">Pasang aksesori</span><span class="e">Hardware fitting</span></li><li><span class="i">Inspeksi akhir</span><span class="e">Final inspection</span></li><li><span class="i">Packing</span><span class="e">Packing</span></li><li><span class="i">Gudang barang jadi</span><span class="e">Finished goods</span></li><li><span class="i">Pengiriman</span><span class="e">Shipping</span></li></ol></div>
</article>
</div>
</div></section>

<style>
.cases{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:18px;margin-top:36px}
.case{background:var(--panel);border:1px solid var(--line);border-radius:20px;overflow:hidden;display:flex;flex-direction:column}
.case img{aspect-ratio:600/506;object-fit:cover;width:100%;background:#221C17}
.case .bd{padding:20px 22px 22px;display:flex;flex-direction:column;gap:12px}
.case .tag{font-size:13px;font-weight:700;color:var(--acc)}
.case h3{font-size:20px;line-height:1.25}
.case ul{margin:0;padding:0;list-style:none;display:grid;gap:7px;font-size:14.5px}
.case li{display:grid;grid-template-columns:18px minmax(0,1fr);gap:8px;color:var(--mute)}
.case li::before{content:"•";color:#9A92B3;font-weight:800;text-align:center}
.case li.ok::before{content:"✓";color:var(--acc)}
.case h4{margin:0;font-size:12px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:var(--mute)}
.case h4.ok{margin-top:4px;padding-top:12px;border-top:1px solid var(--line);color:#0E7C3E}
.case li.ok{color:var(--ink)}
@media(max-width:980px){.cases{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:600px){.cases{grid-template-columns:minmax(0,1fr)}}
</style>
<section class="band" id="kasus" style="border-top:1px solid var(--line)"><div class="w">
<h2><span class="i">Contoh masalah dan solusinya</span><span class="e">Example problems and fixes</span></h2>
<p class="lead" style="margin-top:14px"><span class="i">Sekadar gambaran, bukan cerita klien kami. Nama usaha, angka, dan tampilan di bawah ini hanya karangan.</span><span class="e">Just to give you an idea, not real clients. Business names, figures and screens are made up.</span></p>
<div class="cases" id="cases"></div>
</div></section>

<style>
.route{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:0;margin-top:40px;position:relative}
.route::before{content:"";position:absolute;left:24px;right:24px;top:23px;height:4px;background:#F1C7AE;border-radius:2px}
.st{position:relative;padding-right:22px}
.st .dot{width:50px;height:50px;border-radius:50%;background:var(--acc);display:grid;place-items:center;font:800 20px Poppins,sans-serif;color:#15120F;position:relative;border:5px solid var(--paper)}
.st h3{font-size:20px;margin:18px 0 8px}
.st p{font-size:15px;color:var(--pmute)}
@media(max-width:820px){.route{grid-template-columns:minmax(0,1fr);gap:22px}.route::before{left:23px;right:auto;top:20px;bottom:20px;width:4px;height:auto}.st{display:grid;grid-template-columns:50px minmax(0,1fr);gap:0 18px;padding:0}.st h3{margin:8px 0 4px}.st p{grid-column:2}}
</style>
<section class="band light" id="cara"><div class="w">
<h2><span class="i">Cara kami bekerja</span><span class="e">How we work</span></h2>
<p class="lead" style="margin-top:14px"><span class="i">Anda bisa lihat dan coba hasilnya di tiap tahap, tidak perlu menunggu sampai akhir.</span><span class="e">You see and try the result at every stage, not just at the end.</span></p>
<div class="route">
<div class="st"><div class="dot">1</div><h3><span class="i">Konsultasi</span><span class="e">Consultation</span></h3><p><span class="i">Kita ngobrol soal cara kerja dan kendala Anda. Kami kasih saran, termasuk perlu tidaknya pakai AI, lalu tulis cakupan kerja dan harganya.</span><span class="e">We learn how you work and what hurts, recommend a solution, including whether AI fits, then write a clear scope and price.</span></p></div>
<div class="st"><div class="dot">2</div><h3><span class="i">Prototipe</span><span class="e">Prototype</span></h3><p><span class="i">Anda coba dulu contoh tampilan yang bisa diklik, sebelum kami mulai ngoding.</span><span class="e">You click through the screens before a single line of code is written.</span></p></div>
<div class="st"><div class="dot">3</div><h3><span class="i">Bangun bertahap</span><span class="e">Build in stages</span></h3><p><span class="i">Hasilnya diserahkan sedikit demi sedikit, jadi Anda bisa cek dan kasih masukan.</span><span class="e">Released in stages, with your review and feedback at each one.</span></p></div>
<div class="st"><div class="dot">4</div><h3><span class="i">Pendampingan</span><span class="e">Support</span></h3><p><span class="i">Ada pelatihan dan garansi perbaikan. Perawatan lanjutan kalau dibutuhkan. Kodenya tetap milik Anda.</span><span class="e">Training, a bug-fix warranty and ongoing care if needed. The code is yours.</span></p></div>
</div>
</div></section>

<style>
.faq{display:grid;grid-template-columns:minmax(0,.8fr) minmax(0,1.2fr);gap:clamp(24px,4vw,56px)}
details{border-top:1px solid var(--line);padding:6px 0}
details:last-child{border-bottom:1px solid var(--line)}
summary{cursor:pointer;list-style:none;display:flex;justify-content:space-between;gap:16px;align-items:center;min-height:56px;font:600 17px/1.35 Poppins,sans-serif}
summary::-webkit-details-marker{display:none}
summary::after{content:"+";font-size:26px;color:var(--acc);flex:none}
details[open] summary::after{content:"−"}
details p{color:var(--mute);padding:0 0 16px;max-width:64ch}
@media(max-width:820px){.faq{grid-template-columns:minmax(0,1fr)}}
</style>
<section class="band" id="faq"><div class="w faq">
<div><h2><span class="i">Pertanyaan yang sering ditanyakan</span><span class="e">Frequently asked questions</span></h2>
<p class="lead" style="margin-top:14px"><span class="i">Ada pertanyaan lain? Tanyakan langsung lewat WhatsApp.</span><span class="e">Anything else? Ask us directly on WhatsApp.</span></p></div>
<div>
<details><summary><span class="i">Berapa lama pengerjaannya?</span><span class="e">How long does it take?</span></summary><p><span class="i">Tergantung seberapa besar pekerjaannya. Landing page biasanya hitungan minggu, sedangkan sistem bisnis bisa beberapa bulan dan diserahkan bertahap. Perkiraan waktunya kami tulis di penawaran.</span><span class="e">It depends on scope. A landing page usually takes weeks; a business system can take months and ships in stages. The estimate is written in our quote.</span></p></details>
<details><summary><span class="i">Kode programnya milik siapa?</span><span class="e">Who owns the code?</span></summary><p><span class="i">Milik Anda sepenuhnya. Kode dan semua aksesnya kami serahkan sesuai kesepakatan kerja.</span><span class="e">You do, fully. Code and access are handed over as set out in our agreement.</span></p></details>
<details><summary><span class="i">Bagaimana sistem pembayarannya?</span><span class="e">How does payment work?</span></summary><p><span class="i">Dicicil per termin yang disepakati di awal, jadi Anda membayar sesuai progres pekerjaan.</span><span class="e">In stages, following milestones agreed at the start, so you pay as the work progresses.</span></p></details>
<details><summary><span class="i">Apakah ada garansi?</span><span class="e">Is there a warranty?</span></summary><p><span class="i">Ada. Setelah rilis, bug kami perbaiki selama masa garansi. Lamanya ditulis di surat kesepakatan kerja.</span><span class="e">Yes, a bug-fix warranty period after release. Its length is written in the work agreement.</span></p></details>
<details><summary><span class="i">Bisa melanjutkan sistem lama buatan orang lain?</span><span class="e">Can you take over a system someone else built?</span></summary><p><span class="i">Bisa. Kami cek dulu kondisinya, lalu kasih pilihan: diperbaiki, dilanjutkan, atau dibuat ulang.</span><span class="e">Yes. We audit it first, then give you options: fix it, extend it, or rebuild it.</span></p></details>
<details><summary><span class="i">Apakah harga di website sudah harga final?</span><span class="e">Are the website prices final?</span></summary><p><span class="i">Belum, itu harga mulai. Harga pastinya kami hitung setelah ngobrol soal kebutuhan Anda.</span><span class="e">No, those are starting prices. The final price is worked out from your needs after we talk.</span></p></details>
</div>
</div></section>

<style>
.contact{background:var(--acc);color:#15120F}
.ct{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:clamp(24px,4vw,56px);align-items:start}
.contact h2{color:#15120F}
.cl{list-style:none;margin:26px 0 0;padding:0;display:grid;gap:12px}
.cc{display:flex;align-items:center;gap:14px;padding:12px 16px;border-radius:16px;background:rgba(255,255,255,.13);border:1px solid rgba(255,255,255,.28);backdrop-filter:blur(6px);color:#fff;text-decoration:none;transition:background .2s,transform .2s}
.cc:hover,.cc:focus-visible{background:rgba(255,255,255,.22);transform:translateY(-2px)}
.ci{flex:none;width:46px;height:46px;border-radius:13px;display:grid;place-items:center;background:#fff;color:#8A1E6B;font-size:24px}
.ci.wa{color:#1FA855}
.ct2{display:grid;line-height:1.25;min-width:0}.ct2 small{font-size:12px;font-weight:600;letter-spacing:.08em;text-transform:uppercase;opacity:.8}.ct2 b{font-size:clamp(17px,2.2vw,20px);font-weight:700;overflow-wrap:anywhere}
.go{margin-left:auto;font-size:20px;opacity:.7}
.qr{display:flex;gap:18px;align-items:center;margin-top:16px;padding:14px 18px 14px 14px;border-radius:16px;background:rgba(255,255,255,.13);border:1px solid rgba(255,255,255,.28)}
.qr img{flex:none;width:104px;height:104px;background:#fff;border-radius:12px;padding:7px}
.qr p{font-weight:500;font-size:15px;line-height:1.5;max-width:26ch}.qr p b{display:block;font-size:17px;font-weight:700;margin-bottom:2px}
@media(max-width:480px){.cc{padding:10px 12px;gap:12px}.ci{width:42px;height:42px;font-size:22px}.go{display:none}.qr{flex-direction:column;align-items:flex-start}}
form{background:#15120F;color:var(--ink);border-radius:20px;padding:26px;display:grid;gap:14px}
label{font-size:14px;font-weight:700;display:grid;gap:6px}
input,select,textarea{font:16px Inter,sans-serif;color:var(--ink);background:var(--panel);border:1.5px solid var(--line);border-radius:10px;padding:12px 14px;width:100%}
textarea{min-height:110px;resize:vertical}
form .btn{justify-content:center}
form .hint{font-size:13px;color:var(--mute)}
@media(max-width:820px){.ct{grid-template-columns:minmax(0,1fr)}}
</style>
<section class="band contact" id="kontak"><div class="w ct">
<div>
<h2><span class="i">Kerjaan apa yang paling makan waktu di usaha Anda? Ceritakan ke kami.</span><span class="e">Consult us on the task that eats the most time in your business.</span></h2>
<ul class="cl">
<li><a class="cc" href="https://wa.me/6283172181333" target="_blank" rel="noopener"><span class="ci wa"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i></span><span class="ct2"><small>WhatsApp</small><b>+62 831-7218-1333</b></span><span class="go" aria-hidden="true">&rarr;</span></a></li>
<li><a class="cc" href="mailto:rakitdilab@gmail.com"><span class="ci"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2.5" y="5" width="19" height="14" rx="2.5"/><path d="m3.5 6.5 8.5 6.5 8.5-6.5"/></svg></span><span class="ct2"><small>Email</small><b>rakitdilab@gmail.com</b></span><span class="go" aria-hidden="true">&rarr;</span></a></li>
<li><a class="cc" href="https://www.instagram.com/rakitdilabjaya/" target="_blank" rel="noopener"><span class="ci"><i class="fa-brands fa-instagram" aria-hidden="true"></i></span><span class="ct2"><small>Instagram</small><b>@rakitdilabjaya</b></span><span class="go" aria-hidden="true">&rarr;</span></a></li>
</ul>
<div class="qr"><img src="/img/qr.png" alt="QR WhatsApp RakitdiLabs"><p><b><span class="i">Lebih praktis dari HP</span><span class="e">Chat faster</span></b><span class="i">Pindai dengan kamera HP untuk langsung chat WhatsApp.</span><span class="e">Scan with your phone camera to chat on WhatsApp.</span></p></div>
</div>
<form id="f" novalidate>
<label for="f-name"><span class="i">Nama</span><span class="e">Name</span><input id="f-name" autocomplete="name"></label>
<label for="f-biz"><span class="i">Nama usaha</span><span class="e">Business name</span><input id="f-biz" autocomplete="organization"></label>
<label for="f-need"><span class="i">Kebutuhan</span><span class="e">What you need</span><select id="f-need"></select></label>
<label for="f-msg"><span class="i">Ceritakan singkat masalahnya</span><span class="e">Briefly describe the problem</span><textarea id="f-msg"></textarea></label>
<a class="btn p" id="f-send" href="https://wa.me/6283172181333" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i><span class="i">Kirim lewat WhatsApp</span><span class="e">Send via WhatsApp</span></a>
<p class="hint"><span class="i">WhatsApp akan terbuka dengan pesan yang sudah terisi. Tinggal tekan kirim.</span><span class="e">Your message opens in WhatsApp and is only sent when you press send there.</span></p>
</form>
</div></section>

<style>
footer{padding:28px max(5vw,16px);border-top:1px solid var(--line);color:var(--mute);font-size:14px}
footer .w{display:flex;justify-content:space-between;gap:12px 24px;flex-wrap:wrap}
</style>
<footer><div class="w">
<p><b style="color:#fff">Rakitdi<span style="color:var(--yel)">Labs</span></b> · <span class="i">Konsultan teknologi · aplikasi, website, sistem bisnis, dan AI</span><span class="e">Technology consultants · apps, websites, business systems and AI</span></p>
<p class="fc"><a href="https://wa.me/6283172181333" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i> +62 831-7218-1333</a><a href="mailto:rakitdilab@gmail.com"><svg class="mi" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2.5" y="5" width="19" height="14" rx="2.5"/><path d="m3.5 6.5 8.5 6.5 8.5-6.5"/></svg> rakitdilab@gmail.com</a><a href="https://www.instagram.com/rakitdilabjaya/" target="_blank" rel="noopener"><i class="fa-brands fa-instagram" aria-hidden="true"></i> @rakitdilabjaya</a></p>
</div></footer>

<style>
/* ===== Tema ungu-magenta ===== */
:root{color-scheme:light;--bg:#FFFFFF;--panel:#FFFFFF;--line:#ECE4F7;--ink:#1D1238;--mute:#5F5878;--acc:#FF4D6D;--paper:#F8F4FF;--pink:#1D1238;--pmute:#5F5878;--grad:linear-gradient(90deg,#FF4D6D,#FF8A3D);--yel:#FFC93C;--sh:0 18px 44px rgba(58,13,110,.09)}
body{background:#fff;color:var(--ink)}
h1,h2,h3,.logo,summary{font-family:Outfit,Poppins,Inter,sans-serif}
h2{font-weight:700}
.btn{border-radius:999px}
.btn.p{background:var(--grad);border:0;color:#fff;box-shadow:0 10px 24px rgba(255,77,109,.35)}
.btn.g{border-color:rgba(255,255,255,.7);color:#fff}
.nav{background:rgba(40,9,80,.88);border-bottom:1px solid rgba(255,255,255,.08)}
.logo{color:#fff}.logo b{color:var(--yel)}
.links a{color:#E2D5FF}.links a:hover{color:#fff}
.lang{border-color:rgba(255,255,255,.25)}.lang button{color:#E2D5FF}.lang button[aria-pressed=true]{background:#fff;color:#3A0D6E}
@media(max-width:480px){.nav .w{gap:8px;flex-wrap:nowrap}.logo{flex:0 0 auto;font-size:20px}.lang button{padding:0 9px}.nav .btn{padding:0 12px;font-size:14px;white-space:nowrap}}
#top{position:relative;overflow:hidden;color:#fff;background:linear-gradient(118deg,#2A0A57 0%,#521374 42%,#A21D72 72%,#F0405E 100%);clip-path:ellipse(150% 100% at 50% 0);padding-bottom:clamp(80px,10vw,130px)}
#top::before{content:"";position:absolute;width:300px;height:300px;border-radius:50%;border:54px solid var(--yel);top:-190px;right:-120px;opacity:.95}
@media(max-width:900px){#top::before{width:170px;height:170px;border-width:30px;top:-110px;right:-80px}#top::after{display:none}}
#top::after{content:"";position:absolute;width:190px;height:130px;right:3%;top:96px;background:radial-gradient(circle,var(--yel) 3.2px,transparent 3.8px) 0 0/26px 26px;opacity:.9}
#top .w{position:relative;z-index:1}
.hero h1 .k{color:var(--yel)}
.hero .lead{color:#EADDFF}
.trust{color:#F3EAFF}.trust svg{stroke:var(--yel)}
.stack .sun{background:var(--grad)}
.stack::before{content:"";position:absolute;width:120px;height:120px;border-radius:50%;border:22px solid var(--yel);right:-20px;bottom:-10px}
.stack img{border:6px solid #fff;border-radius:18px;box-shadow:0 26px 50px rgba(20,4,45,.45)}
.light{background:var(--paper);color:var(--ink)}
.light .lead{color:var(--mute)}
.pr{background:#fff;border:0;border-radius:22px;box-shadow:var(--sh)}
.pr .arrow{color:#E8325A}.pr .s{color:var(--mute)}
.grp{background:#fff;border:1px solid var(--line);border-radius:24px;box-shadow:var(--sh)}
.ic{background:var(--grad);border-radius:12px}.ic svg{stroke:#fff}
.sv{border-top-color:#F1EBF9}.sv img{border-color:var(--line)}
.pr2 strong{color:#E8325A}.pr2 i{color:#8B83A3}
#karya{background:var(--paper);border-top:0!important}
.shot{background:#fff;box-shadow:0 26px 56px rgba(58,13,110,.16);border-radius:20px}
.shot .bar i{background:#E3DAF2}
.kt .cat{color:#E8325A}
.chips li{background:#fff;border-color:#E3DAF2;color:var(--ink)}
#kasus{border-top:0!important}
.case{background:#fff;border:1px solid var(--line);border-radius:22px;box-shadow:var(--sh)}
.case img{background:#EFE6FF}
.case .tag{color:#E8325A}
.case li{color:var(--mute)}.case li.ok{color:var(--ink)}.case li.ok::before{color:#12A150}
#cara{background:linear-gradient(118deg,#2A0A57,#6A1580);color:#fff;position:relative;overflow:hidden}
#cara::after{content:"";position:absolute;width:160px;height:110px;right:5%;top:40px;background:radial-gradient(circle,var(--yel) 3px,transparent 3.6px) 0 0/24px 24px;opacity:.8}
#cara .lead,#cara .st p{color:#E2D5FF}
.route::before{background:rgba(255,255,255,.22)}
.st .dot{background:var(--yel);color:#2A0A57;border-color:#3E0F6C}
details{border-top-color:var(--line)}details:last-child{border-bottom-color:var(--line)}
summary::after{color:#E8325A}
details p{color:var(--mute)}
.contact{background:linear-gradient(118deg,#521374 0%,#C0246E 55%,#FF6A4D 100%);color:#fff;position:relative;overflow:hidden}
.contact::before{content:"";position:absolute;width:240px;height:240px;border-radius:50%;border:44px solid var(--yel);left:-120px;bottom:-130px;opacity:.9}
.contact .w{position:relative;z-index:1}
.contact h2,.contact .big,.contact .mail,.contact .qr p{color:#fff}
form{background:#fff;color:var(--ink);box-shadow:0 26px 60px rgba(20,4,45,.3)}
input,select,textarea{background:#FAF7FF;border-color:#E3DAF2;color:var(--ink)}
form .hint{color:var(--mute)}
.sv{grid-template-columns:60px minmax(0,1fr) auto!important}
.si{width:60px;height:60px;border-radius:18px;background:linear-gradient(135deg,#F3ECFF,#FFE9EE);display:grid;place-items:center;flex:none}
.sv b{font-size:17px}
@media(max-width:440px){.sv{grid-template-columns:52px minmax(0,1fr)!important}.si{width:52px;height:52px;border-radius:15px}}
.case.wide{grid-column:1/-1;display:grid;grid-template-columns:minmax(0,1.45fr) minmax(0,1fr);align-items:center}
.case.wide img{aspect-ratio:1.6;height:100%}
.case.wide h3{font-size:24px}
.case.wide .bd{padding:28px 30px}
@media(max-width:820px){.case.wide{grid-template-columns:minmax(0,1fr)}}
.fa-whatsapp,.fa-instagram{font-size:1.15em}
.mail{display:flex;align-items:center;gap:8px;text-decoration:none;color:inherit;width:fit-content}.mail .mi{font-size:1.15em;flex:none}
.fc a .mi{font-size:1.15em;vertical-align:-.18em}
.big .fa-whatsapp{font-size:.95em;margin-right:6px}
.fc{display:flex;flex-wrap:wrap;gap:8px 18px;align-items:center}.fc a{color:inherit;text-decoration:none;display:inline-flex;gap:6px;align-items:center}.fc a:hover{color:#fff}
footer{background:#1C0938;color:#CFC3EA;border-top:0}
footer b{color:#fff!important}
</style>
<script>
{
const KIMG = {"kasus-k01": "/img/kasus-k01.jpg", "kasus-uiux": "/img/kasus-uiux.jpg", "kasus-itsupport": "/img/kasus-itsupport.jpg", "kasus-keamanan": "/img/kasus-keamanan.jpg", "kasus-k04": "/img/kasus-k04.jpg", "kasus-k14": "/img/kasus-k14.jpg", "kasus-website": "/img/kasus-website.jpg", "kasus-k09": "/img/kasus-k09.jpg", "kasus-k12": "/img/kasus-k12.jpg", "kasus-integrasi": "/img/kasus-integrasi.jpg", "kasus-k07": "/img/kasus-k07.jpg", "kasus-perawatan": "/img/kasus-perawatan.jpg"};
const IC = {
  build: '<rect x="7" y="2" width="10" height="20" rx="2"/><path d="M11 18h2"/>',
  office: '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>',
  auto: '<path d="M13 2 4 14h7l-1 8 9-12h-7l1-8z"/>',
  care: '<path d="M12 3 4 6v6c0 5 3.5 8 8 9 4.5-1 8-4 8-9V6l-8-3z"/><path d="m9 12 2 2 4-4"/>'
};
// [gambar, judul ID, judul EN, deskripsi ID, deskripsi EN, harga ID, harga EN, satuan ID, satuan EN]
const SV = {
  mobile: ['mobile','Aplikasi mobile','Mobile apps','Android &amp; iOS untuk pelanggan atau staf','Android &amp; iOS for customers or staff','Rp15 jt','IDR 15M','',''],
  website: ['website','Website','Websites','Company profile, katalog, landing page','Company profiles, catalogs, landing pages','Rp2,5 jt','IDR 2.5M','',''],
  lapangan: ['lapangan','Aplikasi lapangan','Field apps','Form, foto, dan lokasi GPS dari HP','Forms, photos and GPS from a phone','Rp5 jt','IDR 5M','',''],
  uiux: ['uiux','UI/UX &amp; prototipe','UI/UX &amp; prototypes','Desain yang bisa diklik sebelum dibangun','Clickable designs before building','Rp500 rb','IDR 500K','',''],
  erp: ['erp','Sistem bisnis / ERP','Business systems / ERP','Stok, penjualan, keuangan, HR','Inventory, sales, finance, HR','Rp10 jt','IDR 10M','/ modul','/ module'],
  approval: ['approval','Approval &amp; alur kerja','Approvals &amp; workflows','Pengajuan dan persetujuan, lengkap dengan tenggat','Tiered requests with deadlines','Rp5 jt','IDR 5M','',''],
  dashboard: ['dashboard','Dashboard &amp; laporan','Dashboards &amp; reports','Grafik dan laporan yang terisi otomatis','Charts and reports that run themselves','Rp5 jt','IDR 5M','',''],
  bot: ['bot','Bot &amp; AI','Bots &amp; AI','Chatbot WhatsApp &amp; Telegram, baca nota otomatis','WhatsApp &amp; Telegram bots, receipt reading','Rp3 jt','IDR 3M','',''],
  integrasi: ['integrasi','Integrasi &amp; API','Integrations &amp; APIs','Sambungkan pembayaran, WhatsApp, marketplace','Payments, WhatsApp, marketplaces','Rp3 jt','IDR 3M','',''],
  perawatan: ['perawatan','Perawatan sistem','System maintenance','Rawat dan lanjutkan sistem lama','Maintain and extend existing systems','Rp1 jt','IDR 1M','/ bulan','/ month'],
  keamanan: ['keamanan','Keamanan &amp; backup','Security &amp; backups','SSL, backup rutin, pemantauan otomatis','SSL, regular backups, monitoring','Rp2 jt','IDR 2M','',''],
  itsupport: ['itsupport','IT support &amp; infrastruktur','IT support &amp; infrastructure','Server, domain, cloud, troubleshooting','Servers, domains, cloud, troubleshooting','Rp2 jt','IDR 2M','','']
};
const GR = [
  ['build','Bangun aplikasi','Build apps',['mobile','website','lapangan','uiux']],
  ['office','Sistem kantor','Business systems',['erp','approval','dashboard']],
  ['auto','Otomasi &amp; AI','Automation &amp; AI',['bot','integrasi']],
  ['care','Rawat &amp; amankan','Care &amp; security',['perawatan','keamanan','itsupport']]
];
const SI = {
  mobile: '<rect x="6" y="2.5" width="12" height="19" rx="2.5"/><path d="M10.5 18.5h3"/>',
  website: '<rect x="2.5" y="4" width="19" height="16" rx="2.5"/><path d="M2.5 9h19"/><path d="M6 6.5h.01M8.5 6.5h.01"/><path d="M6.5 13h6M6.5 16h4"/>',
  lapangan: '<path d="M12 21s-6.5-5.6-6.5-11.2a6.5 6.5 0 0 1 13 0C18.5 15.4 12 21 12 21z"/><circle cx="12" cy="9.8" r="2.4"/>',
  uiux: '<path d="M3 21l3.8-1 11.7-11.7a2.1 2.1 0 0 0-3-3L3.8 17z"/><path d="M14 6.8l3 3"/><path d="M14 21h7"/>',
  erp: '<path d="M12 3 3 7.8l9 4.8 9-4.8L12 3z"/><path d="m3 12.2 9 4.8 9-4.8"/><path d="m3 16.4 9 4.8 9-4.8"/>',
  approval: '<rect x="5" y="3.5" width="14" height="18" rx="2.5"/><path d="M9 3.5h6v3H9z"/><path d="m8.8 13.5 2.2 2.2 4.4-4.6"/>',
  dashboard: '<path d="M3 21h18"/><path d="M6 17v-5"/><path d="M11 17V7"/><path d="M16 17v-8"/><path d="M20 17V4"/>',
  bot: '<rect x="4" y="8" width="16" height="12" rx="3.5"/><path d="M12 8V4.5"/><circle cx="12" cy="3.5" r="1"/><path d="M9 13.5h.01M15 13.5h.01"/><path d="M9.5 17h5"/>',
  integrasi: '<path d="M10 14a4.2 4.2 0 0 0 6 0l3.2-3.2a4.2 4.2 0 0 0-6-6l-1.3 1.3"/><path d="M14 10a4.2 4.2 0 0 0-6 0l-3.2 3.2a4.2 4.2 0 0 0 6 6l1.3-1.3"/>',
  perawatan: '<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.8-3.8a6 6 0 0 1-7.9 7.9l-6.9 6.9a2.1 2.1 0 0 1-3-3l6.9-6.9a6 6 0 0 1 7.9-7.9z"/>',
  keamanan: '<path d="M12 2.8 4.5 5.8v5.6c0 4.9 3.2 8.4 7.5 9.8 4.3-1.4 7.5-4.9 7.5-9.8V5.8z"/><rect x="9" y="11" width="6" height="4.8" rx="1"/><path d="M10.2 11V9.6a1.8 1.8 0 0 1 3.6 0V11"/>',
  itsupport: '<rect x="3" y="3.5" width="18" height="7" rx="2"/><rect x="3" y="13.5" width="18" height="7" rx="2"/><path d="M7 7h.01M7 17h.01M11 7h6M11 17h6"/>'
};
const si = k => `<span class="si"><svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="url(#sig)" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${SI[k]}</svg></span>`;
const two = (a, b) => `<span class="i">${a}</span><span class="e">${b}</span>`;
const svg = k => `<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#15120F" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${IC[k]}</svg>`;
const col = gs => `<div style="display:grid;gap:18px">${gs.map(([k, ni, ne, ids]) => `<div class="grp"><h3><span class="ic">${svg(k)}</span>${two(ni, ne)}</h3>${ids.map(id => { const s = SV[id]; return `<div class="sv">${si(s[0])}<div><b>${two(s[1], s[2])}</b><small>${two(s[3], s[4])}</small></div><div class="pr2"><i>${two('mulai', 'from')}</i><strong>${two(s[5], s[6])}</strong>${s[7] ? `<i>${two(s[7], s[8])}</i>` : ''}</div></div>`; }).join('')}</div>`).join('')}</div>`;
document.getElementById('groups').innerHTML = col([GR[0], GR[2]]) + col([GR[1], GR[3]]);

// [gambar, usaha ID, usaha EN, judul ID, judul EN, masalah ID[], masalah EN[], sesudah ID[], sesudah EN[]]
const KS = [
  ['k01','Toko online pakaian','Online clothing shop','Admin kewalahan membalas chat','Admins drowning in chats',['Menjawab pertanyaan yang sama berkali-kali','Chat malam tidak terbalas','Pesanan dari chat sering salah catat'],['Same questions answered again and again','Night chats go unanswered','Orders from chat logged wrongly'],['Bot menjawab pertanyaan umum 24 jam','Pesanan tercatat otomatis'],['A bot answers routine questions 24/7','Orders are logged automatically']],
  ['k04','Distributor bahan bangunan','Building supplies distributor','Stok di Excel tidak cocok dengan gudang','Spreadsheet stock does not match the warehouse',['Catatan stok beda-beda','Barang laris tiba-tiba habis','Barang yang kurang laku malah menumpuk'],['Stock figures disagree','Best sellers suddenly run out','Other items pile up'],['Stok otomatis terbarui tiap transaksi','Peringatan sebelum stok habis'],['Stock updates with every transaction','Alerts before stock runs out']],
  ['k07','Usaha kuliner 3 cabang','Restaurant group, 3 branches','Baru tahu rugi di akhir bulan','Losses found only at month end',['Laporan datang terlambat','Tidak tahu cabang mana yang turun','Mau lihat angka harus tanya admin dulu'],['Reports arrive late','No idea which branch is slipping','Numbers only on request'],['Dashboard harian per cabang','Ringkasan ke WA setiap pagi'],['Daily dashboard per branch','Summary on WhatsApp every morning']],
  ['k09','Kontraktor 40 karyawan','Contractor, 40 staff','Pengajuan biaya tenggelam di grup','Expense requests lost in group chat',['Pengajuan tertimbun obrolan lain','Tidak jelas siapa yang setuju','Supplier telat dibayar'],['Requests buried in chatter','Unclear who approved','Suppliers paid late'],['Persetujuan berurutan dan semuanya tercatat','Pembayaran terjadwal sesuai jatuh tempo'],['Tiered approvals on record','Payments scheduled by due date']],
  ['k12','Jasa servis AC','AC service company','Laporan teknisi tidak lengkap','Incomplete technician reports',['Laporan diisi seadanya','Foto tertinggal di HP teknisi','Rekap baru dibuat sore'],['Reports are bare-bones','Photos stay on technicians\' phones','Recaps only in the evening'],['Teknisi wajib isi data, foto, dan lokasi','Kantor bisa langsung lihat rekapnya'],['Required fields, photos and GPS','The office sees the recap instantly']],
  ['k14','Klinik kecantikan','Beauty clinic','Jadwal bentrok dan pelanggan lupa datang','Double bookings and no-shows',['Jam yang sama terisi dua kali','Pelanggan lupa datang','Admin sibuk menjadwalkan lewat chat'],['Same slot booked twice','Customers forget to come','Admin schedules by chat all day'],['Pelanggan hanya bisa pilih jam yang kosong','Pengingat dan konfirmasi otomatis'],['Booking only in free slots','Automatic reminders and confirmations']],
  ['website','Kedai kopi 3 gerai','Coffee shop, 3 outlets','Dicari di Google tidak ketemu','Searched on Google, but nowhere to be found',['Calon pelanggan tidak menemukan menu dan lokasi','Menu dan harga dikirim lewat foto di chat','Pesanan kantor dicatat manual'],['Customers can\'t find the menu or locations','Menu and prices sent as photos in chat','Office orders written down by hand'],['Website dengan menu, lokasi, dan katalog','Pesan langsung lewat WhatsApp'],['A website with menu, locations and catalog','Order straight through WhatsApp']],
  ['uiux','Usaha salon &amp; spa','Salon &amp; spa business','Aplikasi sudah jadi, tapi tidak sesuai harapan','The app is done, but not what was imagined',['Revisi mahal karena baru ketahuan setelah coding','Pegawai bingung memakai aplikasinya','Jadwal peluncuran molor'],['Costly changes found only after coding','Staff are confused by the app','Launch keeps slipping'],['Prototipe yang bisa diklik sebelum coding','Alurnya disepakati dulu, baru dibangun'],['A clickable prototype before coding','The flow is approved first, then built']],
  ['perawatan','Distributor dengan sistem lama','Distributor with a legacy system','Sistem error, pembuatnya sudah tidak ada','The system breaks and its builder is gone',['Error dibiarkan berminggu-minggu','Tidak ada dokumentasi','Takut mengubah apa pun'],['Errors left for weeks','No documentation','Afraid to change anything'],['Audit, perbaikan bug, dan dokumentasi','Progres perbaikan bisa dipantau'],['Audit, bug fixes and documentation','Trackable repair tickets']],
  ['integrasi','Toko online multi-marketplace','Multi-marketplace online store','Pesanan diketik ulang dari banyak aplikasi','Orders retyped from many apps',['Pesanan marketplace disalin ke Excel','Stok tidak sama di tiap toko','Konfirmasi pembayaran dicek manual'],['Marketplace orders copied into Excel','Stock differs between stores','Payments confirmed by hand'],['Pesanan dan pembayaran masuk otomatis','Stok tersinkron di semua kanal'],['Orders and payments flow in automatically','Stock synced across every channel']],
  ['keamanan','Kantor konsultan pajak','Tax consultancy office','Data klien hilang saat server mati','Client data lost when the server died',['Tidak ada backup rutin','Sertifikat SSL kedaluwarsa tanpa ketahuan','Tidak tahu kalau server bermasalah'],['No regular backups','SSL certificate expired unnoticed','No idea when the server has problems'],['Backup otomatis setiap hari','Pemantauan server dan SSL'],['Automatic daily backups','Server and SSL monitoring']],
  ['itsupport','Perusahaan 50 karyawan','Company with 50 staff','Website dan email sering mati','Website and email keep going down',['Domain hampir kedaluwarsa tanpa ada yang tahu','Server diurus seadanya','Tidak ada yang bisa dihubungi saat error'],['Domain nearly expired without anyone noticing','Servers looked after ad hoc','Nobody to call when things break'],['Server, domain, dan cloud ada yang mengurus','Diingatkan sebelum jatuh tempo, dibantu saat error'],['Servers, domains and cloud managed properly','Renewal reminders and troubleshooting']]
];
document.getElementById('cases').innerHTML = KS.map((k, n) => `<article class="case"><img src="${KIMG['kasus-'+k[0]]}" alt=""><div class="bd"><p class="tag">${two(k[1], k[2])}</p><h3>${two(k[3], k[4])}</h3><h4>${two('Masalahnya', 'The problem')}</h4><ul>${k[5].map((p, i) => `<li>${two(p, k[6][i])}</li>`).join('')}</ul><h4 class="ok">${two('Solusi dari kami', 'Our fix')}</h4><ul>${k[7].map((p, i) => `<li class="ok">${two(p, k[8][i])}</li>`).join('')}</ul></div></article>`).join('');

const NEED = [['Belum tahu, mau konsultasi','Not sure yet, want advice'],['Konsultasi AI untuk bisnis','AI consultation for my business']].concat(Object.values(SV).map(s => [s[1], s[2]]));
const sel = document.getElementById('f-need');
const fill = en => { const v = sel.selectedIndex; sel.innerHTML = NEED.map(n => `<option>${en ? n[1] : n[0]}</option>`).join(''); sel.selectedIndex = Math.max(0, v); };
const plain = s => s.replace(/&amp;/g, '&');
const html = document.documentElement;
const isEn = () => html.classList.contains('en');
const send = document.getElementById('f-send');
const upd = () => {
  const g = id => document.getElementById(id).value.trim();
  const en = isEn();
  const lines = [en ? 'Hello RakitdiLabs,' : 'Halo RakitdiLabs,'];
  if (g('f-name')) lines.push((en ? 'Name: ' : 'Nama: ') + g('f-name'));
  if (g('f-biz')) lines.push((en ? 'Business: ' : 'Usaha: ') + g('f-biz'));
  lines.push((en ? 'Need: ' : 'Kebutuhan: ') + plain(sel.value));
  if (g('f-msg')) lines.push((en ? 'Problem: ' : 'Masalah: ') + g('f-msg'));
  send.href = 'https://wa.me/6283172181333?text=' + encodeURIComponent(lines.join('\n'));
};
const setLang = en => {
  html.classList.toggle('en', en);
  html.lang = en ? 'en' : 'id';
  document.getElementById('l-id').setAttribute('aria-pressed', String(!en));
  document.getElementById('l-en').setAttribute('aria-pressed', String(en));
  fill(en); upd();
  try { localStorage.setItem('rl-lang', en ? 'en' : 'id'); } catch (e) {}
};
document.getElementById('l-id').addEventListener('click', () => setLang(false));
document.getElementById('l-en').addEventListener('click', () => setLang(true));
document.getElementById('f').addEventListener('input', upd);
document.getElementById('f').addEventListener('submit', e => e.preventDefault());
let saved = null;
try { saved = localStorage.getItem('rl-lang'); } catch (e) {}
setLang(saved === 'en');
}
</script>
</body>
</html>

@endverbatim
