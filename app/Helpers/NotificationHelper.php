<?php

namespace App\Helpers;

class NotificationHelper
{
    /**
     * Flash pesan notifikasi ke session
     *
     * @param string $message
     * @param string $type (success, error, warning, info)
     * @return void
     */
    public static function flash($message, $type = 'info')
    {
        session()->flash($type, $message);
    }

    /**
     * Flash pesan sukses ke session
     *
     * @param string $message
     * @return void
     */
    public static function success($message)
    {
        self::flash($message, 'success');
    }

    /**
     * Flash pesan error ke session
     *
     * @param string $message
     * @return void
     */
    public static function error($message)
    {
        self::flash($message, 'error');
    }

    /**
     * Flash pesan warning ke session
     *
     * @param string $message
     * @return void
     */
    public static function warning($message)
    {
        self::flash($message, 'warning');
    }

    /**
     * Flash pesan info ke session
     *
     * @param string $message
     * @return void
     */
    public static function info($message)
    {
        self::flash($message, 'info');
    }
}
