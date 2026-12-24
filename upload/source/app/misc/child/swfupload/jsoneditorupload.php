<?php

/**
 * [Discuz!] (C)2001-2099 Discuz! Team
 * This is NOT a freeware, use is subject to license terms
 * https://license.discuz.vip
 */

if(!defined('IN_DISCUZ')) {
	exit('Access Denied');
}

// 判斷是否是多檔案上傳
$isMultiUpload = false;
if(isset($_FILES['Filedata']) && is_array($_FILES['Filedata']) && isset($_FILES['Filedata']['name']) && is_array($_FILES['Filedata']['name'])) {
	$isMultiUpload = true;
} else if(isset($_FILES['Filedata'])) {
	// 單檔案上傳，保持原有邏輯
	$_FILES['Filedata']['name'] = addslashes(diconv(urldecode($_FILES['Filedata']['name']), 'UTF-8'));
}

$base64Image = daddslashes(getgpc('thumbbase64'));
if(empty($base64Image)) {
	if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] === UPLOAD_ERR_OK) {
		// 取得檔案資訊
		$thumbnail = $_FILES['thumbnail'];
		$fileType = strtolower(pathinfo($thumbnail['name'], PATHINFO_EXTENSION));
		$allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'bmp'];

		// 判斷是否為圖片檔案
		if (!in_array($fileType, $allowedTypes)) {
			$code = -1;
			// 不是圖片，回傳錯誤
			$ret = [
				'success' => -1,
				// 'message' => '縮圖必須是圖片檔案（jpg、jpeg、png、gif、bmp）'
			];
			echo json_encode($ret);
			exit();
		}

		// 檢查 MIME 類型是否為圖片
		$mime = get_file_mime_type($thumbnail['tmp_name']);

		if (!str_starts_with($mime, 'image/')) {
			$code = -1;
			$ret = [
				'success' => -2,
				// 'message' => '上傳的檔案不是有效的圖片'
			];
			echo json_encode($ret);
			exit();
		}

		// 是圖片，轉換為 base64
		$imageData = file_get_contents($thumbnail['tmp_name']);
		$base64Image = 'data:' . $mime . ';base64,' . base64_encode($imageData);
	}
}

$forumattachextensions = '';
$fid = intval($_GET['fid']);
if($fid) {
	$forum = $fid != $_G['fid'] || !$_G['forum'] ? table_forum_forum::t()->fetch_info_by_fid($fid) : $_G['forum'];
	if(empty($_G['setting']['editormodetype']) && $forum['editormode'] != 2) {
		$ret = [
			'success' => 0
		];
		echo json_encode($ret);
		exit();
	}

	if($forum['status'] == 3 && $forum['level']) {
		$levelinfo = table_forum_grouplevel::t()->fetch($forum['level']);
		if($postpolicy = $levelinfo['postpolicy']) {
			$postpolicy = dunserialize($postpolicy);
			$forumattachextensions = $postpolicy['attachextensions'];
		}
	} else {
		$forumattachextensions = $forum['attachextensions'];
	}
	if($forumattachextensions) {
		$_G['group']['attachextensions'] = $forumattachextensions;
	}
}

// 處理多檔案上傳
if($isMultiUpload) {
	$files = [];
	$successCount = 0;

	// 處理編碼並重新組織$_FILES格式
	$fileCount = count($_FILES['Filedata']['name']);
	for($i = 0; $i < $fileCount; $i++) {
		if(empty($_FILES['Filedata']['name'][$i])) continue;

		// 建立臨時檔案陣列
		$tempFile = [
			'name' => addslashes(diconv(urldecode($_FILES['Filedata']['name'][$i]), 'UTF-8')),
			'type' => $_FILES['Filedata']['type'][$i],
			'tmp_name' => $_FILES['Filedata']['tmp_name'][$i],
			'error' => $_FILES['Filedata']['error'][$i],
			'size' => $_FILES['Filedata']['size'][$i]
		];

		// 儲存原有的 Filedata
		$originalFiledata = $_FILES['Filedata'];
		// 替換為目前檔案
		$_FILES['Filedata'] = $tempFile;

		// 執行上傳
		$upload = new forum_upload(1, thumbBase64: $base64Image);
		if($upload) {
			$aid = $upload->getaid;
			if($aid >= 0) {
				$attach = table_forum_attachment_n::t()->fetch_attachment('aid:'.$aid, $aid);
				// $picsource = ($attach['remote'] ? $_G['setting']['ftp']['attachurl'] : $_G['setting']['attachurl']).'forum/'.$attach['attachment'];
				$files[] = [
					'aid' => $upload->aid,
					'remote' => $attach['remote'],
					'directory' => 'forum',
					'url' => $attach['attachment'],
					'thumb' => $attach['isimage'] >= 2 ? $attach['attachment'].'.thumb.jpg' : '',
				];
				$successCount++;
			}
		}

		// 恢復原有的 Filedata
		$_FILES['Filedata'] = $originalFiledata;
	}

	// 建置回傳結果
	$ret = [
		'success' => $successCount > 0 ? 1 : 0,
		'files' => $files
	];
	echo json_encode($ret);
	exit();
} else {
	// 原有單檔案上傳邏輯
	$upload = new forum_upload(1, thumbBase64: $base64Image);
	if($upload) {
		$aid = $upload->getaid;
		if($aid < 0) {
			$ret = [
				'success' => 0,
				'statusid' => $aid,
				'sizelimit' => $upload->error_sizelimit,
			];
			echo json_encode($ret);
			exit();
		}
		$attach = table_forum_attachment_n::t()->fetch_attachment('aid:'.$aid, $aid);
		// $picsource = ($attach['remote'] ? $_G['setting']['ftp']['attachurl'] : $_G['setting']['attachurl']).'forum/'.$attach['attachment'];
		$ret = [
			'success' => 1,
			'file' => [
				'aid' => $upload->aid,
				'remote' => $attach['remote'],
				'directory' => 'forum',
				'url' => $attach['attachment'],
				'thumb' => $attach['isimage'] >= 2 ? $attach['attachment'].'.thumb.jpg' : '',
			]
		];
		echo json_encode($ret);
		exit();
	} else {
		$ret = [
			'success' => 0
		];
		echo json_encode($ret);
		exit();
	}
}

function get_file_mime_type($file) {
	// 首先檢查檔案是否存在
	if(!file_exists($file)) {
		return 'application/octet-stream';
	}

	// 方法 1: 優先使用 Fileinfo 擴充
	if(class_exists('finfo')) {
		$finfo = finfo_open(FILEINFO_MIME_TYPE);
		$mime = finfo_file($finfo, $file);
		finfo_close($finfo);
		return $mime;
	}

	// 方法 2: 嘗試使用 PHP 內建的 mime_content_type 函式
	if(function_exists('mime_content_type')) {
		$mime = mime_content_type($file);
		if($mime) {
			return $mime;
		}
	}

	// 方法 3: 使用 getimagesize 函式檢測圖片類型
	$image_info = getimagesize($file);
	if($image_info && isset($image_info['mime'])) {
		return $image_info['mime'];
	}

	// 方法 4: 讀取檔案頭位元組，檢測魔數(Magic Numbers)
	$handle = fopen($file, 'rb');
	if($handle) {
		$bytes = fread($handle, 12); // 讀取檔案頭 12 位元組
		fclose($handle);

		// 檢測常見檔案類型的魔數
		if(substr($bytes, 0, 3) === 'GIF') {
			return 'image/gif';
		} elseif(substr($bytes, 0, 2) === "\xff\xd8") {
			return 'image/jpeg';
		} elseif(substr($bytes, 0, 8) === "\x89PNG\r\n\x1a\n") {
			return 'image/png';
		} elseif(substr($bytes, 0, 4) === "\x52\x49\x46\x46") {
			return 'audio/wav';
		} elseif(substr($bytes, 0, 4) === "\x00\x00\x00\x18") {
			return 'video/mp4';
		} elseif(substr($bytes, 0, 4) === "\x1a\x45\xdf\xa3") {
			return 'video/webm';
		} elseif(substr($bytes, 0, 4) === "\x25\x50\x44\x46") {
			return 'application/pdf';
		} elseif(substr($bytes, 0, 4) === "\x50\x4B\x03\x04") {
			return 'application/zip';
		} elseif(substr($bytes, 0, 4) === "\x7B\x0A\x22\x76") {
			return 'application/json';
		}
	}

	// 方法 5: 最後才使用檔案副檔名作為後備方法
	$extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
	$mime_types = array(
		// 圖片類型
		'jpg' => 'image/jpeg',
		'jpeg' => 'image/jpeg',
		'png' => 'image/png',
		'gif' => 'image/gif',
		'bmp' => 'image/bmp',
		'webp' => 'image/webp',
		'svg' => 'image/svg+xml',
		'tiff' => 'image/tiff',
		'ico' => 'image/x-icon',
		// 音訊類型
		'mp3' => 'audio/mpeg',
		'wav' => 'audio/wav',
		'ogg' => 'audio/ogg',
		'flac' => 'audio/flac',
		'aac' => 'audio/aac',
		'm4a' => 'audio/mp4',
		// 影片類型
		'mp4' => 'video/mp4',
		'webm' => 'video/webm',
		'flv' => 'video/x-flv',
		'mov' => 'video/quicktime',
		'avi' => 'video/x-msvideo',
		'mkv' => 'video/x-matroska',
		// 檔案類型
		'pdf' => 'application/pdf',
		'doc' => 'application/msword',
		'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
		'xls' => 'application/vnd.ms-excel',
		'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
		'ppt' => 'application/vnd.ms-powerpoint',
		'pptx' => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
		'txt' => 'text/plain',
		'csv' => 'text/csv',
		// 壓縮檔案類型
		'zip' => 'application/zip',
		'rar' => 'application/x-rar-compressed',
		'tar' => 'application/x-tar',
		'gz' => 'application/gzip',
		'7z' => 'application/x-7z-compressed',
		// 程式碼檔案類型
		'html' => 'text/html',
		'css' => 'text/css',
		'js' => 'application/javascript',
		'php' => 'application/x-httpd-php',
		'xml' => 'application/xml',
		'json' => 'application/json'
	);
	return isset($mime_types[$extension]) ? $mime_types[$extension] : 'application/octet-stream';
}