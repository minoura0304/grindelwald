<?php
function grindelwald_add_image_sizes() {
  add_image_size( 'food-card', 640, 0, false );
}
add_action( 'after_setup_theme', 'grindelwald_add_image_sizes' );

function grindelwald_enqueue_scripts() {
  $theme_dir = get_template_directory();
  $theme_uri = get_template_directory_uri();

  $destyle_path = $theme_dir . '/css/destyle.min.css';
  $style_path   = $theme_dir . '/css/style.min.css';
  $script_path  = $theme_dir . '/js/main.js';

  wp_register_style( 'destyle', false, array(), filemtime( $destyle_path ) );
  wp_enqueue_style( 'destyle' );

  $destyle_css = file_get_contents( $destyle_path );
  if ( false !== $destyle_css ) {
    wp_add_inline_style( 'destyle', $destyle_css );
  }

  wp_enqueue_style(
    'grindelwald-style',
    $theme_uri . '/css/style.min.css',
    array( 'destyle' ),
    filemtime( $style_path )
  );

  wp_enqueue_script(
    'grindelwald-script',
    $theme_uri . '/js/main.js',
    array(),
    filemtime( $script_path ),
    array(
      'in_footer' => true,
      'strategy'  => 'defer',
    )
  );
}
add_action( 'wp_enqueue_scripts', 'grindelwald_enqueue_scripts' );

//「ケーキ・お菓子（food）」とカテゴリーの登録
function create_post_type_food() {
  register_post_type( 'food',
    array(
      'labels' => array(
        'name'          => 'ケーキ・お菓子一覧',
        'singular_name' => 'ケーキ・お菓子一覧',
        'add_new'       => '新規追加',
        'add_new_item'  => '新しく追加',
        'edit_item'     => 'ケーキ・お菓子を編集',
      ),
      'public'        => true,
      'has_archive'   => true,
      'menu_position' => 5,
      'menu_icon'     => 'dashicons-carrot',
      'supports'      => array( 'title', 'thumbnail' ),
      'show_in_rest'  => false,
    )
  );

  register_taxonomy(
    'food_cat',
    'food',
    array(
      'label'        => 'カテゴリー',
      'hierarchical' => true,
      'public'       => true,
      'show_in_rest' => false,
    )
  );
}
add_action( 'init', 'create_post_type_food' );

// 商品（food）の「タイトルを追加」を「商品名を入力」に変更
function change_food_title_placeholder( $title, $post ) {
  if ( $post->post_type === 'food' ) {
    return '商品名を入力';
  }
  return $title;
}
add_filter( 'enter_title_here', 'change_food_title_placeholder', 10, 2 );

add_theme_support( 'post-thumbnails' );

// 右サイドバーの重複ボックス（アイキャッチ・価格・カテゴリー・公開）を非表示にする
add_action( 'add_meta_boxes', function() {
  remove_meta_box( 'postimagediv', 'food', 'side' );
  remove_meta_box( 'food_pricediv', 'food', 'side' );
  remove_meta_box( 'food_catdiv', 'food', 'side' );
  remove_meta_box( 'submitdiv', 'food', 'side' );
}, 99 );

// 商品編集画面を1カラム（左側すべて・全幅）に強制する
add_filter( 'get_user_option_screen_layout_food', function() {
  return 1;
} );
add_action( 'admin_head', function() {
  $screen = get_current_screen();
  if ( $screen && $screen->post_type === 'food' && in_array( $screen->base, array( 'post', 'post-new' ), true ) ) {
    echo '<style>
      #post-body.columns-2 { margin-right: 0 !important; }
      #post-body.columns-2 #postbox-container-1 { display: none !important; }
    </style>';
  }
} );

// 商品情報の専用ボックス（画像・値段・説明・定番かどうか・下書き保存/公開/更新ボタン）
function add_food_custom_fields() {
  add_meta_box(
    'food_info_box',
    '商品情報（ここに入力するだけでページに反映されます）',
    'render_food_custom_fields',
    'food',
    'normal',
    'high'
  );
}
add_action( 'add_meta_boxes', 'add_food_custom_fields' );

function render_food_custom_fields( $post ) {
  wp_nonce_field( 'save_food_custom_data', 'food_custom_nonce' );

  $desc        = get_post_meta( $post->ID, '_food_desc', true );
  $is_sold_out = get_post_meta( $post->ID, '_food_sold_out', true );
  $thumb_id    = get_post_thumbnail_id( $post->ID );
  $thumb_url   = $thumb_id ? wp_get_attachment_image_url( $thumb_id, 'medium' ) : '';

  // 価格一覧を安い順に取得
  $price_terms = get_terms( array(
    'taxonomy'   => 'food_price',
    'hide_empty' => false,
  ) );
  if ( ! is_wp_error( $price_terms ) && ! empty( $price_terms ) ) {
    usort( $price_terms, function( $a, $b ) {
      return (int) $a->name - (int) $b->name;
    } );
  }
  $current_prices = wp_get_object_terms( $post->ID, 'food_price', array( 'fields' => 'ids' ) );
  $selected_price = ! empty( $current_prices ) ? $current_prices[0] : 0;

  // カテゴリー（定番かどうか）を取得
  $cat_terms = get_terms( array(
    'taxonomy'   => 'food_cat',
    'hide_empty' => false,
  ) );
  $current_cats = wp_get_object_terms( $post->ID, 'food_cat', array( 'fields' => 'ids' ) );
  $selected_cat = ! empty( $current_cats ) ? $current_cats[0] : ( ! empty( $cat_terms ) && ! is_wp_error( $cat_terms ) ? $cat_terms[0]->term_id : 0 );

  // 公開済みか新規かでボタンを出し分け
  $is_published = ( $post->post_status === 'publish' );
  ?>
  <div style="display: flex; flex-direction: column; gap: 22px; padding: 10px 0;">

    <!-- 1. 画像 -->
    <div>
      <p style="font-weight: bold; margin: 0 0 8px;">画像</p>
      <div id="food-img-preview" style="margin-bottom: 8px;">
        <?php if ( $thumb_url ) : ?>
          <img src="<?php echo esc_url( $thumb_url ); ?>" style="max-width: 240px; height: auto; border: 1px solid #ddd; border-radius: 12px;">
        <?php else : ?>
          <span style="color: #888; font-size: 13px;">画像が設定されていません</span>
        <?php endif; ?>
      </div>
      <input type="hidden" id="food_thumbnail_id" name="_thumbnail_id" value="<?php echo esc_attr( $thumb_id ); ?>">
      <button type="button" class="button" id="food-img-select-btn">画像を選択</button>
      <button type="button" class="button" id="food-img-remove-btn" style="margin-left: 6px; <?php echo $thumb_url ? '' : 'display:none;'; ?>">削除</button>
    </div>

    <!-- 2. 値段（ラジオボタン・安い順 ＋ その場で新規追加） -->
    <div>
      <p style="font-weight: bold; margin: 0 0 8px;">値段</p>
      <div id="food-price-list" style="display: flex; flex-wrap: wrap; gap: 10px 16px; margin-bottom: 12px;">
        <?php if ( ! is_wp_error( $price_terms ) && ! empty( $price_terms ) ) : ?>
          <?php foreach ( $price_terms as $term ) : ?>
            <label style="cursor: pointer; display: inline-flex; align-items: center; gap: 4px;">
              <input
                type="radio"
                name="food_price_id"
                value="<?php echo esc_attr( $term->term_id ); ?>"
                <?php checked( $selected_price, $term->term_id ); ?>
              />
              <span><?php echo esc_html( number_format( (int) $term->name ) ); ?>円</span>
            </label>
          <?php endforeach; ?>
        <?php else : ?>
          <p id="food-price-empty" style="color: #888; margin: 0;">価格が登録されていません。下から追加してください。</p>
        <?php endif; ?>
      </div>

      <!-- その場でラジオボタンを追加する入力欄 -->
      <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap; padding-top: 8px; border-top: 1px dashed #ddd;">
        <span style="font-size: 13px; color: #555;">新しい値段：</span>
        <input
          type="text"
          id="new_food_price_input"
          name="new_food_price"
          inputmode="numeric"
          placeholder="例：650"
          style="width: 100px;"
        />
        <span style="font-size: 13px;">円</span>
        <button type="button" class="button" id="food-price-add-btn">追加</button>
        <span id="food-price-msg" style="font-size: 12px; color: #ba0e27;"></span>
      </div>
    </div>

    <!-- 3. 説明 -->
    <div>
      <label for="food_desc_field" style="display: block; font-weight: bold; margin-bottom: 8px;">説明</label>
      <textarea id="food_desc_field" name="food_desc_field" rows="4" style="width: 100%;" placeholder="例：ふわふわのスポンジに甘さ控えめの生クリームと旬のいちごをサンドしました。"><?php echo esc_textarea( $desc ); ?></textarea>
    </div>

    <!-- 4. 定番かどうか（カテゴリー・ラジオボタン） -->
    <div>
      <p style="font-weight: bold; margin: 0 0 8px;">種類（定番かどうか）</p>
      <?php if ( ! is_wp_error( $cat_terms ) && ! empty( $cat_terms ) ) : ?>
        <input type="hidden" name="tax_input[food_cat][]" value="0" />
        <div style="display: flex; flex-wrap: wrap; gap: 10px 20px;">
          <?php foreach ( $cat_terms as $term ) : ?>
            <label style="cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
              <input
                type="radio"
                name="tax_input[food_cat][]"
                value="<?php echo esc_attr( $term->term_id ); ?>"
                <?php checked( $selected_cat, $term->term_id ); ?>
              />
              <span><?php echo esc_html( $term->name ); ?></span>
            </label>
          <?php endforeach; ?>
        </div>
      <?php else : ?>
        <p style="color: #888; margin: 0;">カテゴリーが登録されていません。</p>
      <?php endif; ?>
    </div>

    <!-- 5. 売り切れチェック（必要なとき用） -->
    <div>
      <label style="cursor: pointer; display: inline-flex; align-items: center; gap: 8px; font-weight: bold;">
        <input type="checkbox" name="food_sold_out" value="1" <?php checked( $is_sold_out, '1' ); ?> />
        <span>売り切れにする</span>
      </label>
    </div>

    <!-- 6. 下書きに保存 / 公開・更新ボタン -->
    <div style="padding-top: 12px; border-top: 1px solid #eee; display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
      <?php if ( $is_published ) : ?>
        <input type="submit" name="save" id="food-custom-submit-btn" class="button button-primary button-large" value="更新する" />
      <?php else : ?>
        <input type="submit" name="publish" id="food-custom-submit-btn" class="button button-primary button-large" value="公開する" />
      <?php endif; ?>
      <input type="submit" name="save_as_draft" id="food-custom-draft-btn" class="button button-large" value="下書きに保存" />
    </div>

  </div>

  <script>
  jQuery(function($){
    $('#food-img-select-btn').on('click', function(e){
      e.preventDefault();
      var frame = wp.media({ title: '商品画像を選択', button: { text: 'この画像を使う' }, multiple: false });
      frame.on('select', function(){
        var attachment = frame.state().get('selection').first().toJSON();
        $('#food_thumbnail_id').val(attachment.id);
        $('#food-img-preview').html('<img src="' + attachment.url + '" style="max-width: 240px; height: auto; border: 1px solid #ddd; border-radius: 12px;">');
        $('#food-img-remove-btn').show();
      });
      frame.open();
    });
    $('#food-img-remove-btn').on('click', function(e){
      e.preventDefault();
      $('#food_thumbnail_id').val('-1');
      $('#food-img-preview').html('<span style="color: #888; font-size: 13px;">画像が設定されていません</span>');
      $(this).hide();
    });

    // 新しい値段を半角数字のみに制限
    $('#new_food_price_input').on('input', function(){
      this.value = this.value.replace(/[^0-9]/g, '');
    });

    // 「追加」ボタンでその場にラジオボタンを追加＆選択
    $('#food-price-add-btn').on('click', function(){
      var price = $('#new_food_price_input').val().trim();
      var $msg  = $('#food-price-msg');
      if (!price) {
        $msg.css('color', '#ba0e27').text('数字を入力してください');
        return;
      }
      $msg.css('color', '#555').text('追加中...');

      $.post(ajaxurl, {
        action: 'add_food_price_ajax',
        price: price,
        nonce: '<?php echo wp_create_nonce( "add_food_price_nonce" ); ?>'
      }, function(res){
        if (res.success) {
          $('#food-price-empty').remove();
          var termId = res.data.term_id;
          var label  = res.data.label;

          var $existing = $('#food-price-list input[value="' + termId + '"]');
          if ($existing.length) {
            $existing.prop('checked', true);
          } else {
            var html = '<label style="cursor: pointer; display: inline-flex; align-items: center; gap: 4px;">'
                     + '<input type="radio" name="food_price_id" value="' + termId + '" checked />'
                     + '<span>' + label + '</span>'
                     + '</label>';
            $('#food-price-list').append(html);
          }
          $('#new_food_price_input').val('');
          $msg.css('color', '#044a3b').text('追加しました！');
        } else {
          $msg.css('color', '#ba0e27').text(res.data || '追加に失敗しました');
        }
      });
    });
  });
  </script>
  <?php
}

// 「下書きに保存」か「公開する」かでステータスを確実に切り替える
add_filter( 'wp_insert_post_data', function( $data, $postarr ) {
  if ( isset( $data['post_type'] ) && $data['post_type'] === 'food' ) {
    if ( isset( $_POST['save_as_draft'] ) ) {
      $data['post_status'] = 'draft';
    } elseif ( isset( $_POST['publish'] ) ) {
      $data['post_status'] = 'publish';
    }
  }
  return $data;
}, 10, 2 );

// 保存処理（説明文・売り切れフラグ・価格を確実に保存）
function save_food_custom_data( $post_id ) {
  if ( ! isset( $_POST['food_custom_nonce'] ) || ! wp_verify_nonce( $_POST['food_custom_nonce'], 'save_food_custom_data' ) ) {
    return;
  }
  if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
    return;
  }
  if ( isset( $_POST['food_desc_field'] ) ) {
    update_post_meta( $post_id, '_food_desc', sanitize_textarea_field( $_POST['food_desc_field'] ) );
  }
  $sold_out = isset( $_POST['food_sold_out'] ) ? '1' : '0';
  update_post_meta( $post_id, '_food_sold_out', $sold_out );

  // 新しい値段の入力欄に数字が入ったまま保存された場合は、それを追加してセット
  if ( ! empty( $_POST['new_food_price'] ) ) {
    $new_price = preg_replace( '/[^0-9]/', '', $_POST['new_food_price'] );
    if ( $new_price !== '' ) {
      $term = term_exists( $new_price, 'food_price' );
      if ( ! $term ) {
        $term = wp_insert_term( $new_price, 'food_price' );
      }
      if ( ! is_wp_error( $term ) && isset( $term['term_id'] ) ) {
        wp_set_object_terms( $post_id, (int) $term['term_id'], 'food_price', false );
        return;
      }
    }
  }

  // ラジオボタンで選ばれている値段を確実に保存
  if ( isset( $_POST['food_price_id'] ) && $_POST['food_price_id'] !== '' ) {
    wp_set_object_terms( $post_id, (int) $_POST['food_price_id'], 'food_price', false );
  }
}
add_action( 'save_post_food', 'save_food_custom_data' );

function change_food_cat_order( $query ) {
  if ( ! is_admin() && $query->is_main_query() && is_tax( 'food_cat' ) ) {
    $query->set( 'orderby', 'date' );
    if ( is_tax( 'food_cat', 'regular' ) ) {
      $query->set( 'order', 'ASC' );
    } else {
      $query->set( 'order', 'DESC' );
    }
  }
}
add_action( 'pre_get_posts', 'change_food_cat_order' );

// 売り切れ（_food_sold_out = 1）の商品を、サイト上の一覧から自動で非表示にする
function hide_sold_out_foods( $query ) {
  if ( ! is_admin() && $query->is_main_query() ) {
    if ( is_post_type_archive( 'food' ) || is_tax( 'food_cat' ) ) {
      $meta_query = $query->get( 'meta_query' );
      if ( ! is_array( $meta_query ) ) {
        $meta_query = array();
      }
      $meta_query[] = array(
        'relation' => 'OR',
        array(
          'key'     => '_food_sold_out',
          'value'   => '1',
          'compare' => '!=',
        ),
        array(
          'key'     => '_food_sold_out',
          'compare' => 'NOT EXISTS',
        ),
      );
      $query->set( 'meta_query', $meta_query );
    }
  }
}
add_action( 'pre_get_posts', 'hide_sold_out_foods' );

add_action( 'init', function() {
  global $wp_post_types;
  $labels = &$wp_post_types['post']->labels;
  $labels->name          = '新着情報';
  $labels->singular_name = '新着情報';
  $labels->add_new       = '新規追加';
  $labels->add_new_item  = '新しく追加';
  $labels->edit_item     = '新着情報を編集';
  $labels->menu_name     = '新着情報一覧';
  remove_post_type_support( 'post', 'editor' );
  remove_post_type_support( 'post', 'thumbnail' );
  unregister_taxonomy_for_object_type( 'category', 'post' );
  unregister_taxonomy_for_object_type( 'post_tag', 'post' );
});

add_action( 'admin_enqueue_scripts', function( $hook ) {
  if ( $hook === 'post.php' || $hook === 'post-new.php' ) {
    wp_enqueue_media();
  }
});

add_action( 'add_meta_boxes', function() {
  add_meta_box(
    'info_custom_box',
    '新着情報の内容（文章・写真）',
    'render_info_custom_box',
    'post',
    'normal',
    'high'
  );
});

function render_info_custom_box( $post ) {
  wp_nonce_field( 'save_info_custom_box', 'info_custom_nonce' );
  $text = get_post_meta( $post->ID, '_info_text', true );
  $imgs = get_post_meta( $post->ID, '_info_imgs', true );
  if ( ! is_array( $imgs ) ) $imgs = array();
  ?>
  <p style="margin-bottom: 16px;">
    <label style="font-weight:bold; display:block; margin-bottom:6px;">お知らせ文章</label>
    <textarea name="info_text" rows="6" style="width:100%; padding:8px;" placeholder="例：12月の営業カレンダーです。クリスマスケーキのご予約も承っております。"><?php echo esc_textarea( $text ); ?></textarea>
  </p>

  <p style="font-weight:bold; margin-bottom:8px;">写真（必要な枚数だけ選択してください・最大4枚）</p>
  <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap:16px;">
    <?php for ( $i = 0; $i < 4; $i++ ) :
      $img_id  = isset( $imgs[$i] ) ? $imgs[$i] : '';
      $img_url = $img_id ? wp_get_attachment_image_url( $img_id, 'medium' ) : '';
    ?>
      <div class="info-img-field" style="border:1px solid #ddd; padding:10px; text-align:center; background:#fafafa;">
        <div style="margin-bottom:8px; font-size:12px; color:#666;">写真 <?php echo $i + 1; ?></div>
        <div class="info-img-preview" style="min-height:100px; display:flex; align-items:center; justify-content:center; margin-bottom:8px;">
          <?php if ( $img_url ) : ?>
            <img src="<?php echo esc_url( $img_url ); ?>" style="max-width:100%; max-height:120px;">
          <?php else : ?>
            <span style="color:#aaa; font-size:12px;">未選択</span>
          <?php endif; ?>
        </div>
        <input type="hidden" name="info_imgs[]" value="<?php echo esc_attr( $img_id ); ?>" class="info-img-id">
        <button type="button" class="button info-img-select">画像を選択</button>
        <button type="button" class="button info-img-remove" style="margin-left:4px; <?php echo $img_url ? '' : 'display:none;'; ?>">削除</button>
      </div>
    <?php endfor; ?>
  </div>

  <script>
  jQuery(function($){
    $('.info-img-select').on('click', function(e){
      e.preventDefault();
      var box = $(this).closest('.info-img-field');
      var frame = wp.media({ title: '画像を選択', button: { text: 'この画像を使う' }, multiple: false });
      frame.on('select', function(){
        var attachment = frame.state().get('selection').first().toJSON();
        box.find('.info-img-id').val(attachment.id);
        box.find('.info-img-preview').html('<img src="' + attachment.url + '" style="max-width:100%; max-height:120px;">');
        box.find('.info-img-remove').show();
      });
      frame.open();
    });
    $('.info-img-remove').on('click', function(e){
      e.preventDefault();
      var box = $(this).closest('.info-img-field');
      box.find('.info-img-id').val('');
      box.find('.info-img-preview').html('<span style="color:#aaa; font-size:12px;">未選択</span>');
      $(this).hide();
    });
  });
  </script>
  <?php
}

add_action( 'save_post', function( $post_id ) {
  if ( ! isset( $_POST['info_custom_nonce'] ) || ! wp_verify_nonce( $_POST['info_custom_nonce'], 'save_info_custom_box' ) ) return;
  if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
  if ( isset( $_POST['info_text'] ) ) {
    update_post_meta( $post_id, '_info_text', sanitize_textarea_field( $_POST['info_text'] ) );
  }
  if ( isset( $_POST['info_imgs'] ) && is_array( $_POST['info_imgs'] ) ) {
    $clean_imgs = array_values( array_filter( array_map( 'intval', $_POST['info_imgs'] ) ) );
    update_post_meta( $post_id, '_info_imgs', $clean_imgs );
  }
});

// 投稿・商品編集画面から EWWW の英語ボックスを確実に非表示にする
add_action( 'admin_footer', function() {
  global $pagenow;
  if ( $pagenow === 'post.php' || $pagenow === 'post-new.php' ) :
  ?>
  <script>
  jQuery(function($){
    $('.postbox').each(function(){
      if ( $(this).find('.hndle, h2').text().indexOf('EWWW Image Optimizer') !== -1 ) {
        $(this).hide();
      }
    });
  });
  </script>
  <?php
  endif;
});

// トップページのスクロール位置を記憶し、「ホームへ戻る」クリック時に元の位置へ復元する
add_action( 'wp_footer', function() {
  ?>
  <script>
  document.addEventListener('DOMContentLoaded', function() {
    var isHome = <?php echo is_front_page() ? 'true' : 'false'; ?>;

    if (isHome) {
      var savedPos = sessionStorage.getItem('homeScrollPos');
      var shouldRestore = sessionStorage.getItem('restoreHomeScroll');
      if (shouldRestore === '1' && savedPos !== null) {
        window.scrollTo(0, parseInt(savedPos, 10));
      }
      sessionStorage.removeItem('restoreHomeScroll');

      document.querySelectorAll('a').forEach(function(link) {
        link.addEventListener('click', function() {
          sessionStorage.setItem('homeScrollPos', window.scrollY);
        });
      });
    } else {
      document.querySelectorAll('.js-back-home').forEach(function(btn) {
        btn.addEventListener('click', function() {
          sessionStorage.setItem('restoreHomeScroll', '1');
        });
      });
    }
  });
  </script>
  <?php
});

// ===================================================
// 「価格（food_price）」カスタムタクソノミー設定
// ===================================================
function create_food_price_taxonomy() {
  register_taxonomy(
    'food_price',
    'food',
    array(
      'labels' => array(
        'name'          => '価格一覧',
        'singular_name' => '価格',
        'add_new_item'  => '新しく追加',
        'new_item_name' => '例：500',
      ),
      'hierarchical' => true,
      'public'       => true,
      'show_in_rest' => false,
    )
  );
}
add_action( 'init', 'create_food_price_taxonomy' );

// 管理画面「価格一覧」の画面を表示するときだけ、安い順（数値の昇順）に並べる
function sort_food_price_terms_numerically_sql( $pieces, $taxonomies, $args ) {
  global $pagenow;
  if ( ! is_admin() || $pagenow !== 'edit-tags.php' ) {
    return $pieces;
  }
  if ( isset( $_GET['taxonomy'] ) && $_GET['taxonomy'] === 'food_price' && is_array( $taxonomies ) && in_array( 'food_price', $taxonomies, true ) ) {
    if ( ! empty( $pieces['orderby'] ) ) {
      $pieces['orderby'] = 'ORDER BY CAST(t.name AS UNSIGNED)';
      $pieces['order']   = 'ASC';
    }
  }
  return $pieces;
}
add_filter( 'terms_clauses', 'sort_food_price_terms_numerically_sql', 10, 3 );

// 「価格（food_price）」の管理画面を超シンプルにし、入力欄を数字のみに制限
function customize_food_price_admin_screen() {
  $screen = get_current_screen();

  if ( $screen && $screen->taxonomy === 'food_price' ) {
    ?>
    <style>
      .term-slug-wrap,
      .term-parent-wrap,
      .term-description-wrap,
      .wp-list-table .column-description,
      .wp-list-table .column-slug {
        display: none !important;
      }
    </style>
    <script>
      document.addEventListener('DOMContentLoaded', function() {
        const nameLabel = document.querySelector('label[for="tag-name"]');
        if (nameLabel) nameLabel.textContent = '価格（数字のみ）';

        const nameDesc = document.querySelector('#name-description');
        if (nameDesc) nameDesc.textContent = '半角数字のみ入力してください（例：500）。「円（税込）」やカンマは自動で付きます。';

        const nameInput = document.querySelector('#tag-name');
        if (nameInput) {
          nameInput.placeholder = '例：500';
          nameInput.setAttribute('inputmode', 'numeric');
          nameInput.setAttribute('pattern', '[0-9]+');
          nameInput.addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '');
          });
        }

        document.querySelectorAll('.wp-list-table th.column-name a span:first-child').forEach(function(el) {
          el.textContent = '価格';
        });
      });
    </script>
    <?php
  }
}
add_action( 'admin_head', 'customize_food_price_admin_screen' );

// サーバー側でも半角数字以外が追加・更新されないようにブロック
function validate_food_price_numeric_only( $term, $taxonomy ) {
  if ( $taxonomy === 'food_price' ) {
    if ( ! preg_match( '/^[0-9]+$/', $term ) ) {
      return new WP_Error(
        'invalid_price',
        '価格は半角数字のみで入力してください（例：500）。「円」やカンマは不要です。'
      );
    }
  }
  return $term;
}
add_filter( 'pre_insert_term', 'validate_food_price_numeric_only', 10, 2 );

// 左メニュー「ケーキ・お菓子」内の「価格一覧」と「カテゴリー」の順番を入れ替える
function reorder_food_submenu() {
  global $submenu;
  $parent = 'edit.php?post_type=food';

  if ( ! isset( $submenu[ $parent ] ) ) {
    return;
  }

  $price_key = null;
  $cat_key   = null;

  foreach ( $submenu[ $parent ] as $key => $item ) {
    if ( strpos( $item[2], 'taxonomy=food_price' ) !== false ) {
      $price_key = $key;
    } elseif ( strpos( $item[2], 'taxonomy=food_cat' ) !== false ) {
      $cat_key = $key;
    }
  }

  if ( $price_key !== null && $cat_key !== null ) {
    $temp = $submenu[ $parent ][ $price_key ];
    $submenu[ $parent ][ $price_key ] = $submenu[ $parent ][ $cat_key ];
    $submenu[ $parent ][ $cat_key ]   = $temp;
  }
}
add_action( 'admin_menu', 'reorder_food_submenu', 999 );

// 管理画面の「ケーキ一覧」に、画像・価格・説明文・売り切れ状態の列を追加
function add_food_admin_columns( $columns ) {
  $new_columns = array();
  foreach ( $columns as $key => $value ) {
    if ( $key === 'title' ) {
      $new_columns['title']        = '商品名';
      $new_columns['food_thumb']   = '画像';
      $new_columns['food_price']   = '価格';
      $new_columns['food_desc']    = '説明文';
      $new_columns['food_soldout'] = '状態';
    } else {
      $new_columns[ $key ] = $value;
    }
  }
  return $new_columns;
}
add_filter( 'manage_food_posts_columns', 'add_food_admin_columns' );

// 追加した列の中身を表示
function show_food_admin_column_content( $column_name, $post_id ) {
  if ( $column_name === 'food_thumb' ) {
    if ( has_post_thumbnail( $post_id ) ) {
      echo get_the_post_thumbnail( $post_id, array( 60, 60 ), array( 'style' => 'width:60px; height:60px; object-fit:cover; border-radius:12px;' ) );
    } else {
      echo '<span style="color:#aaa;">なし</span>';
    }
  }

  if ( $column_name === 'food_price' ) {
    $terms = get_the_terms( $post_id, 'food_price' );
    if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
      echo esc_html( number_format( (int) $terms[0]->name ) ) . '円';
    } else {
      echo '<span style="color:#aaa;">未設定</span>';
    }
  }

  if ( $column_name === 'food_desc' ) {
    $desc = get_post_meta( $post_id, '_food_desc', true );
    if ( $desc ) {
      echo esc_html( mb_strimwidth( $desc, 0, 60, '…', 'UTF-8' ) );
    } else {
      echo '<span style="color:#aaa;">未入力</span>';
    }
  }

  if ( $column_name === 'food_soldout' ) {
    $is_sold_out = get_post_meta( $post_id, '_food_sold_out', true );
    if ( $is_sold_out === '1' ) {
      echo '<span style="display:inline-block; padding:2px 8px; background:#d63638; color:#fff; border-radius:3px; font-size:12px; font-weight:bold;">売り切れ</span>';
    } else {
      echo '<span style="color:#2271b1; font-size:12px;">販売中</span>';
    }
  }
}
add_action( 'manage_food_posts_custom_column', 'show_food_admin_column_content', 10, 2 );

// 管理画面用のCSSを読み込む
add_action( 'admin_enqueue_scripts', function() {
  $admin_css_path = get_template_directory() . '/css/admin.min.css';
  if ( file_exists( $admin_css_path ) ) {
    wp_enqueue_style(
      'grindelwald-admin-style',
      get_template_directory_uri() . '/css/admin.min.css',
      array(),
      filemtime( $admin_css_path )
    );
  }
} );

// 投稿画面からその場で新しい値段（food_price）を登録するAjax処理
add_action( 'wp_ajax_add_food_price_ajax', function() {
  check_ajax_referer( 'add_food_price_nonce', 'nonce' );

  if ( ! current_user_can( 'edit_posts' ) ) {
    wp_send_json_error( '権限がありません' );
  }

  $raw_price = isset( $_POST['price'] ) ? $_POST['price'] : '';
  $price     = preg_replace( '/[^0-9]/', '', $raw_price );

  if ( $price === '' ) {
    wp_send_json_error( '半角数字で入力してください' );
  }

  $term = term_exists( $price, 'food_price' );
  if ( ! $term ) {
    $term = wp_insert_term( $price, 'food_price' );
  }

  if ( is_wp_error( $term ) ) {
    wp_send_json_error( $term->get_error_message() );
  }

  wp_send_json_success( array(
    'term_id' => (int) $term['term_id'],
    'label'   => number_format( (int) $price ) . '円',
  ) );
} );
