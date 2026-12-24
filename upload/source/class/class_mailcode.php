<?php

/**
 * [Discuz!] (C)2001-2099 Discuz! Team
 * This is NOT a freeware, use is subject to license terms
 * https://license.discuz.vip
 */

if(!defined('IN_DISCUZ')) {
	exit('Access Denied');
}


class mailcode {

	// DISCUZ_CLASS_EMAIL_TYPE 表示寬泛業務類型，以便區分是否需要驗證
	// 驗證類為 0 , 通知類為 1
	const DISCUZ_CLASS_EMAIL_TYPE_SECCODE = 0;
	const DISCUZ_CLASS_EMAIL_TYPE_MESSAGE = 1;

	// DISCUZ_CLASS_EMAIL_SRVTYPE 表示特定業務類型，以便快速查詢對應業務
	// 系統級郵件驗證業務為 1, 系統級訊息通知業務為 2
	// 第三方業務可設定為 0 或不低於 10000 的整數
	const DISCUZ_CLASS_EMAIL_SRVTYPE_OTHERSRV = 0;
	const DISCUZ_CLASS_EMAIL_SRVTYPE_SECCHECK = 1;
	const DISCUZ_CLASS_EMAIL_SRVTYPE_NEWSLETT = 2;

	// DISCUZ_CLASS_EMAIL_ERROR 表示信箱驗證碼傳送中的錯誤資訊
	// 目前步驟正常回傳 0
	// 傳送時間短於設定回傳 -1, 單信箱傳送次數風控規則不透過回傳 -2,  全域風控規則不透過回傳 -4,
	// 信箱驗證碼功能已被關閉回傳 -8, 信箱驗證碼私有異常回傳 -9
	const DISCUZ_CLASS_EMAIL_ERROR_NOWNOERR = 0;
	const DISCUZ_CLASS_EMAIL_ERROR_TIMELESS = -1;
	const DISCUZ_CLASS_EMAIL_ERROR_NUMLIMIT = -2;
	const DISCUZ_CLASS_EMAIL_ERROR_GLBLIMIT = -4;
	const DISCUZ_CLASS_EMAIL_ERROR_EMAILDISAB = -8;
	const DISCUZ_CLASS_EMAIL_ERROR_EMAILGWERR = -9;

	// DISCUZ_CLASS_EMAIL_VERIFY 代表信箱驗證碼驗證結果
	// 未透過校驗為 0, 透過校驗為 1, 驗證碼驗證超過有效驗證次數則失效為 -1
	const DISCUZ_CLASS_EMAIL_VERIFY_FAIL = 0;
	const DISCUZ_CLASS_EMAIL_VERIFY_PASS = 1;
	const DISCUZ_CLASS_EMAIL_VERIFY_INVALID = -1;

	// DISCUZ_CLASS_EMAIL_SEND 代表信箱驗證碼傳送結果
	// 未傳送成功為 0, 傳送成功為 1
	const DISCUZ_CLASS_EMAIL_SEND_FAIL = 0;
	const DISCUZ_CLASS_EMAIL_SEND_SUCCESS = 1;

	// 校驗會員取得到的驗證碼是否正確
	public static function verify($uid, $svctype, $email, $seccode, $updateverify = 1) {
		$setting_mail = dunserialize(getglobal('setting/mail'));
		// 限制時間區間，預設 86400 秒
		$emailtimelimit = $setting_mail['emailtimelimit'];
		$emailtimelimit = $emailtimelimit > 0 ? $emailtimelimit : 86400;
		$emailverifylimit = $setting_mail['emailverifylimit'];
		$emailverifylimit = $emailverifylimit > 0 ? $emailverifylimit : 5;
		$lastsend = table_common_emaillog::t()->get_lastemail_by_uese($uid, 0, $svctype, $email);
		$result = self::DISCUZ_CLASS_EMAIL_VERIFY_FAIL;
		if($seccode == $lastsend['content'] && $lastsend['verify'] < $emailverifylimit && time() - $lastsend['dateline'] < $emailtimelimit) {
			$result = self::DISCUZ_CLASS_EMAIL_VERIFY_PASS;
		}
		if($lastsend['verify'] >= $emailverifylimit) {
			$result = self::DISCUZ_CLASS_EMAIL_VERIFY_INVALID;
		}
		if($updateverify && $result != self::DISCUZ_CLASS_EMAIL_VERIFY_INVALID) {
			table_common_emaillog::t()->update($lastsend['logid'], ['verify' => $lastsend['verify'] + 1]);
		}
		return $result;
	}

	public static function send($uid, $emailtype, $svctype, $email, $content, $force) {
		// 取得會員基础資訊
		$time = time();
		$ip = getglobal('clientip');
		$port = getglobal('remoteport');

		// 判斷信箱驗證碼功能是否開啟、會員是否允許傳送信箱驗證碼
		$check = self::check($uid, $email, $time, $ip, $port, $force);
		if($check < 0) {
			self::log($emailtype, $svctype, $check, $uid, $email, $time, $ip, $port, $content);
			return $check;
		}

		// 載入郵件服務進行傳送
		$output = self::output($uid, $emailtype, $svctype, $email, $content);
		$status = $output ? 0 : 1;
		self::log($emailtype, $svctype, $status, $uid, $email, $time, $ip, $port, $content);
		return $output;
	}

	protected static function check($uid, $email, $time, $ip, $port, $force) {
		$setting_mail = dunserialize(getglobal('setting/mail'));
		// $ip 和 $port 是為後續可能新增的基於 IP 位址的風控所做的預留
		// 具體是否實作需要看上線之後的具體情況
		if(!$setting_mail['emailcodestatus']) {
			return self::DISCUZ_CLASS_EMAIL_ERROR_EMAILDISAB;
		}

		if(!$force) {
			// 限制時間區間，預設 86400 秒
			$emailtimelimit = $setting_mail['emailtimelimit'];
			$emailtimelimit = $emailtimelimit > 0 ? $emailtimelimit : 86400;
			// 單會員/單信箱驗證碼限制時間區間內總量，預設 5 條
			$emailnumlimit = $setting_mail['emailnumlimit'];
			$emailnumlimit = $emailnumlimit > 0 ? $emailnumlimit : 5;
			// 單會員/單信箱驗證碼時間間隔，預設 300 秒
			$emailinterval = $setting_mail['emailinterval'];
			$emailinterval = $emailinterval > 0 ? $emailinterval : 300;
			// 全域信箱驗證碼限制時間區間內總量，預設 1000 條
			$emailglblimit = $setting_mail['emailglblimit'];
			$emailglblimit = $emailglblimit > 0 ? $emailglblimit : 1000;

			// 單信箱/單會員風控規則
			$ut = table_common_emaillog::t()->get_email_by_ut($uid, $emailtimelimit);
			$et = table_common_emaillog::t()->get_email_by_et($email, $emailtimelimit);
			if($time - $ut[0]['dateline'] < $emailinterval || $time - $et[0]['dateline'] < $emailinterval) {
				return self::DISCUZ_CLASS_EMAIL_ERROR_TIMELESS;
			}
			if(count($ut) > $emailnumlimit || count($et) > $emailnumlimit) {
				return self::DISCUZ_CLASS_EMAIL_ERROR_NUMLIMIT;
			}

			// 全域風控規則
			$globalsend = table_common_emaillog::t()->count_email_by_time($emailtimelimit);
			if($globalsend > $emailglblimit) {
				return self::DISCUZ_CLASS_EMAIL_ERROR_GLBLIMIT;
			}
		}

		return self::DISCUZ_CLASS_EMAIL_ERROR_NOWNOERR;
	}


	protected static function output($uid, $emailtype, $svctype, $email, $content) {
		global $_G;
		$setting_mail = dunserialize(getglobal('setting/mail'));
		// 單會員/單信箱驗證碼時間間隔，預設 300 秒
		$emailinterval = $setting_mail['emailinterval'];
		$emailinterval = $emailinterval > 0 ? $emailinterval : 300;
		$email_seccode_subject = [
			'tpl' => 'email_seccode_verify',
			'var' => [
				'seccode' => $content,
				'emailinterval' => intval($emailinterval / 60),
				'siteurl' => $_G['siteurl'],
				'bbname' => $_G['setting']['bbname'],
			]
		];

		if(!function_exists('sendmail')) {
			include libfile('function/mail');
		}
		if(!sendmail($email, $email_seccode_subject)) {
			runlog('sendmail', "E-MAIL SECCODE SEND : {$email} sendmail failed.");
			return self::DISCUZ_CLASS_EMAIL_SEND_FAIL;
		}
		return self::DISCUZ_CLASS_EMAIL_SEND_SUCCESS;
	}

	protected static function log($emailtype, $svctype, $status, $uid, $email, $time, $ip, $port, $content = '') {
		return table_common_emaillog::t()->insert(['emailtype' => $emailtype, 'svctype' => $svctype, 'status' => $status, 'uid' => $uid, 'email' => $email, 'dateline' => $time, 'ip' => $ip, 'port' => $port, 'content' => $content]);
	}

}