<?php

/**
 * [Discuz!] (C)2001-2099 Discuz! Team
 * This is NOT a freeware, use is subject to license terms
 * https://license.discuz.vip
 */

// ============================================================================
define('UC_CONNECT', 'mysql');                                // 連接 UCenter 的方式：mysql/NULL, 預設為空時為 fscoketopen(), mysql 是直接連接的資料庫，為了效率，建議采用 mysql
define('UC_STANDALONE', 1);                                // 獨立模式開關，0=關閉，1=開啟，開啟後將不再依賴 UCenter Server。注意：開啟時必須將 UC_CONNECT 改為 mysql！
// 資料庫相關 （mysql 連接時）
define('UC_DBHOST', 'localhost');                        // UCenter 資料庫主機
define('UC_DBUSER', 'root');                                // UCenter 資料庫會員名稱
define('UC_DBPW', 'root');                                // UCenter 資料庫密碼
define('UC_DBNAME', 'ucenter');                                // UCenter 資料庫名稱
define('UC_DBCHARSET', 'utf8mb4');                                // UCenter 資料庫字元集
define('UC_DBTABLEPRE', '`ucenter`.uc_');                // UCenter 資料庫表前缀
define('UC_DBCONNECT', '0');                                // UCenter 資料庫持久連接 0=關閉，1=開啟
// 頭像相關
define('UC_AVTURL', '');                // 頭像服務的基础路徑，為空則為預設值，可以設定為獨立網域名稱/路徑（結尾不能有/），配合 CDN 使用更佳。如涉及 avatar.php 需在其中再設定一次。
define('UC_AVTPATH', '');                // 頭像存儲路徑，為空則為預設值，僅限獨立模式使用，建議保持預設。

// 通信相關
define('UC_KEY', 'yeN3g9EbNfiaYfodV63dI1j8Fbk5HaL7W4yaW4y7u2j4Mf45mfg2v899g451k576');        // 與 UCenter 的通信金鑰，要與 UCenter 保持一致
define('UC_API', 'http://localhost/ucenter/branches/1.5.0/server'); // UCenter 的 URL 位址，在呼叫頭像時依賴此常量
define('UC_CHARSET', 'utf-8');                                // UCenter 的字元集
define('UC_IP', '127.0.0.1');                                // UCenter 的 IP, 當 UC_CONNECT 為非 mysql 方式時，並且目前應用伺服器解析網域名稱有問題時，請設定此值
define('UC_APPID', '1');                                // 目前應用的 ID

// ============================================================================

define('UC_PPP', '20');

?>