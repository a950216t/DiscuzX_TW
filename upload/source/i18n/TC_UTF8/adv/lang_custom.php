<?php

/**
 * [Discuz!] (C)2001-2099 Discuz! Team
 * This is NOT a freeware, use is subject to license terms
 * https://license.discuz.vip
 */

if(!defined('IN_DISCUZ')) {
	exit('Access Denied');
}

$lang =
	[
	'custom_name' => '自訂廣告',
	'custom_desc' => '通過在模板、HTML 檔案中新增廣告程式碼，可以在網站的任意頁面新增廣告。適用於懂得簡單 HTML 知識的站長。<br /><br />
		<a href="javascript:;" onclick="prompt(\'請複製(CTRL+C)以下內容並添加到模板中，添加此廣告位\', \'<!--{ad/custom_'.$_GET['customid'].'}-->\')" />內部調用</a>&nbsp;
		<a href="javascript:;" onclick="prompt(\'請複製(CTRL+C)以下內容並添加到 HTML 檔案中，添加此廣告位\', \'&lt;script type=\\\'text/javascript\\\' src=\\\''.$_G['siteurl'].'api.php?mod=ad&adid=custom_'.$_GET['customid'].'\\\'&gt;&lt;/script&gt;\')" />外部調用</a>',
	'custom_id_notfound' => '自訂廣告不存在',
	'custom_codelink' => '內部調用',
	'custom_text' => '自訂廣告',
	];

