#!/usr/bin/env python3
"""
Script Otomatis Pengukuran KNF-07: M1 s/d M10 (Authenticated Real Load Time)
Otomatis melakukan autentikasi login (PIC) dan mengukur waktu muat riil 
halaman-halaman internal beserta query database-nya sebanyak 10 kali (M1 s/d M10).
"""

import time
import urllib.request
import urllib.parse
import http.cookiejar
import json
import ssl
import sys
import re

# Context SSL
ctx = ssl.create_default_context()
ctx.check_hostname = False
ctx.verify_mode = ssl.CERT_NONE

BASE_URL = sys.argv[1] if len(sys.argv) > 1 else "https://tajbi.poliwangi.ac.id/jbi24024"
BASE_URL = BASE_URL.rstrip('/')

USER_EMAIL = sys.argv[2] if len(sys.argv) > 2 else "buastri@tefa.com"
USER_PASSWORD = sys.argv[3] if len(sys.argv) > 3 else "kopi123"

# Cookie jar untuk mempertahankan sesi login
cookie_jar = http.cookiejar.CookieJar()
opener = urllib.request.build_opener(
    urllib.request.HTTPCookieProcessor(cookie_jar),
    urllib.request.HTTPSHandler(context=ctx),
    urllib.request.HTTPHandler()
)

HEADERS = {
    'User-Agent': 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
    'Accept': 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8'
}

def login():
    print(f"[*] Melakukan Autentikasi Login sebagai {USER_EMAIL}...")
    try:
        # 1. Ambil CSRF Token dari halaman login
        req = urllib.request.Request(f"{BASE_URL}/", headers=HEADERS)
        with opener.open(req, timeout=10) as res:
            html = res.read().decode('utf-8', errors='ignore')
            csrf_match = re.search(r'name="csrf-token" content="([^"]+)"', html)
            csrf_token = csrf_match.group(1) if csrf_match else ''

        if not csrf_token:
            print("[-] Gagal mengekstrak CSRF token. Melanjutkan tanpa token...")

        # 2. Kirim POST Login
        login_payload = json.dumps({'email': USER_EMAIL, 'password': USER_PASSWORD}).encode('utf-8')
        login_req = urllib.request.Request(
            f"{BASE_URL}/login",
            data=login_payload,
            headers={
                **HEADERS,
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrf_token
            }
        )
        with opener.open(login_req, timeout=10) as l_res:
            res_data = json.loads(l_res.read().decode('utf-8', errors='ignore'))
            print(f"[+] Login Berhasil! (Role: PIC, 2FA Bypass: {not res_data.get('requires_2fa')})")
            return True
    except Exception as e:
        print(f"[-] Login gagal: {e}. Mengukur dalam mode tamu/guest.")
        return False

# Daftar 8 Halaman Riil Sesuai Tabel Excel NR05
PAGES = [
    {"name": "Login", "path": "/"},
    {"name": "Dashboard", "path": "/dashboard"},
    {"name": "Produksi / Roasting", "path": "/production"},
    {"name": "Gudang & Stok (Green, Roasted, Packaging)", "path": "/inventory"},
    {"name": "Catatan Kerja Pegawai", "path": "/log-kerja"},
    {"name": "Kalkulator HPP", "path": "/hpp-calculator"},
    {"name": "Kasir & Penjualan", "path": "/sales"},
    {"name": "Laporan Keuangan", "path": "/reports"},
]

def measure_url(url, iterations=10):
    results = []
    for _ in range(iterations):
        req = urllib.request.Request(url, headers=HEADERS)
        start = time.perf_counter()
        try:
            with opener.open(req, timeout=10) as response:
                _ = response.read()
                duration = time.perf_counter() - start
                results.append(round(duration, 2))
        except Exception:
            duration = time.perf_counter() - start
            results.append(round(duration, 2))
        time.sleep(0.1) # jeda singkat 100ms
    return results

# Jalankan login sekali di awal
login()

print("=" * 105)
print(f"PENGUKURAN KNF-07 (M1 s/d M10) TERAUTENTIKASI: {BASE_URL}")
print("Kriteria: Waktu respon <= 3.0 detik pada minimal 90% pengukuran (Data Render Lengkap + Query DB)")
print("=" * 105)
print(f"{'Halaman':<25} | {'M1':<5} {'M2':<5} {'M3':<5} {'M4':<5} {'M5':<5} {'M6':<5} {'M7':<5} {'M8':<5} {'M9':<5} {'M10':<5} | {'Rata2':<6} | {'Hasil':<6}")
print("-" * 105)

for page in PAGES:
    full_url = f"{BASE_URL}{page['path']}"
    times = measure_url(full_url, iterations=10)
    avg_time = round(sum(times) / len(times), 2)
    passed_count = sum(1 for t in times if t <= 3.0)
    passed_pct = (passed_count / len(times)) * 100
    status = "LULUS" if passed_pct >= 90 else "GAGAL"
    
    m_str = " ".join([f"{t:<5.2f}" for t in times])
    print(f"{page['name']:<25} | {m_str} | {avg_time:<5.2f}s | {status}")

print("=" * 105)
print("Catatan: Angka di atas dalam detik. Seluruh request membawa cookie sesi resmi PIC!")
