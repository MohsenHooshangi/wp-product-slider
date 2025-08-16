jQuery(document).ready(function ($) {
    $('.wc-ps-add-input-section').on('click', function (e) {
        e.preventDefault();
        $('.form-inner-wrapper').append('<div class="wc-ps-form-inner v-my-16">\n' +
            '                <div class="v-input-field">\n' +
            '                    <label for="top-title">عنوان بالا</label>\n' +
            '                    <input id="top-title" class="v-form-input" type="text" name="top_title[]" placeholder="عنوان بالای اسلایدر...">\n' +
            '                </div>\n' +
            '                <div class="v-input-field">\n' +
            '                    <label for="top-title">عنوان اصلی اول</label>\n' +
            '                    <input id="top-title" class="v-form-input" name="main_title_one[]" type="text" placeholder="عنوان اصلی اول ...">\n' +
            '                </div>\n' +
            '                <div class="v-input-field">\n' +
            '                    <label for="top-title">عنوان دوم</label>\n' +
            '                    <input id="top-title" class="v-form-input" name="main_title_two[]" type="text" placeholder="عنوان اصلی دوم ...">\n' +
            '                </div>\n' +
            '                <div class="v-input-field">\n' +
            '                    <label for="top-title">عنوان فرعی</label>\n' +
            '                    <input id="top-title" class="v-form-input" name="sub_title[]" type="text" placeholder="عنوان فرعی ...">\n' +
            '                </div>\n' +
            '                <div class="v-input-field">\n' +
            '                    <label for="top-title">آدرس ارجا</label>\n' +
            '                    <input id="top-title" class="v-form-input" name="p_permalink[]"  type="text" placeholder="آدرس ارجا ...">\n' +
            '                </div>\n' +
            '                <div class="v-input-field">\n' +
            '                    <label for="top-title">آدرس تصویر</label>\n' +
            '                    <input id="top-title" class="v-form-input" name="p_image[]" type="text" placeholder="آدرس تصویر ...">\n' +
            '                </div>\n' +
            '            </div>');
    });
    $('.wc-ps-delete-input-section').on('click', function (e) {
        e.preventDefault();
        $('.form-inner-wrapper').children().last().remove();
   /*     $('.form-inner-wrapper').find('.wc-ps-form-inner:last').remove();*/
    });
})