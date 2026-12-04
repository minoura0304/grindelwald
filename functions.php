<?php
function grindelwald_enqueue_scripts() {
  wp_enqueue_style(
    'destyle',
    'https://cdn.jsdelivr.net/npm/destyle.css/destyle.min.css',
    array(),
    null
  );

  wp_enqueue_style(
    'fontawesome',
    get_template_directory_uri() . '/css/vendor/fontawesome.min.css',
    array(),
    filemtime( get_template_directory() . '/css/vendor/fontawesome.min.css' )
  );

  wp_enqueue_style(
    'google-fonts',
    'https://fonts.googleapis.com/css2?family=Kiwi+Maru:wght@500&display=optional',
    array(),
    null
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

// 1. カスタム投稿タイプ「ケーキ・お菓子（food）」とカテゴリーの登録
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
      'show_in_rest'  => true,
    )
  );

  register_taxonomy(
    'food_cat',
    'food',
    array(
      'label'        => 'カテゴリー',
      'hierarchical' => true,
      'public'       => true,
      'show_in_rest' => true,
    )
  );
}
add_action( 'init', 'create_post_type_food' );

add_theme_support( 'post-thumbnails' );

// 2. 商品情報（値段・説明文）の専用入力テンプレート（メタボックス）を作成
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
