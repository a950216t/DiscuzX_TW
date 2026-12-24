<?php

/**
 * [Discuz!] (C)2001-2099 Discuz! Team
 * This is NOT a freeware, use is subject to license terms
 * https://license.discuz.vip
 */

if(!defined('IN_DISCUZ')) {
	exit('Access Denied');
}

/**
 * 標籤資料表操作類
 *
 * 提供標籤的增刪改查等功能
 *
 * @package discuz_core
 * @subpackage table
 * @category common
 * @author Discuz! Team
 * @link https://discuz.vip
 */
class table_common_tag extends discuz_table {
	/**
	 * 取得類的單例實例
	 *
	 * @return table_common_tag 單例物件
	 */
	public static function t() {
		static $_instance;
		if(!isset($_instance)) {
			$_instance = new self();
		}
		return $_instance;
	}

	/**
	 * 類構造函式
	 *
	 * 初始化表名、主鍵和快取前缀
	 */
	public function __construct() {
		$this->_table = 'common_tag';
		$this->_pk = 'tagid';
		$this->_pre_cache_key = 'common_tag_';
		parent::__construct();
	}

	/**
	 * 透過標籤 ID 取得標籤資訊
	 *
	 * @param int $tagid 標籤 ID
	 * @return array 標籤資料陣列，不存在則回傳空陣列
	 */
	public function fetch_by_tagid($tagid) {
		return DB::fetch_first('SELECT * FROM %t WHERE tagid=%d', [$this->_table, $tagid]);
	}

	/**
	 * 根據狀態取得標籤清單
	 *
	 * @param int|null $status 標籤狀態，NULL 表示取得除 3 以外的所有狀態
	 * @param string $tagname 標籤名搜索關鍵詞
	 * @param int $startlimit 起始位置，用於分頁
	 * @param int $count 回傳數量，0 表示不限制
	 * @param bool $returncount 是否回傳總數而不是清單
	 * @param string $order 排序方式
	 * @return array|int 標籤資料陣列或總數（根據 $returncount 參數決定）
	 */
	public function fetch_all_by_status($status = NULL, $tagname = '', $startlimit = 0, $count = 0, $returncount = 0, $order = '') {
		if($status === NULL) {
			$statussql = 'status<>3';
		} else {
			$statussql = 'status='.intval($status);
		}
		$data = [$this->_table];
		if($tagname) {
			$namesql = ' AND tagname LIKE %s';
			$data[] = '%'.$tagname.'%';
		}
		if($returncount) {
			return DB::result_first("SELECT count(*) FROM %t WHERE $statussql $namesql", $data);
		}
		return DB::fetch_all("SELECT * FROM %t WHERE $statussql $namesql ORDER BY ".DB::order('tagid', $order). ' ' .DB::limit($startlimit, $count), $data);
	}

	/**
	 * 插入標籤資料
	 *
	 * @param array $data 標籤資料陣列
	 * @param bool $return_insert_id 是否回傳插入 ID
	 * @param bool $replace 是否使用 REPLACE INTO
	 * @param bool $silent 是否靜默模式，忽略錯誤
	 * @return int|bool 插入 ID 或布爾值（根據 $return_insert_id 參數決定）
	 * @throws Exception 如果啟用了 DISCUZ_DEPRECATED 常量
	 */
	public function insert($data, $return_insert_id = false, $replace = false, $silent = false) {
		if(defined('DISCUZ_DEPRECATED')) {
			throw new Exception('NotImplementedException');
			return parent::insert($data, $return_insert_id, $replace, $silent);
		} else {
			$return_insert_id = $return_insert_id === false ? 0 : $return_insert_id;
			return $this->insert_tag($data, $return_insert_id);
		}
	}

	/**
	 * 插入新標籤
	 *
	 * @param string $tagname 標籤名
	 * @param int $status 標籤狀態，預設 0
	 * @return int 插入的標籤 ID
	 */
	public function insert_tag($tagname, $status = 0) {
		DB::query('INSERT INTO %t (tagname, status, related_count, hot_score, created_at) VALUES (%s, %d, 0, 0, %d)', [$this->_table, $tagname, $status, TIMESTAMP]);
		return DB::insert_id();
	}

	/**
	 * 透過標籤 ID 陣列取得標籤清單
	 *
	 * @param array|int $ids 標籤 ID 陣列或單個 ID
	 * @return array 標籤資料陣列，鍵為標籤 ID
	 */
	public function get_byids($ids) {
		if(empty($ids)) {
			return [];
		}
		if(!is_array($ids)) {
			$ids = [$ids];
		}
		return DB::fetch_all('SELECT * FROM %t WHERE tagid IN (%n)', [$this->_table, $ids], 'tagid');
	}

	/**
	 * 透過標籤名取得標籤資訊
	 *
	 * @param string $tagname 標籤名
	 * @param string $type 查詢類型，'uid'表示取得狀態為 3 的標籤，其他表示取得狀態小於 3 的標籤
	 * @return array 標籤資料陣列，不存在則回傳空陣列
	 */
	public function get_bytagname($tagname, $type) {
		if(empty($tagname)) {
			return [];
		}
		$statussql = $type != 'uid' ? ' AND status<\'3\'' : ' AND status=\'3\'';
		return DB::fetch_first('SELECT * FROM %t WHERE tagname=%s '.$statussql, [$this->_table, $tagname]);
	}

	/**
	 * 取得標籤基本資訊
	 *
	 * @param int $tagid 標籤 ID
	 * @param string $tagname 標籤名
	 * @return array 標籤基本資訊陣列，不存在則回傳空陣列
	 */
	public function fetch_info($tagid, $tagname = '') {
		if(empty($tagid) && empty($tagname)) {
			return [];
		}
		$addsql = $sqlglue = '';
		if($tagid) {
			$addsql = ' tagid=' .intval($tagid);
			$sqlglue = ' AND ';
		}
		if($tagname) {
			$addsql .= $sqlglue.' '.DB::field('tagname', $tagname);
		}
		return DB::fetch_first('SELECT * FROM ' .DB::table('common_tag')." WHERE $addsql");
	}

	/**
	 * 透過標籤 ID 陣列刪除標籤
	 *
	 * @param array|int $ids 標籤 ID 陣列或單個 ID
	 * @return bool 是否刪除成功
	 */
	public function delete_byids($ids) {
		if(empty($ids)) {
			return false;
		}
		if(!is_array($ids)) {
			$ids = [$ids];
		}
		return DB::query('DELETE FROM %t WHERE tagid IN (%n)', [$this->_table, $ids]);
	}

	/**
	 * 按熱度排序取得標籤清單
	 *
	 * @param int|null $status 標籤狀態，NULL 表示取得除 3 以外的所有狀態
	 * @param int $startlimit 起始位置，用於分頁
	 * @param int $count 回傳數量
	 * @param string $order 排序方式，預設 DESC
	 * @return array 標籤清單
	 */
	public function fetch_all_by_hot($status = NULL, $startlimit = 0, $count = 0, $order = 'DESC', $order_by = 'hot_score') {
		if($status === NULL) {
			$statussql = 'status<>3';
		} else {
			$statussql = 'status='.intval($status);
		}
		if($order_by == 'rand'){
			$ordersql = " ORDER BY rand()";
		}else{
			$ordersql = " ORDER BY ".DB::order($order_by, $order);
		}
		return DB::fetch_all("SELECT * FROM %t WHERE $statussql $ordersql" .DB::limit($startlimit, $count), [$this->_table]);
	}

	/**
	 * 批量取得標籤熱度
	 *
	 * @param array $tagids 標籤 ID 陣列
	 * @return array 標籤熱度資訊，鍵為標籤 ID，值為熱度分數
	 */
	public function fetch_hot_by_tagids($tagids) {
		if(empty($tagids)) {
			return [];
		}
		return DB::fetch_all('SELECT tagid, hot_score FROM %t WHERE tagid IN (%n)', [$this->_table, $tagids], 'tagid');
	}

	/**
	 * 增加標籤關聯資料
	 *
	 * @param array|int $tagids 標籤 ID 陣列或單個 ID
	 * @param array $setarr 更新的欄位陣列，支援的欄位：related_count
	 */
	public function increase($tagids, $setarr) {
		$tagids = array_map('intval', (array)$tagids);
		$sql = [];
		$allowkey = ['related_count'];
		foreach($setarr as $key => $value) {
			if(($value = intval($value)) && in_array($key, $allowkey)) {
				$sql[] = "`$key`=`$key`+'$value'";
			}
		}
		if(!empty($sql)) {
			DB::query('UPDATE ' .DB::table($this->_table). ' SET ' .implode(',', $sql). ' WHERE tagid IN (' .dimplode($tagids). ')', 'UNBUFFERED');
			$this->increase_cache($tagids, $setarr);
		}
	}
}