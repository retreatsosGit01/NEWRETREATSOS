# Stage 2 - Integration Instructions

## 1. Add to `routes/web.php` (or `bootstrap/app.php` in L11):

```php
require __DIR__.'/internal.php';
```

## 2. Add relationship to `App\Models\Event`:

```php
use App\Models\Internal\EventParticipant;

// In Event model class:
public function participants(): HasMany
{
    return $this->hasMany(EventParticipant::class);
}
```

## 3. Register Policy in `App\Providers\AuthServiceProvider`:

```php
use App\Models\Internal\EventParticipant;
use App\Policies\Internal\EventParticipantPolicy;

// In $policies array:
protected $policies = [
    EventParticipant::class => EventParticipantPolicy::class,
];
```

## 4. Routes Summary:

| Method | URI | Action | Name |
|--------|-----|--------|------|
| GET | /internal/events/{event}/participants | index | internal.participants.index |
| POST | /internal/events/{event}/participants | store | internal.participants.store |
| GET | /internal/events/{event}/participants/{participant} | show | internal.participants.show |
| PUT | /internal/events/{event}/participants/{participant} | update | internal.participants.update |
| DELETE | /internal/events/{event}/participants/{participant} | destroy | internal.participants.destroy |
