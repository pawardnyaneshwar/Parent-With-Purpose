<?php

if (!function_exists('clearMenuCache')) {
    function clearMenuCache()
    {
        cache()->delete('main_menu');
    }
}