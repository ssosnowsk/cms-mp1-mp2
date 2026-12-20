#!/usr/bin/env python3
"""Rysuje poglądowe ilustracje produktów sklepu (PNG 800x800).
Grafiki są własne (wygenerowane tym skryptem), licencja CC0. Skrypt przygotowano z pomocą AI (Claude).
Uruchomienie: python3 tools/rysuj_produkty.py  ->  sklep/obrazy/*.png"""
import math, os
import cairocffi as cairo

OUT = os.path.join(os.path.dirname(os.path.abspath(__file__)), "..", "sklep", "obrazy")
S = 800
BG, MARKA, CIEMNY, AKCENT, TEKST = "#eaf4f7", "#0b5d7a", "#083f55", "#9a3d00", "#1a1a1a"


def rgb(h, a=1.0):
    h = h.lstrip("#")
    return tuple(int(h[i:i + 2], 16) / 255 for i in (0, 2, 4)) + (a,)


def plotno(nazwa, rysuj):
    surf = cairo.ImageSurface(cairo.FORMAT_RGB24, S, S)
    c = cairo.Context(surf)
    c.set_source_rgba(*rgb(BG)); c.paint()
    # delikatny cień "podłogi"
    c.set_source_rgba(*rgb(CIEMNY, 0.10)); c.save(); c.translate(400, 660); c.scale(1, 0.18)
    c.arc(0, 0, 260, 0, 2 * math.pi); c.restore(); c.fill()
    rysuj(c)
    surf.write_to_png(os.path.join(OUT, nazwa))


def rrect(c, x, y, w, h, r):
    c.new_sub_path()
    c.arc(x + w - r, y + r, r, -math.pi / 2, 0); c.arc(x + w - r, y + h - r, r, 0, math.pi / 2)
    c.arc(x + r, y + h - r, r, math.pi / 2, math.pi); c.arc(x + r, y + r, r, math.pi, 1.5 * math.pi)
    c.close_path()


def tasma(kolor):
    def f(c):
        c.set_line_width(46); c.set_line_cap(cairo.LINE_CAP_ROUND); c.set_source_rgba(*rgb(kolor))
        c.move_to(170, 520); c.curve_to(150, 180, 650, 140, 620, 420); c.curve_to(600, 620, 300, 640, 330, 430)
        c.stroke()
    return f


def mata(c):
    c.set_source_rgba(*rgb(MARKA)); rrect(c, 120, 470, 430, 150, 30); c.fill()
    c.set_source_rgba(*rgb(CIEMNY)); c.arc(560, 520, 110, 0, 2 * math.pi); c.fill()
    c.set_source_rgba(*rgb(MARKA)); c.arc(560, 520, 80, 0, 2 * math.pi); c.fill()
    c.set_source_rgba(*rgb(CIEMNY)); c.arc(560, 520, 40, 0, 2 * math.pi); c.fill()


def pilka(c):
    c.set_source_rgba(*rgb(AKCENT)); c.arc(400, 440, 190, 0, 2 * math.pi); c.fill()
    c.set_source_rgba(*rgb("#ffffff", 0.85))
    for i in range(9):
        for j in range(9):
            x, y = 250 + i * 37, 290 + j * 37
            if (x - 400) ** 2 + (y - 440) ** 2 < 165 ** 2:
                c.arc(x, y, 7, 0, 2 * math.pi); c.fill()


def walek(c):
    c.set_source_rgba(*rgb(MARKA)); rrect(c, 160, 360, 480, 190, 95); c.fill()
    c.set_source_rgba(*rgb(CIEMNY))
    for x in range(230, 600, 55):
        rrect(c, x, 370, 22, 170, 11); c.fill()


def stabilizator(c):
    c.set_source_rgba(*rgb(CIEMNY)); rrect(c, 270, 150, 260, 480, 80); c.fill()
    c.set_source_rgba(*rgb(BG)); c.arc(400, 390, 60, 0, 2 * math.pi); c.fill()
    c.set_source_rgba(*rgb(MARKA)); c.set_line_width(10); c.arc(400, 390, 75, 0, 2 * math.pi); c.stroke()
    c.set_source_rgba(*rgb(AKCENT))
    for y in (210, 540):
        rrect(c, 250, y, 300, 34, 17); c.fill()


def kolnierz(c):
    c.set_source_rgba(*rgb("#f4e3cf")); c.save(); c.translate(400, 430); c.scale(1, 0.45)
    c.arc(0, 0, 230, 0, 2 * math.pi); c.restore(); c.fill()
    c.set_source_rgba(*rgb(BG)); c.save(); c.translate(400, 410); c.scale(1, 0.40)
    c.arc(0, 0, 150, 0, 2 * math.pi); c.restore(); c.fill()
    c.set_source_rgba(*rgb(MARKA)); c.set_line_width(8); c.save(); c.translate(400, 430); c.scale(1, 0.45)
    c.arc(0, 0, 230, 0, 2 * math.pi); c.restore(); c.stroke()


def kinesio(c):
    c.set_source_rgba(*rgb(AKCENT)); c.arc(400, 430, 190, 0, 2 * math.pi); c.fill()
    c.set_source_rgba(*rgb(BG)); c.arc(400, 430, 80, 0, 2 * math.pi); c.fill()
    c.set_source_rgba(*rgb(AKCENT)); c.move_to(560, 520); c.line_to(700, 600); c.line_to(680, 640); c.line_to(540, 560)
    c.close_path(); c.fill()


def ksiazka(kolor, tytul):
    def f(c):
        c.set_source_rgba(*rgb("#ffffff")); rrect(c, 250, 140, 320, 470, 10); c.fill()
        c.set_source_rgba(*rgb(kolor)); rrect(c, 230, 130, 320, 470, 10); c.fill()
        c.set_source_rgba(*rgb("#ffffff")); c.select_font_face("DejaVu Sans", 0, 1); c.set_font_size(34)
        for i, linia in enumerate(tytul):
            c.move_to(265, 230 + i * 46); c.show_text(linia)
        c.set_source_rgba(*rgb("#ffffff", 0.6)); c.set_line_width(6)
        c.move_to(265, 520); c.line_to(510, 520); c.stroke()
    return f


if __name__ == "__main__":
    os.makedirs(OUT, exist_ok=True)
    plotno("tasma-oporowa.png", tasma(AKCENT))
    plotno("mata-do-cwiczen.png", mata)
    plotno("pilka-do-masazu.png", pilka)
    plotno("walek-do-automasazu.png", walek)
    plotno("stabilizator-kolana.png", stabilizator)
    plotno("kolnierz-ortopedyczny.png", kolnierz)
    plotno("tasma-kinesio.png", kinesio)
    plotno("ksiazka-zdrowy-kregoslup.png", ksiazka(MARKA, ["Zdrowy", "kręgosłup", "ćwiczenia", "na co dzień"]))
    plotno("ksiazka-po-operacji-kolana.png", ksiazka(CIEMNY, ["Po operacji", "kolana", "poradnik", "pacjenta"]))
    print("gotowe:", sorted(os.listdir(OUT)))
