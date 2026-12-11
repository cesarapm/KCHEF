# Testing Guide: Automatic Login After Registration

## Prerequisites
- Laravel server running on `http://127.0.0.1:8000`
- Vite dev server running (for hot reload)
- Browser with Developer Tools

## Test Scenario: Complete Registration Flow

### Step 1: Create a Prospect
1. Navigate to `http://127.0.0.1:8000/prospecto`
2. Fill in the registration form with:
   - Name: "John Test"
   - Email: "john.test@example.com"
   - Phone: "555-0123"
   - City: "Los Angeles"
3. Submit the form
4. A registration token should be sent to email (or printed in logs)
5. Copy the token (or find it in database via tinker)

### Step 2: Access Registration Completion
1. Navigate to: `http://127.0.0.1:8000/completar-registro/{token}`
   - Replace `{token}` with the actual token from step 1
2. The page should load with:
   - Prospect name displayed
   - Prospect email displayed
   - Empty password fields

### Step 3: Set Password
1. Enter a password that meets all requirements:
   - Minimum 8 characters
   - At least one number
   - At least one special character (!@#$%^&*)
   - Confirm password matches
2. Example: `Test@12345`
3. Verify all checkmarks appear green
4. Click "🚀 Complete Registration" button

### Step 4: Verify Auto-Login
**Expected Behavior:**
1. Button shows "Registering..." with spinner
2. After ~1-2 seconds, success message appears: "✅ Registration completed successfully! Logging in..."
3. After another 1-2 seconds, automatically redirected to Dashboard
4. Dashboard loads and displays user data

**Success Indicators:**
- ✅ Redirect happened automatically (no manual action needed)
- ✅ No login page appeared
- ✅ Dashboard shows user name and email
- ✅ Browser console shows no errors

### Step 5: Browser Developer Tools Verification

#### Check localStorage
```javascript
// In Browser Console:
localStorage.getItem('auth_token')
// Should return a long token string (not null/undefined)

localStorage.getItem('user_id')
// Should return user ID number
```

#### Check axios headers
```javascript
// In Browser Console:
window.axios.defaults.headers.common['Authorization']
// Should show: "Bearer {long_token_string}"
```

#### Check API response
```javascript
// In Browser Console:
fetch('/api/user', {
  headers: {
    'Authorization': `Bearer ${localStorage.getItem('auth_token')}`
  }
}).then(r => r.json()).then(d => console.log(d))
// Should return user object with name, email, role
```

### Step 6: Verify Session Persistence

1. With dashboard loaded, open Browser DevTools
2. Go to Application > Storage > localStorage
3. Verify `auth_token` is present with a value
4. Reload the page (F5)
5. Dashboard should still be visible (no redirect to login)
6. User data should load immediately

### Step 7: Verify Token Cleanup on Logout

1. Click "Sign Out" button on Dashboard
2. Verify redirect to Home page
3. Open Browser DevTools > Application > Storage > localStorage
4. Verify `auth_token` key is GONE (not present)
5. Try navigating to Dashboard URL directly
6. Should redirect to Login page

## Network Tab Inspection

### During Registration Submission
1. Open DevTools Network tab
2. Submit password form
3. Look for POST request to `/api/prospect-tokens/register`
4. Response should include: `auth_token`, `user_id`, `prospect_id`

### During Dashboard Load
1. With Network tab open, reload dashboard
2. Should see GET request to `/api/user`
3. Request headers should include: `Authorization: Bearer {token}`
4. Response should be user object

## Console Logging (for Debugging)

Add this to CompletarRegistro.vue after line where token is captured:

```javascript
console.log('[Registration] Auth token captured:', data.auth_token?.substring(0, 20) + '...')
console.log('[Registration] Token stored in localStorage:', localStorage.getItem('auth_token')?.substring(0, 20) + '...')
console.log('[Registration] Axios header set:', window.axios.defaults.headers.common['Authorization'])
```

## Troubleshooting

### Problem: Dashboard doesn't load, redirects to login
**Checklist:**
1. Is token in localStorage? → `localStorage.getItem('auth_token')`
2. Is axios header set? → `window.axios.defaults.headers.common['Authorization']`
3. Does /api/user return 200?
   ```bash
   # In terminal with token from browser console:
   curl -H "Authorization: Bearer TOKEN" http://127.0.0.1:8000/api/user
   ```

### Problem: Token disappears on page reload
**Solution:** bootstrap.js didn't load. Check:
1. Is bootstrap.js in resources/js/bootstrap.js?
2. Is it imported in app entry point?
3. Build the app: `npm run build`

### Problem: "Registering..." button never completes
**Solution:** Network issue. Check:
1. Backend endpoint returns 200
2. No CORS errors in Console
3. No server 500 errors in Laravel logs

### Problem: Page redirects to login but should show dashboard
**Solution:** 
1. Verify backend /api/user endpoint works
2. Add logging to useAuthState.js performAuthCheck()
3. Check Laravel session configuration

## Automation Script (for repeated testing)

```php
// php artisan tinker

$prospect = \App\Models\Prospect::create([
    'full_name' => 'Test User ' . time(),
    'email' => 'test' . time() . '@example.com',
    'phone' => '555-0123',
    'city' => 'Los Angeles',
]);

$token = \App\Models\ProspectRegistrationToken::create([
    'prospect_id' => $prospect->id,
    'token' => bin2hex(random_bytes(32)),
    'expires_at' => now()->addDays(7),
]);

echo "Token: " . $token->token;
// Output: Copy this token and use in URL
```

## Expected Test Results

| Component | Status | Notes |
|-----------|--------|-------|
| Registration form loads | ✅ | Prospect data displayed |
| Password validation | ✅ | All requirements enforced |
| Registration submit | ✅ | No errors in console |
| Token capture | ✅ | In localStorage |
| Auto-redirect | ✅ | No login page shown |
| Dashboard load | ✅ | User data visible |
| Session persistence | ✅ | Reload keeps session |
| Logout | ✅ | Token cleared |

---
**Test Automation Date:** 2024-12-10
**Success Criteria:** All 8 items marked ✅
