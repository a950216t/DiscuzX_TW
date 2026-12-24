<?php

if(!defined('IN_DISCUZ')) {
	exit('Access Denied');
}

/*
 * 編輯器工具欄的細胞模板
 * 模板呼叫方法：{cells editor/toolbar}
 */

class editor_toolbar {

	public static $name = '編輯器工具列';
	public static $useage = '{cells editor/toolbar}';

	public static $pconly = true;

	public static $cellList = array(
		'editor/font' => '字型',
		'editor/fontsize' => '字型大小',
		'editor/hr' => '水平線',
		'editor/bold' => '加粗',
		'editor/italic' => '斜體',
		'editor/underline' => '底線',
		'editor/forecolor' => '字型顏色',
		'editor/backcolor' => '背景顏色',
		'editor/url' => '連結',
		'editor/unlink' => '移除連結',
		'editor/table' => '表格',
		'editor/rformat' => '清除文字格式',
		'editor/autotypeset' => '自動排版',
		'editor/jleft' => '左對齊',
		'editor/jcenter' => '居中對齊',
		'editor/jright' => '右對齊',
		'editor/fleft' => '左浮動',
		'editor/fright' => '右浮動',
		'editor/orderlist' => '有序列表',
		'editor/unorderlist' => '無序列表',
		'editor/smilies' => '表情',
		'editor/image' => '圖片',
		'editor/attach' => '附件',
		'editor/media' => '媒體',
		'editor/at' => '@朋友',
		'editor/quote' => '引用',
		'editor/code' => '代碼',
		'editor/free' => '免費內容',
		'editor/hide' => '隱藏內容',
		'editor/pasteword' => '從 Word 貼上內容',
		'editor/downimage' => '下載遠端圖片',
		'editor/page' => '分頁',
		'editor/pindex' => '目錄',
		'editor/magic' => '道具',
		'editor/password' => '文章密碼',
		'editor/postbg' => '文章背景',
		'editor/beginning' => '起始動畫',
		'editor/custom' => '自訂',
		'editor/hook_1' => '外掛程式嵌入點 1',
		'editor/hook_2' => '外掛程式嵌入點 2',
		'editor/hook_3' => '外掛程式嵌入點 3',
	);

	public static $used = array(
	);

	public static $requireList = array(
	);

	public static function getDefault($type = 0) {
		return <<<EOF
<div class="b2r nbr nbl" id="e_adv_s2">
	{cell editor/font}
	{cell editor/fontsize}
	<span id="e_adv_1">
		{cell editor/hr}
		<br />
	</span>
	{cell editor/bold}
	{cell editor/italic}
	{cell editor/underline}
	{cell editor/forecolor}
	{cell editor/backcolor}
	{cell editor/url}
	<span id="e_adv_8">
		{cell editor/unlink}
	</span>
</div>
<div class="b2r nbl" id="e_adv_2">
	<p id="e_adv_3">
		{cell editor/table}
	</p>
	<p>
		{cell editor/rformat}
	</p>
</div>
<div class="b2r">
	<p>
		{cell editor/autotypeset}
		{cell editor/jleft}
		{cell editor/jcenter}
		{cell editor/jright}
	</p>
	<p id="e_adv_4">
		{cell editor/fleft}
		{cell editor/fright}
		{cell editor/orderlist}
		{cell editor/unorderlist}
	</p>
</div>
<div class="b1r" id="e_adv_s1">
	{cell editor/smilies}
	{cell editor/image}
	{cell editor/attach}
	{cell editor/media}
	{cell editor/at}
	{cell editor/hook_1}
</div>
<div class="b2r esb" id="e_adv_s3">
	{cell editor/hook_2}
	{cell editor/quote}
	{cell editor/code}
	{cell editor/free}
	{cell editor/hide}
	{cell editor/pasteword}
	{cell editor/downimage}
	{cell editor/page}
	{cell editor/pindex}
	{cell editor/magic}
	{cell editor/password}
	{cell editor/postbg}
	{cell editor/beginning}
	{cell editor/custom}
	{cell editor/hook_3}
</div>
EOF;

	}

}