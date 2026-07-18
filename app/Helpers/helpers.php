<?php

use App\Models\User;

if (!function_exists('flashMessage')) {
    function flashMessage($message, $type = 'success')
    {
        session()->flash('message', $message);
        session()->flash('type', $type);
    }
}

if (!function_exists('usernameGenerator')) {
    function usernameGenerator(string $name): string
    {
        $username = strtolower(preg_replace('/\s+/', '_', trim($name)));
        $originalUsername = $username;
        $count = 1;

        while (User::where('username', $username)->exists()) {
            $username = $originalUsername . '_' . $count;
            $count++;
        }

        return $username;
    }
}


if (!function_exists('signatureMidtrans')) {
    function signatureMidtrans($orderId, $status_code, $gross_amount, $server_key)
    {
        return hash('sha512', $status_code, $orderId . $gross_amount . $server_key);
    }
}
