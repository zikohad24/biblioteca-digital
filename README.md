# 📚 Biblioteca Digital — Projecte PHP amb Sessions

Aquest projecte és una **Biblioteca Digital** desenvolupada en **PHP**, utilitzant **sessions** per gestionar usuaris, materials, préstecs, reserves i estadístiques.  
El sistema està dissenyat per ser senzill, ampliable i fàcil d'instal·lar.

---

## 🚀 Funcionalitats Principals

### 🏠 Pàgina d'Inici
- Resum del sistema
- Accés ràpid a totes les seccions

---

### 👤 Gestió d'Usuaris
- Crear nous usuaris
- Llistar tots els usuaris
- Les dades es guarden en `_SESSION`

**Rutes:**
- `index.php?page=usuaris`
- `POST index.php` — Crear usuari

---

### 📚 Gestió de Materials *(en desenvolupament)*
- Llibres, revistes i DVDs
- Estat: disponible / prestat / reservat

**Rutes:**
- `index.php?page=materials`
- `index.php?page=materials&type=llibre`
- `index.php?page=materials&type=revista`
- `index.php?page=materials&type=dvd`

---

### 🔄 Préstecs *(en desenvolupament)*
- Prestar material
- Retornar material

**Rutes:**
- `index.php?page=prestecs`
- `index.php?page=prestec&material_id=X&usuari_id=Y`
- `index.php?page=retorn&material_id=X`

---

### 📝 Reserves *(en desenvolupament)*
- Crear reserva
- Llistar reserves

**Rutes:**
- `index.php?page=reserva&material_id=X&usuari_id=Y`
- `index.php?page=reservas`

---

### 📊 Estadístiques
- Materials totals
- Disponibles / prestats
- Per tipus

**Ruta:**
`index.php?page=estadistiques`

---

### 📋 Auditoria
- Historial de préstecs i reserves
- Auditoria global o per usuari

**Rutes:**
- `index.php?page=auditoria`
- `index.php?page=auditoria&usuari_id=X`

---

## 🛠️ Instal·lació

### 1️⃣ Requisits
- PHP 7.4+
- XAMPP o WAMP
- Navegador web

### 2️⃣ Instal·lació
1. Copia el projecte a:
C:\xampp\htdocs\biblioteca\

markdown
Copier le code
2. Arrenca Apache.
3. Entra a:
http://localhost/biblioteca/index.php

yaml
Copier le code

---

## 📁 Estructura del Projecte

biblioteca/
│── index.php
│── autoload.php
│── README.md
│── Classes/
│ ├── Biblioteca.php
│ ├── Llibre.php
│ ├── Revista.php
│ ├── DVD.php
│ └── Usuari.php
│── Exceptions/
│ ├── MaterialNoDisponibleException.php
│ ├── UsuariNoTrobatException.php
│ ├── EmailInvalidException.php
│ ├── MaterialJaPrestatException.php

yaml
Copier le code

---

## 📌 Notes
- Els usuaris es guarden en `$_SESSION['usuaris']`.
- No es borren usuaris antics quan se’n crea un de nou.
- El projecte és 100% ampliable.

---

## 👨‍💻 Autor
Projecte desenvolupat per **[zakariae haddad]**.
