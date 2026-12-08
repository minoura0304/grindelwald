<?php
function grindelwald_enqueue_scripts() {
  wp_enqueue_style(
    'destyle',
    get_template_directory_uri() . '/css/destyle.min.css',
    array(),
    filemtime( get_template_directory() . '/css/destyle.min.css' )
  );

  wp_enqueue_style(
    'fontawesome',
    get_template_directory_uri() . '/css/vendor/fontawesome.min.css',
    array(),
    filemtime( get_template_directory() . '/css/vendor/fontawesome.min.css' )
  );

  wp_enqueue_style(
    'grindelwald-style',
    get_template_directory_uri() . '/css/style.css',
    array( 'destyle' ),
    filemtime( get_template_directory() . '/css/style.css' )
  );

  wp_enqueue_script(
    'grindelwald-script',
    get_template_directory_uri() . '/js/main.js',
    array(),
    filemtime( get_template_directory() . '/js/main.js' ),
    array(
      'in_footer' => false,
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
        'name'          => 'ケーキ・お菓子',
        'singular_name' => 'ケーキ・お菓子',
        'add_new'       => '新規追加',
        'add_new_item'  => '新しいケーキ・お菓子を追加',
        'edit_item'     => 'ケーキ・お菓子を編集',
      ),
      'public'        => true,
      'has_archive'   => true,
      'menu_position' => 5,
      'menu_icon'     => 'dashicons-carrot',
      'supports'      => array( 'title', 'thumbnail' ),
      'show_in_rest'  => false, // ← true から false に変更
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
      'meta_box_cb'  => 'render_food_cat_radio_box',
    )
  );
}
add_action( 'init', 'create_post_type_food' );
function render_food_cat_radio_box( $post, $box ) {
  $terms = get_terms( array(
    'taxonomy'   => 'food_cat',
    'hide_empty' => false,
  ) );

  if ( is_wp_error( $terms ) || empty( $terms ) ) {
    echo '<p>カテゴリーが登録されていません。</p>';
    return;
  }

  $current_terms = wp_get_object_terms( $post->ID, 'food_cat', array( 'fields' => 'ids' ) );
  $selected_id   = ! empty( $current_terms ) ? $current_terms[0] : $terms[0]->term_id;
  ?>
  <div id="taxonomy-food_cat" class="categorydiv">
    <input type="hidden" name="tax_input[food_cat][]" value="0" />
    <ul style="margin: 8px 0;">
      <?php foreach ( $terms as $term ) : ?>
        <li style="margin-bottom: 8px;">
          <label style="cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
            <input
              type="radio"
              name="tax_input[food_cat][]"
              value="<?php echo esc_attr( $term->term_id ); ?>"
              <?php checked( $selected_id, $term->term_id ); ?>
            />
            <span><?php echo esc_html( $term->name ); ?></span>
          </label>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
  <?php
}

add_theme_support( 'post-thumbnails' );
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

// 専用フォームの画面表示
function render_food_custom_fields( $post ) {
  wp_nonce_field( 'save_food_custom_data', 'food_custom_nonce' );
  $price = get_post_meta( $post->ID, '_food_price', true );
  $desc  = get_post_meta( $post->ID, '_food_desc', true );
  ?>
  <div style="padding: 10px 0;">
    <p style="margin-bottom: 16px;">
      <label for="food_price_field" style="display:block; font-weight:bold; margin-bottom:6px;">① 値段（半角数字のみ入力）</label>
      <input type="number" id="food_price_field" name="food_price_field" value="<?php echo esc_attr( $price ); ?>" style="width: 150px;" placeholder="450" min="0" /> 円
      <span style="display:block; color:#666; font-size:12px; margin-top:4px;">※数字だけ入力してください（例：450 →「450円」と自動表示されます）</span>
    </p>
    <p>
      <label for="food_desc_field" style="display:block; font-weight:bold; margin-bottom:6px;">② 商品の説明文（タップした詳細画面に表示されます）</label>
      <textarea id="food_desc_field" name="food_desc_field" rows="4" style="width: 100%;" placeholder="例：ふわふわのスポンジに甘さ控えめの生クリームと旬のいちごをサンドしました。"><?php echo esc_textarea( $desc ); ?></textarea>
    </p>
  </div>
  <?php
}

// 入力された値段と説明文を保存する処理
function save_food_custom_data( $post_id ) {
  if ( ! isset( $_POST['food_custom_nonce'] ) || ! wp_verify_nonce( $_POST['food_custom_nonce'], 'save_food_custom_data' ) ) {
    return;
  }
  if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
    return;
  }
  if ( isset( $_POST['food_price_field'] ) ) {
    update_post_meta( $post_id, '_food_price', sanitize_text_field( $_POST['food_price_field'] ) );
  }
  if ( isset( $_POST['food_desc_field'] ) ) {
    update_post_meta( $post_id, '_food_desc', sanitize_textarea_field( $_POST['food_desc_field'] ) );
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

add_action( 'init', function() {
  global $wp_post_types;
  $labels = &$wp_post_types['post']->labels;
  $labels->name          = '新着情報';
  $labels->singular_name = '新着情報';
  $labels->add_new       = '新規追加';
  $labels->add_new_item  = '新着情報を追加';
  $labels->edit_item     = '新着情報を編集';
  $labels->menu_name     = '新着情報';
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

// FontAwesomeのCSSを非同期読み込みにしてレンダリングブロックを解除
add_filter( 'style_loader_tag', function( $html, $handle ) {
    if ( $handle === 'fontawesome' ) {
        return str_replace( "media='all'", "media='print' onload=\"this.media='all'\"", $html );
    }
    return $html;
}, 10, 2 );
