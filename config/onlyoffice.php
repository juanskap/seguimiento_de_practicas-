<?php

return [
    'url' => env('ONLYOFFICE_URL', 'http://localhost:8082'),
    'jwt_secret' => env('ONLYOFFICE_JWT_SECRET', ''),
    'file_secret' => env('ONLYOFFICE_FILE_SECRET', env('APP_KEY')),
    'libreoffice' => env('LIBREOFFICE_PATH', 'C:\\Program Files\\LibreOffice\\program\\soffice.exe'),
];
