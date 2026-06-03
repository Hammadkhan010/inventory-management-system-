# Google Social Authentication - Documentation
## Laravel Inventory Management System

---

## 1. What is Social Login (Google Auth)?

Social Login allows users to authenticate using their existing **Google account** instead of creating a new username and password. It is faster, more secure for users, and reduces abandoned registrations.

In this project, Google Login is powered by **Laravel Socialite** — an official Laravel package for OAuth authentication.

---

## 2. How Laravel Socialite Works

Laravel Socialite acts as a bridge between your application and Google's OAuth 2.0 server.

**Flow:**
1. Your app redirects the user to Google's login page.
2. The user logs in and grants permission to your app.
3. Google redirects the user back to your app with an **authorization code**.
4. Socialite exchanges the code for user data (name, email, avatar, Google ID).
5. Your app creates or retrieves the user and logs them in.

---

## 3. Installation Steps

### Step 1: Install Socialite
```bash
composer require laravel/socialite
```

### Step 2: Add Google config to `config/services.php`
```php
'google' => [
    'client_id'     => env('GOOGLE_CLIENT_ID'),
    'client_secret' => env('GOOGLE_CLIENT_SECRET'),
    'redirect'      => env('GOOGLE_REDIRECT_URI'),
],
```

### Step 3: Add keys in `.env`
```env
GOOGLE_CLIENT_ID=your-client-id-here
GOOGLE_CLIENT_SECRET=your-client-secret-here
GOOGLE_REDIRECT_URI=http://localhost/inventory-system/public/auth/google/callback
```

### Step 4: Run Migration
```bash
php artisan migrate
```

---

## 4. Google Console Setup (Get Client ID & Secret)

1. Go to [https://console.cloud.google.com](https://console.cloud.google.com)
2. Create a new project (e.g., `Inventory System`)
3. Go to **APIs & Services → OAuth consent screen**
   - Choose **External**
   - Fill in your App name, support email, developer email
   - Save and Continue
4. Go to **APIs & Services → Credentials**
5. Click **Create Credentials → OAuth 2.0 Client IDs**
6. Choose **Web Application**
7. Under **Authorized redirect URIs**, add:
   ```
   http://localhost/inventory-system/public/auth/google/callback
   ```
8. Click **Create**
9. Copy the **Client ID** and **Client Secret** into your `.env` file

---

## 5. Routes Explanation

Added to `routes/web.php`:

| Route | Method | Name | Description |
|---|---|---|---|
| `/auth/google` | GET | `auth.google` | Redirects user to Google login page |
| `/auth/google/callback` | GET | `auth.google.callback` | Handles Google's response after login |

```php
Route::get('/auth/google', [SocialAuthController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [SocialAuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');
```

---

## 6. Controller Flow

**File:** `app/Http/Controllers/SocialAuthController.php`

### `redirectToGoogle()`
```php
public function redirectToGoogle()
{
    return Socialite::driver('google')->redirect();
}
```
- Simply calls Socialite to redirect the browser to Google's OAuth page.

---

### `handleGoogleCallback()`
```php
public function handleGoogleCallback()
{
    try {
        $googleUser = Socialite::driver('google')->stateless()->user();
    } catch (Exception $e) {
        return redirect()->route('login')->with('error', 'Google login failed.');
    }

    // 1. Check by google_id
    $user = User::where('google_id', $googleUser->getId())->first();

    if (!$user) {
        // 2. Check by email (link existing account)
        $user = User::where('email', $googleUser->getEmail())->first();

        if ($user) {
            $user->update(['google_id' => $googleUser->getId(), 'avatar' => $googleUser->getAvatar()]);
        } else {
            // 3. Create new user
            $user = User::create([...]);
        }
    }

    Auth::login($user, true);
    return redirect()->route('dashboard');
}
```

**Logic priority:**
1. Find by `google_id` → login directly
2. Find by `email` → link Google to existing account
3. None found → create new user, then login

---

## 7. Full Code Flow

```
User clicks "Continue with Google" button
   ↓
Route: GET /auth/google
   ↓
SocialAuthController::redirectToGoogle()
   ↓
Socialite redirects browser → Google Login Page
   ↓
User approves permissions on Google
   ↓
Google redirects back → /auth/google/callback
   ↓
SocialAuthController::handleGoogleCallback()
   ↓
Socialite fetches user data (name, email, google_id, avatar)
   ↓
Check: Does user exist by google_id? → Login
Check: Does user exist by email? → Link + Login
Neither? → Create new user → Login
   ↓
Auth::login($user)
   ↓
Redirect to /dashboard
```

---

## 8. Database Changes

Migration: `2026_05_03_073216_add_google_id_to_users_table.php`

**Columns added to `users` table:**

| Column | Type | Constraint | Description |
|---|---|---|---|
| `google_id` | STRING | nullable, unique | Stores the unique Google user ID |
| `avatar` | STRING | nullable | Stores the Google profile picture URL |

**Migration code:**
```php
Schema::table('users', function (Blueprint $table) {
    $table->string('google_id')->nullable()->unique()->after('id');
    $table->string('avatar')->nullable()->after('profile_image');
});
```

---

## 9. Example Flow

```
Browser: GET /auth/google
   ↓ (302 Redirect)
Google: accounts.google.com/o/oauth2/auth?...
   ↓ (User logs in)
Google: GET /auth/google/callback?code=xxxxx
   ↓
Controller: Processes user data
   ↓
New user? → INSERT INTO users ...
Old user? → Auth::login($user)
   ↓
Redirect → /dashboard
```

---

## 10. Important Notes

### `.env` Security
- **Never commit** your `.env` file to Git — `.gitignore` already excludes it.
- Keep `GOOGLE_CLIENT_ID` and `GOOGLE_CLIENT_SECRET` private at all times.
- For production, update `GOOGLE_REDIRECT_URI` to your live domain:
  ```
  GOOGLE_REDIRECT_URI=https://yourdomain.com/auth/google/callback
  ```

### Security Considerations
| Concern | How it's handled |
|---|---|
| Duplicate accounts | First checks `google_id`, then `email` before creating a new user |
| Invalid/failed login | Wrapped in `try/catch`, redirects to login with error message |
| Email validation | Google provides a verified email; no manual validation needed |
| Missing email | Checked explicitly — redirects with error if Google doesn't return email |
| Google accounts auto-verified | `is_verified` is set to `true` on Google-created users |
| Password not required | Google users have `password = null` — they cannot login via normal form |

### Password Note for Google Users
Users who register via Google will have `password = null` in the database. This prevents them from logging in via the standard username/password form — they must always use the "Continue with Google" button.

---

## 11. Files Changed Summary

| File | Change |
|---|---|
| `composer.json` | Added `laravel/socialite` dependency |
| `config/services.php` | Added Google OAuth config |
| `.env` | Added `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`, `GOOGLE_REDIRECT_URI` |
| `routes/web.php` | Added `/auth/google` and `/auth/google/callback` routes |
| `app/Http/Controllers/SocialAuthController.php` | New controller with redirect + callback methods |
| `app/Models/User.php` | Added `google_id` and `avatar` to `$fillable` |
| `database/migrations/2026_05_03_073216_add_google_id_to_users_table.php` | Migration for new columns |
| `resources/views/auth/login.blade.php` | Added "Continue with Google" button |
| `resources/views/auth/register.blade.php` | Added "Continue with Google" button |
