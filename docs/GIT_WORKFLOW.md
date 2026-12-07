# Flujo de Trabajo Git — Ardila Property

Este documento define las normas obligatorias de control de versiones, estrategia de ramas, convenciones de commits, integración continua y seguridad para el repositorio **Ardila Property**.

---

## 1. Estrategia de Ramas

El proyecto sigue un modelo estructurado basado en **GitFlow simplificado**:

| Rama | Propósito | Origen | Destino de integración |
|---|---|---|---|
| `main` | Código estable listo para producción / entregas oficiales. Rama protegida. | — | Producción / Releases |
| `develop` | Rama principal de integración continua del desarrollo activo. | `main` | `main` (vía Pull Request) |
| `feature/<descripcion>` | Desarrollo de nuevas funcionalidades, módulos o mejoras. | `develop` | `develop` (vía Pull Request) |
| `fix/<descripcion>` | Corrección de errores detectados en desarrollo o pruebas. | `develop` | `develop` (vía Pull Request) |
| `hotfix/<descripcion>` | Corrección urgente en producción (si aplica). | `main` | `main` y `develop` |

### Convenciones de nombres de ramas

- Usar minúsculas y guiones medios (`kebab-case`).
- Ejemplos válidos:
  - `feature/phase-8-production-manuals`
  - `feature/property-export-filters`
  - `fix/ai-timeout-fallback`
  - `fix/comparable-area-rounding`

---

## 2. Convenciones de Commits (Conventional Commits)

Todos los commits deben seguir el formato:

```text
<tipo>(<alcance-opcional>): <descripción breve en imperativo>
```

### Prefijos permitidos

| Prefijo | Uso | Ejemplo |
|---|---|---|
| `feat` | Nueva funcionalidad | `feat(ai): add human confirmation preview for gemini extractor` |
| `fix` | Corrección de errores | `fix(properties): preserve optimistic lock version on validation error` |
| `docs` | Cambios en documentación | `docs(git): document branching model and security workflow` |
| `refactor` | Reorganización de código sin cambiar comportamiento | `refactor(services): simplify area conversion helper` |
| `test` | Adición o mejora de pruebas automatizadas | `test(properties): add concurrent update conflict feature test` |
| `chore` | Mantenimiento, configuración y dependencias | `chore(deps): install laravel boost and update lockfile` |
| `ci` | Configuración de integración continua | `ci(github): add laravel tests, pint and vite build workflow` |
| `style` | Cambios de formato que no alteran la lógica | `style(php): apply laravel pint formatting rules` |

---

## 3. Ciclo de Trabajo Diario

### Iniciar una nueva tarea

```bash
git checkout develop
git pull origin develop
git checkout -b feature/nombre-descriptivo
```

### Verificar calidad y seguridad antes de cada commit

```bash
# 1. Revisar archivos modificados y evitar secretos o archivos excluidos
git status
git diff --cached

# 2. Verificar formato PHP (Laravel Pint)
vendor/bin/pint --dirty

# 3. Ejecutar pruebas automatizadas
php artisan test --compact

# 4. Verificar compilación del frontend (si hubo cambios en vistas/CSS/JS)
npm run build
```

### Confirmar y publicar cambios

```bash
git add <archivos-especificos>
git commit -m "feat(modulo): descripción clara del cambio"
git push -u origin feature/nombre-descriptivo
```

### Integración mediante Pull Request

1. Abrir Pull Request desde `feature/<nombre>` o `fix/<nombre>` hacia `develop`.
2. Verificar que todos los checks de GitHub Actions (`Laravel Tests`, `Code Style (Pint)`, `Frontend Build`) estén en verde.
3. Revisar cambios y fusionar sin reescribir historial compartido.
4. Para liberar a producción, abrir Pull Request desde `develop` hacia `main`.

---

## 4. Reglas Prohibidas

- **Prohibido `git push --force` o `git push -f`** sobre `main`, `develop` o ramas compartidas.
- **Prohibido eliminar ramas** que contengan trabajo pendiente sin fusionar ni respaldo verificado.
- **Prohibido realizar commits directos a `main`** (todo cambio debe pasar por Pull Request y CI).
- **Prohibido usar `git add -A` a ciegas** sin revisar `git status` primero.

---

## 5. Seguridad Obligatoria del Repositorio

### Archivos y datos que NUNCA deben subirse

- `.env`, `.env.testing`, `.env.local`, `.env.production`, `.env.backup`
- `F-DC-124.doc` (contiene información personal y académica)
- Claves de OpenAI (`OPENAI_API_KEY`), Gemini (`GEMINI_API_KEY`) o tokens de acceso
- Contraseñas de MySQL u otros servicios
- Respaldos de base de datos (`*.sql`, `*.sql.gz`, `*.dump`, `*.bak`, `*.sqlite*`)
- Logs de aplicación (`storage/logs/*.log`, `*.log`)
- Datos reales de clientes, usuarios o propiedades privadas
- Directorios de dependencias: `vendor/`, `node_modules/`

### Archivos de configuración que SÍ deben conservarse versionados

- `.env.example` (plantilla sin secretos)
- `composer.lock`
- `package-lock.json`
- `.gitignore`

### Respuesta ante exposición accidental de un secreto

1. **Rotar inmediatamente** la clave o contraseña expuesta (`php artisan key:generate` para `APP_KEY` de desarrollo sin datos cifrados, o revocar la API key en OpenAI/Gemini/GitHub).
2. Eliminar el secreto del árbol de trabajo y agregar la regla correspondiente a `.gitignore`.
3. Auditar el historial antes de publicar en remoto.

---

## 6. Integración Continua (GitHub Actions)

El flujo definido en [`.github/workflows/ci.yml`](../.github/workflows/ci.yml) ejecuta tres trabajos independientes en cada `push` y `pull_request`:

1. **`laravel-tests`**: Instala dependencias Composer, levanta MySQL 8.4 (`ardila_property_test`), ejecuta migraciones y corre `php artisan test`.
2. **`code-style`**: Ejecuta `vendor/bin/pint --test` para garantizar cumplimiento estricto de formato.
3. **`frontend-build`**: Ejecuta `npm ci` y `npm run build` para validar la compilación de Vite y Tailwind CSS.

---

## 7. Protección de la Rama `main`

Cuando el plan y los permisos del repositorio en GitHub lo permiten, la rama `main` se protege con las siguientes políticas:

- Requerir Pull Request antes de fusionar.
- Requerir aprobación de checks de estado de CI (`laravel-tests`, `code-style`, `frontend-build`).
- Bloquear `force push` y eliminación de la rama `main`.
