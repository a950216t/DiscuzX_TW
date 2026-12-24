<?php

if(!defined('IN_DISCUZ')) {
	exit('Access Denied');
}

/*
 * 聚合主題導覽的細胞模板
 * 模板呼叫方法：{cells forum/portal/navlist portalnav}
 */

class forum_portal_navlist {

	public static $name = '聚合首頁導覽';
	public static $useage = '{cells forum/portal/navlist}';
	public static $cellList = array(
		'forum/portal/navlist/loop_start' => '循環體開始（必須包含）',
		'forum/portal/navlist/loop_end' => '循環體結束（必須包含）',
		'forum/portal/navlist/name' => '導覽文字',
		'forum/portal/navlist/url' => '導覽連結',
		'forum/portal/navlist/current_class' => '目前導覽樣式',
	);
	public static $requireList = array(
		'forum/portal/navlist/loop_start',
		'forum/portal/navlist/loop_end',
	);

	public static $used = array();

	public static function getDefault($type = 0) {
		if(!$type) {
			return <<<EOF
<div class="portal_nav">
<div class="portal_nav_container">
	<ul class=" cl">
	{cell forum/portal/navlist/loop_start}
	<li{cell forum/portal/navlist/current_class}><a href="{cell forum/portal/navlist/url}" ajaxtarget="threadlist">{cell forum/portal/navlist/name}</a></li>
	{cell forum/portal/navlist/loop_end}
	</ul>
</div>
</div>
EOF;
		} else {
			return <<<EOF
<div class="dhnav_box"><div id="dhnav"><div id="dhnav_li"><ul class="flex-box">
{cell forum/portal/navlist/loop_start}
<li{cell forum/portal/navlist/current_class}><a href="{cell forum/portal/navlist/url}" ajaxtarget="threadlist">{cell forum/portal/navlist/name}</a></li>
{cell forum/portal/navlist/loop_end}
</ul></div></div></div>
EOF;
		}
	}

}