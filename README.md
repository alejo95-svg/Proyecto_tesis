# Proyecto de tesis — analizador de ozono

Aplicación web desarrollada para una **tesis de grado**. Muestra lecturas de un analizador de ozono (PPM y temperatura), guarda un historial en MySQL, grafica los datos y genera un reporte en PDF.

## Stack (el que usa este repositorio)

- PHP con PDO y MySQL
- FPDF (incluida en la carpeta `fpdf/`)
- JavaScript: sevenSeg.js (displays), Chart.js (gráficas)
- Bootstrap y jQuery (se cargan desde `node_modules/` en el historial; la pantalla principal también usa jQuery desde un CDN)

Este proyecto **no usa Composer**.

## Características

- Pantalla principal (`index.php`): muestra PPM y temperatura en displays de 7 segmentos y se recarga sola cada 5 segundos.
- Endpoint de guardado (`almacenamiento.php`): recibe `ppm` y `temp` por la URL (GET) e inserta una fila en la tabla `ozono`.
- Historial (`index_1.php`): gráficas de PPM y temperatura, filtro por fecha, tabla en un modal y enlace al PDF.
- Reporte PDF (`reporte.php`) con el logo del proyecto (`img/logo.jpg`).

## Estructura

```text
Proyecto_tesis/
├── .env.example
├── load_env.php          # Lee el archivo .env (sin Composer)
├── conexion.php          # Conexión a MySQL
├── index.php             # Displays de PPM y temperatura
├── index_1.php           # Historial y gráficas
├── almacenamiento.php    # Alta de lecturas
├── reporte.php           # Genera el PDF
├── Plantilla.php         # Encabezado y pie del PDF
├── sevenSeg.js
├── fpdf/
├── img/logo.jpg
└── package.json          # Bootstrap, jQuery, Chart.js y popper.js
```

## Instalación y ejecución

### Requisitos

- PHP con la extensión PDO_MySQL
- MySQL
- Un servidor web (Apache/XAMPP/Laragon) o el servidor embebido de PHP
- Node.js y npm, solo para instalar el CSS/JS del historial

### 1. Dependencias de frontend

`node_modules/` ya no está en el repositorio. En la raíz:

```bash
npm install
```

Eso instala Bootstrap, jQuery, Chart.js y popper.js, que `index_1.php` carga desde `node_modules/`.

### 2. Variables de entorno

```bash
cp .env.example .env
```

Edita `.env` si tu MySQL no es el de por defecto:

```text
DB_HOST=localhost
DB_NAME=ozono
DB_USER=root
DB_PASSWORD=
```

### 3. Base de datos

El repositorio **no incluye un archivo `.sql`**. Crea la base y la tabla que usa el código (esquema inferido de las consultas):

```sql
CREATE DATABASE ozono CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE ozono;

CREATE TABLE ozono (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ppm VARCHAR(50) NOT NULL,
  temp VARCHAR(50) NOT NULL,
  date_h DATETIME DEFAULT CURRENT_TIMESTAMP
);
```

### 4. Abrir la aplicación

Los enlaces internos apuntan a `../OZONO/index_1.php` y `../OZONO/reporte.php`. Para que funcionen, la carpeta del proyecto debería servirse con el nombre **`OZONO`** (por ejemplo `http://localhost/OZONO/index.php`). Si la clonas como `Proyecto_tesis`, esos enlaces hay que ajustarlos o usar un alias de carpeta.

Ejemplo con Apache/XAMPP: copia o clona el repo en `htdocs/OZONO/` y entra a `http://localhost/OZONO/index.php`.

## Notas (partes sin terminar o a tener en cuenta)

- En `index.php` se leen `ppm` y `temp` de la URL, pero justo después se **sobrescriben** con valores fijos de demostración (25 y 32.5). La pantalla principal no muestra aún una lectura real del analizador.
- `conexion.php` imprime «conexion ok» cada vez que se incluye (también en el historial y en el PDF).
- No hay autenticación: `almacenamiento.php` acepta altas por GET sin clave.
- El `package-lock.json` del repo no traía un `package.json`; se añadió uno mínimo con las librerías que referencian las vistas. El lockfile mencionaba el paquete `popper` (otro distinto); las páginas piden `popper.js`, que es el que queda en el `package.json` nuevo.
