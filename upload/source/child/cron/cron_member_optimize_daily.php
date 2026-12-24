<?php

/**
 * [Discuz!] (C)2001-2099 Discuz! Team
 * This is NOT a freeware, use is subject to license terms
 * https://license.discuz.vip
 */

if(!defined('IN_DISCUZ')) {
	exit('Access Denied');
}

// 會員分表操作前先判定會員分表是否開啟
if(getglobal('setting/membersplit')) {
	table_common_member::t()->split(100);
}

