//　メニューモーダル
$(function () {
    $('#openModal').click(function () {
        $('body').css('overflow-y', 'hidden'); // 本文の縦スクロールを無効
        $('#modalArea').fadeIn(500);
    });
    $('#closeModal , #modalBg , .menu-btn').click(function () {
        $('body').css('overflow-y', 'auto');
        $('#modalArea').fadeOut(500);
    });
});

/* 過去イベントモーダル開閉処理 */
$(function () {
  const themeURL = themeData.themeURL;

  // CSSを動的に読み込む関数
  function loadPastStyle() {
    if (!$('#past-style-css').length) {
      $('<link>')
        .attr({
          rel: 'stylesheet',
          id: 'past-style-css',
          href: themeURL + '/assets/css/past-style.css?' + new Date().getTime(),
        })
        .appendTo('head');
    }
  }

  $('.open-past-event-modal').on('click', function (e) {
    e.preventDefault();

    const year = String($(this).data('year') || '2024');
    loadPastStyle();

    $.ajax({
      url: '/wp-admin/admin-ajax.php',
      method: 'POST',
      data: {
        action: 'load_past_event',
        year: year,
      },
      success: function (data) {
        if (year === '2025') {
          $('#past-event-modal-content-2025').html(data);
          $('#past-event-modal-2025').fadeIn();
        } else {
          $('#past-event-modal-content').html(data);
          $('#past-event-modal').fadeIn();
        }
      },
      error: function () {
        alert('コンテンツの読み込みに失敗しました。');
      },
    });
  });
  // 2024年度イベントモーダルを閉じるボタンのイベント
  $('#close-past-event-modal').on('click', function () {
    $('#past-event-modal').fadeOut(function () {
      $('#past-event-modal-content').empty();
    });
  });
  // 2025年度イベントモーダルを閉じるボタンのイベント
  $('#close-past-event-modal-2025').on('click', function () {
    $('#past-event-modal-2025').fadeOut(function () {
      $('#past-event-modal-content-2025').empty();
    });
  });
});

