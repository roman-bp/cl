<?php
// ✅ ЄДИНІ НАЛАШТУВАННЯ ПРОЄКТУ (сервер)
// Тут зберігається БД, шлях до storage, базовий URL (якщо треба)

return [
  "db" => [
    "host" => "127.0.0.1",
    "user" => "rudycc",
    "pass" => "GHJnjrjk24",
    "name" => "rudycc_2",
    "charset" => "utf8mb4",
  ],

  // Папка для файлів відносно кореня сайту:
  // (на диску: /storage)
  "storage_dir_abs" => dirname(__DIR__) . "/storage",
  "storage_dir_web" => "storage", // як у браузері

  // Якщо колись захочеш абсолютні посилання:
  // "base_url" => "https://textgame.zzz.com.ua",
];
