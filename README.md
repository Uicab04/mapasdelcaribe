# Proyecto Mapas del Caribe (Versión PHP)

Esta es una versión exportada de tu proyecto Next.js convertida a PHP nativo.

## Instrucciones de Instalación

1.  **Descarga y extrae** este proyecto.
2.  Copia el contenido de la carpeta `php-version` a la carpeta pública de tu servidor web (por ejemplo, `htdocs` en XAMPP o `/var/www/html` en Linux).
3.  Asegúrate de que tu servidor tenga **PHP instalado** (versión 7.4 o superior recomendada).

## Estructura de Archivos

-   `index.php`: Archivo principal que maneja el enrutamiento.
-   `includes/`: Contiene el encabezado (`header.php`) y pie de página (`footer.php`) compartidos.
-   `views/`: Contiene el código específico de cada página (Inicio, Tienda, B2B, Login).
-   `assets/`: Aquí deberías colocar tus imágenes, videos y estilos CSS si decides no usar el CDN.

## Personalización

-   **Estilos**: El proyecto usa **Tailwind CSS** a través de un CDN para facilitar el desarrollo. Puedes encontrar la configuración de colores en `includes/header.php`.
-   **Base de Datos**: Actualmente los datos (como los productos en la tienda) son arrays estáticos en PHP. Para una aplicación real, deberías conectar esto a una base de datos MySQL.

## Ejecutar Localmente

Si tienes PHP instalado en tu computadora, puedes probarlo rápidamente sin instalar XAMPP ejecutando este comando en la terminal dentro de esta carpeta:

\`\`\`bash
php -S localhost:8000
\`\`\`

Luego abre tu navegador en `http://localhost:8000`.
# mapasdelcaribe
