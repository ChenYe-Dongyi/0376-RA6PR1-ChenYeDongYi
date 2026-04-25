# ⏱️ TimeFlow

Aplicació web de control horari i gestió de treballadors desenvolupada amb **tecnologies natives** (PHP, SQLite, HTML, CSS, JavaScript). Sense frameworks, sense llibreries externes.

Projecte desenvolupat per a l'assignatura **0376 - Implantació d'Aplicacions Web** (curs 2025/2026) amb l'ajuda de l'eina generativa de codi **Cline + Claude**.

---

## 📋 Descripció

TimeFlow permet a una empresa gestionar el fitxatge horari dels seus empleats, el seguiment del temps per projecte i la gestió de recursos humans. El client necessitava una eina ràpida, simple i fiable per a 400 persones — el resultat és un MVP funcional amb tres rols diferenciats.

---

## ✨ Funcionalitats per rol

### 👤 Empleat
- Fitxatge d'entrada i sortida amb un sol clic
- Gestió de descansos (inici i fi)
- Historial de jornades dels últims 30 dies
- Seguiment de temps per projecte assignat

### 👑 Admin
- Tauler en temps real amb l'estat de tots els empleats (treballant / en pausa / absent)
- Alertes d'incompliment per empleats sense fitxatge en dies laborables
- Resum d'hores totals per projecte
- Gestió d'usuaris: crear, editar i eliminar (amb selecció de rol i departament)
- Gestió de projectes: crear, editar, eliminar i assignar membres
- Accés al tauler de RRHH

### 🏢 HR Manager
- Informe setmanal d'hores per empleat (graella Dl–Dv)
- Cel·les en taronja si les hores són incompletes, en vermell si no hi ha fitxatge
- Gestió d'incidències: aprovar o rebutjar sol·licituds de correcció
- Gestió d'absències: aprovar o rebutjar sol·licituds

---

## 🗂️ Estructura de fitxers

```
0376-RA6PR1_Projecte Web_PHP/
│
├── .htaccess                        # Configuració Apache — redirigeix tot a /public
│
├── public/                          # Arrel web accessible
│   ├── index.php                    # Router principal + nav per rol
│   ├── login.php                    # Pàgina de login
│   ├── dashboard.php                # Tauler de l'empleat (fitxatge + temporitzador)
│   ├── history.php                  # Historial de jornades (últims 30 dies)
│   ├── projects.php                 # Seguiment de temps per projecte
│   ├── admin.php                    # Tauler d'administració
│   ├── register.php                 # Formulari de creació d'usuaris (admin only)
│   ├── hr.php                       # Tauler de Recursos Humans
│   │
│   ├── api/                         # Endpoints de l'API (JSON)
│   │   ├── auth.php                 # Login / logout + gestió de sessió
│   │   ├── time.php                 # Clock-in, clock-out, descansos
│   │   ├── projects.php             # Seguiment de temps per projecte (empleat)
│   │   └── admin.php                # Gestió usuaris, projectes, HR, incidents
│   │
│   ├── css/
│   │   └── style.css                # Estils globals (vanilla CSS)
│   │
│   └── js/
│       └── app.js                   # JavaScript auxiliar
│
├── src/                             # Codi PHP no accessible des del web
│   └── config/
│       ├── database.php             # Connexió PDO SQLite (patró singleton)
│       └── config.php               # Configuració de l'aplicació
│
├── sql/
│   └── schema.sql                   # Esquema complet de la BD + usuaris de prova
│
├── data/
│   └── database.db                  # Base de dades SQLite (auto-creada)
│
├── README.md                        # Aquest fitxer
├── PROJECT_PLAN.md                  # Pla inicial del projecte (generat amb Cline)
└── ENVIRONMENT_PLAN.md              # Pla d'entorn inicial (generat amb Cline)
```

---

## 🗃️ Base de dades

El projecte utilitza **SQLite** (fitxer `data/database.db`). Es crea automàticament en el primer accés.

### Taules
| Taula | Descripció |
|-------|------------|
| `users` | Usuaris del sistema (admin / hr / employee) |
| `time_entries` | Registres de fitxatge (entrada / sortida) |
| `breaks` | Descansos associats a cada jornada |
| `projects` | Projectes de l'empresa |
| `project_logs` | Temps dedicat per usuari i projecte |
| `project_assignments` | Assignació d'empleats a projectes |
| `incidents` | Sol·licituds de correcció horària |
| `absences` | Sol·licituds d'absència |
| `schedules` | Horari assignat per empleat |

### Usuaris de prova (inclosos al schema.sql)
| Rol | Email | Contrasenya |
|-----|-------|-------------|
| Admin | admin@example.com | admin123 |
| Employee | employee@example.com | test123 |

---

## 🚀 Instal·lació i execució

### Opció 1 — Servidor PHP integrat (recomanat per a desenvolupament)

```bash
# Des de la carpeta arrel del projecte
cd public && php -S localhost:8000
```

Accedeix a: [http://localhost:8000](http://localhost:8000)

### Opció 2 — Apache

1. Copia el projecte a `/var/www/html/timeflow`
2. Activa `mod_rewrite`:
```bash
sudo a2enmod rewrite
sudo systemctl restart apache2
```
3. Assegura't que `data/` té permisos d'escriptura:
```bash
chmod 755 data/
```
4. Accedeix a: `http://localhost/timeflow/public`

---

## 🔒 Seguretat implementada

- Contrasenyes xifrades amb `password_hash()` (bcrypt, `PASSWORD_DEFAULT`)
- Verificació amb `password_verify()` — mai es guarda ni es compara la contrasenya en text pla
- Totes les consultes SQL usen **prepared statements** per evitar injeccions SQL
- Sortida HTML escapada amb `htmlspecialchars()` per evitar XSS
- Autenticació basada en **sessions PHP** (`$_SESSION`)
- Control d'accés per rol en cada ruta i endpoint
- Bloc `try-catch` a la connexió PDO per evitar exposar credencials en pantalla

---

## 🛠️ Stack tecnològic

| Capa | Tecnologia |
|------|------------|
| Backend | PHP 8.1+ natiu (sense frameworks) |
| Base de dades | SQLite 3 via PDO |
| Frontend | HTML5 + CSS3 + JavaScript vanilla |
| Servidor | PHP built-in server / Apache |

---

## 📜 Historial de commits

```
766bba5  merge: MVP complet de TimeFlow des de la branca dev
2b8cccf  feat: rol HR i panell de recursos humans
3084cf8  feat: panell d'administracio i gestio d'usuaris i projectes
0d9d754  feat: historial de jornades i seguiment de temps per projecte
14746a5  feat: API de fitxatge i gestio de descansos
fe315bf  feat: sistema d'autenticacio i tauler de l'empleat
98fd319  feat: estructura base del projecte, esquema de BD i enrutament
13dc02d  first commit
```

Desenvolupat en branca `dev` i mergenat a `main` un cop verificat el funcionament de cada iteració.

---

## 📁 Documents de planificació (Cline)

Els fitxers `PROJECT_PLAN.md` i `ENVIRONMENT_PLAN.md` contenen el pla inicial generat amb **Cline** abans de començar el desenvolupament. Representen el punt de partida del projecte i mostren com ha evolucionat l'aplicació a través de les iteracions amb IA generativa.

---

## 📚 Context acadèmic

- **Mòdul**: 0376 — Implantació d'Aplicacions Web
- **Resultat d'aprenentatge**: RA6 — Genera documents web amb accés a bases de dades
- **Eina de desenvolupament**: Cline (extensió VS Code) + Claude Sonnet
- **Curs**: 2025/2026 · Institut de Logística de Barcelona