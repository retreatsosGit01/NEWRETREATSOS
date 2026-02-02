# RetreatsOS — Creator Subscription Module

## Overview

This is a **Guard Module**. It doesn't sell. It doesn't market. It doesn't explain.

It controls access. Period.

## What This Module Does

- ✅ Creator signup (name, email, password)
- ✅ Trial management (14 days, one-time, never repeats)
- ✅ Subscription status tracking (trial → active → expired)
- ✅ Access control via middleware

## What This Module Does NOT Do

- ❌ Billing
- ❌ Invoices
- ❌ Coupons
- ❌ Monthly plans
- ❌ Analytics
- ❌ Email flows
- ❌ Admin overrides
- ❌ Exceptions

## Installation

### 1. Run Migration

```bash
php artisan migrate
```

### 2. Add Trait to User Model

```php
// app/Models/User.php

use App\Models\Traits\HasSubscription;

class User extends Authenticatable
{
    use HasSubscription;
    // ...
}
```

### 3. Register Middleware

```php
// bootstrap/app.php (Laravel 11+)

->withMiddleware(function (Middleware $middleware) {
    $middleware->alias([
        'subscription' => \App\Http\Middleware\EnsureActiveSubscription::class,
    ]);
})
```

Or for Laravel 10:

```php
// app/Http/Kernel.php

protected $middlewareAliases = [
    // ...
    'subscription' => \App\Http\Middleware\EnsureActiveSubscription::class,
];
```

### 4. Load Routes

```php
// routes/web.php or bootstrap/app.php

require __DIR__.'/subscription.php';
```

### 5. Schedule Trial Expiration

```php
// app/Console/Kernel.php or routes/console.php

Schedule::command('subscription:expire-trials')->daily();
```

## Usage

### Protect Routes

```php
Route::middleware(['auth', 'subscription'])->group(function () {
    Route::get('/events/create', [EventController::class, 'create']);
    Route::get('/participants', [ParticipantController::class, 'index']);
});
```

### Check Access in Code

```php
// Using the User model
if ($user->hasActiveSubscription()) {
    // Allow action
}

if ($user->canOperate()) {
    // Allow write operation
}

// Using the Subscription model directly
if ($user->subscription->hasAccess()) {
    // Allow action
}
```

### Manually Activate Subscription

```bash
php artisan subscription:activate user@example.com
php artisan subscription:activate user@example.com --duration=730
```

### Manually Expire Trials

```bash
php artisan subscription:expire-trials
```

## File Structure

```
app/
├── Console/Commands/
│   ├── ActivateSubscription.php
│   └── ExpireTrials.php
├── Http/
│   ├── Controllers/
│   │   ├── Auth/
│   │   │   └── CreatorSignupController.php
│   │   └── SubscriptionExpiredController.php
│   └── Middleware/
│       └── EnsureActiveSubscription.php
└── Models/
    ├── CreatorSubscription.php
    └── Traits/
        └── HasSubscription.php

database/migrations/
└── 2024_01_01_000001_create_creator_subscriptions_table.php

resources/views/
├── auth/
│   └── signup.blade.php
└── subscription/
    └── expired.blade.php

routes/
└── subscription.php

tests/Feature/
└── CreatorSubscriptionTest.php
```

## Database Schema

### creator_subscriptions

| Field | Type | Notes |
|-------|------|-------|
| id | bigint | PK |
| user_id | bigint | FK to users, unique |
| plan | enum | 'free', 'annual' |
| status | enum | 'trial', 'active', 'expired' |
| trial_ends_at | datetime | nullable |
| expires_at | datetime | nullable |
| created_at | timestamp | |
| updated_at | timestamp | |

## Definition of Done

- [ ] Cannot signup as participant (only creators)
- [ ] Trial is one-time per email (enforced in code)
- [ ] Trial is exactly 14 days
- [ ] Expired users cannot:
  - [ ] Create Event
  - [ ] Access Participants
- [ ] No manual override exists (no admin bypass)
- [ ] No dependency on MoonBnB logic
- [ ] No TODO comments in code
- [ ] All tests pass

## Rules (Non-Negotiable)

1. **One trial per user, ever.** No resets. No extensions.
2. **Access = subscription.status === 'active' OR valid trial.** Nothing else.
3. **No overrides.** Not for admin. Not for dev. Not for "just this once".
4. **Module is isolated.** Own tables. Own routes. Own logic.

---

*If it feels nice but doesn't block — it's wrong.*
*If you can "get by" without it — it failed.*
