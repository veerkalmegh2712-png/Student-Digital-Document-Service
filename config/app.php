<?php

return [

    // ========================================
    // APP SETTINGS
    // ========================================

    "app_name" => "Student Digital Document Service Portal",

    "base_url" => "http://localhost/college-portal/public",

    "timezone" => "Asia/Kolkata",


    // ========================================
    // STORAGE PATHS
    // ========================================

    "storage_path" =>
        dirname(__DIR__) . "/public/storage/",

    "certificate_path" =>
        dirname(__DIR__) . "/public/storage/generated/",

    "upload_path" =>
        dirname(__DIR__) . "/public/storage/uploads/",


    // ========================================
    // DEBUG
    // ========================================

    "debug" => true

];