/**
 * Elementor Ultra Pro Addon – Front-end JS  v3.0.0
 */
jQuery(function ($) {
    'use strict';

    /* ────────────────────────────────────────────────
       CARD HOVER LIFT
    ──────────────────────────────────────────────── */
    $(document).on('mouseenter','.cep-card.cep-hover-lift,.card',function(){ $(this).css('transform','translateY(-8px)'); })
               .on('mouseleave','.cep-card.cep-hover-lift,.card',function(){ $(this).css('transform',''); });

    /* ────────────────────────────────────────────────
       HERO SCROLL INDICATOR
    ──────────────────────────────────────────────── */
    $(document).on('click','.cep-hero__scroll',function(){
        var target = $(this).data('target');
        var $t = target ? $(target) : null;
        if ($t && $t.length) {
            $('html,body').animate({scrollTop:$t.offset().top-60},700);
        } else {
            var $hero = $(this).closest('.cep-hero');
            $('html,body').animate({scrollTop:$hero.offset().top+$hero.outerHeight()},700);
        }
    });

    /* ────────────────────────────────────────────────
       ANIMATED COUNTERS
    ──────────────────────────────────────────────── */
    function animateCounter($el, target, duration) {
        var start=0, inc=Math.ceil(target/(duration/16));
        var t=setInterval(function(){
            start+=inc;
            if(start>=target){$el.text(target);clearInterval(t);}
            else{$el.text(start);}
        },16);
    }
    function initCounters($wrap) {
        var dur=parseInt($wrap.data('duration'),10)||2000;
        $wrap.find('.cep-counter__number').each(function(){
            animateCounter($(this),parseInt($(this).data('target'),10)||0,dur);
        });
        $wrap.addClass('cep-counted');
    }
    if('IntersectionObserver' in window){
        var cio=new IntersectionObserver(function(entries){
            entries.forEach(function(e){
                if(e.isIntersecting){var $w=$(e.target);if(!$w.hasClass('cep-counted'))initCounters($w);cio.unobserve(e.target);}
            });
        },{threshold:.3});
        $('.cep-counters-wrap').each(function(){cio.observe(this);});
    } else {
        $('.cep-counters-wrap').each(function(){initCounters($(this));});
    }

    /* ────────────────────────────────────────────────
       TESTIMONIALS CAROUSEL
    ──────────────────────────────────────────────── */
    $('.cep-testimonials').each(function(){
        var $s=$(this),$track=$s.find('.cep-testi-track'),$items=$track.find('.cep-testi-item'),
            $dots=$s.find('.cep-testi-dots'),total=$items.length,cur=0,auto=$s.data('autoplay')=='1',timer;
        if(total<2)return;
        for(var i=0;i<total;i++){$('<span class="cep-testi-dot">').data('i',i).appendTo($dots);}
        function goTo(n){cur=(n+total)%total;$track.css('transform','translateX(-'+(cur*100)+'%)');$dots.find('.cep-testi-dot').removeClass('active').eq(cur).addClass('active');}
        $dots.on('click','.cep-testi-dot',function(){goTo($(this).data('i'));if(auto){clearInterval(timer);timer=setInterval(function(){goTo(cur+1);},5000);}});
        goTo(0);
        if(auto)timer=setInterval(function(){goTo(cur+1);},5000);
    });

    /* ────────────────────────────────────────────────
       FAQ / ACCORDION
    ──────────────────────────────────────────────── */
    $(document).on('click keypress','.cep-faq__header',function(e){
        if(e.type==='keypress'&&e.which!==13)return;
        var $item=$(this).closest('.cep-faq__item');
        var $faq=$item.closest('.cep-faq');
        var accordion=$faq.data('accordion')=='1';
        var isActive=$item.hasClass('active');
        if(accordion)$faq.find('.cep-faq__item').each(function(){$(this).removeClass('active');$(this).find('.cep-faq__body').slideUp(280);$(this).find('.cep-faq__header').attr('aria-expanded','false');});
        if(!isActive){$item.addClass('active');$item.find('.cep-faq__body').slideDown(280);$(this).attr('aria-expanded','true');}
        else{$item.removeClass('active');$item.find('.cep-faq__body').slideUp(280);$(this).attr('aria-expanded','false');}
    });

    /* ────────────────────────────────────────────────
       TABS
    ──────────────────────────────────────────────── */
    $(document).on('click','.cep-tabs__nav-item',function(){
        var $tabs=$(this).closest('.cep-tabs');
        var idx=$(this).data('tab');
        $tabs.find('.cep-tabs__nav-item').removeClass('active').attr('aria-selected','false');
        $tabs.find('.cep-tabs__panel').hide().attr('hidden',true);
        $(this).addClass('active').attr('aria-selected','true');
        $tabs.find('.cep-tabs__panel[data-panel="'+idx+'"]').show().removeAttr('hidden');
    });

    /* ────────────────────────────────────────────────
       PROGRESS BARS (Intersection Observer)
    ──────────────────────────────────────────────── */
    function animateProgress($wrap){
        $wrap.find('.cep-progress__fill').each(function(){
            var w=$(this).data('width');
            $(this).animate({width:w+'%'},900,'swing');
        });
        $wrap.find('.cep-progress__pct').each(function(){
            var $el=$(this),target=parseInt($el.data('pct'),10)||0,start=0;
            var t=setInterval(function(){start+=Math.ceil(target/60);if(start>=target){$el.text(target+'%');clearInterval(t);}else{$el.text(start+'%');}},15);
        });
        $wrap.addClass('cep-progressed');
    }
    if('IntersectionObserver' in window){
        var pio=new IntersectionObserver(function(entries){
            entries.forEach(function(e){if(e.isIntersecting){var $w=$(e.target);if(!$w.hasClass('cep-progressed'))animateProgress($w);pio.unobserve(e.target);}});
        },{threshold:.2});
        $('.cep-progress-bars[data-animate="1"]').each(function(){pio.observe(this);});
    } else {
        $('.cep-progress-bars').each(function(){animateProgress($(this));});
    }

    /* ────────────────────────────────────────────────
       IMAGE GALLERY LIGHTBOX
    ──────────────────────────────────────────────── */
    var lightboxImages=[],lightboxIndex=0;
    $(document).on('click','.cep-gallery[data-lightbox="1"] .cep-gallery__item',function(){
        var $gallery=$(this).closest('.cep-gallery');
        lightboxImages=[];
        $gallery.find('.cep-gallery__item[data-full]').each(function(){lightboxImages.push($(this).data('full'));});
        lightboxIndex=$gallery.find('.cep-gallery__item[data-full]').index(this);
        openLightbox(lightboxIndex);
    });
    function openLightbox(i){
        if(!lightboxImages.length)return;
        lightboxIndex=(i+lightboxImages.length)%lightboxImages.length;
        var $lb=$('.cep-lightbox').first();
        $lb.find('.cep-lightbox__img').attr('src',lightboxImages[lightboxIndex]);
        $lb.fadeIn(200);
        $('body').css('overflow','hidden');
    }
    $(document).on('click','.cep-lightbox__close,.cep-lightbox__backdrop',function(){$('.cep-lightbox').fadeOut(200);$('body').css('overflow','');});
    $(document).on('click','.cep-lightbox__prev',function(){openLightbox(lightboxIndex-1);});
    $(document).on('click','.cep-lightbox__next',function(){openLightbox(lightboxIndex+1);});
    $(document).on('keydown',function(e){
        var $lb=$('.cep-lightbox:visible');
        if(!$lb.length)return;
        if(e.key==='ArrowLeft')openLightbox(lightboxIndex-1);
        if(e.key==='ArrowRight')openLightbox(lightboxIndex+1);
        if(e.key==='Escape'){$lb.fadeOut(200);$('body').css('overflow','');}
    });

    /* ────────────────────────────────────────────────
       POPUP TRIGGER (native CEP modal fallback)
    ──────────────────────────────────────────────── */
    $(document).on('click','[data-cep-modal]',function(){
        var id=$(this).data('cep-modal');
        var $modal=$('#'+id);
        if(!$modal.length)return;
        var toggling=$(this).data('cep-toggle')=='1' && $modal.is(':visible');
        if(toggling){$modal.fadeOut(200);$('body').css('overflow','');}
        else{$modal.fadeIn(200);$('body').css('overflow','hidden');}
    });
    $(document).on('click','.cep-modal__close,.cep-modal__backdrop',function(){
        $(this).closest('.cep-modal').fadeOut(200);$('body').css('overflow','');
    });
    $(document).on('keydown',function(e){
        if(e.key==='Escape')$('.cep-modal:visible').fadeOut(200),$('body').css('overflow','');
    });

    /* ────────────────────────────────────────────────
       WOOCOMMERCE ADD TO CART
    ──────────────────────────────────────────────── */
    $(document).on('click','.cep-woo-card__btn',function(){
        if(!CEP||!CEP.ajax_url)return;
        var $btn=$(this);
        var pid=$btn.data('product-id');
        var nonce=$btn.data('nonce')||CEP.nonce;
        $btn.addClass('loading').find('i').attr('class','fas fa-spinner fa-spin');
        $.post(CEP.ajax_url,{action:'cep_add_to_cart',nonce:nonce,product_id:pid,qty:1},function(res){
            if(res.success){
                $btn.removeClass('loading').addClass('added').find('i').attr('class','fas fa-check');
                // Update WC cart count if fragment refresh exists
                $(document.body).trigger('wc_fragment_refresh');

                // Redirect to cart if URL exists
                if (CEP.cart_url) {
                    setTimeout(function() {
                        window.location.href = CEP.cart_url;
                    }, 500);
                }
            } else {
                $btn.removeClass('loading').find('i').attr('class','fas fa-shopping-cart');
                alert(res.data&&res.data.message?res.data.message:'Could not add to cart.');
            }
        }).fail(function(){$btn.removeClass('loading');});
    });
    // Store original button text
    $('.cep-woo-card__btn').each(function(){$(this).data('orig-text',$(this).text().trim());});

    /* ────────────────────────────────────────────────
       CONTACT FORM AJAX
    ──────────────────────────────────────────────── */
    $(document).on('click','.cep-contact-form .cep-form__btn',function(){
        var $form=$(this).closest('.cep-contact-form');
        var $msg=$form.find('.cep-form__message');
        var $btn=$(this);
        var success=$form.data('success')||'Message sent!';
        var name=$form.find('[name="cep_name"]').val().trim();
        var email=$form.find('[name="cep_email"]').val().trim();
        var message=$form.find('[name="cep_message"]').val().trim();
        if(!name||!email||!message){showMsg($msg,'error','Please fill in all required fields.');return;}
        if(!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)){showMsg($msg,'error','Please enter a valid email.');return;}
        $btn.prop('disabled',true).text('Sending…');
        $.post(CEP.ajax_url,{action:'cep_submit_form',nonce:CEP.nonce,cep_name:name,cep_email:email,cep_message:message},function(res){
            if(res.success){showMsg($msg,'success',success);$form.find('input,textarea').val('');}
            else{showMsg($msg,'error',res.data&&res.data.message?res.data.message:'Error. Try again.');}
        }).fail(function(){showMsg($msg,'error','Server error.');}).always(function(){$btn.prop('disabled',false).text($btn.data('orig')||'Send Message');});
    });
    $('.cep-contact-form .cep-form__btn').each(function(){$(this).data('orig',$(this).text().trim());});

    /* ────────────────────────────────────────────────
       HELPERS
    ──────────────────────────────────────────────── */
    function showMsg($el,type,text){$el.removeClass('success error').addClass(type).text(text).fadeIn(250);setTimeout(function(){$el.fadeOut(400);},5000);}

    /* ────────────────────────────────────────────────
       ANIMATED HEADING
    ──────────────────────────────────────────────── */
    $('.cep-anim-heading').each(function(){
        var $el=$(this);
        var words=JSON.parse($el.attr('data-words')||'[]');
        if(!words.length)return;
        var type=$el.data('animation')||'typing';
        var delay=parseInt($el.data('delay'),10)||2500;
        var typeSpeed=parseInt($el.data('type-speed'),10)||80;
        var $word=$el.find('.cep-anim-word');
        var idx=0;

        function typeWord(word,cb){
            $word.text('');
            var i=0;
            var t=setInterval(function(){
                $word.text($word.text()+word[i]);
                i++;
                if(i>=word.length){clearInterval(t);cb&&setTimeout(cb,delay-word.length*typeSpeed);}
            },typeSpeed);
        }
        function eraseWord(cb){
            var t=setInterval(function(){
                var txt=$word.text();
                if(!txt.length){clearInterval(t);cb&&cb();return;}
                $word.text(txt.slice(0,-1));
            },typeSpeed/2);
        }
        function next(){
            idx=(idx+1)%words.length;
            if(type==='typing'){
                eraseWord(function(){typeWord(words[idx],next);});
            } else {
                $word.hide().text(words[idx]).fadeIn(300);
                setTimeout(next,delay);
            }
        }
        if(type==='typing') typeWord(words[0],next);
        else setInterval(next,delay);
    });

    /* ────────────────────────────────────────────────
       VIDEO WIDGET
    ──────────────────────────────────────────────── */
    $(document).on('click','.cep-video__play',function(){
        var $wrap=$(this).closest('.cep-video-wrap');
        var embed=$wrap.data('embed');
        var mode=$wrap.data('mode')||'inline';
        var type=$wrap.data('type')||'youtube';

        if(mode==='lightbox'){
            var $lb=$wrap.find('.cep-video-lightbox');
            var $frame=$lb.find('.cep-video-lightbox__frame');
            if(type==='self'){
                $frame.html('<video src="'+embed+'" controls autoplay style="width:100%;border-radius:8px;"></video>');
            } else {
                var sep=embed.indexOf('?')>-1?'&':'?';
                $frame.html('<iframe src="'+embed+sep+'autoplay=1" allowfullscreen allow="autoplay"></iframe>');
            }
            $lb.fadeIn(200);$('body').css('overflow','hidden');
        } else {
            // Inline embed
            var $ratio=$wrap.find('.cep-video__ratio');
            if(type==='self'){
                var $v=$wrap.find('.cep-video__player');
                if($v.length){$v[0].play();} else {
                    $ratio.append('<video class="cep-video__player" src="'+embed+'" autoplay controls style="position:absolute;inset:0;width:100%;height:100%;"></video>');
                }
            } else {
                var sep2=embed.indexOf('?')>-1?'&':'?';
                $ratio.append('<iframe src="'+embed+sep2+'autoplay=1" allowfullscreen allow="autoplay" style="position:absolute;inset:0;width:100%;height:100%;border:none;"></iframe>');
            }
            $wrap.addClass('cep-playing');
        }
    });

    $(document).on('click','.cep-video-lightbox .cep-lightbox__close,.cep-video-lightbox .cep-lightbox__backdrop',function(){
        var $lb=$(this).closest('.cep-video-lightbox');
        $lb.find('.cep-video-lightbox__frame').empty();
        $lb.fadeOut(200);$('body').css('overflow','');
    });

    /* ────────────────────────────────────────────────
       SOCIAL SHARE BAR – copy link
    ──────────────────────────────────────────────── */
    $(document).on('click','.cep-share__btn[data-copy-link]',function(e){
        e.preventDefault();
        var $btn=$(this);
        var url=$btn.closest('.cep-share-bar').data('url')||window.location.href;
        if(navigator.clipboard){
            navigator.clipboard.writeText(url).then(function(){
                $btn.addClass('copied').find('i').attr('class','fas fa-check');
                setTimeout(function(){$btn.removeClass('copied').find('i').attr('class','fas fa-link');},2500);
            });
        }
    });

    /* ────────────────────────────────────────────────
       DARK MODE TOGGLE
    ──────────────────────────────────────────────── */
    $(document).on('click','.cep-dark-toggle',function(){
        var on=$('body').toggleClass('cep-dark-mode').hasClass('cep-dark-mode');
        localStorage.setItem('cep_dark_mode', on?'1':'0');
        $(this).find('i').attr('class', on?'fas fa-sun':'fas fa-moon');
    });
    // Restore saved preference
    if(localStorage.getItem('cep_dark_mode')==='1'){
        $('body').addClass('cep-dark-mode');
        $('.cep-dark-toggle i').attr('class','fas fa-sun');
    }

    /* ────────────────────────────────────────────────
       ANALYTICS – track impressions on scroll-into-view
    ──────────────────────────────────────────────── */
    if('IntersectionObserver' in window && CEP && CEP.ajax_url){
        var aio=new IntersectionObserver(function(entries){
            entries.forEach(function(e){
                if(!e.isIntersecting)return;
                var $el=$(e.target);
                var slug=$el.data('widget-slug');
                var pid=$el.data('post-id')||0;
                if(!slug)return;
                $.post(CEP.ajax_url,{action:'cep_track_impression',nonce:CEP.nonce,widget:slug,post_id:pid});
                aio.unobserve(e.target);
            });
        },{threshold:.4});
        $('[data-widget-slug]').each(function(){aio.observe(this);});
    }

    /* ────────────────────────────────────────────────────────────
       CEP SLIDER WIDGET
    ──────────────────────────────────────────────────────────── */
    $('.cep-slider__wrap').each(function () {

        var $wrap       = $(this);
        var $track      = $wrap.find('.cep-slider__track');
        var $slides     = $track.find('.cep-slider__slide');
        var total       = $slides.length;
        if ( total < 1 ) return;

        var effect       = $wrap.data('effect')          || 'slide';
        var autoplay     = $wrap.data('autoplay')        === '1' || $wrap.data('autoplay') === 1;
        var apSpeed      = parseInt( $wrap.data('autoplay-speed'),   10 ) || 5000;
        var transSpeed   = parseInt( $wrap.data('transition-speed'), 10 ) || 600;
        var pauseHover   = $wrap.data('pause-hover')     === '1' || $wrap.data('pause-hover') === 1;
        var loop         = $wrap.data('loop')            === '1' || $wrap.data('loop') === 1;
        var keyboard     = $wrap.data('keyboard')        === '1' || $wrap.data('keyboard') === 1;
        var touch        = $wrap.data('touch')           === '1' || $wrap.data('touch') === 1;

        // Find wrapper (parent of .cep-slider__wrap)
        var $container   = $wrap.closest('.cep-slider-wrapper');
        var $dotsWraps   = $container.find('.cep-slider__dots');
        var $thumbItems  = $container.find('.cep-slider__thumb-item');
        var $arrows      = $container.find('.cep-slider__arrow');
        var $counterEl   = $container.find('.cep-slider__counter');

        var current = 0;
        var timer;
        var isAnimating = false;

        // ── Set transition speed on track ────────────────────
        if ( effect === 'slide' ) {
            $track.css('transition-duration', transSpeed + 'ms');
        } else {
            $slides.css('transition-duration', transSpeed + 'ms');
        }

        // ── Build dots ───────────────────────────────────────
        $dotsWraps.each(function () {
            var $dots = $(this);
            $dots.empty();
            for ( var i = 0; i < total; i++ ) {
                var style = $dots.data('style') || 'dot';
                var $dot  = $('<span class="cep-slider__dot" role="button" tabindex="0">')
                    .attr( 'aria-label', 'Go to slide ' + (i + 1) )
                    .data( 'index', i );
                if ( style === 'number' ) $dot.text( i + 1 );
                if ( i === 0 ) $dot.addClass('active');
                $dots.append($dot);
            }
        });

        // ── Goto slide ───────────────────────────────────────
        function goTo( index, dir ) {
            if ( isAnimating ) return;
            if ( ! loop && ( index < 0 || index >= total ) ) return;

            isAnimating = true;
            var prev    = current;
            current     = ( ( index % total ) + total ) % total;

            // Update ARIA
            $slides.attr('aria-hidden', 'true');
            $slides.eq(current).attr('aria-hidden', 'false');

            if ( effect === 'slide' ) {
                $track.css('transform', 'translateX(-' + ( current * 100 ) + '%)');
                $slides.removeClass('active');
                setTimeout(function () {
                    $slides.eq(current).addClass('active');
                    isAnimating = false;
                }, transSpeed );

            } else {
                // Fade / Zoom / Flip – swap active class
                $slides.eq(prev).removeClass('active');
                $slides.eq(current).addClass('active');
                setTimeout(function () { isAnimating = false; }, transSpeed );
            }

            // Dots
            $dotsWraps.find('.cep-slider__dot').removeClass('active').eq(current).addClass('active');

            // Thumbs
            $thumbItems.removeClass('active').eq(current).addClass('active');

            // Counter
            if ( $counterEl.length ) {
                $counterEl.text( (current + 1) + ' / ' + total );
            }

            // Arrow disabled state (non-loop)
            if ( ! loop ) {
                $arrows.filter('.cep-slider__arrow--prev').prop('disabled', current === 0);
                $arrows.filter('.cep-slider__arrow--next').prop('disabled', current === total - 1);
            }
        }

        // ── Autoplay ─────────────────────────────────────────
        function startAutoplay() {
            if ( ! autoplay ) return;
            clearInterval(timer);
            timer = setInterval(function () { goTo(current + 1); }, apSpeed);
        }

        function stopAutoplay() { clearInterval(timer); }

        startAutoplay();

        if ( pauseHover ) {
            $wrap.on('mouseenter', stopAutoplay).on('mouseleave', startAutoplay);
        }

        // ── Arrow clicks ─────────────────────────────────────
        $container.on('click', '.cep-slider__arrow--prev', function () {
            goTo(current - 1);
            if (autoplay) { stopAutoplay(); startAutoplay(); }
        });

        $container.on('click', '.cep-slider__arrow--next', function () {
            goTo(current + 1);
            if (autoplay) { stopAutoplay(); startAutoplay(); }
        });

        // ── Dot clicks ───────────────────────────────────────
        $container.on('click keypress', '.cep-slider__dot', function (e) {
            if (e.type === 'keypress' && e.which !== 13) return;
            goTo( $(this).data('index') );
            if (autoplay) { stopAutoplay(); startAutoplay(); }
        });

        // ── Thumbnail clicks ──────────────────────────────────
        $container.on('click', '.cep-slider__thumb-item', function () {
            goTo( $(this).data('slide') );
            if (autoplay) { stopAutoplay(); startAutoplay(); }
        });

        // ── Keyboard navigation ───────────────────────────────
        if ( keyboard ) {
            $(document).on('keydown.cep_slider_' + $wrap.attr('id'), function (e) {
                if ( ! $wrap.is(':visible') ) return;
                // Only act when slider is in viewport
                var rect = $wrap[0].getBoundingClientRect();
                if ( rect.bottom < 0 || rect.top > window.innerHeight ) return;

                if ( e.key === 'ArrowLeft'  ) { goTo(current - 1); stopAutoplay(); startAutoplay(); }
                if ( e.key === 'ArrowRight' ) { goTo(current + 1); stopAutoplay(); startAutoplay(); }
            });
        }

        // ── Touch / Swipe ─────────────────────────────────────
        if ( touch ) {
            var touchStartX = 0;
            var touchStartY = 0;
            var isDragging  = false;

            $wrap[0].addEventListener('touchstart', function (e) {
                touchStartX = e.changedTouches[0].clientX;
                touchStartY = e.changedTouches[0].clientY;
                isDragging  = true;
            }, { passive: true });

            $wrap[0].addEventListener('touchend', function (e) {
                if ( ! isDragging ) return;
                isDragging = false;
                var dx = e.changedTouches[0].clientX - touchStartX;
                var dy = e.changedTouches[0].clientY - touchStartY;
                if ( Math.abs(dx) > Math.abs(dy) && Math.abs(dx) > 40 ) {
                    goTo( dx < 0 ? current + 1 : current - 1 );
                    if (autoplay) { stopAutoplay(); startAutoplay(); }
                }
            }, { passive: true });

            // Mouse drag fallback for desktop testing
            var mouseStartX = 0;
            var mouseDragging = false;

            $wrap.on('mousedown', function (e) {
                mouseStartX  = e.clientX;
                mouseDragging = true;
            });

            $(document).on('mouseup.cep_slider', function (e) {
                if ( ! mouseDragging ) return;
                mouseDragging = false;
                var dx = e.clientX - mouseStartX;
                if ( Math.abs(dx) > 50 ) {
                    goTo( dx < 0 ? current + 1 : current - 1 );
                    if (autoplay) { stopAutoplay(); startAutoplay(); }
                }
            });
        }

        // ── Initial arrow state ───────────────────────────────
        if ( ! loop ) {
            $arrows.filter('.cep-slider__arrow--prev').prop('disabled', true);
        }
    }); // end each .cep-slider__wrap

}); // end jQuery ready wrapper
