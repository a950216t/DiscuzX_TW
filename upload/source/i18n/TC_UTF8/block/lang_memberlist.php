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
	'memberlist_uids' => '會員 UID',
	'memberlist_uids_comment' => '指定會員 UID，多個 UID 之間用「,」分割',
	'memberlist_special' => '特殊會員',
	'memberlist_special_nolimit' => '不限',
	'memberlist_special_hot' => '推薦關注',
	'memberlist_gender' => '性別',
	'memberlist_gender_nolimit' => '不限',
	'memberlist_gender_male' => '男',
	'memberlist_gender_female' => '女',
	'memberlist_residecity' => '居住城市',
	'memberlist_birthcity' => '出生城市',
	'memberlist_avatarstatus' => '過濾無頭像會員',
	'memberlist_emailstatus' => '透過 E-mail 認證',
	'memberlist_secmobilestatus' => '通過安全手機認證',
	'memberlist_verifystatus' => '已通過的認證',
	'memberlist_special_default' => '推薦好友',
	'memberlist_startrow' => '起始資料行數',
	'memberlist_startrow_comment' => '如需設定起始的資料行數，請輸入具體數值，0 為從第一行開始，以此類推',
	'memberlist_groupid' => '用戶組',
	'memberlist_groupid_comment' => '指定用戶組',
	'memberlist_items' => '顯示資料數量',
	'memberlist_items_comment' => '設定一次顯示的會員數量，請設定為大於 0 的整數',
	'memberlist_orderby' => '會員排序方式',
	'memberlist_orderby_comment' => '設定以哪一欄位或方式對會員進行排序',
	'memberlist_orderby_credits' => '按總積分倒序',
	'memberlist_orderby_extcredits' => '按指定延伸積分倒序',
	'memberlist_orderby_posts' => '按發文數倒序',
	'memberlist_orderby_blogs' => '按網誌數倒序',
	'memberlist_orderby_albums' => '按相簿數倒序',
	'memberlist_orderby_doings' => '按記錄數倒序',
	'memberlist_orderby_sharings' => '按分享數倒序',
	'memberlist_orderby_show' => '按競價排行排序',
	'memberlist_orderby_special' => '按推薦優先級排序',
	'memberlist_orderby_threads' => '按主題數倒序',
	'memberlist_orderby_digestposts' => '按精華文章數倒序',
	'memberlist_orderby_regdate' => '按註冊日期倒序',
	'memberlist_orderby_todayposts' => '按今日發文數倒序',
	'memberlist_lastpost' => '最後發表時間',
	'memberlist_lastpost_nolimit' => '不限制',
	'memberlist_lastpost_hour' => '最近 1 小時',
	'memberlist_lastpost_day' => '最近 1 天',
	'memberlist_lastpost_week' => '最近一週',
	'memberlist_lastpost_month' => '最近一月',
	'memberlist_orderby_extcreditselect' => '延伸積分',
	'memberlist_orderby_extcreditselect_comment' => '按指定延伸積分倒序排序的積分值',
	'memberlist_orderby_hours' => '按小時內發文數倒序',
	'memberlist_orderby_hours_comment' => '指定時間內發文數倒序排序的時間值',
	'memberlist_yes' => '是',
	];

