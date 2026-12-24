<?php

/**
 * [Discuz!] (C)2001-2099 Discuz! Team
 * This is NOT a freeware, use is subject to license terms
 * https://license.discuz.vip
 */

/**
 * 微信 JS-SDK 分享（Discuz! 核心增強）
 *
 * 公眾號憑據來源（優先級）：
 *   1. 後台「全域 -> 微信分享」中單獨填寫的 AppID / AppSecret（wxshare 設定）
 *   2. 後台「帳號 -> 微信」已設定的公眾號憑據（setting[wechat]）
 *
 * ────────────────────────────────────────────────────────────────────────
 * ★ 給「其他微信生態功能」復用的統一入口（避免重複重新整理 access_token 互相擠掉）
 *
 *   微信的 client_credential（cgi-bin/token）是【同一 AppID 全域唯一、重新整理即作廢舊
 *   token】的憑證。若各功能各自獨立去重新整理，會互相把對方的 token 打掉，導致間歇性
 *   失效。因此本檔案提供【唯一的、帶快取與並行鎖】的權杖入口，其他功能請直接呼叫：
 *
 *     - weixin::get_access_token($appid, $appsecret)
 *           取得分享/模板訊息/自訂選單等後端 API 共用的 access_token，
 *           內部按 appid 隔離快取、帶檔案鎖防止並行重新整理衝突。
 *     - weixin::get_jsapi_ticket($appid, $appsecret)
 *           取得 JS-SDK 用的 jsapi_ticket（基於上面的 token，自動復用）。
 *
 *   注意：本檔案快取的是「公眾平台後端 API 憑證（cgi-bin/token）」，與核心
 *   account_wechat 用於「網頁授權登入（sns/oauth2/access_token）」的會員級
 *   token 是【兩種不同類型】，請勿混用，也無需復用。
 * ────────────────────────────────────────────────────────────────────────
 */

if(!defined('IN_DISCUZ')) {
	exit('Access Denied');
}

class weixin {

	/**
	 * 目前是否處於微信瀏覽器環境
	 *
	 * @return bool
	 */
	public static function in_event() {
		return isset($_SERVER['HTTP_USER_AGENT']) &&
			(strpos($_SERVER['HTTP_USER_AGENT'], 'MMWEBSDK') || strpos($_SERVER['HTTP_USER_AGENT'], 'MicroMessenger')) &&
			!strpos($_SERVER['HTTP_USER_AGENT'], 'wxwork');
	}

	/**
	 * 取得「微信公眾平台後端 API」access_token（帶快取 + 並行鎖 + 同請求復用）
	 *
	 * 這是全站微信後端功能的【唯一】token 入口。其他功能（模板訊息、自訂選單、素材
	 * 管理等）都應呼叫本函式，而不是各自去請求 cgi-bin/token，以避免互相重新整理衝突。
	 *
	 * @param string $appid
	 * @param string $appsecret
	 * @return string|false 成功回傳 token，失敗回傳 false
	 */
	public static function get_access_token($appid, $appsecret) {
		static $runtimeCache = [];
		$key = $appid.':'.$appsecret;
		if(isset($runtimeCache[$key])) {
			return $runtimeCache[$key];
		}

		$cache = self::load_syscache('weixin_token');
		$slot = $cache[$key] ?? [];
		$token = $slot['token'] ?? '';
		$expire = intval($slot['expire'] ?? 0);

		// 留 300 秒緩衝提前重新整理，降低並行視窗
		if($token && $expire > TIMESTAMP + 300) {
			$runtimeCache[$key] = $token;
			return $token;
		}

		if(!self::refresh_lock('token')) {
			// 鎖被佔用（其他請求正在重新整理），讀一次快取降級回傳，避免阻塞與重複重新整理
			if($token) {
				$runtimeCache[$key] = $token;
				return $token;
			}
			return false;
		}

		try {
			// 雙重檢查：拿鎖後再看一眼，可能剛被別的請求重新整理好了
			$cache = self::load_syscache('weixin_token');
			$slot = $cache[$key] ?? [];
			if(!empty($slot['token']) && intval($slot['expire'] ?? 0) > TIMESTAMP + 300) {
				return $runtimeCache[$key] = $slot['token'];
			}

			$api = 'https://api.weixin.qq.com/cgi-bin/token?grant_type=client_credential&appid='.urlencode($appid).'&secret='.urlencode($appsecret);
			$resp = dfsockopen($api, 0, '', '', false, '', 15, true);
			$data = @json_decode($resp, true);
			if(empty($data['access_token'])) {
				return false;
			}

			$newExpire = TIMESTAMP + intval($data['expires_in'] ?: 7000);
			$cache[$key] = ['token' => $data['access_token'], 'expire' => $newExpire];
			self::save_syscache('weixin_token', $cache);
			return $runtimeCache[$key] = $data['access_token'];
		} finally {
			self::refresh_unlock('token');
		}
	}

	/**
	 * 取得 JS-SDK 用的 jsapi_ticket（復用上面的統一 token）
	 *
	 * @param string $appid
	 * @param string $appsecret
	 * @return string|false
	 */
	public static function get_jsapi_ticket($appid, $appsecret) {
		static $runtimeCache = [];
		$key = $appid.':'.$appsecret;
		if(isset($runtimeCache[$key])) {
			return $runtimeCache[$key];
		}

		$cache = self::load_syscache('weixin_jsapi_ticket');
		$slot = $cache[$key] ?? [];
		$ticket = $slot['ticket'] ?? '';
		$expire = intval($slot['expire'] ?? 0);

		if($ticket && $expire > TIMESTAMP + 300) {
			$runtimeCache[$key] = $ticket;
			return $ticket;
		}

		if(!self::refresh_lock('ticket')) {
			if($ticket) {
				$runtimeCache[$key] = $ticket;
				return $ticket;
			}
			return false;
		}

		try {
			$cache = self::load_syscache('weixin_jsapi_ticket');
			$slot = $cache[$key] ?? [];
			if(!empty($slot['ticket']) && intval($slot['expire'] ?? 0) > TIMESTAMP + 300) {
				return $runtimeCache[$key] = $slot['ticket'];
			}

			$accessToken = self::get_access_token($appid, $appsecret);
			if($accessToken === false) {
				return false;
			}
			$api = 'https://api.weixin.qq.com/cgi-bin/ticket/getticket?access_token='.urlencode($accessToken).'&type=jsapi';
			$resp = dfsockopen($api, 0, '', '', false, '', 15, true);
			$data = @json_decode($resp, true);
			if(empty($data['ticket'])) {
				return false;
			}

			$newExpire = TIMESTAMP + intval($data['expires_in'] ?: 7000);
			$cache[$key] = ['ticket' => $data['ticket'], 'expire' => $newExpire];
			self::save_syscache('weixin_jsapi_ticket', $cache);
			return $runtimeCache[$key] = $data['ticket'];
		} finally {
			self::refresh_unlock('ticket');
		}
	}

	/**
	 * 取得微信 JS-SDK 簽名所需參數（appId / timestamp / nonceStr / signature）
	 * 內部復用統一的 token / ticket 快取入口。
	 *
	 * @param string $url 參與簽名的頁面位址，留空取目前位址
	 * @return array|false 成功回傳簽名陣列，失敗回傳 false
	 */
	public static function jssdk_sign($url = '') {
		global $_G;

		$wx = !empty($_G['setting']['wxshare']) ? $_G['setting']['wxshare'] : [];
		$wechat = !empty($_G['setting']['wechat']) ? $_G['setting']['wechat'] : [];

		$appid = !empty($wx['appid']) ? $wx['appid'] : ($wechat['appId'] ?? '');
		$appsecret = !empty($wx['appsecret']) ? $wx['appsecret'] : ($wechat['appSecret'] ?? '');
		if(empty($appid) || empty($appsecret)) {
			return false;
		}

		$ticket = self::get_jsapi_ticket($appid, $appsecret);
		if($ticket === false) {
			return false;
		}

		if(empty($url)) {
			$url = self::current_url();
		}

		$nonceStr = self::random_str(16);
		$timestamp = TIMESTAMP;
		$string = 'jsapi_ticket='.$ticket.'&noncestr='.$nonceStr.'&timestamp='.$timestamp.'&url='.$url;
		$signature = sha1($string);

		return [
			'appId' => $appid,
			'nonceStr' => $nonceStr,
			'timestamp' => $timestamp,
			'signature' => $signature,
			'url' => $url,
		];
	}

	/**
	 * 目前頁面完整位址（用於 JS-SDK 簽名，需與會員瀏覽位址一致，不含 # 片段）
	 *
	 * @return string
	 */
	public static function current_url() {
		// 代理 / 負載平衡環境下 $_SERVER['HTTPS'] 常常為空，必須相容常見反向代理頭，
		// 否則伺服器端拼出的簽名位址是 http:// 而微信瀏覽器裡是 https://，導致 wx.config
		// 簽名校驗失敗、分享回退成純 URL。
		$isHttps = false;
		if(!empty($_SERVER['HTTPS']) && strtolower($_SERVER['HTTPS']) !== 'off') {
			$isHttps = true;
		} elseif(!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && strtolower($_SERVER['HTTP_X_FORWARDED_PROTO']) === 'https') {
			$isHttps = true;
		} elseif(!empty($_SERVER['HTTP_X_FORWARDED_SSL']) && strtolower($_SERVER['HTTP_X_FORWARDED_SSL']) === 'on') {
			$isHttps = true;
		} elseif(!empty($_SERVER['HTTP_CF_VISITED_SCHEME']) && strtolower($_SERVER['HTTP_CF_VISITED_SCHEME']) === 'https') {
			$isHttps = true;
		} elseif(($_SERVER['SERVER_PORT'] ?? '') == '443') {
			$isHttps = true;
		}

		$protocol = $isHttps ? 'https://' : 'http://';
		$host = $_SERVER['HTTP_HOST'] ?? ($_SERVER['SERVER_NAME'] ?? '');
		$request = $_SERVER['REQUEST_URI'] ?? '';
		$request = preg_replace('/#.*$/i', '', $request);
		return $protocol.$host.$request;
	}

	/**
	 * 產生隨機字串
	 *
	 * @param int $len
	 * @return string
	 */
	public static function random_str($len = 16) {
		$chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
		$max = strlen($chars) - 1;
		$str = '';
		for($i = 0; $i < $len; $i++) {
			$str .= $chars[mt_rand(0, $max)];
		}
		return $str;
	}

	/**
	 * 讀取自訂系統快取
	 *
	 * @param string $name
	 * @return array
	 */
	public static function load_syscache($name) {
		global $_G;

		loadcache($name);
		$data = $_G['cache'][$name] ?? [];
		return is_array($data) ? $data : [];
	}

	/**
	 * 寫入自訂系統快取（陣列結構，序列化存儲於 common_syscache）
	 *
	 * @param string $name
	 * @param mixed $data
	 */
	public static function save_syscache($name, $data) {
		savecache($name, $data);
	}

	/**
	 * 重新整理並行鎖：利用檔案鎖確保同一時刻只有一個處理程序重新整理 token / ticket，
	 * 避免並行請求同時重新整理導致互相擠掉。
	 *
	 * @param string $type token | ticket
	 * @return bool 成功取得鎖回傳 true
	 */
	public static function refresh_lock($type) {
		$file = DISCUZ_DATA.'./wxlock_'.$type;
		$fp = @fopen($file, 'c');
		if($fp === false) {
			return true; // 無法加鎖時放行（不阻塞業務），交由雙重檢查兜底
		}
		// 非阻塞排他鎖：被佔用立即回傳 false
		if(!@flock($fp, LOCK_EX | LOCK_NB)) {
			@fclose($fp);
			return false;
		}
		$GLOBALS['_wxlock'][$type] = $fp;
		return true;
	}

	/**
	 * 釋放重新整理鎖
	 *
	 * @param string $type
	 */
	public static function refresh_unlock($type) {
		if(isset($GLOBALS['_wxlock'][$type])) {
			@flock($GLOBALS['_wxlock'][$type], LOCK_UN);
			@fclose($GLOBALS['_wxlock'][$type]);
			unset($GLOBALS['_wxlock'][$type]);
		}
	}

	/**
	 * 輸出微信分享所需的 JavaScript（僅在微信環境且後台已啟用時回傳內容）
	 *
	 * @param array $wxsharedata 可覆蓋 title / desc / link / imgUrl
	 * @return string HTML 片段；不滿足條件時回傳空字串
	 */
	public static function js_share() {
		global $_G, $navtitle;

		if(!self::in_event()) {
			return '';
		}

		$wx = !empty($_G['setting']['wxshare']) ? $_G['setting']['wxshare'] : [];
		if(empty($wx['enable'])) {
			return '';
		}

		$sign = self::jssdk_sign();
		if($sign === false) {
			return '';
		}

		$siteurl = rtrim($_G['setting']['siteurl'] ?? '', '/');
		$defaultLink = self::current_url() ?? $wx['link'];

		$share = [
			'title' => $_G['wxsharedata']['title'] ?? ($navtitle ?? $wx['title']),
			'desc' => $_G['wxsharedata']['desc'] ?? ($wx['desc'] ?? ''),
			'link' => $_G['wxsharedata']['link'] ?? $defaultLink,
			'imgUrl' => $_G['wxsharedata']['imgUrl'] ?? ($_G['wxsharedata']['img'] ?? ($wx['img'] ?? '')),
		];

		if($share['link'] && strpos($share['link'], 'http') !== 0 && $siteurl) {
			$share['link'] = $siteurl.'/'.ltrim($share['link'], '/');
		}
		if($share['imgUrl'] && strpos($share['imgUrl'], 'http') !== 0 && $siteurl) {
			$share['imgUrl'] = $siteurl.'/'.ltrim($share['imgUrl'], '/');
		}

		$config = [
			'debug' => !empty($wx['debug']),
			'appId' => $sign['appId'],
			'timestamp' => $sign['timestamp'],
			'nonceStr' => $sign['nonceStr'],
			'signature' => $sign['signature'],
			'jsApiList' => ['updateAppMessageShareData', 'updateTimelineShareData', 'onMenuShareAppMessage', 'onMenuShareTimeline'],
		];

		$configJson = json_encode($config, JSON_UNESCAPED_UNICODE);
		$shareJson = json_encode($share, JSON_UNESCAPED_UNICODE);

		// 雙通道方案（同時相容新版與舊版微信）：
		$html = '<script>'."\n".
			'window.__wxshareData='.$shareJson.';'."\n".
			'window.__wxshareApply=function(){'."\n".
			'if(typeof wx==="undefined"){return;}'."\n".
			'var s=window.__wxshareData;'."\n".
			's.success=function(){if(window.console){console.log("[wxshare] jweixin apply OK");}};'."\n".
			's.fail=function(e){if(window.console){console.log("[wxshare] jweixin apply FAIL", JSON.stringify(e));}};'."\n".
			'try{'."\n".
			'if(wx.updateAppMessageShareData){wx.updateAppMessageShareData(s);}'."\n".
			'if(wx.updateTimelineShareData){wx.updateTimelineShareData(s);}'."\n".
			'if(wx.onMenuShareAppMessage){wx.onMenuShareAppMessage(s);}'."\n".
			'if(wx.onMenuShareTimeline){wx.onMenuShareTimeline(s);}'."\n".
			'}catch(e){if(window.console){console.log("[wxshare] jweixin apply EXCEPTION", e&&e.message);}}'."\n".
			'};'."\n".
			'window.__wxshareStart=function(){'."\n".
			'if(typeof wx==="undefined"){if(window.console){console.log("[wxshare] wx undefined, abort");}return;}'."\n".
			'wx.error(function(res){if(window.console){console.log("[wxshare] CONFIG ERROR", JSON.stringify(res));}});'."\n".
			'wx.config('.$configJson.');'."\n".
			'wx.ready(function(){if(window.console){console.log("[wxshare] ready fired");}window.__wxshareApply();});'."\n".
			'setTimeout(window.__wxshareApply,800);'."\n".
			'setTimeout(window.__wxshareApply,1800);'."\n".
			'};'."\n".
			'window.__wxshareBridge=function(){'."\n".
			'if(typeof WeixinJSBridge==="undefined"){return;}'."\n".
			'var s=window.__wxshareData;'."\n".
			'try{'."\n".
			'WeixinJSBridge.on("menu:share:appmessage",function(){WeixinJSBridge.invoke("sendAppMessage",{title:s.title,desc:s.desc,link:s.link,img_url:s.imgUrl,img_width:"200",img_height:"200"},function(){});});'."\n".
			'WeixinJSBridge.on("menu:share:timeline",function(){WeixinJSBridge.invoke("shareTimeline",{title:s.title,desc:s.desc,link:s.link,img_url:s.imgUrl,img_width:"200",img_height:"200"},function(){});});'."\n".
			'if(window.console){console.log("[wxshare] legacy bridge handlers registered");}'."\n".
			'}catch(e){if(window.console){console.log("[wxshare] bridge EXCEPTION", e&&e.message);}}'."\n".
			'};'."\n".
			'if(typeof WeixinJSBridge!=="undefined"){window.__wxshareBridge();}else{document.addEventListener("WeixinJSBridgeReady",window.__wxshareBridge,false);}'."\n".
			'if(typeof wx!=="undefined"&&typeof wx.updateAppMessageShareData==="function"){window.__wxshareStart();}'."\n".
			'else{var __s=document.createElement("script");__s.src="https://res.wx.qq.com/open/js/jweixin-1.6.0.js";__s.onload=window.__wxshareStart;document.head.appendChild(__s);}'."\n".
			'</script>'."\n";

		return $html;
	}

}
