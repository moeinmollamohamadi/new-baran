<?php


namespace Kavoshgaran\Services;


use App\Models\User;
use Illuminate\Support\Facades\Cache;

class UserNotificationsConfigService
{
    private static function getConfigKey($user_id): string
    {
        return "user:id:{$user_id}:notifications_config22";
    }

    public static function clearCacheConfig($user_id)
    {
        cache()->delete(self::getConfigKey($user_id));
    }

    public static function getConfig($user_id)
    {
        $key = self::getConfigKey($user_id);

        $config = Cache::remember($key, 6 * 60 * 60, function () use ($user_id) {
            $user = User::query()->find($user_id);

            return $user ? ($user['notifications_config'] ?? []) : [];
        });

        return $config + self::getDefaultConfig();
    }

    public static function getTypesConfig($user_id, $code)
    {
        return ($config = self::getConfig($user_id)) ? ($config[$code] ?? []) : [];
    }

    public static function setConfig($user_id, array $configs = [])
    {
        $config = $configs + self::getConfig($user_id);

        $user = User::query()->find($user_id);
        $user->notifications_config = $config;
        $user->save();

        self::clearCacheConfig($user_id);
    }

    public static function getNotificationConfig($user_id, $code, $type)
    {
        return ($config = self::getTypesConfig($user_id, $code)) ? ($config[$type] ?? false) : false;
    }

    public static function setNotificationConfig($user_id, $code, $type, bool $state)
    {
        self::setConfig($user_id, [
            $code => [$type => $state],
        ]);
    }

    private static function getDefaultConfig(): array
    {
        return config('notifications.default_user_config');
    }
}
