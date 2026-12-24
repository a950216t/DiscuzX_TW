<?php exit('Access Denied');?>

<!--  Load Editor.js's Css -->
<link rel="stylesheet" type="text/css" href="{STATICURL}js/editorjs/editorjs_mobile.css?{VERHASH}" />
<!--{if $_GET['action'] == 'edit' && !empty($postinfo['noticetrimstr_html'])}-->
$postinfo['noticetrimstr_html']
<!--{/if}-->
<div class="json-editor" xmlns="http://www.w3.org/1999/html">
		<input type="hidden" name="message" id="needmessage" value="" />
		<input type="hidden" name="content" id="content" value="" placeholder="" />
		<input type="hidden" name="contentType" id="contentType" value="json" />
		<input type="hidden" name="contentEditor" id="contentEditor" value="jsonEditor" />
		<!--{if $_GET['action'] == 'edit'}-->
		<input type="hidden" name="noticetrimstr" id="noticetrimstr" value="{$postinfo['noticetrimstr']}" />
		<!--{/if}-->
		<div class="json-editor__content _json-editor__content--small">
			<div id="editorjs"></div>
		</div>
		<div class="json-editor__output">
			<pre class="json-editor__output-content" id="output"></pre>
		</div>
</div>
<style>
	body {
		background-color: #EEEEEE;
	}
	.json-editor {
		min-height: 200px;
	}
</style>
<!-- 常量 -->
<script type="text/javascript">
    const editorid = '{$editorid}';
    const editor_fid = "{$_G['fid']}";
    const editor_uid = "{$_G['uid']}";
    const editor_tid = "{$_G['tid']}";
    const editor_hash = "{echo md5(substr(md5($_G['config']['security']['authkey']), 8).$_G['uid'])}";
    const editor_remote_attachurl = "{$_G['setting']['ftp']['attachurl']}";
    const editor_attachurl = "{$_G['setting']['attachurl']}";
    const isEditMode = "{$_GET['action'] == 'edit'}" ? 'true' : 'false';
    // EDITOR_TOOLS
    let EDITOR_TOOLS = {};
    // first define the tools to be made avaliable in the columns
    let column_tools = {};
    // next define the tools in the main block
    // Warning - Dont just use main_tools - you will probably generate a circular reference
    let main_tools = {};
    let i18n_tools = {};
    let content = {blocks: []};
    let originalContent = {};
    <!--{if $_GET[action] == 'edit'}-->
    try {
	    const blocks = {$postinfo['content']};
	    content = {
		    blocks: Array.isArray(blocks) ? blocks : []
	    };
	    originalContent = JSON.stringify(content);
    } catch (e) {
	    content = {blocks: []};
	    originalContent = JSON.stringify(content);
    }
    <!--{/if}-->
</script>

<!-- Load Editor.js's Core -->
<script src="{STATICURL}js/editorjs/editorjs.umd.js?{VERHASH}"></script>

<!-- Load Ajax Core -->
<script src="{STATICURL}js/editorjs/ajax.js?{VERHASH}"></script>
<script src="{STATICURL}js/editorjs/util.js?{VERHASH}"></script>

<!-- Initialization -->
<script src="{STATICURL}js/editorjs/tools/editorjs-drag-drop/editorjs-drag-drop.js?{VERHASH}"></script><!-- editorjs-drag-drop.js -->
<script src="{STATICURL}js/editorjs/tools/editorjs-undo/editorjs-undo.js?{VERHASH}"></script><!-- editorjs-undo.js -->
<script src="{STATICURL}js/editorjs/tools/anchor/anchor.js?{VERHASH}"></script><!-- anchor.js -->
<script src="{STATICURL}js/editorjs/tools/hide/hide.js?{VERHASH}"></script><!-- hide.js -->

<!-- Load Tools -->
<!--{loop $editorblocks $eblock}-->
<script src="$eblock['jspath']?{VERHASH}"></script>
<!--{/loop}-->
<script type="text/javascript">
    let column_available = false;
    EDITOR_TOOLS = Object.assign(EDITOR_TOOLS, {
        tools_anchor: {
            anchorTune: AnchorTune
        },
	tools_hide: {
	    hideTune: HideTune
	}
    });
    main_tools = Object.assign(main_tools, EDITOR_TOOLS.tools_anchor);
    column_tools = Object.assign(column_tools, EDITOR_TOOLS.tools_anchor);
    main_tools = Object.assign(main_tools, EDITOR_TOOLS.tools_hide);
    column_tools = Object.assign(column_tools, EDITOR_TOOLS.tools_hide);
    <!--{loop $editorblocks $eblock}-->
    EDITOR_TOOLS = Object.assign(EDITOR_TOOLS, $eblock['config']);
    <!--{if $eblock['available'] && $eblock['columns']}-->
    column_tools = Object.assign(column_tools, EDITOR_TOOLS.tools_$eblock['identifier']);
    <!--{/if}-->
    <!--{if $eblock['identifier'] == 'columns' && $eblock['available']}-->
    column_available = true;
    <!--{/if}-->
    main_tools = Object.assign(main_tools, EDITOR_TOOLS.tools_$eblock['identifier']);
    if (EDITOR_TOOLS.i18n !== undefined) {
	    i18n_tools = mergeObjects(i18n_tools, EDITOR_TOOLS.i18n);
    }
    <!--{/loop}-->
    // 多列
    if(column_available && Object.keys(column_tools).length !== 0) {
        const tools_columns = {
            columns : {
                class : editorjsColumns,
                config : {
                    EditorJsLibrary : EditorJS, //ref EditorJS - This means only one global thing
                    tools : column_tools,
                }
            },
        }
        main_tools = Object.assign(main_tools, tools_columns);
    }
</script>
<script >

// 啟動週期性自動儲存
if (document.readyState === 'loading') {
	document.addEventListener('DOMContentLoaded', startPeriodicAutoSave);
} else {
	startPeriodicAutoSave();
}
// 自動儲存相關變數和函式
var autoSaveTimeout;
var AUTO_SAVE_DELAY = 30000;

/**
 * 取得草稿存儲鍵名
 */
function getDraftKey() {
    return 'editor_draft_' + (typeof editor_tid !== 'undefined' ? editor_tid : 'new');
}

/**
 * 調度自動儲存 - 防彈跳處理
 */
function scheduleAutoSave() {
    // 清除之前的定時器
    clearTimeout(autoSaveTimeout);

    // 設定新的定時器
    autoSaveTimeout = setTimeout(() => {
        saveDraft();
    }, 5000); // 會員停止操作 5 秒後儲存
}

/**
 * 定時自動儲存 - 週期性儲存
 */
function startPeriodicAutoSave() {
    // 確保在 DOM 載入完成後啟動
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function() {
            setInterval(() => {
                saveDraft();
            }, AUTO_SAVE_DELAY);
        });
    } else {
        setInterval(() => {
            saveDraft();
        }, AUTO_SAVE_DELAY);
    }
}

// 修改儲存草稿函式
function saveDraft() {
    // 檢查 editor 是否已正確初始化
    if (typeof editor === 'undefined' || !editor || typeof editor.save !== 'function') {
        return;
    }

    // 只有在編輯模式下且內容發生更改時才儲存草稿
    if (isEditMode && !contentChanged) {
        return;
    }

    editor.save().then((outputData) => {
	    try {
		    // 比較目前內容與原始內容
		    const currentContent = JSON.stringify(outputData);
		    if (isEditMode && currentContent === originalContent) {
			    // 如果是編輯模式且內容沒有變化，則不儲存草稿
			    return;
		    }

		    // 新增時間戳到草稿資料中
		    const draftWithTimestamp = {
			    ...outputData,
			    _draftTimestamp: new Date().getTime()
		    };

		    localStorage.setItem(getDraftKey(), JSON.stringify(draftWithTimestamp));

		    // console.log('草稿已儲存：', new Date().toLocaleString());
	    } catch (e) {
		    // console.error('儲存草稿失敗：', e);
	    }
    }).catch((error) => {
        // console.error('取得編輯器內容失敗：', error);
    });
}

// 修改載入草稿函式
function loadDraft() {
    try {
        const draft = localStorage.getItem(getDraftKey());
        if (draft) {
            const draftData = JSON.parse(draft);
            return draftData;
        }
    } catch (e) {
        // console.error('載入草稿失敗：', e);
    }
    return null;
}

// 修改清除草稿函式
function clearDraft() {
    try {
        localStorage.removeItem(getDraftKey());
        // 重置內容變更標記
        contentChanged = false;
    } catch (e) {
        // console.error('清除草稿失敗：', e);
    }
}

var draft = loadDraft();
var useDraft = false;

// 初始預設使用資料庫資料
var initialData = content;

// 檢查是否有需要會員選擇的情況
if (draft && isEditMode && JSON.stringify(draft).replace(/_draftTimestamp":\d+/g, '') !== originalContent) {
	// 建立非阻塞的自訂提示框
	createDraftNotification();
}

// 建立非阻塞的草稿通知
function createDraftNotification() {
	// 檢查是否已存在提示框，避免重複建立
	if (document.getElementById('draft-notification') || document.getElementById('draft-overlay')) return;

	// 建立遮罩層
	const overlay = document.createElement('div');
	overlay.id = 'draft-overlay';
	overlay.style.cssText = `
			position: fixed;
			top: 0;
			left: 0;
			width: 100%;
			height: 100%;
			background-color: rgba(0, 0, 0, 0.5);
			z-index: 9998;
			/* 防止行動端滾動穿透 */
			touch-action: none;
			/* 支援平滑過渡效果 */
			transition: opacity 0.2s ease;
		`;

	// 建立提示框元素
	const notification = document.createElement('div');
	notification.id = 'draft-notification';
	notification.style.cssText = `
			position: fixed;
			top: 50%;
			left: 50%;
			transform: translate(-50%, -50%);
			background: white;
			padding: 20px;
			border-radius: 8px;
			box-shadow: 0 4px 12px rgba(0,0,0,0.15);
			z-index: 9999;
			/* 回應式寬度設置 */
			width: 90%;
			max-width: 400px;
			min-width: 280px;
			text-align: center;
			/* 支援平滑過渡效果 */
			transition: transform 0.2s ease, opacity 0.2s ease;
		`;

	notification.innerHTML = `
			<p style="margin-bottom: 20px; font-size: 16px; line-height: 1.5;">{lang json_editor_tip_draft_title}</p>
			<div style="display: flex; justify-content: center; gap: 15px; flex-wrap: wrap;">
				<button id="use-draft-btn" style="
					padding: 10px 20px;
					background: #007bff;
					color: white;
					border: none;
					border-radius: 4px;
					cursor: pointer;
					font-size: 16px;
					min-width: 120px;
					/* 行動端適配 */
					flex: 1;
					max-width: 150px;
				">
					{lang json_editor_tip_draft_yes}
				</button>
				<button id="use-newest-btn" style="
					padding: 10px 20px;
					background: #6c757d;
					color: white;
					border: none;
					border-radius: 4px;
					cursor: pointer;
					font-size: 16px;
					min-width: 120px;
					/* 行動端適配 */
					flex: 1;
					max-width: 150px;
				">
					{lang json_editor_tip_draft_no}
				</button>
			</div>
		`;

	// 新增到頁面
	document.body.appendChild(overlay);
	document.body.appendChild(notification);

	// 為行動設備新增觸摸回饋
	const buttons = notification.querySelectorAll('button');
	buttons.forEach(button => {
		button.style.userSelect = 'none';
		button.style.touchAction = 'manipulation';
		button.addEventListener('touchstart', function() {
			this.style.opacity = '0.8';
		});
		button.addEventListener('touchend', function() {
			this.style.opacity = '1';
		});
	});

	// 綁定事件
	document.getElementById('use-draft-btn').addEventListener('click', function() {
		// 會員選擇使用草稿
		if (editor) {
			editor.isReady
				.then(() => {
					editor.render(draft);
				})
				.catch((err) => {
					// console.error('切換到草稿內容失敗：', err);
				});
		}
		notification.remove();
		overlay.remove();
	});

	document.getElementById('use-newest-btn').addEventListener('click', function() {
		// 會員選擇使用最新資料
		clearDraft();

		// 重新繪製編輯器內容為資料庫中的最新資料
		if (editor) {
			editor.isReady
				.then(() => {
					// 使用原始的 content（資料庫中的最新資料）重新繪製
					editor.render(content);
				})
				.catch((err) => {
					// console.error('切換到最新資料失敗：', err);
				});
		}

		notification.remove();
		overlay.remove();
	});
}
</script>
<!-- Initialization -->
<script src="{STATICURL}js/editorjs/init_content_touch.js?{VERHASH}"></script>

<!--  Load icon -->
<script src="{STATICURL}js/iconfont.js?{VERHASH}"></script>
<style type="text/css">
    .icon {
        width: 1em; height: 1em;
        vertical-align: -0.15em;
        fill: currentColor;
        overflow: hidden;
    }
</style>