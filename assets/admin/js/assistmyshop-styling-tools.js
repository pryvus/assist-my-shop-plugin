(function () {
    const tools = window.AssistMyShopStylingTools || {};
    const presets = tools.presets || {};
    const helloPrompt = tools.hello_prompt || 'Hello! How can I help you today?';

    function getOptionInput(name) {
        return document.querySelector(`[name="${name}"]`);
    }

    function getOptionValue(name, fallback = '#000000') {
        const input = getOptionInput(name);
        return input && input.value ? input.value : fallback;
    }

    function setOptionValue(name, value) {
        const inputs = document.querySelectorAll(`[name="${name}"]`);
        inputs.forEach((input) => {
            input.value = value;
            input.dispatchEvent(new Event('input', { bubbles: true }));
            input.dispatchEvent(new Event('change', { bubbles: true }));
        });
    }

    function applyPreset(presetKey) {
        const preset = presets[presetKey];
        if (!preset) {
            return;
        }
        Object.keys(preset).forEach((field) => setOptionValue(field, preset[field]));
    }

    function setActivePresetCard(presetKey) {
        document.querySelectorAll('.ams-preset-card').forEach((card) => {
            card.classList.toggle('is-active', card.dataset.preset === presetKey);
        });
    }

    function renderClassicPreview() {
        const preview = document.getElementById('ams-preview-widget');
        if (!preview) {
            return;
        }
        preview.textContent = helloPrompt;
    }

    const builderTargets = {
        header_gradient: {
            label: 'Header Gradient',
            fields: [
                { option: 'assistmyshop_primary_gradient_start', label: 'Gradient Start' },
                { option: 'assistmyshop_primary_gradient_end', label: 'Gradient End' },
            ],
        },
        header_text: {
            label: 'Header Title Text',
            fields: [{ option: 'assistmyshop_widget_title_color', label: 'Title Color' }],
        },
        widget_background: {
            label: 'Widget Background',
            fields: [{ option: 'assistmyshop_background', label: 'Background' }],
        },
        assistant_bubble_bg: {
            label: 'Assistant Bubble',
            fields: [{ option: 'assistmyshop_background_light', label: 'Bubble Background' }],
        },
        assistant_text: {
            label: 'Assistant Text',
            fields: [{ option: 'assistmyshop_text_primary', label: 'Text Color' }],
        },
        user_bubble_bg: {
            label: 'User Bubble',
            fields: [
                { option: 'assistmyshop_primary_gradient_start', label: 'Bubble Gradient Start' },
                { option: 'assistmyshop_primary_gradient_end', label: 'Bubble Gradient End' },
            ],
        },
        user_text: {
            label: 'User Text',
            fields: [{ option: 'assistmyshop_primary_gradient_color', label: 'Text Color' }],
        },
        card_border: {
            label: 'Product Card Border',
            fields: [{ option: 'assistmyshop_border_color', label: 'Border Color' }],
        },
        card_thumb_bg: {
            label: 'Product Thumbnail Placeholder',
            fields: [{ option: 'assistmyshop_border_light', label: 'Thumbnail Background' }],
        },
        price_text: {
            label: 'Price Text',
            fields: [{ option: 'assistmyshop_primary_color', label: 'Price Color' }],
        },
        button_bg: {
            label: 'Button',
            fields: [
                { option: 'assistmyshop_primary_gradient_start', label: 'Button Gradient Start' },
                { option: 'assistmyshop_primary_gradient_end', label: 'Button Gradient End' },
                { option: 'assistmyshop_primary_gradient_color', label: 'Button Text Color' },
            ],
        },
        input_area_bg: {
            label: 'Input Area',
            fields: [
                { option: 'assistmyshop_background_light', label: 'Input Area Background' },
                { option: 'assistmyshop_border_color', label: 'Top Border Color' },
            ],
        },
        meta_text: {
            label: 'Meta Text',
            fields: [{ option: 'assistmyshop_text_light', label: 'Meta Text Color' }],
        },
    };

    function renderBuilderPreview() {
        const preview = document.getElementById('ams-builder-preview-widget');
        if (!preview) {
            return;
        }

        const gradientStart = getOptionValue('assistmyshop_primary_gradient_start', '#667eea');
        const gradientEnd = getOptionValue('assistmyshop_primary_gradient_end', '#764ba2');
        const gradientText = getOptionValue('assistmyshop_primary_gradient_color', '#ffffff');
        const titleColor = getOptionValue('assistmyshop_widget_title_color', '#ffffff');
        const primaryColor = getOptionValue('assistmyshop_primary_color', '#764ba2');
        const textPrimary = getOptionValue('assistmyshop_text_primary', '#333333');
        const textLight = getOptionValue('assistmyshop_text_light', '#999999');
        const background = getOptionValue('assistmyshop_background', '#ffffff');
        const backgroundLight = getOptionValue('assistmyshop_background_light', '#f8f9fa');
        const borderColor = getOptionValue('assistmyshop_border_color', '#e0e0e0');
        const borderLight = getOptionValue('assistmyshop_border_light', '#dddddd');

        const header = preview.querySelector('[data-builder-target="header_gradient"]');
        const headerText = preview.querySelector('[data-builder-target="header_text"]');
        const widgetAreas = preview.querySelectorAll('[data-builder-target="widget_background"]');
        const assistantBubbles = preview.querySelectorAll('[data-builder-target="assistant_bubble_bg"]');
        const assistantTexts = preview.querySelectorAll('[data-builder-target="assistant_text"]');
        const userBubbles = preview.querySelectorAll('[data-builder-target="user_bubble_bg"]');
        const userTexts = preview.querySelectorAll('[data-builder-target="user_text"]');
        const cardBorders = preview.querySelectorAll('[data-builder-target="card_border"]');
        const thumbs = preview.querySelectorAll('[data-builder-target="card_thumb_bg"]');
        const prices = preview.querySelectorAll('[data-builder-target="price_text"]');
        const buttons = preview.querySelectorAll('[data-builder-target="button_bg"]');
        const meta = preview.querySelectorAll('[data-builder-target="meta_text"]');
        const inputArea = preview.querySelector('[data-builder-target="input_area_bg"]');
        const input = inputArea ? inputArea.querySelector('input[type="text"]') : null;

        if (header) {
            header.style.background = `linear-gradient(135deg, ${gradientStart} 0%, ${gradientEnd} 100%)`;
            header.style.color = gradientText;
        }
        if (headerText) {
            headerText.style.color = titleColor;
        }
        widgetAreas.forEach((el) => { el.style.background = background; });
        assistantBubbles.forEach((el) => { el.style.background = backgroundLight; });
        assistantTexts.forEach((el) => { el.style.color = textPrimary; });
        userBubbles.forEach((el) => { el.style.background = `linear-gradient(135deg, ${gradientStart} 0%, ${gradientEnd} 100%)`; });
        userTexts.forEach((el) => { el.style.color = gradientText; });
        cardBorders.forEach((el) => {
            el.style.borderColor = borderColor;
            el.style.background = background;
        });
        thumbs.forEach((el) => { el.style.background = borderLight; });
        prices.forEach((el) => { el.style.color = primaryColor; });
        buttons.forEach((el) => {
            el.style.background = `linear-gradient(135deg, ${gradientStart} 0%, ${gradientEnd} 100%)`;
            el.style.color = gradientText;
        });
        meta.forEach((el) => { el.style.color = textLight; });
        if (inputArea) {
            inputArea.style.background = backgroundLight;
            inputArea.style.borderTopColor = borderColor;
        }
        if (input) {
            input.style.borderColor = borderLight;
            input.style.background = background;
            input.style.color = textPrimary;
        }
    }

    function renderBuilderControls(targetKey) {
        const label = document.getElementById('ams-builder-selected-label');
        const controls = document.getElementById('ams-builder-controls');
        if (!label || !controls) {
            return;
        }

        const target = builderTargets[targetKey];
        if (!target) {
            label.textContent = 'None';
            controls.innerHTML = '';
            return;
        }

        label.textContent = target.label;
        controls.innerHTML = target.fields.map((field) => {
            const value = getOptionValue(field.option, '#000000');
            return `
                <div class="ams-builder-control-row">
                    <label class="ams-builder-control-label">${field.label}</label>
                    <input type="color" data-builder-option="${field.option}" value="${value}">
                </div>
            `;
        }).join('');

        const handleBuilderColorChange = function (input) {
            const option = input.dataset.builderOption;
            if (!option) {
                return;
            }
            setOptionValue(option, input.value);
            renderBuilderPreview();
            renderClassicPreview();
        };

        controls.querySelectorAll('input[type="color"]').forEach((input) => {
            input.addEventListener('input', function () {
                handleBuilderColorChange(input);
            });
            input.addEventListener('change', function () {
                handleBuilderColorChange(input);
            });
        });
    }

    function bindPresetCards() {
        const cards = document.querySelectorAll('.ams-preset-card');
        cards.forEach((card) => {
            card.addEventListener('click', function () {
                const preset = card.dataset.preset;
                if (!preset) {
                    return;
                }
                applyPreset(preset);
                setActivePresetCard(preset);
                renderClassicPreview();
                renderBuilderPreview();
            });
        });
    }

    function bindClassicStylingTab() {
        const preview = document.getElementById('ams-preview-widget');
        if (!preview) {
            return;
        }

        document.querySelectorAll('input[type="color"][name^="assistmyshop_"]').forEach((input) => {
            input.addEventListener('input', renderClassicPreview);
            input.addEventListener('change', renderClassicPreview);
        });

        const resetButton = document.getElementById('ams-reset-defaults');
        if (resetButton) {
            resetButton.addEventListener('click', function () {
                if (window.confirm('Are you sure you want to reset all colors to their default values?')) {
                    applyPreset('light');
                    setActivePresetCard('light');
                    renderClassicPreview();
                }
            });
        }

        renderClassicPreview();
    }

    function bindBuilderTab() {
        const preview = document.getElementById('ams-builder-preview-widget');
        if (!preview) {
            return;
        }

        preview.addEventListener('click', function (event) {
            const target = event.target.closest('[data-builder-target]');
            if (!target) {
                return;
            }

            const targetKey = target.getAttribute('data-builder-target');
            if (!targetKey || !builderTargets[targetKey]) {
                return;
            }

            renderBuilderControls(targetKey);
        });

        renderBuilderPreview();
        renderBuilderControls('header_gradient');
    }

    document.addEventListener('DOMContentLoaded', function () {
        bindPresetCards();
        bindClassicStylingTab();
        bindBuilderTab();
    });
})();
