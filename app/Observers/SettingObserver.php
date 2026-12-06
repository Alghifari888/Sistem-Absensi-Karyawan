<?php

namespace App\Observers;

use App\Models\Setting;
use App\Observers\Concerns\RecordsAuditLog;
use Illuminate\Support\Facades\Cache;

class SettingObserver
{
    use RecordsAuditLog;

    /**
     * Handle the Setting "created" event.
     */
    public function created(Setting $setting): void
    {
        Cache::forget(Setting::CACHE_KEY);

        if (str_starts_with($setting->key, 'qr_token_')) {
            return;
        }

        $this->recordAudit($setting, 'membuat_pengaturan', null, $setting->getAttributes());
    }

    /**
     * Handle the Setting "updated" event.
     */
    public function updated(Setting $setting): void
    {
        Cache::forget(Setting::CACHE_KEY);

        if (str_starts_with($setting->key, 'qr_token_')) {
            return;
        }

        $changes = $setting->getChanges();
        unset($changes['updated_at']);

        if (empty($changes)) {
            return;
        }

        $original = array_intersect_key($setting->getOriginal(), $changes);

        $this->recordAudit($setting, 'memperbarui_pengaturan', $original, $changes);
    }

    /**
     * Handle the Setting "deleted" event.
     */
    public function deleted(Setting $setting): void
    {
        Cache::forget(Setting::CACHE_KEY);
    }
}
