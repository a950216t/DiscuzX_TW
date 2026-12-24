<?php exit('Access Denied');?>
<!--{if $type}-->
<dt>
	<span class="y xg1">{lang share_count}&nbsp;&nbsp;</span>
	<span class="z">{lang share_description}:</span>
</dt>
<!--{/if}-->
<!--{eval $doing_imgmaxnum = max(1, intval($_G['setting']['doingimgmaxnum'] ? $_G['setting']['doingimgmaxnum'] : 9));}-->
<!--{eval $doing_imgmaxsize = max(1, intval($_G['setting']['doingimgmaxsize'] ? $_G['setting']['doingimgmaxsize'] : 2048));}-->
<!--{eval $doing_videoallow = intval($_G['setting']['doingvideoallow'] ? $_G['setting']['doingvideoallow'] : 1);}-->
<!--{eval $doing_videomaxsize = max(1, intval($_G['setting']['doingvideomaxsize'] ? $_G['setting']['doingvideomaxsize'] : 50));}-->
<!--{eval $doing_videoext = !empty($_G['setting']['doingvideoext']) ? strtolower($_G['setting']['doingvideoext']) : 'mp4,webm,mov';}-->
<!--{eval $doing_videoaccept = '.'.implode(',.', array_filter(array_map('trim', explode(',', $doing_videoext)))).',video/*';}-->
<div id="moodfm" class="moodfm">
	<form method="post" autocomplete="off" id="mood_addform" action="home.php?mod=spacecp&ac=doing&view=$_GET['view']" enctype="multipart/form-data">
		<div class="moodfm_post">
			<div class="moodfm_text">
				<textarea name="message" id="message" class="xg1" placeholder="{$defaultstr}" rows="3"></textarea>
			</div>
			<!--{if !$type}-->
			<div class="specialpost s_clear">
				<li class="doing-toolrow">
					<a href="javascript:;" class="doing-tool-item doing-tool-media" id="moodfm_pic" title="{lang upload_new_pic}"><i class="fico-image"></i></a>
					<!--{if $doing_videoallow}-->
					<a href="javascript:;" class="doing-tool-item doing-tool-media" id="moodfm_video" title="{lang doing_upload_video}"><i class="fico-camera"></i></a>
					<!--{/if}-->
					<a href="<!--{if $_G['setting']['defaultforumid']}-->forum.php?mod=post&action=newthread&fid={$_G['setting']['defaultforumid']}&adddynamic_doing=1<!--{else}-->forum.php?mod=misc&action=nav<!--{/if}-->" class="doing-tool-item" id="moodfm_thread" title="{lang follow_new_thread}"><i class="fico-thread"></i></a>
					<!--{if $_G['setting']['pollforumid']}-->
					<a href="forum.php?mod=post&action=newthread&fid={$_G['setting']['pollforumid']}&special=1&adddynamic_doing=1" class="doing-tool-item" id="moodfm_poll" title="{lang create_new_poll}"><i class="fico-assessment"></i></a>
					<!--{/if}-->
					<!--{if $_G['setting']['tradeforumid']}-->
					<a href="forum.php?mod=post&action=newthread&fid={$_G['setting']['tradeforumid']}&special=2&adddynamic_doing=1" class="doing-tool-item" id="moodfm_trade" title="{lang create_new_trade}"><i class="fico-cart"></i></a>
					<!--{/if}-->
					<!--{if $_G['setting']['rewardforumid']}-->
					<a href="forum.php?mod=post&action=newthread&fid={$_G['setting']['rewardforumid']}&special=3&adddynamic_doing=1" class="doing-tool-item" id="moodfm_reward" title="{lang publish_new_reward}"><i class="fico-help"></i></a>
					<!--{/if}-->
					<!--{if $_G['setting']['activityforumid']}-->
					<a href="forum.php?mod=post&action=newthread&fid={$_G['setting']['activityforumid']}&special=4&adddynamic_doing=1" class="doing-tool-item" id="moodfm_activity" title="{lang create_new_activity}"><i class="fico-interactive"></i></a>
					<!--{/if}-->
					<!--{if $_G['setting']['debateforumid']}-->
					<a href="forum.php?mod=post&action=newthread&fid={$_G['setting']['debateforumid']}&special=5&adddynamic_doing=1" class="doing-tool-item" id="moodfm_debate" title="{lang create_new_debate}"><i class="fico-vs"></i></a>
					<!--{/if}-->
				</li>
				<!-- 已選媒體預覽區：選中圖片/影片後顯示 -->
				<li class="upload-main" id="MultiPicList" style="display:none;">
					<div class="image-main">
						<div id="mp_counter"></div>
						<div id="multipic_img"></div>
					</div>
				</li>
				<!-- 隱藏的檔案選擇框：由工具行中的圖片/影片入口觸發。
				     注意：不能用 display:none，部分手機瀏覽器（iOS / 內建 WebView）會忽略對不可見 file 控件的程式化點選 -->
				<li id="mp_hidden_inputs" style="position:absolute;left:-9999px;top:0;width:1px;height:1px;overflow:hidden;">
					<input name="photos[]" type="file" class="file" id="multipic_sel" multiple="multiple"
					       accept=".jpg,.jpeg,.png,.gif,.webp,.bmp,image/jpeg,image/png">
					<!--{if $doing_videoallow}-->
					<input name="video" type="file" class="file" id="video_sel" accept="$doing_videoaccept">
					<!--{/if}-->
				</li>
			</div>
			<!--{else}-->
			<ul class="post_box cl">
				<!--{if $commentcable[$type]}-->
				<label><li class="flex-box b0"><div class="flex tit"><!--{if $type == 'thread'}-->{lang post_add_inonetime}<!--{else}-->{lang comment_add_inonetime}<!--{/if}</div><div class="flex"></div><div class="flex y"><input type="checkbox" class="pc" name="iscomment" value="1"/></div></li></label>
				<!--{/if}-->
			</ul>
			<!--{/if}-->
			<div class="moodfm_f">
				<div class="moodfm_btn">
					<button type="submit" name="add" id="add" class="pgsbtn button">{lang publish}</button>
				</div>
			</div>
		</div>
		<!--{if $type}--><input type="hidden" name="type" value="$type" /><!--{/if}-->
		<!--{if $id}--><input type="hidden" name="id" value="$id" /><!--{/if}-->
		<!--{if !$type}--><input type="hidden" name="referer" value="home.php?mod=space&do=doing" /><!--{/if}-->
		<input type="hidden" name="addsubmit" value="true" />
		<input type="hidden" name="videoposter" id="videoposter" value="" />
		<input type="hidden" name="refer" value="$theurl" />
		<input type="hidden" name="topicid" value="$topicid" />
		<input type="hidden" name="formhash" value="{FORMHASH}" />
	</form>
</div>

<script type="text/javascript" reload="1">
	<!--{if !$type}-->
	var mpimgmax = {$doing_imgmaxnum};
	var mpimgmaxsize = {$doing_imgmaxsize} * 1024;
	var mpvideomaxsize = {$doing_videomaxsize} * 1048576;
	var mpvideoexts = '{$doing_videoext}';
	var MultiPicUploaded = 0;
	// 已選擇但尚未送出的檔案：與 file 控件保持同步，確保預覽裡的圖片能隨表單一起上傳
	var mpFileStore = [];

	function mpShowError(msg) {
		if (typeof showError === 'function') {
			showError(msg);
		} else {
			alert(msg);
		}
	}

	// 同一元素的同一事件只綁定一次，避免重複綁定導致一次選擇產生多份預覽
	function mpBind(el, evt, fn) {
		if (!el || el['mpbound_' + evt]) {
			return;
		}
		el['mpbound_' + evt] = true;
		el.addEventListener(evt, fn);
	}

	// 把待上傳檔案回寫到 file 控件，送出表單時才能帶上這些檔案
	function mpSyncFileInput() {
		var input = document.getElementById('multipic_sel');
		if (!input || typeof DataTransfer === 'undefined') {
			return;
		}
		try {
			var dt = new DataTransfer();
			for (var i = 0; i < mpFileStore.length; i++) {
				dt.items.add(mpFileStore[i]);
			}
			input.files = dt.files;
		} catch (e) {
		}
	}

	listenup();
	function listenup() {
		if (typeof FileReader === 'undefined') {
		} else {
			// 工具行入口：點選圖片/影片按鈕觸發對應的隱藏檔案選擇框（對齊電腦端交互）
			var moodPicBtn = document.getElementById('moodfm_pic');
			var fileInput = document.getElementById('multipic_sel');
			if (moodPicBtn && fileInput) {
				mpBind(moodPicBtn, 'click', function(e) {
					e.preventDefault();
					fileInput.click();
				});
			}
			var moodVideoBtn = document.getElementById('moodfm_video');
			var videoInput = document.getElementById('video_sel');
			if (moodVideoBtn && videoInput) {
				mpBind(moodVideoBtn, 'click', function(e) {
					e.preventDefault();
					videoInput.click();
				});
				mpBind(videoInput, 'change', function(event) {
					const file = event.target.files && event.target.files[0];
					if (!file) {
						return;
					}
					const ext = (file.name.split('.').pop() || '').toLowerCase();
					if ((',' + mpvideoexts + ',').indexOf(',' + ext + ',') === -1) {
						var extmsg = '{lang doing_upload_video_ext_exceed}';
						mpShowError(extmsg.replace('@ext@', mpvideoexts));
						resetVideoInput();
						return;
					}
					if (file.size > mpvideomaxsize) {
						var sizemsg = '{lang doing_upload_video_size_exceed}';
						mpShowError(sizemsg.replace('@size@', {$doing_videomaxsize}));
						resetVideoInput();
						return;
					}
					// 影片限一個：重複選擇時替換舊預覽
					const oldPreview = document.getElementById('video_preview_item');
					if (oldPreview) {
						oldPreview.remove();
					}
					const multiPicList = document.getElementById('MultiPicList');
					if (multiPicList) {
						multiPicList.style.display = '';
					}
					const preview = document.createElement('div');
					preview.className = 'previewvideo z';
					preview.id = 'video_preview_item';
					const vthumb = document.createElement('video');
					vthumb.muted = true;
					vthumb.playsInline = true;
					vthumb.preload = 'metadata';
					vthumb.src = URL.createObjectURL(file);
					vthumb.style.width = '100%';
					vthumb.style.height = '100%';
					vthumb.style.objectFit = 'cover';
					// 截取影片首幀作為封面，送出時隨表單傳給伺服器端儲存為「附件名.thumb.jpg」
					vthumb.addEventListener('loadedmetadata', function() {
						try {
							vthumb.currentTime = Math.min(1, (vthumb.duration || 2) * 0.1);
						} catch (e) {}
					});
					vthumb.addEventListener('seeked', function() {
						try {
							const cv = document.createElement('canvas');
							const vw = vthumb.videoWidth || 1280;
							const vh = vthumb.videoHeight || 720;
							const scale = Math.min(1, 720 / vw);
							cv.width = Math.round(vw * scale);
							cv.height = Math.round(vh * scale);
							cv.getContext('2d').drawImage(vthumb, 0, 0, cv.width, cv.height);
							const posterInput = document.getElementById('videoposter');
							if (posterInput) {
								posterInput.value = cv.toDataURL('image/jpeg', 0.72);
							}
						} catch (e) {}
					}, {once: true});
					const badge = document.createElement('div');
					badge.className = 'video_play_badge';
					const removeDiv = document.createElement('i');
					removeDiv.className = 'fico-error';
					removeDiv.onclick = function(e) {
						e.stopPropagation();
						resetVideoInput();
					};
					preview.onclick = function() {
						if (vthumb.paused) {
							vthumb.muted = false;
							vthumb.setAttribute('controls', 'controls');
							vthumb.play();
							preview.classList.add('playing');
						} else {
							vthumb.pause();
						}
					};
					preview.append(vthumb);
					preview.append(badge);
					preview.append(removeDiv);
					// 影片預覽與圖片縮圖同尺寸，且始終排在圖片清單最前面
					const imgContainer = document.getElementById('multipic_img');
					imgContainer.insertBefore(preview, imgContainer.firstChild);
				});
			}
			mpBind(document.getElementById('multipic_sel'), 'change', function(event) {
				const imgContainer = document.getElementById('multipic_img');
				const multiPicList = document.getElementById('MultiPicList');
				const input = event.target;
				const files = input.files;

				// 先整體校驗本次選擇的檔案：數量是否超限、單張是否超尺寸，未透過的立即提示並告知已選數量
				const accepted = [];
				for (let i = 0; i < files.length; i++) {
					const file = files[i];
					if (!file) {
						continue;
					}
					if (MultiPicUploaded + accepted.length >= mpimgmax) {
						var nummsg = '{lang doing_upload_pic_num_exceed}';
						mpShowError(nummsg.replace('@num@', mpimgmax).replace('@cur@', MultiPicUploaded + accepted.length));
						break;
					}
					if (file.size > mpimgmaxsize) {
						var picsizemsg = '{lang doing_upload_pic_size_exceed}';
						mpShowError(picsizemsg.replace('@size@', {$doing_imgmaxsize}));
						continue;
					}
					accepted.push(file);
				}
				// 把透過校驗的檔案並入待上傳清單並回寫到 file 控件：
				// 未透過校驗的檔案不會進入清單，多次選擇也可以累加，送出表單時一起上傳
				if (typeof DataTransfer !== 'undefined') {
					mpFileStore = mpFileStore.concat(accepted);
					mpSyncFileInput();
				} else {
					// 不支援 DataTransfer 的舊核心只能保留本次選擇，避免預覽與實際送出不一致
					mpFileStore = accepted.slice(0);
				}
				MultiPicUploaded = mpFileStore.length;
				if (accepted.length > 0 && multiPicList) {
					multiPicList.style.display = '';
				}
				for (let k = 0; k < accepted.length; k++) {
					(function(currentFile, index) {
						const reader = new FileReader();
						reader.onload = function(e) {
							const img = new Image();
							img.src = e.target.result;
							const imgWrapper = document.createElement('div');
							imgWrapper.className = 'previewbigpic z';
							imgWrapper.setAttribute('data-file-index', index);
							// 記錄預覽對應的檔案，刪除預覽時據此把它從待上傳清單移除
							imgWrapper.mpFile = currentFile;
							const removeDiv = document.createElement('i');
							removeDiv.className = 'fico-error';
							removeDiv.onclick = function() {
								MultiPicDel(this);
							};
							imgWrapper.append(img);
							imgWrapper.append(removeDiv);
							img.style.width = '100%';
							img.style.height = '100%';
							img.style.objectFit = 'cover';
							imgContainer.prepend(imgWrapper);
							updateMpCounter();
						};
						reader.onerror = function() {
						};
						reader.readAsDataURL(currentFile);
					})(accepted[k], k);
				}
			});
		}
	}

	function updateMpCounter() {
		const counter = document.getElementById('mp_counter');
		if (counter) {
			var countmsg = '{lang doing_upload_pic_count}';
			counter.innerHTML = countmsg
				.replace('@cur@', '<span class="mp_count_num">' + MultiPicUploaded + '</span>')
				.replace('@num@', mpimgmax);
			if (MultiPicUploaded >= mpimgmax) {
				counter.classList.add('mp_count_full');
			} else {
				counter.classList.remove('mp_count_full');
			}
		}
	}

	function resetVideoInput() {
		const item = document.getElementById('video_preview_item');
		if (item) {
			item.remove();
		}
		const posterInput = document.getElementById('videoposter');
		if (posterInput) {
			posterInput.value = '';
		}
		// 影片移除且沒有圖片時，隱藏整個預覽區
		if (MultiPicUploaded <= 0) {
			const multiPicList = document.getElementById('MultiPicList');
			if (multiPicList) {
				multiPicList.style.display = 'none';
			}
		}
		const oldInput = document.getElementById('video_sel');
		if (oldInput) {
			const newInput = oldInput.cloneNode(true);
			newInput.value = '';
			oldInput.parentNode.replaceChild(newInput, oldInput);
			listenup();
		}
	}

	function MultiPicDel(obj) {
		var wrapper = obj.parentNode;
		// 從待上傳清單中移除被刪除的圖片，並同步回 file 控件，避免刪除後仍被送出
		if (wrapper && wrapper.mpFile) {
			for (var i = 0; i < mpFileStore.length; i++) {
				if (mpFileStore[i] === wrapper.mpFile) {
					mpFileStore.splice(i, 1);
					break;
				}
			}
			mpSyncFileInput();
		}
		MultiPicUploaded = mpFileStore.length;
		if (wrapper) {
			wrapper.remove();
		}
		updateMpCounter();

		if (MultiPicUploaded <= 0) {
			MultiPicUploaded = 0;
			// 圖片刪光且無影片預覽時，隱藏整個預覽區
			const videoItem = document.getElementById('video_preview_item');
			const multiPicList = document.getElementById('MultiPicList');
			if (!videoItem && multiPicList) {
				multiPicList.style.display = 'none';
			}
		}
	}

	function preview_pic(obj) {
		var hlthumb = obj.parentNode.childNodes[0];
		zoom(hlthumb, hlthumb.src);
	}
<!--{/if}-->
</script>
