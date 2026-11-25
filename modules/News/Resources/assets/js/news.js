/* News Create & Edit Editorial Workspace Script */

(function () {
    "use strict";

    const getTodayYmd = () => {
        const now = new Date();
        return (
            now.getFullYear() +
            "-" +
            String(now.getMonth() + 1).padStart(2, "0") +
            "-" +
            String(now.getDate()).padStart(2, "0")
        );
    };

    const getNowHm = () => {
        const now = new Date();
        return (
            String(now.getHours()).padStart(2, "0") +
            ":" +
            String(now.getMinutes()).padStart(2, "0")
        );
    };

    const formatBytes = (bytes) => {
        if (!bytes) return "0 B";
        const units = ["B", "KB", "MB"];
        const i = Math.min(Math.floor(Math.log(bytes) / Math.log(1024)), units.length - 1);
        return (bytes / Math.pow(1024, i)).toFixed(i === 0 ? 0 : 1) + " " + units[i];
    };

    const stripHtml = (html) => {
        if (!html) return "";
        const doc = new DOMParser().parseFromString(String(html), "text/html");
        return (doc.body.textContent || "").replace(/\s+/g, " ").trim();
    };

    const slugPreviewText = (raw) => {
        const val = (raw || "").trim();
        if (!val) return "article-url-slug";
        const ascii = val
            .toLowerCase()
            .replace(/[^a-z0-9\s-]+/g, "")
            .trim()
            .replace(/[\s-]+/g, "-")
            .replace(/^-+|-+$/g, "");
        if (ascii) return ascii;
        // For non-Latin scripts (e.g., Bengali), server transliterates via generateSlug()
        return val.replace(/\s+/g, "-").slice(0, 60);
    };

    // Shared UI refresh hooks populated after DOMContentLoaded
    let refreshAllWidgets = () => {};
    let restoreImagePreviewRef = () => {};

    document.addEventListener("DOMContentLoaded", () => {
        const form = document.getElementById("newsDetailsForm");
        const baseUrl = document.querySelector('meta[name="base-url"]')?.getAttribute("content") || "";

        // -----------------------------------------------------------------
        // 1. Progressive Enhancement for Native HTML `switch` Checkboxes
        // -----------------------------------------------------------------
        const supportsNativeSwitch = "switch" in HTMLInputElement.prototype;
        const switchInputs = Array.from(document.querySelectorAll('input[type="checkbox"][switch]'));

        const syncSwitchAria = () => {
            if (supportsNativeSwitch) return;
            switchInputs.forEach((el) => {
                el.setAttribute("aria-checked", el.checked ? "true" : "false");
            });
        };

        if (!supportsNativeSwitch) {
            switchInputs.forEach((el) => {
                el.classList.add("k-switch-polyfilled");
                el.setAttribute("role", "switch");
                el.setAttribute("aria-checked", el.checked ? "true" : "false");
                el.addEventListener("change", () => {
                    el.setAttribute("aria-checked", el.checked ? "true" : "false");
                });
            });
        }

        // -----------------------------------------------------------------
        // 2. Accessible Validation & ARIA Sync (:user-invalid + .is-invalid)
        // -----------------------------------------------------------------
        const announcer = document.getElementById("k-form-announcer");
        let announceTimer = null;
        let announcedField = null;
        const flagged = new WeakSet();
        const announced = new WeakSet();

        const linkError = (el, shown) => {
            const errorId = el?.dataset?.error;
            if (!errorId) return;
            const ids = (el.getAttribute("aria-describedby") || "")
                .split(/\s+/)
                .filter((id) => id && id !== errorId);
            if (shown) ids.push(errorId);
            if (ids.length) el.setAttribute("aria-describedby", ids.join(" "));
            else el.removeAttribute("aria-describedby");
        };

        const spokenText = (node) => {
            const copy = node.cloneNode(true);
            copy.querySelectorAll('[aria-hidden="true"]').forEach((n) => n.remove());
            copy.querySelectorAll('[role="img"][aria-label]').forEach((n) =>
                n.replaceWith(`${n.getAttribute("aria-label")}: `)
            );
            return copy.textContent.replace(/\s+/g, " ").trim();
        };

        const announceError = (el) => {
            if (!announcer || !el?.dataset?.error) return;
            const errorEl = document.getElementById(el.dataset.error);
            if (!errorEl) return;
            const text = spokenText(errorEl);
            if (!text) return;
            const labelEl = el.labels?.[0];
            const label = labelEl ? `${spokenText(labelEl)}: ` : "";
            clearTimeout(announceTimer);
            announcer.textContent = "";
            announcedField = el;
            announceTimer = setTimeout(() => {
                announcer.textContent = label + text;
            }, 500);
        };

        const supportsUserInvalid =
            typeof CSS !== "undefined" &&
            typeof CSS.supports === "function" &&
            CSS.supports("selector(:user-invalid)");
        const dirtyState = new WeakMap();

        const syncAria = (el, announce = false) => {
            if (!el?.matches?.("input, select, textarea")) return;
            const isNativeUserInvalid = supportsUserInvalid
                ? el.matches(":user-invalid")
                : el.classList.contains("user-invalid-fallback");
            const isServerOrCustomInvalid = el.classList.contains("is-invalid");
            const invalid = isNativeUserInvalid || isServerOrCustomInvalid;

            if (invalid) {
                if (announce && !announced.has(el)) {
                    announceError(el);
                    announced.add(el);
                }
                el.setAttribute("aria-invalid", "true");
                linkError(el, true);
                flagged.add(el);

                const parentDetails = el.closest("details");
                if (parentDetails && !parentDetails.open) {
                    parentDetails.open = true;
                }
            } else if (flagged.has(el) || el.getAttribute("aria-invalid") !== "true") {
                el.setAttribute("aria-invalid", "false");
                linkError(el, false);
                flagged.delete(el);
                announced.delete(el);
                if (announcedField === el) {
                    clearTimeout(announceTimer);
                    if (announcer) announcer.textContent = "";
                }
            }
        };

        if (form) {
            const formFields = form.querySelectorAll("input, select, textarea");
            formFields.forEach((el) => syncAria(el));

            if (!supportsUserInvalid) {
                const updateFallbackState = (input) => {
                    const isValid = input.validity.valid;
                    input.classList.toggle("user-invalid-fallback", !isValid);
                    input.classList.toggle("user-valid-fallback", isValid);
                    syncAria(input, !isValid);
                };

                const handleFallbackEvent = (event) => {
                    const input = event.target;
                    if (!input || !input.checkValidity) return;

                    if (event.type === "invalid") {
                        dirtyState.set(input, { hasInteracted: true, hasBlurred: true });
                        updateFallbackState(input);
                        return;
                    }

                    if (event.type === "input" || event.type === "change") {
                        const state = dirtyState.get(input) || { hasInteracted: false, hasBlurred: false };
                        state.hasInteracted = true;
                        dirtyState.set(input, state);
                        if (state.hasBlurred) updateFallbackState(input);
                    } else if (event.type === "blur") {
                        const state = dirtyState.get(input) || { hasInteracted: false, hasBlurred: false };
                        state.hasBlurred = true;
                        dirtyState.set(input, state);
                        if (state.hasInteracted) updateFallbackState(input);
                    }
                };

                form.addEventListener("blur", handleFallbackEvent, true);
                form.addEventListener("input", handleFallbackEvent);
                form.addEventListener("change", handleFallbackEvent);
                form.addEventListener("invalid", handleFallbackEvent, true);
            }

            form.addEventListener("blur", (e) => syncAria(e.target, true), true);
            form.addEventListener("input", (e) => {
                if (e.target.hasAttribute("aria-invalid")) syncAria(e.target);
            });
            form.addEventListener("change", (e) => syncAria(e.target, true), true);
            form.addEventListener(
                "invalid",
                (e) => {
                    announced.add(e.target);
                    syncAria(e.target);
                },
                true
            );

            // Auto-open SEO <details> if custom.js marks a field inside it invalid
            const seoDetails = document.getElementById("seo-disclosure");
            if (seoDetails && typeof MutationObserver !== "undefined") {
                const invalidObserver = new MutationObserver(() => {
                    if (seoDetails.querySelector(".is-invalid")) {
                        seoDetails.open = true;
                    }
                    seoDetails.querySelectorAll("input, select, textarea").forEach((el) => {
                        if (el.classList.contains("is-invalid")) syncAria(el);
                    });
                });
                invalidObserver.observe(form, {
                    attributes: true,
                    attributeFilter: ["class"],
                    subtree: true,
                });
            }
        }

        // -----------------------------------------------------------------
        // 3. Featured Image Drag-and-Drop & 16:9 Live Preview
        // -----------------------------------------------------------------
        const imageFileInput = document.getElementById("image_file");
        const imagePreview = document.getElementById("photo-library-preview");
        const dropzone = document.getElementById("image_dropzone");
        const selectedImageInfo = document.getElementById("selected_image_info");
        const clearSelectedImageBtn = document.getElementById("clear_selected_image_btn");
        const originalPreview = imagePreview?.innerHTML ?? "";
        const originalInfoText = selectedImageInfo?.textContent?.trim() || "No file selected";
        let selectedImagePreviewUrl = null;

        const hasExistingOrSelectedImage = () => Boolean(imagePreview?.querySelector("img"));

        const restoreImagePreview = () => {
            if (selectedImagePreviewUrl) {
                URL.revokeObjectURL(selectedImagePreviewUrl);
                selectedImagePreviewUrl = null;
            }
            if (imagePreview) imagePreview.innerHTML = originalPreview;
            if (selectedImageInfo) selectedImageInfo.textContent = originalInfoText;
            clearSelectedImageBtn?.classList.add("d-none");
            if (imageFileInput) {
                imageFileInput.setCustomValidity("");
                imageFileInput.value = "";
            }
            refreshAllWidgets();
        };
        restoreImagePreviewRef = restoreImagePreview;

        const applySelectedFile = (file) => {
            if (!file || !imagePreview) {
                restoreImagePreview();
                return;
            }

            if (!file.type.startsWith("image/")) {
                if (imageFileInput) {
                    imageFileInput.setCustomValidity("Please choose a valid image file (JPG, PNG, WebP, GIF, BMP).");
                    syncAria(imageFileInput, true);
                }
                return;
            }

            if (file.size > 5 * 1024 * 1024) {
                if (imageFileInput) {
                    imageFileInput.setCustomValidity("Image file must be 5 MB or smaller.");
                    syncAria(imageFileInput, true);
                }
                if (typeof toastr !== "undefined") {
                    toastr.error("Image file must be 5 MB or smaller.", "Image Too Large");
                }
                return;
            }

            imageFileInput?.setCustomValidity("");

            if (selectedImagePreviewUrl) URL.revokeObjectURL(selectedImagePreviewUrl);
            selectedImagePreviewUrl = URL.createObjectURL(file);

            const previewImage = new Image();
            previewImage.src = selectedImagePreviewUrl;
            previewImage.alt = "Selected featured image preview";
            imagePreview.replaceChildren(previewImage);

            if (selectedImageInfo) {
                selectedImageInfo.textContent = `${file.name} (${formatBytes(file.size)})`;
            }
            clearSelectedImageBtn?.classList.remove("d-none");
            refreshAllWidgets();
        };

        imageFileInput?.addEventListener("change", (event) => {
            const file = event.target.files?.[0];
            if (!file) {
                restoreImagePreview();
                return;
            }
            applySelectedFile(file);
        });

        clearSelectedImageBtn?.addEventListener("click", () => {
            restoreImagePreview();
        });

        if (dropzone && imageFileInput) {
            ["dragenter", "dragover"].forEach((evtName) => {
                dropzone.addEventListener(evtName, (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    dropzone.classList.add("is-dragover");
                });
            });

            ["dragleave", "drop"].forEach((evtName) => {
                dropzone.addEventListener(evtName, (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    dropzone.classList.remove("is-dragover");
                });
            });

            dropzone.addEventListener("drop", (e) => {
                const file = e.dataTransfer?.files?.[0];
                if (!file) return;
                try {
                    const dt = new DataTransfer();
                    dt.items.add(file);
                    imageFileInput.files = dt.files;
                } catch (_) {
                    // Fallback if DataTransfer constructor isn't assignable
                }
                applySelectedFile(file);
            });
        }

        // -----------------------------------------------------------------
        // 4. Caption -> Image Title Mirroring
        // -----------------------------------------------------------------
        const captionInput = document.getElementById("caption");
        const imageTitleInput = document.getElementById("image_title");
        const imageTitleSyncBadge = document.getElementById("image_title_sync_badge");

        if (captionInput && imageTitleInput) {
            if (imageTitleInput.value.trim() && imageTitleInput.value !== captionInput.value) {
                imageTitleInput.dataset.manual = "true";
                if (imageTitleSyncBadge) imageTitleSyncBadge.textContent = "Custom";
            }

            captionInput.addEventListener("input", () => {
                if (!imageTitleInput.dataset.manual) {
                    imageTitleInput.value = captionInput.value;
                }
            });
            imageTitleInput.addEventListener("input", () => {
                imageTitleInput.dataset.manual = "true";
                if (imageTitleSyncBadge) imageTitleSyncBadge.textContent = "Custom";
            });
        }

        // -----------------------------------------------------------------
        // 5. Live Counters, Slug Preview, SERP Snippet & SEO Readiness Score
        // -----------------------------------------------------------------
        const shortHeadInput = document.getElementById("short_head");
        const headLineInput = document.getElementById("head_line");
        const customUrlInput = document.getElementById("custom_url");
        const seoTitleInput = document.getElementById("seo_title");
        const metaDescInput = document.getElementById("meta_description");
        const imageAltInput = document.getElementById("image_alt");
        const postTagInput = document.getElementById("post_tag");
        const metaKeywordInput = document.getElementById("meta_keyword");
        const schemaSetupInput = document.getElementById("schemasetup");

        const shortHeadCounter = document.getElementById("short_head_counter");
        const headLineCounter = document.getElementById("head_line_counter");
        const seoTitleCounter = document.getElementById("seo_title_counter");
        const metaDescCounter = document.getElementById("meta_desc_counter");

        const liveSlugPreview = document.getElementById("live_slug_preview");
        const serpUrlPreview = document.getElementById("serp_url_preview");
        const serpTitlePreview = document.getElementById("serp_title_preview");
        const serpDescPreview = document.getElementById("serp_desc_preview");
        const customUrlWarn = document.getElementById("custom_url_warn");

        const bodyWordCountEl = document.getElementById("body_word_count");
        const bodyReadTimeEl = document.getElementById("body_read_time");
        const seoScoreBadge = document.getElementById("seo_score_badge");
        const seoScoreText = document.getElementById("seo_score_text");

        const jumpToSlugBtn = document.getElementById("jump_to_slug_btn");
        jumpToSlugBtn?.addEventListener("click", () => {
            const seoDetails = document.getElementById("seo-disclosure");
            if (seoDetails) seoDetails.open = true;
            customUrlInput?.scrollIntoView({ behavior: "smooth", block: "center" });
            customUrlInput?.focus();
        });

        const getBodyPlainText = () => {
            const detailsEl = document.getElementById("details_news");
            let html = detailsEl?.value || "";
            if (window.CKEDITOR?.instances?.details_news) {
                try {
                    html = window.CKEDITOR.instances.details_news.getData();
                } catch (_) {}
            }
            return stripHtml(html);
        };

        const setCounterPill = (el, len, minIdeal, maxIdeal, suffix) => {
            if (!el) return;
            el.textContent = `${len} ${suffix}`;
            el.classList.remove("is-optimal", "is-warning");
            if (len > 0 && len >= minIdeal && len <= maxIdeal) {
                el.classList.add("is-optimal");
            } else if (len > maxIdeal) {
                el.classList.add("is-warning");
            }
        };

        const setChecklistChip = (key, passed) => {
            const chip = document.querySelector(`.k-seo-check-chip[data-check="${key}"]`);
            if (!chip) return;
            chip.classList.toggle("is-pass", passed);
            const icon = chip.querySelector("i");
            if (icon) {
                icon.className = passed ? "fas fa-check-circle" : "far fa-circle";
            }
        };

        const updateLiveMetrics = () => {
            const shortLen = (shortHeadInput?.value || "").trim().length;
            if (shortHeadCounter) shortHeadCounter.textContent = `${shortLen} chars`;

            const headVal = (headLineInput?.value || "").trim();
            setCounterPill(headLineCounter, headVal.length, 30, 70, "/ 70 ideal");

            const seoTitleVal = (seoTitleInput?.value || "").trim();
            setCounterPill(seoTitleCounter, seoTitleVal.length, 30, 60, "/ 60");

            const metaDescVal = (metaDescInput?.value || "").trim();
            setCounterPill(metaDescCounter, metaDescVal.length, 120, 160, "/ 160");

            const customUrlVal = (customUrlInput?.value || "").trim();
            const hasDisallowedChars = /[.,@$!#%^&*()+=?<>\\|{}\[\]~`'"]/.test(customUrlVal);
            customUrlWarn?.classList.toggle("d-none", !hasDisallowedChars);

            const resolvedSlug = customUrlVal ? customUrlVal : slugPreviewText(headVal);
            if (liveSlugPreview) liveSlugPreview.textContent = resolvedSlug;
            if (serpUrlPreview) serpUrlPreview.textContent = `${baseUrl.replace(/\/$/, "")}/${resolvedSlug}`;

            if (serpTitlePreview) {
                serpTitlePreview.textContent = seoTitleVal || headVal || "Your news headline appears here";
            }

            const bodyText = getBodyPlainText();
            const words = bodyText ? bodyText.split(/\s+/).filter(Boolean) : [];
            const wordCount = words.length;
            const readMinutes = wordCount > 0 ? Math.max(1, Math.ceil(wordCount / 200)) : 0;

            if (bodyWordCountEl) bodyWordCountEl.textContent = `${wordCount} words`;
            if (bodyReadTimeEl) bodyReadTimeEl.textContent = `${readMinutes} min read`;

            if (serpDescPreview) {
                serpDescPreview.textContent =
                    metaDescVal ||
                    (bodyText ? bodyText.slice(0, 160) : "") ||
                    "Write a compelling meta description (120–160 characters) to improve click-through rate from search results.";
            }

            // Real-time SEO score aligned with NewsDataTable::calculateSeoScore()
            let score = 0;
            if (seoTitleVal) score += seoTitleVal.length >= 30 && seoTitleVal.length <= 60 ? 15 : 8;
            if (metaDescVal) score += metaDescVal.length >= 120 && metaDescVal.length <= 160 ? 20 : 10;
            const metaKwVal = (metaKeywordInput?.value || "").trim();
            if (metaKwVal) score += 10;
            if (headVal) score += headVal.length >= 30 && headVal.length <= 70 ? 10 : 5;
            if (wordCount >= 300) score += 20;
            else if (wordCount >= 150) score += 10;
            else if (wordCount > 0) score += 5;

            const hasImage = hasExistingOrSelectedImage();
            const altVal = (imageAltInput?.value || "").trim();
            if (hasImage) score += 5;
            if (altVal) score += 5;

            const tagsVal = (postTagInput?.value || "").trim();
            if (tagsVal) score += 5;
            if (schemaSetupInput?.checked) score += 5;
            if (customUrlVal || headVal) score += 5;

            score = Math.min(100, score);

            if (seoScoreText) seoScoreText.textContent = `SEO Score: ${score}/100`;
            if (seoScoreBadge) {
                seoScoreBadge.classList.remove("score-good", "score-mid", "score-low");
                seoScoreBadge.classList.add(score >= 80 ? "score-good" : score >= 50 ? "score-mid" : "score-low");
            }

            setChecklistChip("seo_title", seoTitleVal.length >= 30 && seoTitleVal.length <= 60);
            setChecklistChip("meta_desc", metaDescVal.length >= 120 && metaDescVal.length <= 160);
            setChecklistChip("keywords", Boolean(metaKwVal || tagsVal));
            setChecklistChip("image_alt", hasImage && Boolean(altVal));
            setChecklistChip("words", wordCount >= 300);
        };

        // -----------------------------------------------------------------
        // 6. Live Publication Status Summary
        // -----------------------------------------------------------------
        const livePublishSummary = document.getElementById("live_publish_summary");
        const livePublishSummaryText = document.getElementById("live_publish_summary_text");
        const statusConfirmedEl = document.getElementById("status_confirmed");
        const publishScheduleRadio = document.getElementById("publish_type_schedule");
        const publishDateEl = document.getElementById("publish_date");
        const publishTimeEl = document.getElementById("publish_time");

        const updatePublishSummary = () => {
            if (!livePublishSummary || !livePublishSummaryText) return;
            const isDraft = Boolean(statusConfirmedEl?.checked);
            const isScheduled = Boolean(publishScheduleRadio?.checked);

            livePublishSummary.classList.remove("state-draft", "state-live", "state-scheduled");

            if (isDraft) {
                livePublishSummary.classList.add("state-draft");
                livePublishSummaryText.textContent =
                    "Saved as Unpublished Draft — will remain hidden from readers until published.";
            } else if (isScheduled) {
                livePublishSummary.classList.add("state-scheduled");
                const d = publishDateEl?.value || getTodayYmd();
                const t = publishTimeEl?.value || "00:00";
                livePublishSummaryText.textContent = `Scheduled to go live on ${d} at ${t}.`;
            } else {
                livePublishSummary.classList.add("state-live");
                livePublishSummaryText.textContent =
                    "Will publish immediately and appear live on the site once saved.";
            }
        };

        refreshAllWidgets = () => {
            updateLiveMetrics();
            updatePublishSummary();
            syncSwitchAria();
        };

        [shortHeadInput, headLineInput, customUrlInput, seoTitleInput, metaDescInput, imageAltInput].forEach((el) => {
            el?.addEventListener("input", updateLiveMetrics);
        });
        schemaSetupInput?.addEventListener("change", updateLiveMetrics);
        statusConfirmedEl?.addEventListener("change", updatePublishSummary);
        publishDateEl?.addEventListener("change", updatePublishSummary);
        publishTimeEl?.addEventListener("change", updatePublishSummary);

        // -----------------------------------------------------------------
        // 7. AI Writer Modal (Null-safe & Safe Text Rendering)
        // -----------------------------------------------------------------
        const aiConfig = document.getElementById("aiConfig");
        const generateTextBtn = document.getElementById("generateTextBtn");
        const useTextBtn = document.getElementById("useTextBtn");
        const aiCommand = document.getElementById("aiCommand");
        const aiResponseArea = document.getElementById("aiResponseArea");
        const aiStatusText = document.getElementById("aiStatusText");
        let aiGeneratedText = "";

        document.querySelectorAll(".k-ai-chip[data-prompt-template]").forEach((chip) => {
            chip.addEventListener("click", () => {
                if (!aiCommand) return;
                const template = chip.getAttribute("data-prompt-template") || "";
                const currentHead = (headLineInput?.value || "").trim();
                aiCommand.value = currentHead
                    ? `${template}\n\nHeadline: ${currentHead}`
                    : template;
                aiCommand.focus();
            });
        });

        if (aiConfig && generateTextBtn && aiCommand && aiResponseArea) {
            const generateUrl = aiConfig.dataset.generateUrl;
            const csrfToken = aiConfig.dataset.csrfToken;

            generateTextBtn.addEventListener("click", () => {
                const prompt = aiCommand.value.trim();
                if (!prompt) {
                    if (typeof toastr !== "undefined") toastr.warning("Please enter a prompt for AI Writer.");
                    aiCommand.focus();
                    return;
                }

                generateTextBtn.disabled = true;
                if (aiStatusText) aiStatusText.textContent = "Generating draft...";
                aiResponseArea.innerHTML = '<em class="text-muted">Generating...</em>';

                fetch(generateUrl, {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": csrfToken,
                    },
                    body: JSON.stringify({ prompt }),
                })
                    .then((res) => res.json())
                    .then((data) => {
                        if (data.error) {
                            aiGeneratedText = "";
                            const errSpan = document.createElement("span");
                            errSpan.className = "text-danger";
                            errSpan.textContent = data.error;
                            aiResponseArea.replaceChildren(errSpan);
                        } else {
                            aiGeneratedText = data.text ?? "";
                            const outDiv = document.createElement("div");
                            outDiv.style.whiteSpace = "pre-wrap";
                            outDiv.textContent = aiGeneratedText;
                            aiResponseArea.replaceChildren(outDiv);
                        }
                    })
                    .catch(() => {
                        aiGeneratedText = "";
                        const errSpan = document.createElement("span");
                        errSpan.className = "text-danger";
                        errSpan.textContent = "Something went wrong while contacting AI Writer.";
                        aiResponseArea.replaceChildren(errSpan);
                    })
                    .finally(() => {
                        generateTextBtn.disabled = false;
                        if (aiStatusText) aiStatusText.textContent = "";
                    });
            });
        }

        useTextBtn?.addEventListener("click", () => {
            if (!aiGeneratedText.trim()) {
                if (typeof toastr !== "undefined") toastr.info("Generate some text first before inserting.");
                return;
            }

            const detailsNews = document.getElementById("details_news");
            if (detailsNews) {
                if (window.CKEDITOR?.instances?.details_news) {
                    window.CKEDITOR.instances.details_news.setData(aiGeneratedText);
                } else if (window.ClassicEditor && detailsNews.editorInstance) {
                    detailsNews.editorInstance.setData(aiGeneratedText);
                } else {
                    detailsNews.value = aiGeneratedText;
                }
                updateLiveMetrics();
            }

            const modalEl = document.getElementById("aiWriterModal");
            if (modalEl && window.bootstrap?.Modal) {
                const modalInstance =
                    window.bootstrap.Modal.getInstance(modalEl) || new window.bootstrap.Modal(modalEl);
                modalInstance.hide();
            }
        });

        // Handle explicit form reset
        form?.addEventListener("reset", () => {
            setTimeout(() => {
                restoreImagePreview();
                if (imageTitleInput) {
                    imageTitleInput.dataset.manual = "";
                    if (imageTitleSyncBadge) imageTitleSyncBadge.textContent = "Auto-sync";
                }
                const detailsField = document.getElementById("details_news");
                if (detailsField && window.CKEDITOR?.instances?.details_news) {
                    window.CKEDITOR.instances.details_news.setData(detailsField.value || "");
                }
                $(form).find("select").trigger("change.select2");
                form.querySelectorAll("input, select, textarea").forEach((el) => {
                    el.classList.remove("is-invalid", "user-invalid-fallback", "user-valid-fallback");
                    syncAria(el);
                });
                refreshAllWidgets();
            }, 0);
        });

        refreshAllWidgets();
    });

    // ---------------------------------------------------------------------
    // CKEditor Setup
    // ---------------------------------------------------------------------
    const detailsEl = document.getElementById("details_news");
    const imageUpRoute = $("#image_up").val();

    if (window.CKEDITOR && detailsEl) {
        CKEDITOR.replace("details_news", {
            filebrowserUploadUrl: imageUpRoute,
            filebrowserUploadMethod: "form",
        });

        let ckeDebounce = null;
        const scheduleCkeMetrics = () => {
            clearTimeout(ckeDebounce);
            ckeDebounce = setTimeout(() => {
                refreshAllWidgets();
            }, 160);
        };

        CKEDITOR.on("instanceReady", function (evt) {
            scheduleCkeMetrics();
            evt.editor.on("change", function () {
                const elId = evt.editor.name;
                $("#cke_" + elId).removeClass("is-invalid").css({ border: "", "box-shadow": "" });
                $("#" + elId).removeClass("is-invalid").attr("aria-invalid", "false");
                $("#" + elId)
                    .closest(".form-group, .row")
                    .find(".invalid-feedback")
                    .removeClass("d-block")
                    .hide();
                scheduleCkeMetrics();
            });
            evt.editor.on("key", scheduleCkeMetrics);
        });
    }

    // ---------------------------------------------------------------------
    // Global Form Callbacks (invoked by public/backend/assets/common/custom.js)
    // ---------------------------------------------------------------------
    window.showCallBackData = function () {
        setTimeout(() => {
            const form = document.getElementById("newsDetailsForm");
            if (!form) return;

            $("#confirm_dynamic_static").val("0");
            $("#ref_date").val(getTodayYmd());
            $("#post_date").val(getTodayYmd());

            const defaultLang = form.getAttribute("data-default-language-id");
            if (defaultLang) {
                $("#language_id").val(defaultLang).trigger("change");
            }

            if ($("#post_tag").data("tagsinput")) {
                $("#post_tag").tagsinput("removeAll");
            }
            if ($("#meta_keyword").data("tagsinput")) {
                $("#meta_keyword").tagsinput("removeAll");
            }

            $("#publish_type_immediate").prop("checked", true).trigger("change");
            $("#latest_confirmed").prop("checked", true);
            $("#feature_news").prop("checked", true);
            $("#recommanded_news").prop("checked", true);
            $("#is_auto_post").prop("checked", true);
            $("#status_confirmed").prop("checked", true);

            restoreImagePreviewRef();
            refreshAllWidgets();
            $("#report_modal").modal("hide");
        }, 400);
    };

    window.showCallBackReportData = function (response) {
        const data = response?.data;
        if (data) {
            const opt = new Option(data.name, data.id, true, true);
            $("#reporter_id").append(opt).trigger("change");
        }
        $("#report_modal").modal("hide");
    };

    window.showCallBackUpdateData = function () {
        const redirectUrl = $("#newsDetailsForm").attr("data-redirect-url");
        if (redirectUrl) {
            setTimeout(() => {
                window.location.href = redirectUrl;
            }, 2000);
        }
    };

    // ---------------------------------------------------------------------
    // jQuery-driven Plugins (TagsInput, Select2, Cascading Lookups, Schedule)
    // ---------------------------------------------------------------------
    $(document).ready(function () {
        $("#slug").hide();
        $(".page_slug a").on("click", function () {
            $("#slug").toggle("show");
        });

        $("#post_tag").tagsinput();
        $("#meta_keyword").tagsinput();

        $("#post_tag, #meta_keyword").on("itemAdded itemRemoved", function () {
            refreshAllWidgets();
        });

        function toggleLocationFields(animate = true) {
            const selectedCategoryText = $("#other_page option:selected").text().trim();
            const isSaradesh =
                selectedCategoryText === "সারাদেশ" || selectedCategoryText.indexOf("সারাদেশ") !== -1;
            const $locationRow = $("#location_fields_row");

            if (isSaradesh) {
                if (animate) $locationRow.slideDown(250);
                else $locationRow.show();
            } else {
                if (animate) $locationRow.slideUp(250);
                else $locationRow.hide();

                if ($locationRow.is(":visible")) {
                    $("#division_id").val("").trigger("change.select2");
                    $("#district_id").val("").trigger("change.select2");
                }
            }
        }

        toggleLocationFields(false);

        const baseUrl = $('meta[name="base-url"]').attr("content");

        $(document).on("change", "#other_page", function () {
            toggleLocationFields(true);
            const categoryId = $(this).val();
            if (categoryId) {
                axios
                    .get(`${baseUrl}/admin/news/sub-category/${categoryId}`)
                    .then(function (response) {
                        const data = response.data;
                        let optionHtml = `<option value=""></option>`;
                        $.each(data, function (_, value) {
                            optionHtml += `<option value="${value.id}">${value.category_name}</option>`;
                        });

                        $("#sub_category_id").html(optionHtml).select2({
                            placeholder: "Select Sub Category",
                            allowClear: true,
                        });
                    })
                    .catch(function (error) {
                        console.log(error);
                    });
            } else {
                $("#sub_category_id").html('<option value=""></option>');
            }
        });

        $(document).on("change", "#language_id", function () {
            const languageId = $(this).val();
            if (languageId) {
                axios
                    .get(`${baseUrl}/admin/news/category-by-language/${languageId}`)
                    .then(function (response) {
                        const data = response.data;
                        let optionHtml = `<option value=""></option>`;
                        $.each(data, function (_, value) {
                            optionHtml += `<option value="${value.id}">${value.category_name}</option>`;
                        });

                        $("#other_page").html(optionHtml).select2({
                            placeholder: "Select Category",
                            allowClear: true,
                        });

                        toggleLocationFields(true);
                    })
                    .catch(function (error) {
                        console.log(error);
                    });
            } else {
                $("#other_page").html('<option value=""></option>');
                toggleLocationFields(true);
            }
        });

        $(document).on("change", "#division_id", function () {
            const divisionId = $(this).val();
            $("#district_id").html('<option value=""></option>');
            if (divisionId) {
                axios
                    .get(`${baseUrl}/admin/news/districts-by-division/${divisionId}`)
                    .then(function (response) {
                        const data = response.data;
                        let optionHtml = `<option value=""></option>`;
                        $.each(data, function (_, value) {
                            const label = value.bn_name ? `${value.bn_name} (${value.name})` : value.name;
                            optionHtml += `<option value="${value.id}">${label}</option>`;
                        });

                        $("#district_id").html(optionHtml).select2({
                            placeholder: "Select District",
                            allowClear: true,
                        });
                    })
                    .catch(function (error) {
                        console.log(error);
                    });
            }
        });

        // Article Scheduling System
        $('input[name="publish_type"]').on("change", function () {
            const mode = $(this).val();

            if (mode === "schedule") {
                $("#schedule_fields").slideDown(200);
                updateSchedulePreview();
            } else {
                $("#schedule_fields").slideUp(200);
                $("#schedule_preview").hide();
                $("#publish_date").val(getTodayYmd());
                $("#publish_time").val(getNowHm());
            }
            refreshAllWidgets();
        });

        $(document).on("click", "#btn_publish_now", function (e) {
            e.preventDefault();
            $("#publish_type_immediate").prop("checked", true).trigger("change");
            $("#scheduled_banner").slideUp(200);
        });

        $("#publish_date, #publish_time").on("change keyup", function () {
            if ($("#publish_type_schedule").is(":checked")) {
                updateSchedulePreview();
            }
            refreshAllWidgets();
        });

        function updateSchedulePreview() {
            const dateVal = $("#publish_date").val();
            const timeVal = $("#publish_time").val();

            if (dateVal) {
                try {
                    const dateTimeStr = dateVal + (timeVal ? " " + timeVal : " 00:00");
                    const dt = new Date(dateTimeStr);

                    if (!isNaN(dt.getTime())) {
                        const months = [
                            "January", "February", "March", "April", "May", "June",
                            "July", "August", "September", "October", "November", "December",
                        ];
                        const hours = dt.getHours();
                        const ampm = hours >= 12 ? "PM" : "AM";
                        const displayHours = hours % 12 || 12;
                        const minutes = String(dt.getMinutes()).padStart(2, "0");

                        const formatted =
                            String(dt.getDate()).padStart(2, "0") +
                            " " +
                            months[dt.getMonth()] +
                            " " +
                            dt.getFullYear() +
                            ", " +
                            String(displayHours).padStart(2, "0") +
                            ":" +
                            minutes +
                            " " +
                            ampm;

                        $("#schedule_preview_text").text("Scheduled for: " + formatted);
                        $("#schedule_preview").show();
                    } else {
                        $("#schedule_preview").hide();
                    }
                } catch (_) {
                    $("#schedule_preview").hide();
                }
            } else {
                $("#schedule_preview").hide();
            }
        }

        if ($("#publish_type_schedule").is(":checked")) {
            updateSchedulePreview();
        }
    });
})();
