/**
 * CeriaBelajar — interaksi UI, Dark Mode, Bottom Nav Scroll, Profil Dinamis, Like Buku, & Overlay bersama.
 */
(function () {
    const splitClasses = (value) => (value || '').split(' ').filter(Boolean);

    /* =========================================================================
       1. Pengaturan Tersimpan (Tema Terang/Gelap & Ukuran Huruf)
       ========================================================================= */
    const savedTheme = localStorage.getItem('ceria-theme') || 'light';
    document.documentElement.classList.toggle('dark', savedTheme === 'dark');

    const savedFontScale = localStorage.getItem('ceria-font-scale') || 'sedang';
    document.documentElement.dataset.fontScale = savedFontScale;

    /* =========================================================================
       2. Sinkronisasi Data Profil Anak Lintas Halaman (dari Edit Profil)
       ========================================================================= */
    const formatIndonesianDate = (isoDate) => {
        if (!isoDate) {
            return '';
        }
        const months = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
        ];
        const parts = isoDate.split('-');
        if (parts.length !== 3) {
            return isoDate;
        }
        const day = Number(parts[2]);
        const month = months[Number(parts[1]) - 1] || parts[1];
        return `${day} ${month} ${parts[0]}`;
    };

    const applySavedProfile = (data) => {
        if (!data) {
            return;
        }
        if (data.nickname) {
            document.querySelectorAll('[data-profile-nickname]').forEach((el) => {
                el.textContent = data.nickname;
            });
        }
        if (data.fullName) {
            document.querySelectorAll('[data-profile-fullname]').forEach((el) => {
                el.textContent = data.fullName;
            });
        }
        if (data.grade) {
            document.querySelectorAll('[data-profile-grade]').forEach((el) => {
                el.textContent = data.grade;
            });
        }
        if (data.birthday) {
            const formatted = formatIndonesianDate(data.birthday);
            document.querySelectorAll('[data-profile-birthday]').forEach((el) => {
                el.textContent = formatted;
            });
        }
        if (data.school) {
            document.querySelectorAll('[data-profile-school]').forEach((el) => {
                el.textContent = data.school;
            });
        }
        if (data.dream) {
            document.querySelectorAll('[data-profile-dream]').forEach((el) => {
                el.textContent = data.dream;
            });
        }
        if (data.avatar) {
            document.querySelectorAll('[data-profile-avatar]').forEach((img) => {
                img.setAttribute('src', data.avatar);
            });
        }
    };

    try {
        const storedProfile = JSON.parse(localStorage.getItem('ceria-profile') || 'null');
        if (storedProfile) {
            applySavedProfile(storedProfile);
        }
    } catch (e) {}

    window.addEventListener('ceria-profile-updated', (event) => {
        applySavedProfile(event.detail);
    });

    /* =========================================================================
       3. Sistem Like / Favorit Buku (Tersimpan lintas halaman di localStorage)
       ========================================================================= */
    const LIKED_STORAGE_KEY = 'ceria-liked-books';
    const DEFAULT_LIKED_SLUGS = ['bab-3-rahasia-awan-hujan', 'planet-di-angkasa', 'peta-nusantara'];

    const getLikedBooks = () => {
        try {
            const raw = localStorage.getItem(LIKED_STORAGE_KEY);
            if (!raw) {
                localStorage.setItem(LIKED_STORAGE_KEY, JSON.stringify(DEFAULT_LIKED_SLUGS));
                return new Set(DEFAULT_LIKED_SLUGS);
            }
            return new Set(JSON.parse(raw));
        } catch (e) {
            return new Set(DEFAULT_LIKED_SLUGS);
        }
    };

    const saveLikedBooks = (likedSet) => {
        try {
            localStorage.setItem(LIKED_STORAGE_KEY, JSON.stringify(Array.from(likedSet)));
        } catch (e) {}
    };

    const applyFilterForGroup = (group, value) => {
        if (!group.dataset.filterTarget) {
            return;
        }
        const attr = group.dataset.filterAttr || 'tag';
        let visibleIndex = 0;

        document.querySelectorAll(group.dataset.filterTarget).forEach((card) => {
            const shouldShow =
                value === 'all' ||
                (value === 'liked' ? card.dataset.liked === 'true' : card.dataset[attr] === value);

            card.hidden = !shouldShow;
            if (shouldShow) {
                card.classList.remove('is-filter-entering');
                void card.offsetWidth;
                card.style.animationDelay = `${visibleIndex * 45}ms`;
                card.classList.add('is-filter-entering');
                visibleIndex += 1;
            }
        });

        const emptyState = document.getElementById('myBooksEmptyState');
        if (emptyState && group.id === 'myBooksFilter') {
            emptyState.hidden = visibleIndex > 0;
        }
    };

    const syncLikedUI = (animatedSlug = null) => {
        const likedSet = getLikedBooks();

        document.querySelectorAll('[data-book-slug]').forEach((card) => {
            const isLiked = likedSet.has(card.dataset.bookSlug);
            card.dataset.liked = isLiked ? 'true' : 'false';
        });

        document.querySelectorAll('[data-like-book]').forEach((btn) => {
            const slug = btn.dataset.likeBook;
            const isLiked = likedSet.has(slug);
            btn.setAttribute('aria-pressed', isLiked ? 'true' : 'false');
            btn.classList.toggle('is-liked', isLiked);
            btn.classList.toggle('text-light-error', isLiked);
            btn.classList.toggle('text-light-on-surface-variant', !isLiked);

            const icon = btn.querySelector('.like-icon');
            if (icon) {
                icon.classList.toggle('icon-fill', isLiked);
            }

            if (animatedSlug && slug === animatedSlug) {
                btn.classList.remove('is-popping');
                void btn.offsetWidth;
                btn.classList.add('is-popping');
            }
        });

        const myBooksFilter = document.getElementById('myBooksFilter');
        if (myBooksFilter) {
            const activeBtn = myBooksFilter.querySelector('[data-segment][aria-pressed="true"]');
            if (activeBtn && activeBtn.dataset.segment === 'liked') {
                applyFilterForGroup(myBooksFilter, 'liked');
            }
        }
    };

    syncLikedUI();

    document.addEventListener('click', (event) => {
        const likeBtn = event.target.closest('[data-like-book]');
        if (!likeBtn) {
            return;
        }
        event.preventDefault();
        event.stopPropagation();

        const slug = likeBtn.dataset.likeBook;
        if (!slug) {
            return;
        }

        const likedSet = getLikedBooks();
        if (likedSet.has(slug)) {
            likedSet.delete(slug);
        } else {
            likedSet.add(slug);
        }
        saveLikedBooks(likedSet);
        syncLikedUI(slug);
    });

    /* =========================================================================
       4. Segmented Controls & Filter Kartu Animasi (Termasuk Tema & Ukuran Huruf)
       ========================================================================= */
    const setActiveSegment = (group, targetValue) => {
        const activeClasses = splitClasses(group.dataset.activeClass);
        const inactiveClasses = splitClasses(group.dataset.inactiveClass);
        group.querySelectorAll('[data-segment]').forEach((btn) => {
            const isMatch = btn.dataset.segment === targetValue;
            btn.classList.remove(...(isMatch ? inactiveClasses : activeClasses));
            btn.classList.add(...(isMatch ? activeClasses : inactiveClasses));
            btn.setAttribute('aria-pressed', isMatch ? 'true' : 'false');
        });
    };

    document.querySelectorAll('[data-segmented]').forEach((group) => {
        if (group.hasAttribute('data-theme-switcher')) {
            setActiveSegment(group, savedTheme);
        }
        if (group.hasAttribute('data-font-size-switcher')) {
            setActiveSegment(group, savedFontScale);
        }

        const activeClasses = splitClasses(group.dataset.activeClass);
        const inactiveClasses = splitClasses(group.dataset.inactiveClass);
        const items = group.querySelectorAll('[data-segment]');

        items.forEach((item) => {
            item.addEventListener('click', () => {
                items.forEach((other) => {
                    other.classList.remove(...activeClasses, 'is-just-selected');
                    other.classList.add(...inactiveClasses);
                    other.setAttribute('aria-pressed', 'false');
                });

                item.classList.remove(...inactiveClasses);
                item.classList.add(...activeClasses, 'is-just-selected');
                item.setAttribute('aria-pressed', 'true');

                const value = item.dataset.segment;

                applyFilterForGroup(group, value);

                if (group.hasAttribute('data-theme-switcher')) {
                    document.documentElement.classList.toggle('dark', value === 'dark');
                    localStorage.setItem('ceria-theme', value);
                    document.querySelectorAll('[data-theme-switcher]').forEach((otherGroup) => {
                        if (otherGroup !== group) {
                            setActiveSegment(otherGroup, value);
                        }
                    });
                }

                if (group.hasAttribute('data-font-size-switcher')) {
                    document.documentElement.dataset.fontScale = value;
                    localStorage.setItem('ceria-font-scale', value);
                    document.querySelectorAll('[data-font-size-switcher]').forEach((otherGroup) => {
                        if (otherGroup !== group) {
                            setActiveSegment(otherGroup, value);
                        }
                    });
                }

                group.dispatchEvent(new CustomEvent('segment-change', { detail: { value }, bubbles: true }));
            });
        });
    });

    /* =========================================================================
       5. Panel Atas Tenang (Sticky Stabil) & Footer Navigasi Bawah Muncul Saat Scroll Turun
       ========================================================================= */
    const topBars = document.querySelectorAll('[data-smart-top]');
    const bottomDocks = document.querySelectorAll('[data-smart-bottom]');

    if (topBars.length > 0 || bottomDocks.length > 0) {
        let lastScrollY = window.scrollY;
        let upDistance = 0;
        let downDistance = 0;
        let ticking = false;

        const updateBarsOnScroll = () => {
            const currentY = window.scrollY;
            const delta = currentY - lastScrollY;
            const nearTop = currentY <= 32;
            const nearBottom = window.innerHeight + currentY >= document.documentElement.scrollHeight - 28;

            if (delta > 0) {
                downDistance += delta;
                upDistance = 0;
            } else if (delta < 0) {
                upDistance += Math.abs(delta);
                downDistance = 0;
            }

            /* Panel atas tetap tenang menempel di atas (hanya bayangan halus saat scroll) */
            topBars.forEach((bar) => {
                bar.classList.toggle('is-scrolled', currentY > 12);
            });

            /* Footer Belajar / Bukuku / Profil: langsung muncul saat scroll turun */
            bottomDocks.forEach((dock) => {
                if (nearTop || nearBottom || downDistance > 12) {
                    dock.classList.remove('is-hidden-bottom');
                } else if (upDistance > 48 && currentY > 120) {
                    dock.classList.add('is-hidden-bottom');
                }
            });

            lastScrollY = Math.max(0, currentY);
            ticking = false;
        };

        window.addEventListener(
            'scroll',
            () => {
                if (!ticking) {
                    window.requestAnimationFrame(updateBarsOnScroll);
                    ticking = true;
                }
            },
            { passive: true }
        );
    }

    /* =========================================================================
       6. Sistem Overlay Interaktif (Sidebar Drawer, Book Preview, Visual Modal)
       ========================================================================= */
    const syncBodyScroll = () => {
        const anyOpen = document.querySelector('.ceria-overlay[data-open="true"]');
        document.body.style.overflow = anyOpen ? 'hidden' : '';
    };

    const populateBookPreview = (overlay, trigger) => {
        if (!trigger.dataset.previewTitle) {
            return;
        }

        const setText = (field, val) => {
            const el = overlay.querySelector(`[data-preview-field="${field}"]`);
            if (el && val) {
                el.textContent = val;
            }
        };

        setText('title', trigger.dataset.previewTitle);
        setText('duration', trigger.dataset.previewDuration);
        setText('parts', trigger.dataset.previewParts);
        setText('stars', trigger.dataset.previewStars);
        setText('badge', trigger.dataset.previewBadge);
        setText('description', trigger.dataset.previewDescription);
        setText('highlight-1', trigger.dataset.previewHighlight1);
        setText('highlight-2', trigger.dataset.previewHighlight2);

        const imgEl = overlay.querySelector('[data-preview-field="image"]');
        if (imgEl && trigger.dataset.previewImage) {
            imgEl.src = trigger.dataset.previewImage;
            imgEl.alt = trigger.dataset.previewImageAlt || trigger.dataset.previewTitle;
        }

        const ctaEl = overlay.querySelector('[data-preview-field="cta"]');
        if (ctaEl && trigger.dataset.previewCtaHref) {
            ctaEl.setAttribute('href', trigger.dataset.previewCtaHref);
        }

        const previewLikeBtn = overlay.querySelector('[data-preview-like]');
        if (previewLikeBtn && trigger.dataset.previewSlug) {
            previewLikeBtn.dataset.likeBook = trigger.dataset.previewSlug;
            syncLikedUI();
        }
    };

    const openOverlay = (id, trigger = null) => {
        const overlay = document.querySelector(`[data-overlay="${id}"]`);
        if (!overlay) {
            return false;
        }

        if (trigger) {
            populateBookPreview(overlay, trigger);
        }

        overlay.dataset.open = 'true';
        overlay.setAttribute('aria-hidden', 'false');
        syncBodyScroll();
        return true;
    };

    const closeOverlay = (overlay) => {
        if (!overlay) {
            return;
        }
        overlay.dataset.open = 'false';
        overlay.setAttribute('aria-hidden', 'true');
        syncBodyScroll();
    };

    document.addEventListener('click', (event) => {
        if (event.target.closest('[data-like-book]')) {
            return;
        }

        const opener = event.target.closest('[data-overlay-open]');
        if (opener) {
            const targetId = opener.dataset.overlayOpen;
            if (openOverlay(targetId, opener)) {
                event.preventDefault();
            }
            return;
        }

        const closer = event.target.closest('[data-overlay-close]');
        if (closer) {
            const parentOverlay = closer.closest('[data-overlay]');
            if (parentOverlay) {
                event.preventDefault();
                closeOverlay(parentOverlay);
            }
            return;
        }

        const clickedOverlay = event.target.closest('[data-overlay]');
        if (clickedOverlay && !event.target.closest('[data-overlay-panel]')) {
            const closeBtn = clickedOverlay.querySelector('[data-overlay-close]');
            if (closeBtn) {
                closeOverlay(clickedOverlay);
            }
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            document.querySelectorAll('.ceria-overlay[data-open="true"]').forEach((overlay) => {
                if (overlay.querySelector('[data-overlay-close]')) {
                    closeOverlay(overlay);
                }
            });
        }
    });

    /* =========================================================================
       7. Animasi Halus Saat Berpindah Halaman
       ========================================================================= */
    document.addEventListener('click', (event) => {
        const link = event.target.closest('a[href]');
        if (
            !link ||
            event.defaultPrevented ||
            event.button !== 0 ||
            event.metaKey ||
            event.ctrlKey ||
            event.shiftKey ||
            event.altKey ||
            link.target === '_blank' ||
            link.hasAttribute('download') ||
            link.hasAttribute('data-overlay-open')
        ) {
            return;
        }

        const href = link.getAttribute('href');
        if (!href || href.startsWith('#') || href.startsWith('javascript:')) {
            return;
        }

        const targetUrl = new URL(link.href, window.location.origin);
        if (targetUrl.origin !== window.location.origin || targetUrl.href === window.location.href) {
            return;
        }

        if ('startViewTransition' in document) {
            return;
        }

        event.preventDefault();
        document.body.classList.add('is-navigating');
        setTimeout(() => {
            window.location.href = targetUrl.href;
        }, 140);
    });

    window.addEventListener('pageshow', () => {
        document.body.classList.remove('is-navigating');
    });
})();
