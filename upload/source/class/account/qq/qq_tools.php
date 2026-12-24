<?php

/**
 * [Discuz!] (C)2001-2099 Discuz! Team
 * This is NOT a freeware, use is subject to license terms
 * https://license.discuz.vip
 */

if(!defined('IN_DISCUZ')) {
	exit('Access Denied');
}

/**
 * qq
 * 工具類別
 */
class qq_tools {

	const tokenKey = 'qqToken';

	function __construct($argument = FALSE) {

	}

	/**
	 * 發起 http 請求
	 * @param $url 請求的 URL
	 * @param $parameters 請求的參數
	 * @param $method 請求的方法，只能是 get 或 post
	 */
	public function httpRequest($url, $parameters = [], $method = 'get', $postData = [], $headerData = '') {
		$method = strtolower($method);
		return match ($method) {
			'get' => $this->httpGetRequest($url, $parameters, $headerData),
			'post' => $this->httpPostRequest($url, $parameters, $postData, $headerData),
			default => FALSE,
		};
	}

	/**
	 * 發起 httpGET 請求
	 * @param $url 請求的 URL
	 * @param $parameters 請求的參數，以陣列形式傳遞
	 */
	private function httpGetRequest($url, $parameters = NULL) {
		if(empty($url)) {
			return FALSE;
		}
		// 將請求參數追加在 url 後面
		if(!empty($parameters) && is_array($parameters) && count($parameters)) {
			$is_first = TRUE;
			foreach($parameters as $key => $value) {
				if($is_first) {
					$url .= '?'.$key.'='.urlencode($value);
					$is_first = FALSE;
				} else {
					$url .= '&'.$key.'='.urlencode($value);
				}
			}
		}

		//初始化 CURL
		$ch = curl_init();
		// 設定要請求的 URL
		curl_setopt($ch, CURLOPT_URL, $url);
		// 設定不顯示頭部資訊
		curl_setopt($ch, CURLOPT_HEADER, FALSE);
		// 將 curl_exec() 取得的資訊以檔案流的形式回傳，而不是直接輸出。
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
		// 設定本機不檢測 SSL 憑證
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE);
		// 執行請求動作，並取得結果
		$result = curl_exec($ch);
		if($error = curl_error($ch)) {
			die($error);
		}

		return json_decode($result, TRUE);
	}

	/**
	 * 發起 httpPOST 請求
	 * @param $url 請求的 URL
	 * @param $parameters 請求的參數，以陣列形式傳遞
	 */
	private function httpPostRequest($url, $parameters = [], $postData = [], $headerData = []) {
		if(empty($url)) {
			return FALSE;
		}
		// 將請求參數追加在 url 後面
		if(!empty($parameters) && is_array($parameters) && count($parameters)) {
			$is_first = TRUE;
			foreach($parameters as $key => $value) {
				if($is_first) {
					$url .= '?'.$key.'='.urlencode($value);
					$is_first = FALSE;
				} else {
					$url .= '&'.$key.'='.urlencode($value);
				}
			}
		}

		// 初始化 CURL
		$ch = curl_init();
		// 設定要請求的 URL
		curl_setopt($ch, CURLOPT_URL, $url);
		// 設定不顯示頭部資訊
		curl_setopt($ch, CURLOPT_HEADER, FALSE);
		// 設定不將請求結果直接輸出在標準輸出裡，而是回傳
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
		// 設定本機不檢測 SSL 憑證
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE);
		//設定 post 方式送出
		curl_setopt($ch, CURLOPT_POST, TRUE);
		// 設定請求參數
		if(!empty($postData)) {
			curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
		}
		if($headerData) {
			curl_setopt($ch, CURLOPT_HTTPHEADER, $headerData);
		}

		// 執行請求動作，並取得結果
		$result = curl_exec($ch);
		if($error = curl_error($ch)) {
			die($error);
		}

		return json_decode($result, TRUE);
	}

	/**
	 * 使用 POST 請求上傳檔案
	 */
	public function uploadFileByPost($url, $data) {
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE);
		curl_setopt($ch, CURLOPT_POST, TRUE);
		curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
		$result = curl_exec($ch);
		if($error = curl_error($ch)) {
			die($error);
		}

		return json_decode($result, TRUE);
	}

	/**
	 * 用 CURL 發起一個 HTTP 請求
	 * @param $url 瀏覽的 URL
	 * @param $post post 資料（不填則為 GET）
	 * @param $cookie 送出的$cookies
	 * @param $returnCookie 是否回傳$cookies
	 */
	public function curlRequest($url, $post = '', $cookie = '', $returnCookie = 0) {
		$curl = curl_init();
		curl_setopt($curl, CURLOPT_URL, $url);
		curl_setopt($curl, CURLOPT_USERAGENT, 'Mozilla/5.0 (compatible; MSIE 10.0; Windows NT 6.1; Trident/6.0)');
		curl_setopt($curl, CURLOPT_FOLLOWLOCATION, 1);
		curl_setopt($curl, CURLOPT_AUTOREFERER, 1);
		curl_setopt($curl, CURLOPT_REFERER, 'http://XXX');
		if($post) {
			curl_setopt($curl, CURLOPT_POST, 1);
			curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($post));
		}
		if($cookie) {
			curl_setopt($curl, CURLOPT_COOKIE, $cookie);
		}
		curl_setopt($curl, CURLOPT_HEADER, $returnCookie);
		curl_setopt($curl, CURLOPT_TIMEOUT, 10);
		curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
		curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, FALSE);
		$data = curl_exec($curl);
		if(curl_errno($curl)) {
			return curl_error($curl);
		}
		if($returnCookie) {
			list($header, $body) = explode("\r\n\r\n", $data, 2);
			preg_match_all('/Set\-Cookie:([^;]*);/', $header, $matches);
			$info['cookie'] = substr($matches[1][0], 1);
			$info['content'] = $body;
			return $info;
		} else {
			return $data;
		}
	}

	/**
	 * 儲存從網路上取得到的 AccessToken
	 * @param $corpid 企業 ID
	 * @param $corpsecret 管理組的憑證金鑰
	 * @param $token 從網路上取得到的 AccessToken
	 */
	public function saveAccessToken($corpid, $corpsecret, $token) {
		if(empty($corpid) || empty($corpsecret) || empty($token)) {
			return FALSE;
		}

		$result = memory('get', self::tokenKey.$corpid);

		$result = json_decode($result, TRUE);
		$key = $corpid.$corpsecret;
		$result[$key] = [$token, time()];
		if(memory('set', self::tokenKey.$corpid, json_encode($result))) {
			return TRUE;
		} else {
			return FALSE;
		}
	}

	/**
	 * 儲存從網路上取得到的 AccessToken
	 * @param $corpid 企業 ID
	 * @param $corpsecret 管理組的憑證金鑰
	 * @return 目前企業 ID 和管理組的憑證金鑰對應的 AccessToken，沒有則回傳 false
	 */
	public function getAccessToken($corpid, $corpsecret) {
		if(empty($corpid) || empty($corpsecret)) {
			return FALSE;
		}

		$result = memory('get', self::tokenKey.$corpid);
		if(empty($result)) {
			return FALSE;
		}

		$result = json_decode($result, TRUE);
		$key = $corpid.$corpsecret;
		if(isset($result[$key])) {
			if(time() - 7200 > $result[$key][1]) {
				// token 已逾時
				return FALSE;
			} else {
				// token 未逾時
				return $result[$key][0];
			}
		} else {
			return FALSE;
		}
	}

	/**
	 * 對內容進行 json 編碼，並且保持漢字不會被編碼
	 * @param $value 被編碼的物件
	 * @return 編碼結果字串
	 */
	public function json_encode_ex($value) {
		return json_encode($value, JSON_UNESCAPED_UNICODE);
	}

}

