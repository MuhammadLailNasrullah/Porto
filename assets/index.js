document.addEventListener("DOMContentLoaded", () => {
    const header = document.getElementById("siteHeader");
    const scrollProgress = document.getElementById("scrollProgress");
    const backToTop = document.getElementById("backToTop");
    const navMenu = document.getElementById("navMenu");
    const menuToggle = document.getElementById("menuToggle");
    const navLinks = Array.from(document.querySelectorAll(".nav-link"));
    const dockLinks = Array.from(document.querySelectorAll("[data-dock-target]"));
    const sections = Array.from(document.querySelectorAll("section[id]"));
    const chapterTitles = Array.from(document.querySelectorAll(".chapter-title-row"));
    const copyToast = document.getElementById("copyToast");
    const isFinePointer = window.matchMedia("(hover: hover) and (pointer: fine)").matches;

    /* ======================================================================
       1. SMOOTH SCROLL ENGINE (Momentum Wheel + Smooth Anchor Navigation)
       ====================================================================== */
    let currentY = window.scrollY;
    let targetY = window.scrollY;
    let isAnimatingScroll = false;
    let lastFrameTime = 0;

    const getMaxScroll = () =>
        Math.max(0, document.documentElement.scrollHeight - window.innerHeight);

    const clamp = (val, min, max) => Math.min(Math.max(val, min), max);

    const updateScrollUI = (y) => {
        const maxScroll = getMaxScroll();
        const progress = maxScroll > 0 ? clamp(y / maxScroll, 0, 1) : 0;

        if (scrollProgress) {
            scrollProgress.style.transform = `scaleX(${progress})`;
        }

        if (header) {
            header.classList.toggle("scrolled", y > 16);
        }

        if (backToTop) {
            backToTop.classList.toggle("visible", y > 400);
        }

        // Scroll Spy untuk nav aktif
        const spyOffset = (header ? header.offsetHeight : 68) + 120;
        let activeId = "";
        for (const section of sections) {
            const top = section.offsetTop - spyOffset;
            if (y >= top) {
                activeId = section.id;
            }
        }
        if (maxScroll - y < 48 && sections.length) {
            activeId = sections[sections.length - 1].id;
        }
        navLinks.forEach((link) => {
            const href = link.getAttribute("href");
            link.classList.toggle("active", href === `#${activeId}`);
        });

        // Sinkronisasi active pill pada Mobile Floating Dock
        const dockActive = !activeId || y < 220
            ? "top"
            : activeId === "about" || activeId === "resume" || activeId === "guide"
                ? "resume"
                : activeId === "works" || activeId === "creative" || activeId === "certification"
                    ? "works"
                    : "contact";

        dockLinks.forEach((item) => {
            item.classList.toggle("active", item.getAttribute("data-dock-target") === dockActive);
        });

        // Subtle kinetic horizontal drift on chapter headings saat scroll
        const vh = window.innerHeight || 800;
        chapterTitles.forEach((row, idx) => {
            const rect = row.getBoundingClientRect();
            if (rect.top < vh && rect.bottom > 0) {
                const ratio = (rect.top / vh - 0.5);
                const dir = idx % 2 === 0 ? 1 : -1;
                const shift = clamp(ratio * 26 * dir, -22, 22);
                row.style.transform = `translate3d(${shift.toFixed(1)}px, 0, 0)`;
            }
        });
    };

    const animateScroll = (now) => {
        if (!lastFrameTime) lastFrameTime = now;
        const dt = Math.min((now - lastFrameTime) / 1000, 0.05);
        lastFrameTime = now;

        // Frame-rate independent exponential smoothing
        const ease = 1 - Math.exp(-10.5 * dt);
        currentY += (targetY - currentY) * ease;

        if (Math.abs(targetY - currentY) < 0.5) {
            currentY = targetY;
            window.scrollTo({ top: currentY, behavior: "instant" });
            updateScrollUI(currentY);
            isAnimatingScroll = false;
            lastFrameTime = 0;
            return;
        }

        window.scrollTo({ top: currentY, behavior: "instant" });
        updateScrollUI(currentY);
        window.requestAnimationFrame(animateScroll);
    };

    const smoothScrollTo = (destinationY) => {
        const clampedTarget = clamp(destinationY, 0, getMaxScroll());

        if (!isAnimatingScroll) {
            currentY = window.scrollY;
            lastFrameTime = 0;
        }
        targetY = clampedTarget;

        if (!isAnimatingScroll) {
            isAnimatingScroll = true;
            window.requestAnimationFrame(animateScroll);
        }
    };

    // Wheel momentum smooth scroll (desktop)
    window.addEventListener(
        "wheel",
        (e) => {
            if (e.ctrlKey || document.body.classList.contains("modal-open")) return;
            if (e.target.closest(".modal-box")) return;

            e.preventDefault();

            let delta = e.deltaY;
            if (e.deltaMode === 1) delta *= 36;
            if (e.deltaMode === 2) delta *= window.innerHeight;

            if (!isAnimatingScroll) {
                currentY = window.scrollY;
                targetY = currentY;
            }

            smoothScrollTo(targetY + delta);
        },
        { passive: false }
    );

    // Sinkronkan saat scroll lewat scrollbar, keyboard, touch, atau script
    window.addEventListener(
        "scroll",
        () => {
            if (!isAnimatingScroll) {
                currentY = window.scrollY;
                targetY = window.scrollY;
                updateScrollUI(currentY);
            }
        },
        { passive: true }
    );

    window.addEventListener("resize", () => {
        targetY = clamp(targetY, 0, getMaxScroll());
        updateScrollUI(window.scrollY);
    });

    // Smooth anchor navigation
    document.querySelectorAll("[data-smooth-scroll]").forEach((anchor) => {
        anchor.addEventListener("click", (e) => {
            const href = anchor.getAttribute("href");
            if (!href || !href.startsWith("#")) return;

            e.preventDefault();
            closeMobileMenu();

            if (href === "#top") {
                smoothScrollTo(0);
                history.replaceState(null, "", "#top");
                return;
            }

            const targetEl = document.querySelector(href);
            if (!targetEl) return;

            const headerOffset = (header ? header.offsetHeight : 68);
            const elementTop = targetEl.getBoundingClientRect().top + window.scrollY - headerOffset;
            smoothScrollTo(elementTop);
            history.replaceState(null, "", href);
        });
    });

    /* ======================================================================
       2. MOBILE NAVIGATION MENU
       ====================================================================== */
    const closeMobileMenu = () => {
        if (!navMenu || !menuToggle) return;
        navMenu.classList.remove("open");
        menuToggle.setAttribute("aria-expanded", "false");
        menuToggle.innerHTML = '<i class="bi bi-list"></i>';
    };

    if (menuToggle && navMenu) {
        menuToggle.addEventListener("click", () => {
            const isOpen = navMenu.classList.toggle("open");
            menuToggle.setAttribute("aria-expanded", String(isOpen));
            menuToggle.innerHTML = isOpen
                ? '<i class="bi bi-x-lg"></i>'
                : '<i class="bi bi-list"></i>';
        });

        document.addEventListener("click", (e) => {
            if (!navMenu.classList.contains("open")) return;
            if (!navMenu.contains(e.target) && !menuToggle.contains(e.target)) {
                closeMobileMenu();
            }
        });
    }

    /* ======================================================================
       3. ABOUT BANNER VIDEO CONTROLS (MUTE / PLAY)
       ====================================================================== */
    const bannerVideo = document.getElementById("aboutBannerVideo");
    const muteBtn = document.getElementById("videoMuteToggle");
    const playBtn = document.getElementById("videoPlayToggle");

    if (bannerVideo) {
        const tryAutoplay = () => {
            bannerVideo.muted = true;
            bannerVideo.play().then(() => {
                if (playBtn) playBtn.innerHTML = '<i class="bi bi-pause-fill"></i>';
            }).catch(() => {
                if (playBtn) playBtn.innerHTML = '<i class="bi bi-play-fill"></i>';
            });
        };

        tryAutoplay();
        bannerVideo.addEventListener("canplay", () => {
            if (bannerVideo.paused && !bannerVideo.dataset.userPaused) {
                tryAutoplay();
            }
        }, { once: true });

        // Ensure video reliably plays when #about scrolls into view on desktop
        const aboutSection = document.getElementById("about");
        if (aboutSection && "IntersectionObserver" in window) {
            const videoObserver = new IntersectionObserver(
                (entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting && bannerVideo.paused && !bannerVideo.dataset.userPaused) {
                            tryAutoplay();
                        }
                    });
                },
                { threshold: 0.15 }
            );
            videoObserver.observe(aboutSection);
        }

        // Interactive Liquid Glass specular highlight tracking on desktop
        const aboutGlassCard = document.querySelector(".about-left");
        if (aboutGlassCard && window.matchMedia && window.matchMedia("(pointer: fine)").matches) {
            aboutGlassCard.addEventListener("pointermove", (e) => {
                const rect = aboutGlassCard.getBoundingClientRect();
                const x = ((e.clientX - rect.left) / rect.width) * 100;
                const y = ((e.clientY - rect.top) / rect.height) * 100;
                aboutGlassCard.style.setProperty("--glass-x", `${x.toFixed(1)}%`);
                aboutGlassCard.style.setProperty("--glass-y", `${y.toFixed(1)}%`);
            });
            aboutGlassCard.addEventListener("pointerleave", () => {
                aboutGlassCard.style.setProperty("--glass-x", "24%");
                aboutGlassCard.style.setProperty("--glass-y", "18%");
            });
        }

        if (muteBtn) {
            muteBtn.addEventListener("click", () => {
                bannerVideo.muted = !bannerVideo.muted;
                const isUnmuted = !bannerVideo.muted;
                muteBtn.classList.toggle("is-active", isUnmuted);
                muteBtn.innerHTML = isUnmuted
                    ? '<i class="bi bi-volume-up-fill"></i><span>Sound</span>'
                    : '<i class="bi bi-volume-mute-fill"></i><span>Muted</span>';
                if (bannerVideo.paused) {
                    bannerVideo.dataset.userPaused = "";
                    bannerVideo.play().catch(() => {});
                    if (playBtn) playBtn.innerHTML = '<i class="bi bi-pause-fill"></i>';
                }
            });
        }

        if (playBtn) {
            playBtn.addEventListener("click", () => {
                if (bannerVideo.paused) {
                    bannerVideo.dataset.userPaused = "";
                    bannerVideo.play().catch(() => {});
                    playBtn.innerHTML = '<i class="bi bi-pause-fill"></i>';
                } else {
                    bannerVideo.dataset.userPaused = "1";
                    bannerVideo.pause();
                    playBtn.innerHTML = '<i class="bi bi-play-fill"></i>';
                }
            });
        }
    }

    /* ======================================================================
       4. GPU SCROLL REVEAL
       ====================================================================== */
    const revealItems = document.querySelectorAll(".reveal");

    if ("IntersectionObserver" in window) {
        const revealObserver = new IntersectionObserver(
            (entries, obs) => {
                entries.forEach((entry, idx) => {
                    if (entry.isIntersecting) {
                        entry.target.style.transitionDelay = `${Math.min(idx * 55, 220)}ms`;
                        entry.target.classList.add("is-visible");
                        obs.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.1, rootMargin: "0px 0px -24px 0px" }
        );

        revealItems.forEach((item) => revealObserver.observe(item));
    } else {
        revealItems.forEach((item) => item.classList.add("is-visible"));
    }

    /* ======================================================================
       5. PROJECT CATEGORY FILTER
       ====================================================================== */
    const filterButtons = Array.from(document.querySelectorAll(".filter-btn"));
    const projectCards = Array.from(document.querySelectorAll(".project-card"));

    if (filterButtons.length && projectCards.length) {
        filterButtons.forEach((btn) => {
            btn.addEventListener("click", () => {
                const filter = btn.getAttribute("data-filter") || "all";

                filterButtons.forEach((b) => {
                    const active = b === btn;
                    b.classList.toggle("active", active);
                    b.setAttribute("aria-selected", String(active));
                });

                projectCards.forEach((card) => {
                    const cat = card.getAttribute("data-category");
                    const show = filter === "all" || cat === filter;
                    card.classList.toggle("is-hidden", !show);
                    if (show) {
                        card.classList.add("is-visible");
                    }
                });

                updateScrollUI(window.scrollY);
            });
        });
    }

    /* ======================================================================
       6. MODALS (CV PREVIEW + PROJECT DETAIL)
       ====================================================================== */
    const cvModal = document.getElementById("cvModal");
    const cvPreview = document.getElementById("cvPreview");
    const projectModal = document.getElementById("projectModal");
    const projectList = Array.isArray(window.PORTOFOLIO_PROJECTS) ? window.PORTOFOLIO_PROJECTS : [];
    const allModals = [cvModal, projectModal].filter(Boolean);

    const openModal = (modal) => {
        if (!modal) return;
        closeMobileMenu();
        if (modal === cvModal && cvPreview && cvPreview.dataset.src) {
            cvPreview.src = cvPreview.dataset.src;
        }
        modal.hidden = false;
        document.body.classList.add("modal-open");
        requestAnimationFrame(() => modal.classList.add("is-open"));
    };

    const closeModal = (modal) => {
        if (!modal || modal.hidden) return;
        modal.classList.remove("is-open");
        if (modal === cvModal && cvPreview) {
            cvPreview.removeAttribute("src");
        }
        window.setTimeout(() => {
            modal.hidden = true;
            const anyOpen = allModals.some((m) => !m.hidden);
            if (!anyOpen) {
                document.body.classList.remove("modal-open");
            }
        }, 220);
    };

    const openProjectDetail = (projectId) => {
        if (!projectModal) return;
        const proj = projectList.find((p) => p.id === projectId);
        if (!proj) return;

        const setText = (id, val) => {
            const el = document.getElementById(id);
            if (el) el.textContent = val || "";
        };

        setText("projModalCode", proj.code);
        setText("projModalSlug", proj.slug);
        setText("projModalRole", proj.role);
        setText("projModalStatus", proj.status);
        setText("projModalCat", `[${proj.cat_label}]`);
        setText("projModalTitle", proj.title);
        setText("projModalSummary", proj.summary);
        setText("projModalResult", proj.result);

        const objList = document.getElementById("projModalObjectives");
        if (objList) {
            objList.innerHTML = "";
            (proj.objectives || []).forEach((item) => {
                const li = document.createElement("li");
                li.textContent = item;
                objList.appendChild(li);
            });
        }

        const stackWrap = document.getElementById("projModalStack");
        if (stackWrap) {
            stackWrap.innerHTML = "";
            (proj.stack || []).forEach((tech) => {
                const span = document.createElement("span");
                span.className = "stack-pill";
                span.textContent = tech;
                stackWrap.appendChild(span);
            });
        }

        openModal(projectModal);
    };

    document.querySelectorAll("[data-open-modal]").forEach((btn) => {
        btn.addEventListener("click", () => {
            const modalId = btn.getAttribute("data-open-modal");
            openModal(document.getElementById(modalId));
        });
    });

    document.querySelectorAll("[data-project-id]").forEach((btn) => {
        btn.addEventListener("click", () => {
            openProjectDetail(btn.getAttribute("data-project-id"));
        });
    });

    allModals.forEach((modal) => {
        modal.querySelectorAll("[data-close-modal]").forEach((btn) => {
            btn.addEventListener("click", () => closeModal(modal));
        });

        modal.addEventListener("click", (e) => {
            if (e.target === modal) {
                closeModal(modal);
            }
        });
    });

    document.addEventListener("keydown", (e) => {
        if (e.key === "Escape") {
            allModals.forEach((modal) => {
                if (!modal.hidden) closeModal(modal);
            });
        }
    });

    /* ======================================================================
       6. COPY TO CLIPBOARD + TOAST FEEDBACK
       ====================================================================== */
    let toastTimer = null;
    const showToast = (msg) => {
        if (!copyToast) return;
        copyToast.textContent = msg;
        copyToast.classList.add("show");
        window.clearTimeout(toastTimer);
        toastTimer = window.setTimeout(() => {
            copyToast.classList.remove("show");
        }, 2000);
    };

    document.querySelectorAll("[data-copy]").forEach((btn) => {
        btn.addEventListener("click", async () => {
            const text = btn.getAttribute("data-copy");
            if (!text) return;

            try {
                await navigator.clipboard.writeText(text);
                if (btn.classList.contains("copy-mini")) {
                    btn.classList.add("copied");
                    btn.innerHTML = '<i class="bi bi-check-lg"></i>';
                    window.setTimeout(() => {
                        btn.classList.remove("copied");
                        btn.innerHTML = '<i class="bi bi-copy"></i>';
                    }, 1800);
                }
                showToast(`Tersalin: ${text}`);
            } catch {
                showToast("Gagal menyalin otomatis");
            }
        });
    });

    /* ======================================================================
       8. INTERACTIVE POLISH (COUNT-UP METRICS, 3D TILT & CURSOR SPOTLIGHT)
       ====================================================================== */
    // Count-up halus pada metrik Hero
    const metricNums = document.querySelectorAll("[data-count]");
    if (metricNums.length) {
        metricNums.forEach((el) => {
            const target = parseInt(el.getAttribute("data-count") || "0", 10);
            const suffix = el.getAttribute("data-suffix") || "";
            if (!target) return;

            const duration = 900;
            const start = performance.now();
            const tick = (now) => {
                const progress = Math.min((now - start) / duration, 1);
                const eased = 1 - Math.pow(1 - progress, 3);
                const current = Math.max(1, Math.round(eased * target));
                el.textContent = `${String(current).padStart(2, "0")}${suffix}`;
                if (progress < 1) {
                    requestAnimationFrame(tick);
                }
            };
            requestAnimationFrame(tick);
        });
    }

    // 3D Tilt & Cursor Spotlight khusus perangkat pointer presisi (Desktop/Laptop)
    if (isFinePointer) {
        const glassWindow = document.querySelector(".macos-glass-window");
        if (glassWindow) {
            glassWindow.addEventListener("mousemove", (e) => {
                const rect = glassWindow.getBoundingClientRect();
                const rx = ((e.clientY - rect.top) / rect.height - 0.5) * -8;
                const ry = ((e.clientX - rect.left) / rect.width - 0.5) * 8;
                glassWindow.style.transform = `perspective(900px) rotateX(${rx.toFixed(2)}deg) rotateY(${ry.toFixed(2)}deg) translate3d(0, -2px, 0)`;
            });

            glassWindow.addEventListener("mouseleave", () => {
                glassWindow.style.transform = "";
            });
        }

        const spotlightCards = document.querySelectorAll(
            ".bento-card:not(.bento-intro), .project-card, .dsg-card, .crf-card:not(.crf-card-detail)"
        );
        spotlightCards.forEach((card) => {
            card.addEventListener("mousemove", (e) => {
                const rect = card.getBoundingClientRect();
                card.style.setProperty("--mx", `${e.clientX - rect.left}px`);
                card.style.setProperty("--my", `${e.clientY - rect.top}px`);
            });
        });
    }

    // Initial UI state
    updateScrollUI(window.scrollY);
});
