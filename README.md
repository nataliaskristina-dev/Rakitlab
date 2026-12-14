# Rakit Labs (static)

Versi statis untuk hosting gratis. Versi Laravel ada di branch `main`.

Branch ini dideploy ke Cloudflare Workers (Worker `maranatha`) lewat `wrangler.jsonc`.
Jangan menyunting `index.html` di sini: buat perubahan di `resources/views/site.blade.php`
pada branch `main`, lalu ekspor ulang.
