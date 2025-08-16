<?php
add_shortcode('wc_ps_product_slider','wc_ps_product_slider_layout');
function wc_ps_product_slider_layout(){
$product_slider = wc_ps_find_product_slider();
if($product_slider):
   /* var_dump($product_slider);*/
?>
    <section class="e-banner-wrapper e-banner-cloth">
        <div class="e-banner-inwrap">
            <div class="swiper-container">
                <div class="swiper-wrapper">
                    
                    <?php
                    $i=1;
                    foreach($product_slider as $item): ?>
                    <div class="swiper-slide">
                        <div class="e-inner-slide slide1">
                            <div class="row">
                                <div class="right-section">
                                    <div class="e-banner-text">
                                        <h4 class="e-banner-subtitle e-bg-subtitle e-animation-right"><?php echo $item->top_title ?></h4>
                                        <h2 class="e-banner-title e-animation-left"><?php echo $item->main_title_one ?><br> <span><?php  echo $item->main_title_two?> </span></h2>
                                        <p class="e-banner-des e-animation-left"><?php echo $item->sub_title ?></p>
                                        <div class="banner-btn-wrap e-animation-left">
                                            <a class="e-btn white banner-btn" href="<?php echo $item->p_permalink  ?>">اکنون بخرید
                                                <span><svg xmlns:xlink="http://www.w3.org/1999/xlink" width="15px" height="20px"> <path fill-rule="evenodd" fill="rgb(122, 183, 186)" d="M14.465,18.485 L13.480,5.998 C13.441,5.519 13.082,5.159 12.643,5.159 L10.869,5.159 L10.869,4.371 C10.869,2.285 9.363,0.588 7.512,0.588 C5.663,0.588 4.157,2.285 4.157,4.371 L4.157,5.159 L2.381,5.159 C1.942,5.159 1.582,5.519 1.545,5.998 L0.555,18.542 C0.536,18.791 0.611,19.040 0.761,19.228 C0.920,19.426 1.150,19.539 1.391,19.539 L13.634,19.539 C14.097,19.539 14.474,19.128 14.474,18.622 C14.474,18.574 14.471,18.529 14.465,18.485 ZM2.306,17.703 L3.151,6.994 L4.157,6.994 L4.157,7.922 C4.157,8.428 4.534,8.840 4.996,8.840 C5.458,8.840 5.835,8.428 5.835,7.922 L5.835,6.994 L9.190,6.994 L9.190,7.922 C9.190,8.428 9.567,8.840 10.030,8.840 C10.492,8.840 10.869,8.428 10.869,7.922 L10.869,6.994 L11.874,6.994 L12.718,17.703 L2.306,17.703 ZM5.835,5.159 L5.835,4.371 C5.835,3.297 6.587,2.424 7.512,2.424 C8.438,2.424 9.190,3.297 9.190,4.371 L9.190,5.159 L5.835,5.159 Z"/> </svg></span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="left-section">
                                    <div class="e-banner-img">
                                        <img src="<?php echo $item->p_image ?>" alt="image" class="img-fluid">
                                    </div>
                                </div>
                            </div>
                        
                        </div>
                    </div>
                        <style>
                            .e-banner-wrapper .swiper-pagination-bullet:nth-child(0<?php echo $i ?>):after {
                                content: "0<?php echo $i ?>";
                            }
                        </style>
                 <?php
                    $i++;
                    
                    endforeach; ?>
                
                </div>
                
                <!-- Add Arrows -->
                <div class="swiper-button-next e-swiper-next">
                <span>
                    <svg xmlns:xlink="http://www.w3.org/1999/xlink" width="8px" height="16px"><path fill-rule="evenodd" fill="rgb(122, 183, 186)" d="M1.723,15.744 C1.583,15.909 1.396,15.999 1.196,15.999 C0.997,15.999 0.810,15.909 0.670,15.744 L0.223,15.219 C-0.067,14.877 -0.067,14.323 0.223,13.982 L5.312,8.003 L0.218,2.017 C0.078,1.852 0.000,1.632 0.000,1.398 C0.000,1.163 0.078,0.944 0.218,0.779 L0.664,0.255 C0.804,0.090 0.991,-0.001 1.191,-0.001 C1.390,-0.001 1.577,0.090 1.718,0.255 L7.783,7.381 C7.924,7.547 8.001,7.768 8.000,8.002 C8.001,8.238 7.924,8.458 7.783,8.624 L1.723,15.744 Z"/></svg>

                </span>
                </div>
                <div class="swiper-button-prev e-swiper-pre">
                    <svg xmlns:xlink="http://www.w3.org/1999/xlink" width="8px" height="16px"><path fill-rule="evenodd" fill="rgb(122, 183, 186)" d="M6.277,15.744 C6.417,15.909 6.604,15.999 6.803,15.999 C7.003,15.999 7.190,15.909 7.330,15.744 L7.776,15.219 C8.067,14.877 8.067,14.323 7.776,13.982 L2.688,8.003 L7.782,2.017 C7.922,1.852 8.000,1.632 8.000,1.398 C8.000,1.163 7.922,0.944 7.782,0.779 L7.336,0.255 C7.195,0.090 7.008,-0.001 6.809,-0.001 C6.610,-0.001 6.422,0.090 6.282,0.255 L0.217,7.381 C0.076,7.547 -0.001,7.768 -0.000,8.002 C-0.001,8.238 0.076,8.458 0.217,8.624 L6.277,15.744 Z"/></svg>
                </div>
                <!-- Add Pagination -->
                <div class="swiper-pagination"></div>
            </div>
        
        </div>
    </section>
<?php else:?>
<div>ابتدا یک تصویر برای اسلایدر محصولات انتخاب نمایید!</div>
<?php endif;?>
<?php
}

