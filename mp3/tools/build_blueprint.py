#!/usr/bin/env python3
"""Generuje samowystarczalny blueprint woo.json dla WordPress Playground (MP3, L6 G1).
Blueprint instaluje WooCommerce i Contact Form 7, wgrywa motyw mojafirma 1.2.0, treści z MP1
i dane sklepu (strony prawne, ilustracje produktów), a potem uruchamia oba skrypty seed.
Ilustracje PNG są zapisane jako base64 i dekodowane w kroku runPHP (writeFile przyjmuje tekst).
Uruchomienie: python3 tools/build_blueprint.py  ->  woo.json"""
import base64, json, os

ROOT = os.path.abspath(os.path.join(os.path.dirname(os.path.abspath(__file__)), ".."))
WP = "/wordpress/wp-content"
OUT = os.path.join(ROOT, "woo.json")

steps = [
    {"step": "login", "username": "admin"},
    {"step": "installPlugin", "pluginData": {"resource": "wordpress.org/plugins", "slug": "woocommerce"}, "options": {"activate": True}},
    {"step": "installPlugin", "pluginData": {"resource": "wordpress.org/plugins", "slug": "contact-form-7"}, "options": {"activate": True}},
    # język PO instalacji wtyczek – wtedy Playground pobiera też tłumaczenia WooCommerce i CF7
    {"step": "setSiteLanguage", "language": "pl_PL"},
    {"step": "setSiteOptions", "options": {
        "blogname": "Ruch i Zdrowie", "blogdescription": "Gabinet fizjoterapii i sklep",
        "woocommerce_default_country": "PL", "woocommerce_currency": "PLN",
        "woocommerce_calc_taxes": "yes", "woocommerce_prices_include_tax": "yes"}},
]

files, dirs = [], set()


def add_dir(path):
    d = path
    while d.startswith(WP + "/"):
        dirs.add(d)
        d = os.path.dirname(d)


def add_tree(src, dest):
    for base, _, names in os.walk(src):
        for n in sorted(names):
            full = os.path.join(base, n)
            rel = os.path.relpath(full, src).replace(os.sep, "/")
            target = f"{dest}/{rel}"
            if n.endswith(".png"):
                target += ".b64"
                data = base64.b64encode(open(full, "rb").read()).decode()
            else:
                data = open(full, encoding="utf-8").read()
            files.append((target, data))
            add_dir(os.path.dirname(target))


add_tree(os.path.join(ROOT, "motyw", "mojafirma"), f"{WP}/themes/mojafirma")
add_tree(os.path.join(ROOT, "tools", "mp1", "tresci"), f"{WP}/mf-seed")
files.append((f"{WP}/mf-seed/seed.php", open(os.path.join(ROOT, "tools", "mp1", "seed.php"), encoding="utf-8").read()))
add_tree(os.path.join(ROOT, "sklep", "strony"), f"{WP}/mf-seed-sklep")
add_tree(os.path.join(ROOT, "sklep", "obrazy"), f"{WP}/mf-seed-sklep/obrazy")
files.append((f"{WP}/mf-seed-sklep/seed-sklep.php", open(os.path.join(ROOT, "sklep", "seed-sklep.php"), encoding="utf-8").read()))
files.append((f"{WP}/mu-plugins/mf-sklep.php", open(os.path.join(ROOT, "sklep", "mu-plugins", "mf-sklep.php"), encoding="utf-8").read()))
add_dir(f"{WP}/mf-seed-sklep")
add_dir(f"{WP}/mu-plugins")

for d in sorted(dirs, key=lambda x: (x.count("/"), x)):
    steps.append({"step": "mkdir", "path": d})
for path, data in files:
    steps.append({"step": "writeFile", "path": path, "data": data})

steps += [
    {"step": "runPHP", "code": "<?php foreach ( glob( '/wordpress/wp-content/mf-seed-sklep/obrazy/*.b64' ) as $f ) { file_put_contents( substr( $f, 0, -4 ), base64_decode( file_get_contents( $f ) ) ); unlink( $f ); }"},
    {"step": "activateTheme", "themeFolderName": "mojafirma"},
    {"step": "runPHP", "code": "<?php require '/wordpress/wp-content/mf-seed/seed.php';"},
    {"step": "runPHP", "code": "<?php require_once '/wordpress/wp-load.php'; require '/wordpress/wp-content/mf-seed-sklep/seed-sklep.php';"},
]

blueprint = {
    "$schema": "https://playground.wordpress.net/blueprint-schema.json",
    "meta": {
        "title": "Ruch i Zdrowie – sklep WooCommerce (MP3, CMS lab, CDV)",
        "author": "Szymon Sosnowski",
        "description": "Strona z MP1 + sklep testowy: 9 produktów (2 wariantowe), VAT 23/8/5%, wysyłka, płatności testowe, strony prawne.",
    },
    "landingPage": "/sklep/",
    "preferredVersions": {"php": "8.3", "wp": "latest"},
    "features": {"networking": True},
    "steps": steps,
}
with open(OUT, "w", encoding="utf-8") as fh:
    json.dump(blueprint, fh, ensure_ascii=False, indent=2)
print(f"Zapisano {OUT}: {len(steps)} kroków, {os.path.getsize(OUT) // 1024} KB")
