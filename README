<div align="center">

# My Personal Library

**Tu catálogo de lecturas, en un solo lugar.**

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)

</div>

Sistema web para administrar tu biblioteca personal: registra los libros que tienes o quieres leer, edítalos, búscalos por título o autor y marca cuáles ya leíste.

---

## Qué incluye

- Registro e inicio de sesión, con contraseñas cifradas y sesión en el servidor.
- Alta y edición de libros con título, autor, género y notas personales.
- Marcar un libro como leído o pendiente y filtrar por estado de lectura.
- Búsqueda de libros por título o autor.

## Capturas

| Inicio de sesión | Lista de libros |
|---|---|
| ![Inicio de sesión](docs/login.png) | ![Lista de libros](docs/lista-libros.png) |

| Agregar un libro | Filtro por estado de lectura |
|---|---|
| ![Agregar libro](docs/agregar-libro.png) | ![Filtro por estado](docs/filtro-estado.png) |

## Tecnologías

| Capa | Herramientas |
|---|---|
| Backend | PHP (sesiones y `password_verify`) |
| Frontend | HTML, CSS y JavaScript |
| Almacenamiento | Archivos JSON (`libros.json` y `usuarios.json`) |
| Entorno | XAMPP (PHP) |

## Estructura

```
Controlador/   Scripts PHP: login, registro, CRUD de libros y verificación de sesión
Vista/         Pantallas (login.html e index.html) y estilos
js/            Lógica del navegador (app.js)
```

## Cómo ejecutarlo

1. Instalar [XAMPP](https://www.apachefriends.org/) (solo se necesita PHP).
2. Abrir una terminal en la carpeta del proyecto y arrancar el servidor integrado de PHP:

```powershell
& "C:\xampp\php\php.exe" -S localhost:8000
```

3. Abrir en el navegador: http://localhost:8000/Vista/login.html
4. Entrar con la cuenta inicial de demostración (`admin` / `1234`) o crear una cuenta nueva desde la pestaña "Crear cuenta".

No abrir el proyecto con doble clic ni con Live Server: el inicio de sesión necesita PHP y sesiones.

## Mi contribución

Desarrollé el CRUD de libros, los filtros por estado de lectura y el front end (interfaz).

## Créditos

El módulo de registro e inicio de sesión fue desarrollado por un compañero que colaboró en el proyecto (@JPVegaISC).

## Qué aprendí

Aprendí a separar la lógica en controladores, vistas y scripts del navegador, a manejar sesiones en PHP y a validar y guardar datos en archivos JSON.