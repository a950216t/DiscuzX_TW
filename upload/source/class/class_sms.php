<?php

/**
 * [Discuz!] (C)2001-2099 Discuz! Team
 * This is NOT a freeware, use is subject to license terms
 * https://license.discuz.vip
 */

if(!defined('IN_DISCUZ')) {
	exit('Access Denied');
}


class sms {

	// DISCUZ_CLASS_SMS_TYPE 表示寬泛業務類型，以便區分是否需要驗證
	// 驗證類簡訊為 0 , 通知類簡訊為 1
	const DISCUZ_CLASS_SMS_TYPE_SECCODE = 0;
	const DISCUZ_CLASS_SMS_TYPE_MESSAGE = 1;

	// DISCUZ_CLASS_SMS_SRVTYPE 表示特定業務類型，以便快速查詢對應業務
	// 系統級手機號碼碼驗證業務為 1, 系統級短訊息通知業務為 2
	// 第三方業務可設定為 0 或不低於 10000 的整數
	const DISCUZ_CLASS_SMS_SRVTYPE_OTHERSRV = 0;
	const DISCUZ_CLASS_SMS_SRVTYPE_SECCHECK = 1;
	const DISCUZ_CLASS_SMS_SRVTYPE_NEWSLETT = 2;

	// DISCUZ_CLASS_SMS_ERROR 表示簡訊傳送中的錯誤資訊
	// 目前步驟正常回傳 0
	// 傳送時間短於設定回傳 -1, 單號碼傳送次數風控規則不透過回傳 -2, 萬號段風控規則不透過回傳 -3, 全域風控規則不透過回傳 -4, 無可用網關回傳 -5, 網關介面檔案不存在回傳 -6,
	// 網關介面類別不存在回傳 -7, 簡訊功能已被關閉回傳 -8, 簡訊網關私有異常回傳 -9
	const DISCUZ_CLASS_SMS_ERROR_NOWNOERR = 0;
	const DISCUZ_CLASS_SMS_ERROR_TIMELESS = -1;
	const DISCUZ_CLASS_SMS_ERROR_NUMLIMIT = -2;
	const DISCUZ_CLASS_SMS_ERROR_MILLIMIT = -3;
	const DISCUZ_CLASS_SMS_ERROR_GLBLIMIT = -4;
	const DISCUZ_CLASS_SMS_ERROR_CTFSMSGW = -5;
	const DISCUZ_CLASS_SMS_ERROR_CTFGWNME = -6;
	const DISCUZ_CLASS_SMS_ERROR_CTFGWCLS = -7;
	const DISCUZ_CLASS_SMS_ERROR_SMSDISAB = -8;
	const DISCUZ_CLASS_SMS_ERROR_SMSGWERR = -9;

	// DISCUZ_CLASS_SMS_VERIFY 代表簡訊驗證結果
	// 未透過校驗為 0, 透過校驗為 1, 驗證碼驗證超過有效驗證次數則失效為 -1
	const DISCUZ_CLASS_SMS_VERIFY_FAIL = 0;
	const DISCUZ_CLASS_SMS_VERIFY_PASS = 1;
	const DISCUZ_CLASS_SMS_VERIFY_INVALID = -1;

	// DISCUZ_CLASS_SMSGW_GWTYPE 代表網關類型
	// 訊息簡訊為 0 , 模板簡訊為 1
	const DISCUZ_CLASS_SMSGW_GWTYPE_MSG = 0;
	const DISCUZ_CLASS_SMSGW_GWTYPE_TPL = 1;

	// 校驗會員取得到的驗證碼是否正確
	public static function verify($uid, $svctype, $secmobicc, $secmobile, $seccode, $updateverify = 1) {
		// 限制時間區間，預設 86400 秒
		$smstimelimit = getglobal('setting/smstimelimit');
		$smstimelimit = $smstimelimit > 0 ? $smstimelimit : 86400;
		$smsverifylimit = getglobal('setting/smsverifylimit');
		$smsverifylimit = $smsverifylimit > 0 ? $smsverifylimit : 5;
		$lastsend = table_common_smslog::t()->get_lastsms_by_uumm($uid, $svctype, $secmobicc, $secmobile);
		$result = self::DISCUZ_CLASS_SMS_VERIFY_FAIL;
		if(empty($lastsend)) {
			return $result;
		}
		// 按字串嚴格比較，避免數字字串按數值比較（如 0123 與 123）
		if((string)$seccode !== '' && hash_equals((string)$lastsend['content'], (string)$seccode) && $lastsend['verify'] < $smsverifylimit && time() - $lastsend['dateline'] < $smstimelimit) {
			$result = self::DISCUZ_CLASS_SMS_VERIFY_PASS;
		}
		if($lastsend['verify'] >= $smsverifylimit) {
			$result = self::DISCUZ_CLASS_SMS_VERIFY_INVALID;
		}
		if($updateverify && $result != self::DISCUZ_CLASS_SMS_VERIFY_INVALID) {
			table_common_smslog::t()->update($lastsend['smslogid'], ['verify' => $lastsend['verify'] + 1]);
		}
		return $result;
	}

	public static function send($uid, $smstype, $svctype, $secmobicc, $secmobile, $content, $force) {
		// 取得會員基础資訊
		$time = time();
		$ip = getglobal('clientip');
		$port = getglobal('remoteport');

		// 判斷簡訊功能是否開啟、會員是否允許傳送簡訊
		$check = self::check($uid, $secmobicc, $secmobile, $time, $ip, $port, $force);
		if($check < 0) {
			self::log($smstype, $svctype, 0, $check, $uid, $secmobicc, $secmobile, $time, $ip, $port, $content);
			return $check;
		}

		// 取得對應的簡訊網關
		$smsgw = self::smsgw($smstype, $secmobicc);
		if($smsgw < 0) {
			self::log($smstype, $svctype, 0, $smsgw, $uid, $secmobicc, $secmobile, $time, $ip, $port, $content);
			return $smsgw;
		}

		// 載入網關檔案進行傳送
		$output = self::output($smsgw, $uid, $smstype, $svctype, $secmobicc, $secmobile, $content);
		self::log($smstype, $svctype, 0, $output, $uid, $secmobicc, $secmobile, $time, $ip, $port, $content);
		return $output;
	}

	protected static function check($uid, $secmobicc, $secmobile, $time, $ip, $port, $force) {
		// $ip 和 $port 是為後續可能新增的基於 IP 位址的風控所做的預留
		// 具體是否實作需要看上線之後的具體情況
		if(!getglobal('setting/smsstatus')) {
			return self::DISCUZ_CLASS_SMS_ERROR_SMSDISAB;
		}

		if(!$force) {
			// 限制時間區間，預設 86400 秒
			$smstimelimit = getglobal('setting/smstimelimit');
			$smstimelimit = $smstimelimit > 0 ? $smstimelimit : 86400;
			// 單會員/單號碼簡訊限制時間區間內總量，預設 5 條
			$smsnumlimit = getglobal('setting/smsnumlimit');
			$smsnumlimit = $smsnumlimit > 0 ? $smsnumlimit : 5;
			// 單會員/單號碼簡訊時間間隔，預設 300 秒
			$smsinterval = getglobal('setting/smsinterval');
			$smsinterval = $smsinterval > 0 ? $smsinterval : 300;
			// 萬號段簡訊限制時間區間內總量，預設 20 條
			$smsmillimit = getglobal('setting/smsmillimit');
			$smsmillimit = $smsmillimit > 0 ? $smsmillimit : 20;
			// 全域簡訊限制時間區間內總量，預設 1000 條
			$smsglblimit = getglobal('setting/smsglblimit');
			$smsglblimit = $smsglblimit > 0 ? $smsglblimit : 1000;

			// 單號碼/單會員風控規則
			$ut = table_common_smslog::t()->get_sms_by_ut($uid, $smstimelimit);
			$mmt = table_common_smslog::t()->get_sms_by_mmt($secmobicc, $secmobile, $smstimelimit);
			// 查詢結果無序，需取時間視窗內最近一次傳送時間
			$utlast = $ut ? max(array_column($ut, 'dateline')) : 0;
			$mmtlast = $mmt ? max(array_column($mmt, 'dateline')) : 0;
			if($time - $utlast < $smsinterval || $time - $mmtlast < $smsinterval) {
				return self::DISCUZ_CLASS_SMS_ERROR_TIMELESS;
			}
			if(count($ut) > $smsnumlimit || count($mmt) > $smsnumlimit) {
				return self::DISCUZ_CLASS_SMS_ERROR_NUMLIMIT;
			}

			// 萬號段風控規則
			$lastmilion = table_common_smslog::t()->count_sms_by_milions_mmt($secmobicc, $secmobile, $smstimelimit);
			if($lastmilion > $smsmillimit) {
				return self::DISCUZ_CLASS_SMS_ERROR_MILLIMIT;
			}

			// 全域風控規則
			$globalsend = table_common_smslog::t()->count_sms_by_time($smstimelimit);
			if($globalsend > $smsglblimit) {
				return self::DISCUZ_CLASS_SMS_ERROR_GLBLIMIT;
			}
		}

		return self::DISCUZ_CLASS_SMS_ERROR_NOWNOERR;
	}

	protected static function smsgw($smstype, $secmobicc) {
		$smsgwlist = table_common_smsgw::t()->fetch_all_gw_avaliable();
		foreach($smsgwlist as $key => $value) {
			if(in_array($secmobicc, explode(',', $value['sendrule']))) {
				if($smstype == self::DISCUZ_CLASS_SMS_TYPE_MESSAGE && $value['type'] == self::DISCUZ_CLASS_SMSGW_GWTYPE_TPL) {
					continue;
				}
				$smsgw = $value;
			}
		}

		return $smsgw ?? self::DISCUZ_CLASS_SMS_ERROR_CTFSMSGW;

	}

	protected static function output($smsgw, $uid, $smstype, $svctype, $secmobicc, $secmobile, $content) {
		global $_G;
		$efile = explode(':', $smsgw['class']);
		if(is_array($efile) && count($efile) > 1) {
			$smsgwfile = in_array($efile[0], $_G['setting']['plugins']['available']) ? DISCUZ_PLUGIN($efile[0]).'/smsgw/smsgw_'.$efile[1].'.php' : '';
		} else {
			$smsgwfile = DISCUZ_ROOT.'./source/class/smsgw/smsgw_'.$smsgw['class'].'.php';
		}

		if($smsgwfile) {
			include($smsgwfile);
			$classname = 'smsgw_'.((is_array($efile) && count($efile) > 1) ? $efile[1] : $smsgw['class']);
			if(class_exists($classname)) {
				$class = new $classname();
				$class->parameters = dunserialize($smsgw['parameters']);
				$result = $class->send($uid, $smstype, $svctype, $secmobicc, $secmobile, ['content' => $content]);
			} else {
				$result = self::DISCUZ_CLASS_SMS_ERROR_CTFGWCLS;
			}
		} else {
			$result = self::DISCUZ_CLASS_SMS_ERROR_CTFGWNME;
		}

		if($result < 0 && ($result == self::DISCUZ_CLASS_SMS_ERROR_CTFGWCLS || $result == self::DISCUZ_CLASS_SMS_ERROR_CTFGWNME)) {
			$data = ['available' => '0'];
			table_common_smsgw::t()->update($smsgw['smsgwid'], $data);
		}

		return $result;
	}

	protected static function log($smstype, $svctype, $smsgw, $status, $uid, $secmobicc, $secmobile, $time, $ip, $port, $content = '') {
		return table_common_smslog::t()->insert(['smstype' => $smstype, 'svctype' => $svctype, 'smsgw' => $smsgw, 'status' => $status, 'uid' => $uid, 'secmobicc' => $secmobicc, 'secmobile' => $secmobile, 'dateline' => $time, 'ip' => $ip, 'port' => $port, 'content' => $content]);
	}

}