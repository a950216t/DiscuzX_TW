<?php

/**
 * [Discuz!] (C)2001-2099 Discuz! Team
 * This is NOT a freeware, use is subject to license terms
 * https://license.discuz.vip
 */

if(!defined('IN_DISCUZ')) {
	exit('Access Denied');
}

if($_GET['action'] == 'send') {

	if(!defined('IN_RESTFUL')) {
		$refererhost = parse_url($_SERVER['HTTP_REFERER']);
		$refererhost['host'] .= !empty($refererhost['port']) ? (':'.$refererhost['port']) : '';

		if($refererhost['host'] != $_SERVER['HTTP_HOST']) {
			showmessage('submit_invalid');
		}
	}

	$svctype = empty($_GET['svctype']) ? 0 : $_GET['svctype'];
	$email = empty($_GET['email']) ? $_G['member']['email'] : $_GET['email'];
	list($seccodecheck, $secqaacheck) = seccheck('card');

	if((!$seccodecheck && !$secqaacheck) || submitcheck('seccodesubmit', 0, $seccodecheck, $secqaacheck)) {
		$setting_mail = dunserialize($_G['setting']['mail']);
		$length = $setting_mail['emailcodedefaultlength'] ? $setting_mail['emailcodedefaultlength'] : 6;
		$secemailseccode = random($length, 1);

		// 驗證碼傳送前先校驗安全信箱是否正確，避免錯誤安全信箱送往簡訊網關
		if(empty($email) || !preg_match('/^[\-\.\w]+@[\.\-\w]+(\.\w+)+$/', $email)) {
			showmessage('profile_email_illegal');
		}

		// 會員 UID : $_G['uid'], 簡訊類型：驗證類簡訊，服務類型：$svctype
		// 信箱：$email, 內容：$secemailseccode, 強制傳送：false
		$result = mailcode::send($_G['uid'], 0, $svctype, $email, $secemailseccode, 0);

		// 目前步驟正常回傳 0
		// 傳送時間短於設定回傳 -1, 單信箱傳送次數風控規則不透過回傳 -2,  全域風控規則不透過回傳 -4,
		// 信箱驗證碼功能已被關閉回傳 -8, 信箱驗證碼私有異常回傳 -9
		if(is_string($result)) {
			showmessage('secemailseccode_send_failure', '', [$result]);
		} else if($result >= 0) {
			showmessage('secemailseccode_send_success', 'misc.php?mod=secemailseccode&action=send', [], ['showdialog' => 1, 'closetime' => true, 'alert' => 'right']);
		} else {
			if($result <= -1 && $result >= -9) {
				showmessage('secemailseccode_send_err_'.abs($result));
			} else {
				showmessage('secemailseccode_send_failure');
			}
		}
	} else {
		$handlekey = 'sendemailseccode';

		// 郵件驗證碼傳送前先校驗信箱是否已經填寫或格式是否正確
		if(empty($email) || !preg_match('/^[\-\.\w]+@[\.\-\w]+(\.\w+)+$/', $email)) {
			showmessage('profile_email_illegal');
		}

		include template('common/secemailseccode');
	}

}