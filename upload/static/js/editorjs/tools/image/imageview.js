/*!
 * 雲諾 · 單圖區塊前台腳本（imageview.js）
 * ============================================================================
 * 職責：接管文章正文裡「圖片（單圖）區塊」的「點選檢視大圖」。
 *
 * 為什麼需要它：
 *   Discuz 的 initZoom()（static/js/common.js:2496）只在 DOMContentLoaded
 *   時走訪一次 .zoom / ._zoom 並綁定 click。評分成功後 rate.php 用 ajaxget
 *   把整個樓層 #post_pid 的 DOM 整塊替換（ajaxinnerhtml），隨後的
 *   _ajaxupdateevents() 只重綁 <a ajaxtarget>，**不碰 img**。於是替換後新圖
 *   沒有 click 綁定，點圖沒反應 —— 一般文章附件圖 / 圖集 / 單圖同樣如此。
 *
 * 修復方式：
 *   在 document 的捕獲階段用事件委托監聽點選，命中前台正文裡的
 *   img.image-tool__image-picture 時呼叫 Discuz 原生 zoom() 彈層。
 *   DOM 無論怎麼換（評分/按讚/翻頁）都照常生效。
 *
 * 與 System 區塊的關係：
 *   系統區塊沒有 getStaticResource()，本腳本不是由 viewthread_postbottom 掛鉤
 *   注入；它由 editorblock_image.php 的 getParser() 透過 [jsfile imageview.js]
 *   就地輸出 —— 文章裡只要含單圖區塊就會帶上這個腳本，評分替換回來時也會
 *   帶上（因為樓層 HTML 是伺服器端重繪製的，ajaxget 回來執行 reload=1 的腳本時
 *   appendscript 會去重用 evalscripts，重複插入不會重複綁定）。
 *
 * 與 Discuz 原生 zoom 的關係：
 *   本腳本不改任何樣式與版面配置，前台依然是純 CSS 排版；
 *   只在 initZoom 漏綁時補一次 binding，且在捕獲階段 stopImmediatePropagation
 *   攔截，避免雙重觸發同一個 zoom()。
 * ============================================================================
 */
(function (global) {
	'use strict';

	var VERSION = '1.0.0';

	/* 已綁過就不再重複綁（防 [jsfile] 同一頁面多次輸出） */
	if (global.__CDX_IMAGE_VIEW_BOUND__) {
		return;
	}
	global.__CDX_IMAGE_VIEW_BOUND__ = true;

	/* 是否前台正文裡的單圖圖片（編輯器內不接管） */
	function isFrontImage(target) {
		if (!target || !target.tagName || target.tagName.toUpperCase() !== 'IMG') {
			return false;
		}
		if (!target.classList) {
			return false;
		}
		/* 單圖區塊的圖片類名（與 editorblock_image.php 的 parser 一致） */
		if (!target.classList.contains('image-tool__image-picture')) {
			return false;
		}
		if (target.closest && target.closest('#editorjs')) {
			return false;
		}
		return true;
	}

	/* 調 Discuz 原生 zoom() 彈層（保持整站一致） */
	function openViewer(img) {
		var src = img.getAttribute('data-full') || img.currentSrc || img.src;
		if (!src) {
			return;
		}
		if (typeof global.zoom === 'function') {
			/* zoom(obj, zimg, nocover, pn, showexif) */
			global.zoom(img, src, 0, 0, 0);
			return;
		}
		try { window.open(src, '_blank'); } catch (e) {}
	}

	/* 捕獲階段接管點選 */
	document.addEventListener('click', function (e) {
		var target = e.target;
		if (!isFrontImage(target)) {
			return;
		}
		/* 外層包真實連結就尊重連結 */
		var link = target.closest ? target.closest('a') : null;
		if (link && link.getAttribute('href') && link.getAttribute('href') !== 'javascript:;') {
			return;
		}
		e.preventDefault();
		e.stopPropagation();
		if (e.stopImmediatePropagation) {
			e.stopImmediatePropagation();
		}
		openViewer(target);
	}, true);

	global.CDXImageView = { version: VERSION };

})(typeof window !== 'undefined' ? window : this);
