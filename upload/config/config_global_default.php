<?php

/**
 * [Discuz!] (C)2001-2099 Discuz! Team
 * This is NOT a freeware, use is subject to license terms
 * https://license.discuz.vip
 */

$_config = array();

// 提示：自目前版本起，本檔案不支援呼叫系統內任何變數或函式，請依賴此行為的網站修正實作 //

// ----------------------------  CONFIG DB  ----------------------------- //
// ----------------------------  資料庫相關設定---------------------------- //

/**
 * 資料庫主伺服器設定，支援多組伺服器設定，當設定多組伺服器時，則會根據分布式策略使用某個伺服器
 * @example
 *
 * $_config['db']['driver'] = '';// 空（預設）/mysqli/pdo
 *
 * $_config['db']['1']['dbhost'] = 'localhost'; // 伺服器位址
 * $_config['db']['1']['dbuser'] = 'root'; // 會員
 * $_config['db']['1']['dbpw'] = 'root';// 密碼
 * $_config['db']['1']['dbcharset'] = 'gbk';// 字元集
 * $_config['db']['1']['pconnect'] = '0';// 是否持續連接
 * $_config['db']['1']['dbname'] = 'x1';// 資料庫
 * $_config['db']['1']['tablepre'] = 'pre_';// 表名前缀
 * $_config['db']['1']['dsn'] = 'mysql:host=localhost;dbname=x1';// DSN 設定（PDO）
 *
 * $_config['db']['2']['dbhost'] = 'localhost';
 * ...
 *
 */
$_config['db'][1]['dbhost']  		= '127.0.0.1';
$_config['db'][1]['dbuser']  		= 'root';
$_config['db'][1]['dbpw'] 	 	= '';
$_config['db'][1]['dbcharset'] 		= 'utf8mb4';
$_config['db'][1]['pconnect'] 		= 0;
$_config['db'][1]['dbname']  		= 'mitframe';
$_config['db'][1]['tablepre'] 		= 'pre_';

/**
 * 資料庫從伺服器設定（slave, 唯讀），支援多組伺服器設定，當設定多組伺服器時，系統根據每次隨機使用
 * @example
 * $_config['db']['1']['slave']['1']['dbhost'] = 'localhost';
 * $_config['db']['1']['slave']['1']['dbuser'] = 'root';
 * $_config['db']['1']['slave']['1']['dbpw'] = 'root';
 * $_config['db']['1']['slave']['1']['dbcharset'] = 'gbk';
 * $_config['db']['1']['slave']['1']['pconnect'] = '0';
 * $_config['db']['1']['slave']['1']['dbname'] = 'x1';
 * $_config['db']['1']['slave']['1']['tablepre'] = 'pre_';
 * $_config['db']['1']['slave']['1']['weight'] = '0'; //權重：資料越大權重越高
 *
 * $_config['db']['1']['slave']['2']['dbhost'] = 'localhost';
 * ...
 *
 */
$_config['db']['1']['slave'] = array();

//啟用從伺服器的開關
$_config['db']['slave'] = false;
/**
 * 資料庫 分布部署策略設定
 *
 * @example 將 common_member 部署到第二伺服器，common_session 部署在第三伺服器，則設定為
 * $_config['db']['map']['common_member'] = 2;
 * $_config['db']['map']['common_session'] = 3;
 *
 * 對於沒有明確聲明伺服器的表，則一律預設部署在第一伺服器上
 *
 */
$_config['db']['map'] = array();

/**
 * 資料庫 公共設定，此類設定通常對針對每個部署的伺服器
 */
$_config['db']['common'] = array();

/**
 *  停用從資料庫的資料表，表名字之間使用逗號分割
 *
 * @example common_session, common_member 這兩個表僅從主伺服器讀寫，不使用從伺服器
 * $_config['db']['common']['slave_except_table'] = 'common_session, common_member';
 *
 */
$_config['db']['common']['slave_except_table'] = '';

/*
 * 資料庫引擎，根據自己的資料庫引擎進行設定，X3.5 之後預設為 innodb，之前為 myisam
 * 對於從 X3.4 升級到 X3.5，並且沒有轉換資料庫引擎的會員，在此設定為 myisam
 */
$_config['db']['common']['engine'] = 'innodb';

/**
 * 記憶體伺服器最佳化設定
 * 以下設定需要 PHP 擴充元件支援，其中 memcache 優先於其他設定，
 * 當 memcache 無法啟用時，會自動開啟另外的兩種最佳化模式
 */

//記憶體變數前缀，可更改，避免同伺服器中的程式參照錯亂
$_config['memory']['prefix'] = 'discuz_';

/* Redis 設定，需要 PHP 擴充元件支援，timeout 參數的作用沒有查證 */
$_config['memory']['redis']['server']           = '';
$_config['memory']['redis']['port']             = 6379;
$_config['memory']['redis']['pconnect']         = 1;
$_config['memory']['redis']['timeout']          = 0;
$_config['memory']['redis']['requirepass']      = '';
$_config['memory']['redis']['db']               = 0;			//這裡可以填寫 0 到 15 的數字，每個網站使用不同的 db

$_config['memory']['memcache']['server']        = '';			// memcache 伺服器位址
$_config['memory']['memcache']['port']          = 11211;		// memcache 伺服器連接埠
$_config['memory']['memcache']['pconnect']      = 1;			// memcache 是否長久連接
$_config['memory']['memcache']['timeout']       = 1;			// memcache 伺服器連接逾時

$_config['memory']['memcached']['server']       = '';			// memcached 伺服器位址
$_config['memory']['memcached']['port']         = 11211;		// memcached 伺服器連接埠

$_config['memory']['apc']                       = 0;			// 啟動對 APC 的支援
$_config['memory']['apcu']                      = 0;			// 啟動對 APCu 的支援
$_config['memory']['xcache']                    = 0;			// 啟動對 xcache 的支援
$_config['memory']['eaccelerator']              = 0;			// 啟動對 eaccelerator 的支援
$_config['memory']['wincache']                  = 0;			// 啟動對 wincache 的支援
$_config['memory']['yac']                       = 0;     		//啟動對 YAC 的支援
$_config['memory']['file']['server']            = '';			// File 快取存放目錄，如設定為 data/cache/filecache，設定後啟動 File 快取

// 附件下載相關
//
// 本機檔案讀取模式; 模式 2 為最節省記憶體方式，但不支援多執行緒下載
// 如需附件 URL 位址、媒體附件播放，需選擇支援 Range 參數的讀取模式 1 或 4，其他模式會導致部分瀏覽器下影片播放異常
// 1=fread 2=readfile 3=fpassthru 4=fpassthru+multiple
$_config['download']['readmod'] = 2;

// 是否啟用 X-Sendfile 功能（需要伺服器支援）0=close 1=nginx 2=lighttpd 3=apache
$_config['download']['xsendfile']['type'] = 0;

// 啟用 nginx X-sendfile 時，論壇附件目錄的虛擬對應路徑，請使用 / 結尾
$_config['download']['xsendfile']['dir'] = '/down/';

// 頁面輸出設定
$_config['output']['charset'] 			= 'utf-8';	// 頁面字元集
$_config['output']['forceheader']		= 1;		// 強製輸出頁面字元集，用於避免某些環境亂碼
$_config['output']['gzip'] 			= 0;		// 是否採用 Gzip 壓縮輸出
$_config['output']['tplrefresh'] 		= 1;		// 模板自動重新整理開關 0=關閉，1=開啟
$_config['output']['language'] 			= 'zh_cn';	// 頁面語言 zh_cn/zh_tw
$_config['output']['staticurl'] 		= 'static/';	// 網站靜態檔案路徑，「/」結尾
$_config['output']['ajaxvalidate']		= 0;		// 是否嚴格驗證 Ajax 頁面的真實性 0=關閉，1=開啟
$_config['output']['upgradeinsecure']		= 0;		// 在 HTTPS 環境下請求瀏覽器升級 HTTP 內鏈到 HTTPS，此選項影響外域資源連結且與自訂 CSP 衝突 0=關閉（預設），1=開啟
$_config['output']['forcehttps']		= 0;            // 是否強製 HTTPS 瀏覽 0=關閉，1=開啟

// COOKIE 設定
$_config['cookie']['cookiepre'] 		= 'discuz_'; 	// COOKIE 前缀
$_config['cookie']['cookiedomain'] 		= ''; 		// COOKIE 作用域
$_config['cookie']['cookiepath'] 		= '/'; 		// COOKIE 作用路徑

// 網站安全設定
$_config['security']['authkey']			= 'abcdefg';	// 網站加密金鑰
$_config['security']['urlxssdefend']		= true;		// 自身 URL XSS 防禦
$_config['security']['attackevasive']		= 0;		// CC 攻擊防禦 1|2|4|8
$_config['security']['onlyremoteaddr']		= 1;		// 會員 IP 位址取得方式 0=信任 HTTP_CLIENT_IP、HTTP_X_FORWARDED_FOR(預設) 1=只信任 REMOTE_ADDR(推薦)
								// 考慮到防止 IP 撞庫攻擊、IP 限製策略失效的風險，建議您設定為 1。使用 CDN 的會員可以設定 ipgetter 選項
								// 安全提示：由於 UCenter、UC_Client 獨立性原因，您需要單獨在兩個應用內定義常量，從而開啟功能

$_config['security']['useipban']		= 1;		// 是否開啟允許/禁止 IP 功能，高負載網站可以將此功能疏解至 HTTP Server/CDN/SLB/WAF 上，降低伺服器壓力
$_config['security']['querysafe']['status']	= 1;		// 是否開啟 SQL 安全檢測，可自動預防 SQL 注入攻擊
$_config['security']['querysafe']['dfunction']	= array('load_file','hex','substring','if','ord','char');
$_config['security']['querysafe']['daction']	= array('@','intooutfile','intodumpfile','unionselect','(select', 'unionall', 'uniondistinct');
$_config['security']['querysafe']['dnote']	= array('/*','*/','#','--','"');
$_config['security']['querysafe']['dlikehex']	= 1;
$_config['security']['querysafe']['afullnote']	= 0;

$_config['security']['creditsafe']['second'] 	= 0;		// 開啟會員積分資訊安全，可防止並行刷分，滿足 times(次數)/second(秒) 的操作無法送出
$_config['security']['creditsafe']['times'] 	= 10;

$_config['security']['fsockopensafe']['status']	        = 1;                            // 是否開啟 fsockopen 安全檢測
$_config['security']['fsockopensafe']['port']	        = array(80, 443);	        //fsockopen 有效的連接埠
$_config['security']['fsockopensafe']['ipversion']	= array('ipv6', 'ipv4');	//fsockopen 有效的 IP 通訊協定
$_config['security']['fsockopensafe']['verifypeer']	= false;	                // fsockopen 是否驗證憑證有效性，開啟可提升安全性，但需自行解決憑證設定問題

$_config['security']['error']['showerror']      = 2;	//是否在資料庫或系統嚴重異常時顯示錯誤詳細資訊，0=不顯示（更安全），1=顯示詳細資訊，2=只顯示錯誤本身（預設）
$_config['security']['error']['guessplugin']    = 1;	//是否在資料庫或系統嚴重異常時猜測可能錯誤的外掛，0=不猜測，1=猜測（預設）

// 管理中心設定
$_config['admincp']['founder']			= '1';		// 網站創始人：擁有網站管理後台的最高權限，每個網站可以設定 1 名或多名創始人
								// 可以使用 uid，也可以使用會員名稱；多個創始人之間請使用逗號「,」分開;
$_config['admincp']['forcesecques']		= 0;		// 管理人員必須設定安全提問才能進入系統設定 0=否，1=是[安全]
$_config['admincp']['checkip']			= 1;		// 後台管理操作是否驗證管理員的 IP, 1=是[安全], 0=否。僅在管理員無法登陸後台時設定 0。
$_config['admincp']['runquery']			= 0;		// 是否允許後台運行 SQL 語句 1=是 0=否[安全]
$_config['admincp']['dbimport']			= 1;		// 是否允許後台恢復論壇資料  1=是 0=否[安全]
$_config['admincp']['mustlogin']		= 0;		// 是否必須前台登入後才允許後台登入  1=是[安全] 0=否（如果前台已登入，後台的登入態不會同步到前台，前後台可登入 2 個帳號）
$_config['admincp']['synclogin_front']		= 0;		// mustlogin=0 時有效，後台登入態同步到前台
$_config['admincp']['qrcode_only']		= 0;		// 僅開啟掃碼登入 0=否，1=是[安全]。請確保所有需要登入的管理員均已綁定掃碼登入後再開啟。如網路因素導致掃碼登入失敗，可隨時關閉

$_config['admincp']['validate']['method'] = 'default';          // 後台二次校驗模式，「/admin.php」 檔案刪除後有效，
								// default=系統預設方式，需要補充下方的 user 和 pass
								// 其他值：可透過 childfile 的 global/adminvalidate/[name] 腳本接管二次校驗
$_config['admincp']['validate']['user'] = '';                   // method=default 時設定 Authenticate 的會員名稱
$_config['admincp']['validate']['pass'] = '';                   // method=default 時設定 Authenticate 的密碼

/**
 * 系統遠端呼叫功能模組
 */

// 遠端呼叫：總開關 0=關  1=開
$_config['remote']['on'] = 0;

// 遠端呼叫：程式目錄名. 出於安全考慮，您可以更改這個目錄名，修改完畢，請手工修改程式的實際目錄
$_config['remote']['dir'] = 'remote';

// 遠端呼叫：通信金鑰. 用於用戶端和本伺服器端的通信加密. 長度不少於 32 位
//          預設值是 $_config['security']['authkey']	的 md5, 您也可以手工指定
$_config['remote']['appkey'] = md5($_config['security']['authkey']);

// 遠端呼叫：開啟外部 cron 任務. 系統內部不再執行 cron, cron 任務由外部程式啟用
$_config['remote']['cron'] = 0;

/*
 * 日誌記錄方式
 * 透過資料庫記錄：
 *      $_config['log']['type'] = 'mysql';
 * 透過檔案記錄：
 *      $_config['log']['type'] = 'file';
 * 透過自訂腳本記錄：
 *      $_config['log']['type'] = 'script';
 *      $_config['log']['script'] = 'scriptfile.php';
 *    腳本中直接寫 class table_common_log_script 方法參考 class table_common_log_mysql
 */
$_config['log']['type'] = 'mysql';

/**
 * IP 資料庫擴充
 * $_config['ipdb']下除 setting 外均可用作自訂擴充 IP 庫設定選項，也歡迎大家 PR 自己的擴充 IP 庫。
 * 擴充 IP 庫的設定，請使用格式：
 * 		$_config['ipdb']['擴充 ip 庫名稱']['設定項名稱'] = '值';
 * 比如：
 * 		$_config['ipdb']['redis_ip']['server'] = '172.16.1.8';
 */
$_config['ipdb']['setting']['fullstack']        = '';	        // 系統使用的全堆疊 IP 庫，優先級最高
$_config['ipdb']['setting']['default']          = '';	        // 系統使用的預設 IP 庫，優先級最低
$_config['ipdb']['setting']['ipv4']             = 'system';	// 系統使用的預設 IPv4 庫，留空為使用預設庫
$_config['ipdb']['setting']['ipv6']             = 'v6wry';      // 系統使用的預設 IPv6 庫，留空為使用預設庫

/**
 * IP 取得擴充
 * 考慮到不同的 CDN 服務供應商提供的判斷 CDN 源 IP 的策略不同，您可以定義自己服務供應商的 IP 取得擴充。
 * 為空為使用預設體系，非空情況下會自動呼叫 source/class/ip/getter_值.php 內的 get 方法取得 IP 位址。
 * 系統提供 dnslist(IP 反解析網域名稱白名單)、serverlist(IP 位址白名單，支援 CIDR)、header 擴充，具體請參考擴充檔案。
 * 效能提示：自帶的兩款工具由於依賴 RDNS、CIDR 判定等操作，對系統效率有較大影響，建議大流量網站使用 HTTP Server
 * 或 CDN/SLB/WAF 上的 IP 黑白名單等邏輯實作 CDN IP 位址白名單，隨後使用 header 擴充指定服務商提供的 IP 頭的方式實作。
 * 安全提示：由於 UCenter、UC_Client 獨立性及擴充性原因，您需要單獨修改相關檔案的相關業務邏輯，從而實作此類功能。
 * $_config['ipgetter']下除 setting 外均可用作自訂 IP 取得模型設定選項，也歡迎大家 PR 自己的擴充 IP 取得模型。
 * 擴充 IP 取得模型的設定，請使用格式：
 * 		$_config['ipgetter']['IP取得副檔名稱']['設定項名稱'] = '值';
 * 比如：
 * 		$_config['ipgetter']['onlinechk']['server'] = '100.64.10.24';
 */
$_config['ipgetter']['setting'] = 'header';
$_config['ipgetter']['header']['header'] = 'HTTP_X_FORWARDED_FOR';
$_config['ipgetter']['iplist']['header'] = 'HTTP_X_FORWARDED_FOR';
$_config['ipgetter']['iplist']['list']['0'] = '127.0.0.1';
$_config['ipgetter']['dnslist']['header'] = 'HTTP_X_FORWARDED_FOR';
$_config['ipgetter']['dnslist']['list']['0'] = 'comsenz.com';

/**
 * WitFrame 雲外掛開發者除錯設定
 * 請填寫 WitFrame SDK 的位址，結尾不加 "/"
 * 開發者使用，請自行修改 WitSDK 的 /conf/config.ini 檔案，補充 RESTful API 的應用參數：
 * [discuz]
 * website = 'http://yourwebsite';
 * appid = '9xxxxxxx';
 * secret = 'xxxxxxxxxx';
 */
//$_config['witframe']['sdkurl'] = 'http://127.0.0.1/WitSdk-Dev'

?>