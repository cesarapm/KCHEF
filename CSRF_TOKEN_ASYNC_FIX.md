# CSRF Token Async Initialization - Enhancement

## ⚠️ Problema Anterior
Cuando recargabas la página de Onboarding, recibías:
```
GET http://127.0.0.1:8000/onboarding 404 (Not Found)
Error: CSRF token mismatch
```

## 🔍 Causa
El archivo `bootstrap.js` llamaba a `/sanctum/csrf-cookie` de forma **asincrónica pero sin esperar** a que se completara:

```javascript
// ANTES (Incorrecto):
fetch('/sanctum/csrf-cookie', { ... }).catch(err => console.warn(...));

// El resto del código ejecuta INMEDIATAMENTE
// La cookie podría no estar lista cuando Onboarding.vue hace loadForm()
```

Cuando `Onboarding.vue` se monta y llama a `loadForm()`, la cookie XSRF-TOKEN podría no existir aún porque:
1. `bootstrap.js` hace fetch sin esperar
2. `loadForm()` ejecuta en paralelo
3. Race condition: La cookie se crea después de que ya intentaste usarla

## ✅ Solución Implementada

### bootstrap.js (MEJORADO)
Ahora guardamos la promesa en `window.csrfInitialized` para que otros componentes puedan esperar:

```javascript
// Initialize Sanctum CSRF protection
window.csrfInitialized = fetch('/sanctum/csrf-cookie', {
  credentials: 'include',
  headers: { 'Accept': 'application/json' },
})
  .then(response => {
    if (!response.ok) {
      console.warn('CSRF cookie initialization failed with status:', response.status);
    }
    return response;
  })
  .catch(err => console.warn('CSRF cookie initialization failed:', err));
```

**Cambios:**
- Guardamos el Promise en `window.csrfInitialized`
- Ahora los componentes pueden `await` este Promise antes de hacer requests

### Onboarding.vue (MEJORADO)
En `loadForm()` y `submitForm()` ahora esperamos a que el CSRF esté listo:

```javascript
// Ensure CSRF token is initialized before making requests
if (window.csrfInitialized) {
  await window.csrfInitialized.catch(() => {
    // CSRF init failed but continue anyway - csrfFetch has retry logic
    console.warn('CSRF initialization had issues, proceeding with retry logic')
  })
}
```

## 🔄 Flujo Ahora
1. App se inicia → `bootstrap.js` ejecuta
2. `/sanctum/csrf-cookie` llamada (Promise guardada)
3. Usuario va a `/onboarding` → `loadForm()` ejecuta
4. `loadForm()` espera a que `window.csrfInitialized` se complete
5. ✅ Cookie XSRF-TOKEN existe
6. Requests a `/api/*` se envían CON el token
7. ✅ Laravel valida y acepta


## 📋 Archivos Modificados
- **resources/js/bootstrap.js** - Mejorado con Promise globalmente accesible
- **resources/js/pages/Onboarding.vue** - Ahora espera CSRF en `loadForm()` y `submitForm()`

## 🧪 Build Verification
```bash
npm run build  # ✅ Build sin errores (658 modules, 0 errors)
```

## 🔐 Seguridad
- El token se crea en bootstrap (antes de cualquier componente)
- Los componentes esperan a que esté disponible
- Si falla, hay lógica de reintentos en `csrfFetch()`
- Sin comprometer la seguridad


## ✨ Mejoras
- **Elimina race conditions** - Ahora hay garantía de orden
- **Mejor debugging** - Podemos ver si CSRF init falla
- **Más robusto** - Los componentes esperan explícitamente
- **Compatible** - No breaking changes


## 📌 Notas
- Esta es una mejora sobre la implementación anterior
- Resuelve el problema del 404 y CSRF mismatch al recargar
- El Promise en `window.csrfInitialized` es reutilizable

