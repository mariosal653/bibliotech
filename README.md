# 📚 Proyecto Bibliotech: Gestión de Libros en PHP (POO)

Sistema simple de gestión de biblioteca con **Programación Orientada a Objetos** en PHP. Permite **CRUD de libros**, gestión de **autores** y **categorías**, **búsqueda** por título/autor/categoría, y **préstamos** con registro y devolución.

## ▶️ Cómo ejecutar
1. Requisitos: PHP 8+.
2. Descarga y descomprime el proyecto.
3. En la terminal, desde la carpeta raíz:
   ```bash
   php -S localhost:8000 -t public
   ```
4. Abre en el navegador: `http://localhost:8000`

> Alternativa con XAMPP/WAMP: coloca la carpeta en `htdocs` y entra a `/public/index.php`.

## 🧱 Estructura
```
bibliotech/
├─ public/
│  └─ index.php        # Front Controller + Router sencillo
├─ src/
│  ├─ Autoload.php     # Autoloader PSR-4 simple
│  ├─ Entities/
│  │  ├─ Author.php
│  │  ├─ Book.php
│  │  ├─ Category.php
│  │  └─ Loan.php
│  ├─ Repositories/
│  │  └─ JsonStorage.php
│  └─ Services/
│     └─ LibraryService.php
└─ data/
   ├─ authors.json
   ├─ books.json
   ├─ categories.json
   └─ loans.json
```

## ✅ Funcionalidades
- **Libros:**
  - Agregar, editar, eliminar.
  - Listar y buscar por **título**, **autor**, **categoría**.
- **Autores y Categorías:** alta y listado.
- **Préstamos:**
  - Prestar si el libro está disponible.
  - Devolver y actualizar estado.
  - Historial de préstamos.

## 🧠 POO aplicada
- **Encapsulación:** entidades con propiedades privadas y getters/setters.
- **Abstracción:** `LibraryService` expone operaciones de alto nivel (gestión) ocultando detalles de persistencia.
- **Polimorfismo / Sustitución (preparado):** capa de repositorio `JsonStorage` desacopla la persistencia (puedes reemplazar por MySQL).
- **Herencia:** no necesaria para el dominio actual; se prioriza composición (buena práctica).

## 🧹 Buenas prácticas
- Nombres descriptivos, SRP (cada clase con una responsabilidad clara).
- Autoload estilo PSR-4.
- Separación de capas (Entities, Repositories, Services).
- Persistencia simple en JSON para no requerir BD.

## 🧪 Datos de prueba sugeridos
1. Registra autores: *Gabriel García Márquez*, *Isabel Allende*.
2. Categorías: *Novela*, *Cuento*.
3. Agrega libros y realiza un préstamo desde **Libros → Prestar**.

## 🔗 GitHub
Crea un repo y sube el contenido:
```bash
git init
git add .
git commit -m "Bibliotech: primera versión (POO, CRUD, préstamos)"
git branch -M main
git remote add origin https://github.com/TU_USUARIO/bibliotech.git
git push -u origin main
```

¡Éxitos! Si quieres versión con MySQL/SQLite y migraciones, te dejo una rama nueva.
