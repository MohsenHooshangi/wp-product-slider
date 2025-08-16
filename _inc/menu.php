<?php
add_action('admin_menu', 'wc_ps_setting_menu');
function wc_ps_setting_menu()
{
    add_submenu_page(
        'woocommerce',
        'تنظیمات پلاگین اسلایدر محصولات',
        ' پلاگین اسلایدر محصولات',
        'manage_options',
        'wc_ps_product_slider',
        'wc_ps_product_slider_callback'
    );
}

function wc_ps_product_slider_callback()
{
    if ($_POST['wc_ps_submit']) {
        var_dump($_POST);
        global $wpdb;
        $table = $wpdb->prefix . 'wc_product_slider';
        $fields_count = count($_POST['top_title']);
        /*  var_dump($fields_count);*/
        if ($fields_count >= 1) {
            for ($i = 0; $i < $fields_count; $i++) {
                if ($_POST['top_title'][$i] == '' || $_POST['main_title_one'][$i] == '' || $_POST['main_title_two'][$i] == '' || $_POST['sub_title'][$i] == '' || $_POST['p_permalink'][$i] == '' || $_POST['p_image'][$i] == '') {
                    echo '<script>alert("تکمیل تمامی فیلدها الزامی می باشد!!!")</script>';
                    break;
                } else {
                    $data = [
                        'top_title' => sanitize_text_field($_POST['top_title'][$i]),
                        'main_title_one' => sanitize_text_field($_POST['main_title_one'][$i]),
                        'main_title_two' => sanitize_text_field($_POST['main_title_two'][$i]),
                        'sub_title' => sanitize_text_field($_POST['sub_title'][$i]),
                        'p_permalink' => sanitize_text_field($_POST['p_permalink'][$i]),
                        'p_image' => sanitize_text_field($_POST['p_image'][$i]),
                    ];
                    $format=['%s','%s','%s','%s','%s','%s'];
                    $stmt = $wpdb->insert($table, $data, $format);
                    if($stmt){
                        echo '<script>alert("اطلاعات با موفقیت ذخیره گردید")</script>';
                    }else{
                        echo '<script>alert("خطا در ثبت اطلاعات!!!")</script>';
                    }
                }
            }
        }
        
        
    }
    ?>
    <h3 class="v-my-16">تنطیمات اسلایدر محصولات </h3>
    <div class="wc-ps-wrapper v-p-16">
        <div class="v-text-left">
            <a href="" class="v-btn v-button-danger wc-ps-delete-input-section">-</a>
            <a href="" class="v-btn v-button-success wc-ps-add-input-section">+</a>

        </div>
        <form action="" method="post" class="wc-ps-form">
            <div class="form-inner-wrapper">
                <div class="wc-ps-form-inner v-my-16">
                    <div class="v-input-field">
                        <label for="top-title">عنوان بالا</label>
                        <input id="top-title" class="v-form-input" type="text" name="top_title[]"
                               placeholder="عنوان بالای اسلایدر...">
                    </div>
                    <div class="v-input-field">
                        <label for="top-title">عنوان اصلی اول</label>
                        <input id="top-title" class="v-form-input" name="main_title_one[]" type="text"
                               placeholder="عنوان اصلی اول ...">
                    </div>
                    <div class="v-input-field">
                        <label for="top-title">عنوان دوم</label>
                        <input id="top-title" class="v-form-input" name="main_title_two[]" type="text"
                               placeholder="عنوان اصلی دوم ...">
                    </div>
                    <div class="v-input-field">
                        <label for="top-title">عنوان فرعی</label>
                        <input id="top-title" class="v-form-input" name="sub_title[]" type="text"
                               placeholder="عنوان فرعی ...">
                    </div>
                    <div class="v-input-field">
                        <label for="top-title">آدرس ارجا</label>
                        <input id="top-title" class="v-form-input" name="p_permalink[]" type="text"
                               placeholder="آدرس ارجا ...">
                    </div>
                    <div class="v-input-field">
                        <label for="top-title">آدرس تصویر</label>
                        <input id="top-title" class="v-form-input" name="p_image[]" type="text"
                               placeholder="آدرس تصویر ...">
                    </div>
                </div>
            </div>

            <input type="submit" name="wc_ps_submit" class="v-btn v-btn-primary" value="ذخیره">

        </form>

    </div>
    <?php
    
}
