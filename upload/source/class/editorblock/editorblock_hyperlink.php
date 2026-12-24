<?php

/**
 * [Discuz!] (C)2001-2099 Discuz! Team
 * This is NOT a freeware, use is subject to license terms
 * https://license.discuz.vip
 */

if(!defined('IN_DISCUZ')) {
	exit('Access Denied');
}

class editorblock_hyperlink {

	var $version = '1.1.1';
	var $name = 'name';
	var $available = 1; // 預設啟用狀態 0:不啟用 1:啟用
	var $columns = 0; //  預設是否支援多列 0:不支援 1:支援
	var $identifier = 'hyperlink';
	var $description = 'description';
	var $filename = 'hyperlink';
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
	 * 		hyperlinks_$identifier: {
	 * 			$identifier: {
	 * 				...
	 * 			}
	 * 		}
	 * 	}
	 */
	function getConfig() {
		return <<<EOF
{
   tools_hyperlink: {
        hyperlink: {
		  class: Hyperlink,
		  config: {
			shortcut: 'CMD+L',
			target: '_blank',
			rel: 'nofollow',
			availableTargets: ['_blank', '_self', '_parent', '_top'],
			availableRels: ['alternate', 'author', 'bookmark', 'external', 'help', 'license', 'next', 'nofollow', 'noreferrer', 'noopener', 'prev', 'search', 'tag'],
			validate: false,
		  }
		},
		link: function() {}
   }
}
EOF;
	}

	function getI18n() {
		return <<<EOF

EOF;
	}

	function getStyle() {
		return <<<EOF
EOF;

	}

	function getParser($block = []) {
		global $_G;
		return <<<EOF
EOF;
	}

}