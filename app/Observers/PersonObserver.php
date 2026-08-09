<?php

namespace App\Observers;

use App\Models\Person;
use Illuminate\Support\Facades\Cache;

class PersonObserver
{
    public function saved(Person $person): void
    {
        Cache::forget('site.owner.id');
    }

    public function deleted(Person $person): void
    {
        Cache::forget('site.owner.id');
    }
}
