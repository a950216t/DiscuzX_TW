<?php

/**
 * [Discuz!] (C)2001-2099 Discuz! Team
 * This is NOT a freeware, use is subject to license terms
 * https://license.discuz.vip
 */

if(!defined('IN_DISCUZ')) {
	exit('Access Denied');
}

class editorblock_underline {

	var $version = '1.0.1';
	var $name = 'name';
	var $available = 1; // 預設啟用狀態 0:不啟用 1:啟用
	var $columns = 1; //  預設是否支援多列 0:不支援 1:支援
	var $identifier = 'underline';
	var $description = 'description';
	var $filename = 'underline';
	var $copyright = '<a href="https://addon.dismall.com/developer-32563.html" target="_blank">雲諾</a>';
	var $type = '0'; // 0:資料類型 1:圖片類型 2:附件類型 3:影片類型 4:音訊類型 5:檔案類型

	function __construct() {

	}

	function getsetting() {
		global $_G;
		$settings = [];
		return $settings;
	}

	function setsetting(&$blocknew, &$parameters) {
	}

	function getParameter() {
		return <<<EOF
EOF;
	}

	/*
	 * 結構（左頂頭）：
	 * 	{
	 * 		tools_$identifier: {
	 * 			$identifier: {
	 * 				...
	 * 			}
	 * 		}
	 * 	}
	 */
	function getConfig() {
		return <<<EOF
{
   tools_underline: {
        underline: Underline,
   },
   i18n: {
	    messages: {
	        toolNames: {
	           'Underline': '底線',
	        }
	    },
   },
}
EOF;
	}

	function getI18n() {
		return <<<EOF

EOF;
	}

	function getStyle() {
		return <<<EOF
<style type="text/css">
.cdx-underline {
    text-decoration: underline;
}
</style>
EOF;

	}

	function getParser($block = []) {
		global $_G;
		return <<<EOF
EOF;
	}

}