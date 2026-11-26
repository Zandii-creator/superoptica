# Cambiar la contraseña del administrador

Procedimiento para restablecer la contraseña del único usuario del panel de Filament en
producción, usando un trabajo de cron puntual desde cPanel. No requiere SSH ni Terminal.

- **Cuándo usarlo:** el administrador olvidó su contraseña o hay que rotarla.
- **Qué toca:** el usuario de la tabla `users` de la base `espejuelos` y el `.env` de la aplicación.
- **Qué no toca:** productos, servicios, ajustes del sitio ni otras bases de datos.

## Requisitos

| Dato | Valor |
|---|---|
| Aplicación | `/home/dtaameri/superoptica-app` |
| Binario PHP del cron | `/usr/local/bin/ea-php83` |
| Log de la tarea | `/home/dtaameri/superoptica-app/storage/logs/deploy.log` |

## Antes de empezar: confirmar el email

En phpMyAdmin, base `espejuelos`, tabla `users`:

```sql
SELECT id, name, email FROM users;
```

El email que aparezca debe ser exactamente el que se ponga en `ADMIN_EMAIL`. Si no coincide,
el seeder creará un segundo administrador en lugar de actualizar el existente.

## Paso 1: editar el `.env`

En el Administrador de archivos, abre `/home/dtaameri/superoptica-app/.env` y ajusta:

```dotenv
ADMIN_EMAIL=el-email-real@dominio.com
ADMIN_PASSWORD="LaNuevaClaveSegura"
```

Si la clave contiene `#`, espacios o `$`, mantenla entre comillas. Evita caracteres que puedan
romper el formato del `.env`.

> `ADMIN_NAME` es opcional. Si no está definido, el seeder vuelve a poner `Administrador` como
> nombre del usuario.

## Paso 2: crear el cron puntual

En **Trabajos de cron**, crea una tarea con:

| Campo | Valor |
|---|---|
| Minuto | `*/5` |
| Hora, día, mes, día de la semana | `*` |
| Comando | el bloque de abajo |

```bash
{ /usr/local/bin/ea-php83 /home/dtaameri/superoptica-app/artisan optimize:clear && /usr/local/bin/ea-php83 /home/dtaameri/superoptica-app/artisan db:seed --class=AdminUserSeeder --force && /usr/local/bin/ea-php83 /home/dtaameri/superoptica-app/artisan optimize; } >> /home/dtaameri/superoptica-app/storage/logs/deploy.log 2>&1
```

El comando hace tres cosas en orden:

1. `optimize:clear` borra la configuración cacheada para que Laravel lea el `.env` nuevo.
2. `db:seed --class=AdminUserSeeder --force` actualiza el usuario existente; el cast `hashed`
   del modelo convierte la clave en hash bcrypt.
3. `optimize` vuelve a cachear configuración, rutas y vistas.

## Paso 3: revisar el log

Espera a que el cron se ejecute (como máximo 5 minutos) y revisa
`storage/logs/deploy.log`. Debe aparecer la ejecución de `AdminUserSeeder` terminada en `DONE`,
sin excepciones.

## Paso 4: borrar el cron y probar

1. Elimina la tarea de cron en cuanto confirmes el log. Es de un solo uso.
2. Entra en `/admin` con el email y la nueva contraseña.
3. Si la clave quedó en el `.env`, cámbiala por una definitiva cuando quieras; el procedimiento
   es el mismo.

## Por qué funciona

- `AdminUserSeeder` es idempotente: busca por email y hace `updateOrCreate`.
- `config/admin.php` toma `ADMIN_EMAIL` y `ADMIN_PASSWORD` del `.env`.
- El modelo `User` declara `password => 'hashed'`, así que el seeder no guarda texto plano.
- Sin `optimize:clear`, la configuración cacheada conservaría la clave anterior y el seeder
  volvería a escribirla.

## Errores comunes

| Síntoma | Causa | Corrección |
|---|---|---|
| La contraseña sigue siendo la anterior | No se limpió la caché de configuración | Ejecutar `optimize:clear` antes del seeder |
| Aparece un segundo administrador | `ADMIN_EMAIL` no coincide con el email real | Corregir `ADMIN_EMAIL` y repetir |
| El seeder falla en producción | Falta `ADMIN_PASSWORD` en el `.env` | Definirla y repetir |
| Se tocaron taxonomías o servicios | Se ejecutó `db:seed --force` sin `--class` | Usar siempre `--class=AdminUserSeeder` |

## Alternativa sin cron

Si no quieres esperar al cron, puedes actualizar la fila directamente en phpMyAdmin:

1. Genera el hash en un equipo con PHP:

   ```bash
   php -r "echo password_hash('LaNuevaClaveSegura', PASSWORD_BCRYPT, ['cost' => 12]), PHP_EOL;"
   ```

2. En phpMyAdmin, tabla `users`, pega el hash completo en la columna `password`
   (empieza por `$2y$12$`), sin espacios ni comillas adicionales.
3. Guarda y prueba el login.

Esta vía no requiere cron y solo modifica la base `espejuelos`, pero es más fácil equivocarse al
copiar el hash.

## Seguridad

- La contraseña queda en texto plano en el `.env`, igual que en el flujo actual de despliegue.
- La tarea de cron también contiene la ruta de la aplicación, no la contraseña.
- Borra el cron y el log si compartes capturas del panel.
- No ejecutes este procedimiento sobre ninguna base de datos que no sea `espejuelos`.
