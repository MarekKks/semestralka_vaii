# PCBuilder – kontrola kompatibility PC komponentov

Marek Kokoška

5ZYI31

## Stručný opis projektu

PCBuilder je webová aplikácia na prezeranie katalógu PC komponentov a kontrolu ich vzájomnej kompatibility. Je určená ľuďom, ktorí si skladajú počítač a chcú sa vyhnúť chybnej kombinácii, napríklad procesoru, ktorý nesedí do základnej dosky.

Hlavným účelom je mať na jednom mieste katalóg komponentov a nástroj, v ktorom si používateľ vyberie komponenty a aplikácia mu povie, či sú navzájom kompatibilné.

## Role v projekte

- Návštevník: prezerá a filtruje katalóg, môže sa zaregistrovať a prihlásiť.
- Používateľ: má možnosti návštevníka a navyše môže používať kontrolu kompatibility.
- Administrátor: spravuje procesory a základné dosky.

## Prípady použitia podľa rolí

**Návštevník**

- vyfiltruje komponenty podľa typu a výrobcu
- zaregistruje sa a prihlási

**Používateľ**

- vyberie procesor, základnú dosku a pamäť RAM
- skontroluje ich kompatibilitu a zobrazí výsledok

**Administrátor**

- pridá, upraví a zmaže procesor alebo základnú dosku

## Plánované entity

- `users` – používateľský účet s atribútmi `id`, `meno`, `heslo_hash` a `role`.
- `manufacturers` – výrobca komponentov, napríklad AMD, Intel alebo ASUS. Atribúty sú `id` a `name`. Ukážkové dáta sa naimportujú pri prvom spustení.
- `cpus` – procesor s atribútmi `id`, `name`, `price`, `manufacturer_id` a `socket_id`.
- `motherboards` – základná doska s atribútmi `id`, `name`, `price`, `manufacturer_id`, `socket_id` a typom podporovanej pamäte.
- `rams` – pamäť RAM s atribútmi `id`, `name`, `price`, `manufacturer_id` a typom pamäte.
- `sockets` – číselník pätíc, napríklad AM4, AM5 a LGA1700. Atribúty sú `id` a `name`.
- `memory_types` – číselník typov pamäte, napríklad DDR4 a DDR5. Atribúty sú `id` a `name`.

## Vzťahy medzi entitami

- **Výrobca 1:N procesory, základné dosky a pamäte RAM.** Jeden výrobca vyrába viac komponentov.
- **Pätica 1:N procesory a základné dosky.** Viac procesorov a dosiek môže používať rovnakú päticu.
- **Typ pamäte 1:N základné dosky a pamäte RAM.** Plánované prepojenie s číselníkom je cez `memory_type_id`. V aktuálnom SQL je typ pamäte ešte textový stĺpec `memory_type`.

## Hlavné stránky aplikácie

- Katalóg – úvodná stránka so zoznamom komponentov, filtrovaním a stránkovaním.
- Kontrola kompatibility – výber komponentov a výsledok kontroly (len pre prihlásených).
- Prihlásenie – prihlasovací formulár.
- Registrácia – registračný formulár.
- Admin panel – zoznam procesorov a základných dosiek s formulármi na pridanie a úpravu.

### Testovacie účty

- **Admin** – prihlasovacie meno `admin`, heslo `admin`. Má prístup ku katalógu, kontrole kompatibility a správe procesorov a základných dosiek.
- **Používateľ** – prihlasovacie meno `user`, heslo `user`. Môže prezerať katalóg a používať kontrolu kompatibility.
- **Neprihlásený návštevník** – môže prezerať a filtrovať katalóg, zaregistrovať sa a prihlásiť.


## Rozdelenie funkcionality

**Základné funkcie**

- registrácia, prihlásenie, hashované heslá, role a autorizácia
- CRUD nad procesormi a základnými doskami (admin)
- AJAX filtrovanie a stránkovanie katalógu
- AJAX kontrola kompatibility vybraných komponentov (socket procesora a dosky, typ pamäte)
- validácia vstupov na klientovi aj serveri, ochrana proti SQL injection
- responzívny dizajn, spustenie v Dockeri s ukážkovými dátami

**Rozširujúce funkcie**

- upload fotky komponentu
- kontrola príkonu zdroja
- porovnávanie komponentov vedľa seba