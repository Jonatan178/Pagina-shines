param(
  [int]$Port = 8080,
  [string]$Root = (Get-Location).Path
)

Add-Type -AssemblyName System.Web

function Get-ContentType {
  param([string]$Path)

  switch ([System.IO.Path]::GetExtension($Path).ToLowerInvariant()) {
    ".html" { "text/html; charset=utf-8"; break }
    ".css"  { "text/css; charset=utf-8"; break }
    ".js"   { "application/javascript; charset=utf-8"; break }
    ".svg"  { "image/svg+xml"; break }
    ".png"  { "image/png"; break }
    ".jpg"  { "image/jpeg"; break }
    ".jpeg" { "image/jpeg"; break }
    ".webp" { "image/webp"; break }
    ".gif"  { "image/gif"; break }
    default  { "application/octet-stream"; break }
  }
}

$listener = [System.Net.HttpListener]::new()
$listener.Prefixes.Add("http://localhost:$Port/")
$listener.Start()

Write-Host "Servidor activo en http://localhost:$Port"
Write-Host "Carpeta: $Root"

try {
  while ($listener.IsListening) {
    $context = $listener.GetContext()
    $response = $context.Response

    $relativePath = [System.Web.HttpUtility]::UrlDecode($context.Request.Url.AbsolutePath.TrimStart('/'))
    if ([string]::IsNullOrWhiteSpace($relativePath)) {
      $relativePath = "index.html"
    }

    $filePath = Join-Path $Root $relativePath

    if ((Test-Path -LiteralPath $filePath) -and -not (Test-Path -LiteralPath $filePath -PathType Container)) {
      $bytes = [System.IO.File]::ReadAllBytes($filePath)
      $response.StatusCode = 200
      $response.ContentType = Get-ContentType -Path $filePath
      $response.ContentLength64 = $bytes.Length
      $response.OutputStream.Write($bytes, 0, $bytes.Length)
    }
    else {
      $notFound = [System.Text.Encoding]::UTF8.GetBytes("404 - Archivo no encontrado")
      $response.StatusCode = 404
      $response.ContentType = "text/plain; charset=utf-8"
      $response.ContentLength64 = $notFound.Length
      $response.OutputStream.Write($notFound, 0, $notFound.Length)
    }

    $response.OutputStream.Close()
  }
}
finally {
  $listener.Stop()
  $listener.Close()
}