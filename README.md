# ALBKAR Página web

Este proyecto contiene la página web estática de ALBKAR Construcciones y Servicios.

## Archivos principales
- `index.html`
- `styles.css`
- `logo.svg`
- `logo-white.svg`
- `logo-hero.svg`
- `hero-background.svg`
- imágenes SVG adicionales
- `contact.php` (backend de correo, si deseas usarlo en hosting con PHP)

## Cómo publicar en GitHub Pages

1. Crea una cuenta en GitHub si no tienes una: https://github.com/
2. Entra a GitHub y crea un nuevo repositorio.
3. En tu PC, instala Git: https://git-scm.com/download/win
4. Abre PowerShell en esta carpeta: `c:\Users\pikax\OneDrive\Documents\Pagina web shines`
5. Ejecuta estos comandos:

```powershell
git init
git add .
git commit -m "Primera versión de la web ALBKAR"
git remote add origin https://github.com/TU-USUARIO/NOMBRE-REPO.git
git branch -M main
git push -u origin main
```

6. En GitHub, ve a la página del repositorio.
7. Ve a `Settings` > `Pages`.
8. Elige la rama `main` y la carpeta `/ (root)`, guarda.
9. Espera unos minutos y GitHub te dará una URL pública.

## Cómo compartir por WhatsApp

- Copia la URL pública de GitHub Pages.
- Pégala en WhatsApp y envíala.

## Si quieres publicar en Netlify en vez de GitHub Pages

- Crea una cuenta en https://www.netlify.com/
- Arrastra la carpeta del proyecto a Netlify Deploy.
- Netlify te dará un enlace público.

---

Si quieres, te ayudo a redactar el nombre del repositorio y el comando exacto con tu usuario de GitHub.