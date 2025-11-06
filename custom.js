(function($) {
    'use strict';

    $(function() {
        // --- Elements ---
        const $loader = $('#loader');
        const $menuToggle = $('#menuToggle');
        const $navLinks = $('#navLinks');
        const $header = $('#header');
        const $scrollProgress = $('#scrollProgress');
        const $projectsSlider = $('#projectsSlider');
        const $projectModal = $('#projectModal');
        const $modalClose = $('#modalClose');
        const $modalTitle = $('#modalTitle');
        const $modalDescription = $('#modalDescription');
        const $modalTags = $('#modalTags');
        const $modalUrl = $('#modalUrl');
        const $galleryMain = $('#galleryMain');
        const $galleryNav = $('#galleryNav');
        const $galleryPrev = $('#galleryPrev');
        const $galleryNext = $('#galleryNext');
        const $toast = $('#toast');

        let galleryImages = [];
        let currentImage = 0;
        let currentSlide = 0;
        const slideWidth = 420;

        // --- Loader ---
        setTimeout(function() {
            $loader.addClass('hidden');
        }, 1000);

        // --- Mobile menu toggle ---
        $menuToggle.on('click', function() {
            $navLinks.toggleClass('active');
        });

        // Close mobile menu when clicking any nav link
        $(document).on('click', '.nav-links a', function() {
            $navLinks.removeClass('active');
        });

        // --- Header scroll & progress ---
        $(window).on('scroll resize', function() {
            const scrollTop = $(window).scrollTop();
            if (scrollTop > 50) {
                $header.addClass('scrolled');
            } else {
                $header.removeClass('scrolled');
            }

            if ($scrollProgress.length) {
                const docHeight = $(document).height() - $(window).height();
                const pct = docHeight > 0 ? (scrollTop / docHeight) * 100 : 0;
                $scrollProgress.css('width', pct + '%');
            }
        }).trigger('scroll');

        // --- Smooth scrolling for internal anchors ---
        $(document).on('click', 'a[href^="#"]', function(e) {
            const href = $(this).attr('href');
            if (href === '#' || href === '' ) return;
            const $target = $(href);
            if ($target.length) {
                e.preventDefault();
                $('html, body').animate({ scrollTop: $target.offset().top - ($header.outerHeight() || 0) }, 700);
            }
        });

        // --- Basic projects slider (if present) ---
        function updateSlider() {
            if ($projectsSlider.length) {
                $projectsSlider.css('transform', 'translateX(-' + (currentSlide * slideWidth) + 'px)');
            }
        }

        $(document).on('click', '#prevBtn', function() {
            if (currentSlide > 0) {
                currentSlide--;
                updateSlider();
            }
        });

        $(document).on('click', '#nextBtn', function() {
            if ($projectsSlider.length) {
                const visible = Math.floor($projectsSlider.parent().width() / slideWidth) || 1;
                const max = Math.max(0, $projectsSlider.children().length - visible);
                if (currentSlide < max) {
                    currentSlide++;
                    updateSlider();
                }
            }
        });

        // --- Project modal & AJAX ---
        $(document).on('click', '.project-card, .view-project-btn', function(e) {
            e.preventDefault();
            const $card = $(this).closest('.project-card');
            const projectId = $card.data('project-id') || $(this).data('project') || null;
            if (!projectId) return;

            $.post(awarioDigital.ajaxurl, { action: 'get_project_details', project_id: projectId, nonce: awarioDigital.nonce })
                .done(function(response) {
                    if (!response || !response.success) {
                        showToast((response && response.data && response.data.message) ? response.data.message : 'Failed to load project', 'error');
                        return;
                    }

                    const data = response.data || {};

                    $modalTitle.text(data.title || 'Project');
                    $modalDescription.html(data.content || '');
                    $modalUrl.attr('href', data.project_url || '#');

                    // Technologies / tags
                    $modalTags.empty();
                    if (Array.isArray(data.technologies)) {
                        data.technologies.forEach(function(t) {
                            $modalTags.append('<span class="tag">' + $('<div/>').text(t).html() + '</span>');
                        });
                    }

                    // Gallery
                    galleryImages = Array.isArray(data.gallery_images) ? data.gallery_images.slice() : [];
                    if (galleryImages.length === 0 && data.featured_image) {
                        galleryImages = [data.featured_image];
                    }

                    $galleryNav.empty();
                    currentImage = 0;
                    if (galleryImages.length) {
                        galleryImages.forEach(function(img, idx) {
                            const $thumb = $('<div/>', { 'class': 'gallery-thumb' + (idx === 0 ? ' active' : '') });
                            $thumb.append('<img src="' + img + '" alt="Project Image ' + (idx + 1) + '">');
                            $thumb.on('click', function() { currentImage = idx; updateGallery(); });
                            $galleryNav.append($thumb);
                        });
                        updateGallery();
                    } else {
                        $galleryMain.attr('src', '');
                    }

                    // Show modal
                    $projectModal.addClass('active');
                    $('body').css('overflow', 'hidden');
                })
                .fail(function() {
                    showToast('Failed to load project details (network error)', 'error');
                });
        });

        function updateGallery() {
            if (!galleryImages || galleryImages.length === 0) return;
            currentImage = Math.max(0, Math.min(currentImage, galleryImages.length - 1));
            $galleryMain.attr('src', galleryImages[currentImage]);
            $galleryNav.find('.gallery-thumb').removeClass('active').eq(currentImage).addClass('active');
            const active = $galleryNav.find('.gallery-thumb.active')[0];
            if (active && typeof active.scrollIntoView === 'function') {
                active.scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
            }
        }

        $galleryPrev.on('click', function() {
            if (currentImage > 0) {
                currentImage--;
                updateGallery();
            }
        });
        $galleryNext.on('click', function() {
            if (currentImage < galleryImages.length - 1) {
                currentImage++;
                updateGallery();
            }
        });

        // Close modal
        $modalClose.on('click', closeModal);
        $projectModal.on('click', function(e) { if (e.target === this) closeModal(); });

        function closeModal() {
            $projectModal.removeClass('active');
            $('body').css('overflow', '');
            galleryImages = [];
            currentImage = 0;
            $galleryNav.empty();
        }

        // Keyboard gallery nav & escape
        $(document).on('keydown', function(e) {
            if (!$projectModal.hasClass('active')) return;
            if (e.key === 'ArrowLeft') $galleryPrev.trigger('click');
            if (e.key === 'ArrowRight') $galleryNext.trigger('click');
            if (e.key === 'Escape') closeModal();
        });

        // --- Toast ---
        function showToast(message, type) {
            if (!$toast.length) {
                // Create a simple toast container if not present
                $('body').append('<div id="toast" class="toast"></div>');
            }
            const $t = $('#toast');
            $t.stop(true, true).removeClass('success error').addClass(type || 'success').text(message).fadeIn(200);
            setTimeout(function() { $t.fadeOut(400); }, 3000);
        }

        // --- FAQ accordion ---
        $(document).on('click', '.faq-question', function() {
            const $item = $(this).closest('.faq-item');
            const wasActive = $item.hasClass('active');
            $('.faq-item').removeClass('active');
            if (!wasActive) $item.addClass('active');
        });

        // --- Skill card hover (purely visual) ---
        $(document).on('mouseenter', '.skill-card', function() { $(this).css('transform', 'translateY(-8px) scale(1.02)'); });
        $(document).on('mouseleave', '.skill-card', function() { $(this).css('transform', 'translateY(0) scale(1)'); });

        // --- Contact form AJAX ---
        $(document).on('submit', '#contactForm', function(e) {
            e.preventDefault();
            const $form = $(this);
            const data = $form.serialize() + '&action=awario_digital_contact_form&nonce=' + encodeURIComponent(awarioDigital.nonce);
            $.post(awarioDigital.ajaxurl, data)
                .done(function(res) {
                    if (res && res.success) {
                        showToast(res.data.message || 'Message sent', 'success');
                        $form[0].reset();
                    } else {
                        showToast((res && res.data && res.data.message) ? res.data.message : 'Failed to send message', 'error');
                    }
                })
                .fail(function() { showToast('An error occurred. Please try again.', 'error'); });
        });

        // --- Image preload handlers (improve perceived load) ---
        $galleryMain.on('load', function() { $(this).css('opacity', 1); });

        // --- Particles for experience section ---
        const $experience = $('.experience');
        if ($experience.length) {
            for (let i = 0; i < 20; i++) {
                (function(i) {
                    const $p = $('<div/>', { class: 'particle' }).css({ left: (Math.random() * 100) + '%', top: (Math.random() * 100) + '%', '--end-x': ((Math.random() * 100) - 50) + 'px' });
                    $experience.append($p);
                    setTimeout(function() { $p.addClass('animate'); }, 150 + (i * 100));
                })(i);
            }
        }
    });
})(jQuery);