# Despliega el proyecto actual al repositorio de GitHub Pages
# Uso: abre PowerShell en esta carpeta y ejecuta `.uild-github-pages.ps1`

$repoUrl = "https://github.com/Jonatan178/Pagina-shines.git"

Write-Host "Verificando Git..."
if (-not (Get-Command git -ErrorAction SilentlyContinue)) {
  Write-Error "Git no está instalado. Instala Git desde https://git-scm.com/download/win y vuelve a ejecutar este script."
  exit 1
}

Write-Host "Iniciando repositorio local..."
if (-not (Test-Path .git)) {
  git init
}

git remote remove origin 2>$null

git remote add origin $repoUrl

git add .
git commit -m "Deploy ALBKAR Página web a GitHub Pages" 2>$null

git branch -M main

git push -u origin main --force

Write-Host "Listo. Después activa GitHub Pages en https://github.com/Jonatan178/Pagina-shines/settings/pages"
Write-Host "La URL final debe ser: https://jonatan178.github.io/Pagina-shines/"
