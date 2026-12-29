# Session PHP Project

O aplicație PHP de exemplu pentru înțelegerea autentificării și gestionării sesiunilor. Utilizatorii, parolele, rolurile și jurnalul de activitate sunt păstrate în variabilele `$_SESSION`; proiectul nu folosește o bază de date sau un framework.

## Funcționalități

- Înregistrarea și autentificarea utilizatorilor
- Opțiunea „Ține-mă minte” printr-un cookie
- Pagina de dashboard accesibilă utilizatorilor autentificați
- Profil cu nume și avatar
- Schimbarea parolei
- Jurnal de activitate pentru utilizator și administratori
- Exportarea jurnalului într-un fișier text
- Panou de administrare pentru promovarea sau retrogradarea utilizatorilor
- Redirecționări și verificări de acces pentru utilizatorii neautentificați

## Cerințe

- PHP 8.0 sau o versiune mai recentă
- Extensia PHP pentru sesiuni activată
- Un server web local care rulează PHP
- Conexiune la internet pentru încărcarea Tailwind CSS prin CDN

## Instalare și rulare

1. Clonează proiectul:

   ```bash
   git clone https://github.com/vasilacheionut/session-php-project.git
   cd session-php-project
   ```

2. Pornește serverul PHP inclus în PHP:

   ```bash
   php -S localhost:8000
   ```

3. Deschide [http://localhost:8000/register.php](http://localhost:8000/register.php) în browser.

Interfața folosește Tailwind CSS prin CDN și nu necesită instalarea de pachete Node.js.

Datele sesiunii sunt păstrate în timpul sesiunii browserului/serverului și se pierd la expirarea sau ștergerea sesiunii PHP, la logout sau la închiderea modului în care este gestionată sesiunea.

## Utilizare

1. Creează un cont în `register.php`.
2. Autentifică-te în `login.php`.
3. Accesează dashboard-ul și paginile disponibile din meniu.
4. Pentru un cont de administrator, folosește opțiunea de rol din formularul de înregistrare sau modifică utilizatorii din panoul de administrare.
5. Apasă „Deconectare” pentru a închide sesiunea curentă.

Pentru a testa opțiunea „Ține-mă minte”, bifează caseta la autentificare. Cookie-ul păstrează email-ul utilizatorului timp de șapte zile și este utilizat pentru restaurarea sesiunii la încărcarea paginilor.

## Structura proiectului

```text
session-php-project/
├── auth.php              # Inițializează sesiunea și autentificarea automată
├── users.php             # Inițializează utilizatorii și logurile în sesiune
├── register.php          # Înregistrare utilizator
├── login.php             # Autentificare și opțiunea „Ține-mă minte”
├── logout.php            # Ștergerea sesiunii și cookie-ului
├── dashboard.php         # Pagina utilizatorului autentificat
├── profile.php           # Vizualizare și editare profil
├── change_password.php   # Schimbarea parolei
├── logs.php              # Vizualizare, export și ștergere loguri
├── activity_log.php      # Activitatea utilizatorului curent
├── admin_panel.php       # Gestionarea utilizatorilor pentru administratori
├── update_role.php       # Promovarea sau retrogradarea utilizatorilor
├── index.php             # Pagina principală a utilizatorului autentificat
├── header.php            # Layout comun și inițializare sesiune
├── menu.php              # Navigare în funcție de rol
├── public_header.php     # Layout pentru paginile publice
├── public_footer.php     # Subsol pentru paginile publice
├── footer.php            # Subsolul paginilor autentificate
├── print_session.php     # Utilitar pentru afișarea sesiunii
└── style.css             # Stilurile aplicației
```

## Securitate

Acest proiect este destinat învățării și testării locale. Nu este potrivit pentru utilizare în producție:

- Parolele sunt stocate fără criptare.
- Utilizatorii și datele persistă doar în sesiunea PHP.
- Nu există protecție CSRF, limitare a încercărilor de autentificare sau validare robustă a datelor.
- Cookie-ul „Ține-mă minte” păstrează identificarea directă a utilizatorului prin email.

Pentru o aplicație reală, folosește o bază de date, parole hash-uite cu `password_hash()` și `password_verify()`, regenerarea ID-ului de sesiune, token-uri securizate pentru „Ține-mă minte” și protecție CSRF.
