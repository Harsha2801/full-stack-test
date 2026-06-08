<?php

require 'db.php';

$slides = [];

$result = $conn->query("
    SELECT *
    FROM slides
    ORDER BY tab_id, sort_order
");

while($row = $result->fetch_assoc()){
    $slides[$row['tab_id']][] = $row;
}

$defaultSlide = $slides[1][0];
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<title>WPoets Assignment</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="assets/css/style.css">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css"/>

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css"/>

</head>

<body>

<section class="delphian-section">

    <div class="container">

        <div class="text-center mb-5">

            <h1>DelphianLogic in Action</h1>

            <p>
                Lorem ipsum dolor sit amet, consectetuer adipiscing elit.
                Aenean commodo
            </p>

        </div>

        <div class="mobile-accordion">

<?php
foreach($slides as $tabId => $tabSlides):

    $tabData = $conn->query("
        SELECT *
        FROM tabs
        WHERE id = $tabId
    ")->fetch_assoc();

    $firstSlide = $tabSlides[0];
?>

<div class="accordion-item-custom">

    <div class="accordion-header-custom">

        <div class="accordion-title">
            <img
                src="assets/images/<?= $tabData['icon']; ?>"
                width="40">

            <span><?= $tabData['title']; ?></span>
        </div>

        <img
            class="accordion-icon"
            src="assets/images/plus-01.svg"
            width="24">

    </div>

 <div class="accordion-content-custom">

    <div class="mobile-slider">

        <?php foreach($tabSlides as $slide): ?>

        <div>

            <div
                class="mobile-slide-bg"
                style="background-image:url('assets/images/<?= $slide['image']; ?>')">

                <span class="tag-line">
                    <?= $slide['tag_line']; ?>
                </span>

                <h2>
                    <?= $slide['heading']; ?>
                </h2>

                <a href="#">
                    <?= $slide['button_text']; ?>
                </a>

            </div>

        </div>

        <?php endforeach; ?>

    </div>

</div>

</div>

<?php endforeach; ?>

</div>

    <div class="desktop-layout">
<div class="row g-0 align-items-start">

            <!-- Column 1 -->
         <div class="col-lg-3">

<?php
$first = true;

foreach($slides as $tabId => $tabSlides):

   $tabData = $conn->query("
    SELECT *
    FROM tabs
    WHERE id = $tabId
")->fetch_assoc();
?>

<div
    class="tab-box <?= $first ? 'active-tab' : ''; ?>"
    data-tab="<?= $tabId; ?>">

    <img
        src="assets/images/<?= $tabData['icon']; ?>"
        width="40"
        class="me-3">

    <?= $tabData['title']; ?>

</div>

<?php
$first = false;
endforeach;
?>

</div>

            <!-- Column 2 -->
     <div class="col-lg-5">

<div id="slider-wrapper">

<?php foreach($slides[1] as $slide): ?>

<div class="slider-content">

    <span class="tag-line">
        <?= $slide['tag_line']; ?>
    </span>

    <h2>
        <?= $slide['heading']; ?>
    </h2>

    <a href="#">
        <?= $slide['button_text']; ?>
    </a>

</div>

<?php endforeach; ?>

</div>

</div>

            <!-- Column 3 -->
       <div class="col-lg-4">

<div class="image-box">

    <img
        id="slide-image"
        src="assets/images/<?= $defaultSlide['image']; ?>"
        class="img-fluid">

</div>

</div>

       </div>
</div>

    </div>

</section>

<!-- JS -->

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>

<script>

const slidesData = <?= json_encode($slides); ?>;

$(document).ready(function(){

    // ==========================
    // DESKTOP SLIDER
    // ==========================

    $('#slider-wrapper').slick({
        dots: true,
        arrows: false,
        infinite: true,
        autoplay: true,
        autoplaySpeed: 3000,
        speed: 500
    });

    // ==========================
    // DESKTOP TAB CLICK
    // ==========================

    $('.tab-box').on('click', function(){

        $('.tab-box').removeClass('active-tab');
        $(this).addClass('active-tab');

        let tabId = $(this).data('tab');
        let slides = slidesData[tabId];

        if ($('#slider-wrapper').hasClass('slick-initialized')) {
            $('#slider-wrapper').slick('unslick');
        }

        let html = '';

        slides.forEach(function(slide){

            html += `
                <div class="slider-content">

                    <span class="tag-line">
                        ${slide.tag_line}
                    </span>

                    <h2>
                        ${slide.heading}
                    </h2>

                    <a href="#">
                        ${slide.button_text}
                    </a>

                </div>
            `;
        });

        $('#slider-wrapper').html(html);

        $('#slider-wrapper').slick({
            dots: true,
            arrows: false,
            infinite: true,
            autoplay: true,
            autoplaySpeed: 3000,
            speed: 500
        });

        $('#slide-image').attr(
            'src',
            'assets/images/' + slides[0].image
        );

    });

    // ==========================
    // DESKTOP IMAGE SYNC
    // ==========================

    $('#slider-wrapper').on(
        'afterChange',
        function(event, slick, currentSlide){

            let activeTab = $('.active-tab').data('tab');

            let slide =
                slidesData[activeTab][currentSlide];

            if(slide){

                $('#slide-image').attr(
                    'src',
                    'assets/images/' + slide.image
                );

            }

        }
    );

    // ==========================
    // MOBILE ACCORDION
    // ==========================

    $('.accordion-content-custom').hide();

    $('.accordion-item-custom:first .accordion-content-custom')
        .show();

    $('.accordion-item-custom:first .accordion-icon')
        .attr(
            'src',
            'assets/images/minus-01.svg'
        );

    // first mobile slider

    $('.accordion-item-custom:first .mobile-slider')
        .slick({
            dots:true,
            arrows:false,
            infinite:true,
            autoplay:true,
            autoplaySpeed:3000
        });

    // ==========================
    // MOBILE ACCORDION CLICK
    // ==========================

    $('.accordion-header-custom').on('click', function(){

        let content =
            $(this).next('.accordion-content-custom');

        let slider =
            content.find('.mobile-slider');

        if(content.is(':visible')){

            content.slideUp();

            $(this)
            .find('.accordion-icon')
            .attr(
                'src',
                'assets/images/plus-01.svg'
            );

        }else{

            $('.accordion-content-custom')
                .slideUp();

            $('.accordion-icon')
                .attr(
                    'src',
                    'assets/images/plus-01.svg'
                );

            content.slideDown();

            $(this)
            .find('.accordion-icon')
            .attr(
                'src',
                'assets/images/minus-01.svg'
            );

            setTimeout(function(){

                if(
                    slider.length &&
                    !slider.hasClass('slick-initialized')
                ){

                    slider.slick({
                        dots:true,
                        arrows:false,
                        infinite:true,
                        autoplay:true,
                        autoplaySpeed:3000
                    });

                }

            },300);

        }

    });

});

</script>

</body>
</html>