<?php

/**
 * [Discuz!] (C)2001-2099 Discuz! Team
 * This is NOT a freeware, use is subject to license terms
 * https://license.discuz.vip
 */

if(!defined('IN_DISCUZ') || !defined('IN_ADMINCP')) {
	exit('Access Denied');
}

if(submitcheck('smsgwsubmit')) {
	// 是否開啟 SMS
	$smsstatus = (int)$_GET['smsstatusnew'];
	// 預設國際電話區號，預設 86
	$smsdefaultcc = (int)$_GET['smsdefaultccnew'];
	$smsdefaultcc = $smsdefaultcc > 0 ? $smsdefaultcc : 86;
	// 支援的國際區號，每行一項
	$smssupportedcc = $_GET['smssupportedccnew'];
	// 預設簡訊驗證碼長度，預設 4
	$smsdefaultlength = (int)$_GET['smsdefaultlengthnew'];
	$smsdefaultlength = $smsdefaultlength > 0 ? $smsdefaultlength : 4;
	// 限制時間區間，預設 86400 秒
	$smstimelimit = (int)$_GET['smstimelimitnew'];
	$smstimelimit = $smstimelimit > 0 ? $smstimelimit : 86400;
	// 單會員/單號碼簡訊限制時間區間內總量，預設 5 條
	$smsnumlimit = (int)$_GET['smsnumlimitnew'];
	$smsnumlimit = $smsnumlimit > 0 ? $smsnumlimit : 5;
	// 單會員/單號碼簡訊時間間隔，預設 300 秒
	$smsinterval = (int)$_GET['smsintervalnew'];
	$smsinterval = $smsinterval > 0 ? $smsinterval : 300;
	// 萬號段簡訊限制時間區間內總量，預設 20 條
	$smsmillimit = (int)$_GET['smsmillimitnew'];
	$smsmillimit = $smsmillimit > 0 ? $smsmillimit : 20;
	// 全域簡訊限制時間區間內總量，預設 1000 條
	$smsglblimit = (int)$_GET['smsglblimitnew'];
	$smsglblimit = $smsglblimit > 0 ? $smsglblimit : 1000;
	// 簡訊驗證碼有效驗證次數，預設 5 次
	$smsverifylimit = (int)$_GET['smsverifylimitnew'];
	$smsverifylimit = $smsverifylimit > 0 ? $smsverifylimit : 5;
	// 手機號碼段黑名單，英文逗號分隔
	$smsmobileblacklist = $_GET['smsmobileblacklist'];
	// 手機號碼段黑名單，英文逗號分隔
	$smsmobilesegmentblacklist = $_GET['smsmobilesegmentblacklist'];
	// 手機號碼段白名單，英文逗號分隔
	$smsmobilesegmentwhitelist = $_GET['smsmobilesegmentwhitelist'];

	table_common_setting::t()->update_setting('smsstatus', $smsstatus);
	table_common_setting::t()->update_setting('smsdefaultcc', $smsdefaultcc);
	table_common_setting::t()->update_setting('smssupportedcc', $smssupportedcc);
	table_common_setting::t()->update_setting('smsdefaultlength', $smsdefaultlength);
	table_common_setting::t()->update_setting('smstimelimit', $smstimelimit);
	table_common_setting::t()->update_setting('smsnumlimit', $smsnumlimit);
	table_common_setting::t()->update_setting('smsinterval', $smsinterval);
	table_common_setting::t()->update_setting('smsmillimit', $smsmillimit);
	table_common_setting::t()->update_setting('smsglblimit', $smsglblimit);
	table_common_setting::t()->update_setting('smsverifylimit', $smsverifylimit);
	table_common_setting::t()->update_setting('smsmobileblacklist', $smsmobileblacklist);
	table_common_setting::t()->update_setting('smsmobilesegmentblacklist', $smsmobilesegmentblacklist);
	C::t('common_setting')->update_setting('smsmobilesegmentwhitelist', $smsmobilesegmentwhitelist);

	updatecache('setting');

	cpmsg('setting_update_succeed', 'action=smsgw&operation=setting', 'succeed');
} else {
	shownav('extended', 'smsgw_admin');
	showsubmenu('smsgw_admin', [
		['smsgw_admin_setting', 'smsgw&operation=setting', 1],
		['smsgw_admin_list', 'smsgw&operation=list', 0],
		['smsgw_admin_test', 'smsgw&operation=test', 0]
	]);
	// 是否開啟 SMS
	$smsstatus = table_common_setting::t()->fetch_setting('smsstatus');
	// 預設國際區號，預設 86
	$smsdefaultcc = table_common_setting::t()->fetch_setting('smsdefaultcc');
	// 支援的國際區號，每行一項
	$smssupportedcc = table_common_setting::t()->fetch_setting('smssupportedcc');
	// 預設簡訊驗證碼長度，預設 4
	$smsdefaultlength = table_common_setting::t()->fetch_setting('smsdefaultlength');
	// 限制時間區間，預設 86400 秒
	$smstimelimit = table_common_setting::t()->fetch_setting('smstimelimit');
	// 單會員/單號碼簡訊限制時間區間內總量，預設 5 條
	$smsnumlimit = table_common_setting::t()->fetch_setting('smsnumlimit');
	// 單會員/單號碼簡訊時間間隔，預設 300 秒
	$smsinterval = table_common_setting::t()->fetch_setting('smsinterval');
	// 萬號段簡訊限制時間區間內總量，預設 20 條
	$smsmillimit = table_common_setting::t()->fetch_setting('smsmillimit');
	// 全域簡訊限制時間區間內總量，預設 1000 條
	$smsglblimit = table_common_setting::t()->fetch_setting('smsglblimit');
	// 簡訊驗證碼有效驗證次數，預設 5 次
	$smsverifylimit = table_common_setting::t()->fetch_setting('smsverifylimit');
	// 手機號碼黑名單
	$smsmobileblacklist = table_common_setting::t()->fetch_setting('smsmobileblacklist');
	// 手機號碼段黑名單
	$smsmobilesegmentblacklist = table_common_setting::t()->fetch_setting('smsmobilesegmentblacklist');
	// 手機號碼段白名單
	$smsmobilesegmentwhitelist = C::t('common_setting')->fetch_setting('smsmobilesegmentwhitelist');

	showformheader("smsgw&operation=$operation");
	showtableheader();
	showsetting('smsgw_setting_smsstatus', 'smsstatusnew', $smsstatus, 'radio', 0, 1);
	showsetting('smsgw_setting_smsdefaultcc', 'smsdefaultccnew', $smsdefaultcc, 'text');
	showsetting('smsgw_setting_smssupportedcc', 'smssupportedccnew', $smssupportedcc, 'textarea');
	showsetting('smsgw_setting_smsdefaultlength', 'smsdefaultlengthnew', $smsdefaultlength, 'text');
	showsetting('smsgw_setting_smstimelimit', 'smstimelimitnew', $smstimelimit, 'text');
	showsetting('smsgw_setting_smsnumlimit', 'smsnumlimitnew', $smsnumlimit, 'text');
	showsetting('smsgw_setting_smsinterval', 'smsintervalnew', $smsinterval, 'text');
	showsetting('smsgw_setting_smsmillimit', 'smsmillimitnew', $smsmillimit, 'text');
	showsetting('smsgw_setting_smsglblimit', 'smsglblimitnew', $smsglblimit, 'text');
	showsetting('smsgw_setting_smsverifylimit', 'smsverifylimitnew', $smsverifylimit, 'text');
	showsetting('smsgw_setting_smsmobileblacklist', 'smsmobileblacklist', $smsmobileblacklist, 'textarea');
	showsetting('smsgw_setting_smsmobilesegmentblacklist', 'smsmobilesegmentblacklist', $smsmobilesegmentblacklist, 'textarea');
	showsetting('smsgw_setting_smsmobilesegmentwhitelist', 'smsmobilesegmentwhitelist', $smsmobilesegmentwhitelist, 'textarea');
	showtagfooter('tbody');
	showsubmit('smsgwsubmit');
	showtablefooter();
	showformfooter();
}
	