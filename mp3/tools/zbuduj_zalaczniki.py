#!/usr/bin/env python3
"""Składa audyt/zalaczniki.html z plików w dowody/ i raportów ZAP (potem: druk do PDF w Chrome)."""
import html, os
os.chdir(os.path.join(os.path.dirname(os.path.abspath(__file__)), ".."))
rd = lambda p: html.escape(open(p, encoding="utf-8").read().strip())
def zap(p):
    s = open(p, encoding="utf-8").read()
    a = s[s.index("| Risk Level | Number of Alerts"):]; a = a[:a.index("\n\n")]
    b = s[s.index("| Name | Risk Level"):]; b = b[:b.index("\n\n")]
    return html.escape(a + "\n\n" + b)
parts = [
    ("A1. ZAP baseline PRZED poprawkami (podsumowanie)", zap("audyt/zalaczniki/zap-baseline-PRZED.md")),
    ("A2. ZAP baseline PO poprawkach (podsumowanie)", zap("audyt/zalaczniki/zap-baseline-PO.md")),
    ("A3a. Sprawdzenie hardeningu PRZED (sprawdz.sh)", rd("dowody/L7-sprawdzenie-PRZED.txt")),
    ("A3b. Sprawdzenie hardeningu PO", rd("dowody/L7-sprawdzenie-PO.txt")),
    ("A4a. Nagłówki HTTP PRZED", rd("dowody/L8-naglowki-PRZED.txt")),
    ("A4b. Nagłówki HTTP PO (CSP egzekwowana)", rd("dowody/L8-naglowki-PO-koncowe.txt")),
    ("A4c. Naruszenia CSP: Report-Only → egzekwowanie", rd("dowody/L8-B2-naruszenia-csp-report-only.txt") + "\n\n" + rd("dowody/L8-B2-naruszenia-csp-egzekwowanie.txt") + "\n" + rd("dowody/L8-B2-naruszenia-csp-panel.txt")),
    ("A5. Testy OWASP Top 10 i macierz ról", rd("dowody/L8-testy-owasp.txt")),
    ("A6. Limit logowań, wylogowanie po zmianie soli, kopia 3-2-1 i test odtworzenia", rd("dowody/L7-test-limitu-logowan.txt") + "\n\n" + rd("dowody/L7-test-wylogowania-po-zmianie-soli.txt") + "\n\n" + rd("dowody/L7-B1-kopia-i-odtworzenie.txt")),
    ("A7. Lighthouse i test klawiatury (L6 B3)", rd("dowody/L8-lighthouse.txt") + "\n\n" + rd("dowody/b3-klawiatura-po.txt")),
]
body = "".join(f"<h2>{t}</h2><pre>{c}</pre>" for t, c in parts)
open("audyt/zalaczniki.html", "w", encoding="utf-8").write(f'''<!DOCTYPE html><html lang="pl"><head><meta charset="utf-8"><title>Załączniki do raportu audytu – MP3</title>
<style>@page{{size:A4;margin:14mm}}body{{font-family:"DejaVu Sans",sans-serif;font-size:10pt}}h1{{font-size:15pt;color:#083f55}}h2{{font-size:11.5pt;color:#0b5d7a;border-bottom:1px solid #0b5d7a;break-after:avoid}}pre{{font-family:"DejaVu Sans Mono",monospace;font-size:7.6pt;white-space:pre-wrap;word-break:break-all;background:#f3f8fa;padding:2mm;border:1px solid #d5e2e7}}</style></head>
<body><h1>Załączniki do raportu z audytu – sklep „Ruch i Zdrowie” (MP3)</h1><p>Szymon Sosnowski · 19.12.2026 · surowe wyniki narzędzi (pełne raporty ZAP w HTML: audyt/zalaczniki/)</p>{body}</body></html>''')
print("audyt/zalaczniki.html gotowe")
