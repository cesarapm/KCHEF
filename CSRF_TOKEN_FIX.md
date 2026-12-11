# CSRF Token Mismatch Fix

## ⚠️ Problema
```
Error: CSRF token mismatch
at submitForm (Onboarding.vue:1347:13)
```

## 🔍 Causa
Laravel Sanctum requiere que se inicialice la cookie `XSRF-TOKEN` antes de hacer requests que modifiquen estado (POST, PATCH, DELETE). Esta cookie se obtiene llamando al endpoint `/sanctum/csrf-cookie` en la carga inicial de la aplicación.

El archivo `bootstrap.js` no estaba llamando a este endpoint, por lo que:
1. No se creaba la cookie `XSRF-TOKEN`
2. Cuando `Onboarding.vue` intentaba obtener el token, no encontraba ni la cookie ni el meta tag
3. Laravel rechazaba la request por "CSRF token mismatch"

## ✅ Solución Implementada

### bootstrap.js (ACTUALIZADO)
Agregué la inicialización de Sanctum CSRF en bootstrap.js (antes de que cualquier componente se monte):

```javascript
// Initialize Sanctum CSRF protection - must be called before any state-changing requests
fetch('/sanctum/csrf-cookie', {
  credentials: 'include',
  headers: { 'Accept': 'application/json' },
}).catch(err => console.warn('CSRF cookie initialization failed:', err));
```

**Por qué funciona:**
- Se ejecuta automáticamente cuando la app carga
- Llama a `/sanctum/csrf-cookie` con `credentials: 'include'` (enviando cookies)
- Laravel crea y retorna la cookie `XSRF-TOKEN` en la respuesta
- Ahora cuando `Onboarding.vue` llama a `csrfFetch()`, la cookie existe y se usa

## 🔄 Flujo Ahora
1. App se inicia → `bootstrap.js` ejecuta
2. `fetch('/sanctum/csrf-cookie')` → se crea cookie `XSRF-TOKEN`
3. Usuario completa onboarding → `submitForm()` se llama
4. `csrfFetch()` → lee cookie `XSRF-TOKEN` y la envía en headers
5. Laravel valida el token ✅
6. Request se procesa correctamente

## 📋 Archivos Modificados
- **resources/js/bootstrap.js** - Agregué inicialización Sanctum CSRF

## 🧪 Verificación
```bash
npm run build  # ✅ Build sin errores
```

## 🔐 Seguridad
- El token XSRF se envía en headers `X-CSRF-TOKEN` y `X-XSRF-TOKEN`
- Se valida en cada request POST/PATCH/DELETE
- Se refresca automáticamente si llega un 419 (token expirado)

## 📌 Notas
- Esta es la forma correcta de usar Sanctum en SPAs (Single Page Applications)
- El token se obtiene una vez al iniciar y se reutiliza
- Si expira (error 419), `csrfFetch` automáticamente lo refresca

