<?php exit('Access Denied');?>
<!--{template common/header}-->
<!--{if $type != 'countitem'}-->
<div class="header cl">
	<div class="mz"><a href="javascript:history.back();"><i class="dm-c-left"></i></a></div>
	<h2><a href="misc.php?mod=tag">{lang tag}</a></h2>
	<div class="my"><a href="index.php"><i class="dm-house"></i></a></div>
</div>

<form class="searchform" method="post" autocomplete="off" action="misc.php?mod=tag">
	<input type="hidden" name="formhash" value="{FORMHASH}" />
	<div class="search flex-box">
		<input value="$keyword" autocomplete="off" class="mtxt flex" name="name" id="scform_srchtxt" value="" placeholder="{lang mobsearchtxt}">
		<input type="submit" value="{lang search}" class="mbtn" id="scform_submit">
	</div>
</form>

<div class="bodybox p10 cl">
	<!--{if $tagarray}-->
	<div class="wordcloud-container" id="wordcloud"></div>
	<!--{else}-->
	<div class="empty-box mt10 cl">
		<h4>{lang no_tag}</h4>
	</div>
	<!--{/if}-->
</div>

<script>
	// 關鍵詞資料 - 包含文字和權重（影響大小）
	const keywords = [
		<!--{loop $tagarray $tag}-->
		{ text: "{$tag['tagname']}", weight: {$tag['hot_score']}, url: 'misc.php?mod=tag&id={$tag['tagid']}' },
		<!--{/loop}-->
	];

	// 顏色方案
	const colors = [
		'#0071e3', '#34c759', '#ff9500', '#ff2d55', '#5856d6',
		'#af52de', '#ffcc00', '#5ac8fa', '#ff9500', '#32ade6'
	];

	// DOM 元素參照
	const wordcloudContainer = document.getElementById('wordcloud');
	let animationFrameId = null;

	// 最佳化的 URL 編碼函式，確保特殊字元正確處理
	function encodeSpecialChars(url) {
		// 解析 URL 結構
		let urlParts = url.split('?');
		let baseUrl = urlParts[0];
		let queryString = urlParts.length > 1 ? urlParts[1] : '';

		// 處理查詢參數
		if (queryString) {
			let params = queryString.split('&');
			let encodedParams = [];

			for (let i = 0; i < params.length; i++) {
				let param = params[i].split('=');
				let key = param[0];
				let value = param.length > 1 ? param[1] : '';

				// 對參數名和值分別進行編碼
				encodedParams.push(encodeURIComponent(key) + '=' + encodeURIComponent(value));
			}

			// 重新組合 URL
			return baseUrl + '?' + encodedParams.join('&');
		}

		return url;
	}

	// 產生字雲函式
	function generateWordCloud() {
		// 清空容器
		wordcloudContainer.innerHTML = '';

		// 取得容器尺寸
		let containerWidth = wordcloudContainer.clientWidth;
		let containerHeight = wordcloudContainer.clientHeight;

		// 建立一個陣列用於存儲已放置的詞語位置，避免重疊
		let placedWords = [];

		// 為每個關鍵詞建立元素
		for (let i = 0; i < keywords.length; i++) {
			let keyword = keywords[i];

			// 建立連結元素
			let wordElement = document.createElement('a');
			wordElement.className = 'word';
			wordElement.textContent = keyword.text;

			// 處理 URL 中的特殊字元
			let encodedUrl = encodeSpecialChars(keyword.url);
			wordElement.href = encodedUrl;
			wordElement.target = "";

			// 根據權重設定字型大小
			let fontSize = 12 + (keyword.weight / 10);
			wordElement.style.fontSize = fontSize + 'px';

			// 隨機顏色
			let colorIndex = Math.floor(Math.random() * colors.length);
			wordElement.style.color = colors[colorIndex];

			// 先新增到 DOM 再計算尺寸
			wordcloudContainer.appendChild(wordElement);

			// 取得詞語尺寸
			let wordWidth = wordElement.offsetWidth;
			let wordHeight = wordElement.offsetHeight;

			// 尋找不重疊的位置
			let positionFound = false;
			let left, top;
			let attempts = 0;

			// 嘗試最多 50 次尋找不重疊的位置
			while (!positionFound && attempts < 50) {
				// 隨機位置，但確保在容器內
				left = Math.floor(Math.random() * (containerWidth - wordWidth - 40)) + 20;
				top = Math.floor(Math.random() * (containerHeight - wordHeight - 40)) + 20;

				// 檢查是否與已放置的詞語重疊
				let overlap = false;
				for (let j = 0; j < placedWords.length; j++) {
					let placedWord = placedWords[j];
					let distance = Math.hypot(left - placedWord.left, top - placedWord.top);

					// 距離小於兩個詞語尺寸之和的一半，則認為重疊
					if (distance < (wordWidth + placedWord.width) / 2) {
						overlap = true;
						break;
					}
				}

				if (!overlap) {
					positionFound = true;
					placedWords.push({
						left: left,
						top: top,
						width: wordWidth,
						height: wordHeight
					});
				}

				attempts++;
			}

			// 如果找不到不重疊的位置，仍然放置
			if (!positionFound) {
				left = Math.floor(Math.random() * (containerWidth - wordWidth - 40)) + 20;
				top = Math.floor(Math.random() * (containerHeight - wordHeight - 40)) + 20;
				placedWords.push({
					left: left,
					top: top,
					width: wordWidth,
					height: wordHeight
				});
			}

			// 設定位置（使用標準變數串接，不使用模板字串）
			wordElement.style.left = left + 'px';
			wordElement.style.top = top + 'px';

			// 保持水平顯示
			wordElement.style.transform = 'rotate(0deg)';

			// 新增出現動畫
			wordElement.style.opacity = '0';
			wordElement.style.transform = 'rotate(0deg) scale(0.8)';

			setTimeout(function() {
				wordElement.style.opacity = '1';
				wordElement.style.transform = 'rotate(0deg) scale(1)';
			}, 50 + Math.random() * 300);
		}
	}

	// 視窗大小改變時重新產生字雲
	window.addEventListener('resize', function() {
		if (animationFrameId) {
			cancelAnimationFrame(animationFrameId);
		}
		animationFrameId = requestAnimationFrame(generateWordCloud);
	});

	// 初始產生字雲
	window.addEventListener('load', generateWordCloud);
</script>


<!--{else}-->
$num
<!--{/if}-->

<!--{template common/footer}-->