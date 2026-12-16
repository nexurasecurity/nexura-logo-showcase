/* Nexura Logo Showcase - block editor script (no build step required). */
(function (wp) {
    if (!wp || !wp.blocks || !wp.element) {
        return;
    }

    var el = wp.element.createElement;
    var Fragment = wp.element.Fragment;
    var __ = wp.i18n.__;
    var be = wp.blockEditor;
    var c = wp.components;
    var ServerSideRender = wp.serverSideRender;
    var data = window.nexuraBlockData || {};

    function opts(list) {
        return (list || []).map(function (o) {
            return { value: o.value, label: o.label };
        });
    }

    function appliesTo(field, layout) {
        return !field.layouts || !field.layouts.length || field.layouts.indexOf(layout) !== -1;
    }

    function extraControl(field, attributes, setAttributes) {
        var value = attributes[field.name];
        var set = function (v) {
            var o = {};
            o[field.name] = v;
            setAttributes(o);
        };
        if (field.type === 'toggle') {
            return el(c.ToggleControl, { key: field.name, label: field.label, help: field.description || undefined, checked: !!value, onChange: set, __nextHasNoMarginBottom: true });
        }
        if (field.type === 'number') {
            return el(c.RangeControl, { key: field.name, label: field.label, help: field.description || undefined, value: value, min: field.min, max: field.max, onChange: set, __next40pxDefaultSize: true, __nextHasNoMarginBottom: true });
        }
        return el(c.SelectControl, { key: field.name, label: field.label, help: field.description || undefined, value: value, options: opts(field.options), onChange: set, __next40pxDefaultSize: true, __nextHasNoMarginBottom: true });
    }

    wp.blocks.registerBlockType('nexura/logo-showcase', {
        edit: function (props) {
            var a = props.attributes;
            var set = props.setAttributes;
            var blockProps = be.useBlockProps ? be.useBlockProps() : {};
            var groups = [{ value: '', label: __('All Groups', 'nexura-logo-showcase') }].concat(opts(data.groups));
            var isSlider = a.layout === 'slider';
            var extras = (data.extraFields || []).filter(function (f) {
                return appliesTo(f, a.layout);
            });

            var panels = [
                el(c.PanelBody, { key: 'content', title: __('Content', 'nexura-logo-showcase'), initialOpen: true },
                    el(c.SelectControl, { label: __('Logo Group', 'nexura-logo-showcase'), value: a.group, options: groups, onChange: function (v) { set({ group: v }); }, __next40pxDefaultSize: true, __nextHasNoMarginBottom: true }),
                    el(c.RangeControl, { label: __('Number of logos (-1 = all)', 'nexura-logo-showcase'), value: a.limit, min: -1, max: 100, onChange: function (v) { set({ limit: v }); }, __next40pxDefaultSize: true, __nextHasNoMarginBottom: true }),
                    el(c.SelectControl, { label: __('Order By', 'nexura-logo-showcase'), value: a.orderby, options: opts(data.orderby), onChange: function (v) { set({ orderby: v }); }, __next40pxDefaultSize: true, __nextHasNoMarginBottom: true }),
                    el(c.SelectControl, {
                        label: __('Order', 'nexura-logo-showcase'), value: a.order, options: [
                            { value: 'ASC', label: __('Ascending', 'nexura-logo-showcase') },
                            { value: 'DESC', label: __('Descending', 'nexura-logo-showcase') }
                        ], onChange: function (v) { set({ order: v }); }, __next40pxDefaultSize: true, __nextHasNoMarginBottom: true
                    }),
                    el(c.TextControl, { label: __('Logo Height (e.g. 80px or auto)', 'nexura-logo-showcase'), value: a.logo_height, onChange: function (v) { set({ logo_height: v }); }, __next40pxDefaultSize: true, __nextHasNoMarginBottom: true })
                ),
                el(c.PanelBody, { key: 'appearance', title: __('Appearance', 'nexura-logo-showcase'), initialOpen: false },
                    el(c.SelectControl, { label: __('Card Style', 'nexura-logo-showcase'), value: a.card_style, options: opts(data.styles), onChange: function (v) { set({ card_style: v }); }, __next40pxDefaultSize: true, __nextHasNoMarginBottom: true }),
                    el(c.SelectControl, {
                        label: __('Box Shadow', 'nexura-logo-showcase'), value: a.box_shadow, options: [
                            { value: 'none', label: __('None / Style Default', 'nexura-logo-showcase') },
                            { value: 'shadow-1', label: __('Soft and Clean', 'nexura-logo-showcase') },
                            { value: 'shadow-2', label: __('Medium Float', 'nexura-logo-showcase') },
                            { value: 'shadow-3', label: __('Large Float', 'nexura-logo-showcase') },
                            { value: 'shadow-4', label: __('Sharp Material', 'nexura-logo-showcase') },
                            { value: 'shadow-5', label: __('Deep', 'nexura-logo-showcase') }
                        ], onChange: function (v) { set({ box_shadow: v }); }, __next40pxDefaultSize: true, __nextHasNoMarginBottom: true
                    }),
                    el(c.SelectControl, {
                        label: __('Border', 'nexura-logo-showcase'), value: a.border_type, options: [
                            { value: 'none', label: __('None', 'nexura-logo-showcase') },
                            { value: 'solid', label: __('Solid', 'nexura-logo-showcase') },
                            { value: 'dashed', label: __('Dashed', 'nexura-logo-showcase') },
                            { value: 'dotted', label: __('Dotted', 'nexura-logo-showcase') },
                            { value: 'double', label: __('Double', 'nexura-logo-showcase') }
                        ], onChange: function (v) { set({ border_type: v }); }, __next40pxDefaultSize: true, __nextHasNoMarginBottom: true
                    }),
                    a.border_type !== 'none' && el(c.RangeControl, { label: __('Border Width', 'nexura-logo-showcase'), value: a.border_width, min: 1, max: 10, onChange: function (v) { set({ border_width: v }); }, __next40pxDefaultSize: true, __nextHasNoMarginBottom: true }),
                    a.border_type !== 'none' && el(c.BaseControl, { label: __('Border Color', 'nexura-logo-showcase'), __nextHasNoMarginBottom: true },
                        el(c.ColorPicker, { color: a.border_color, enableAlpha: false, onChange: function (v) { set({ border_color: v }); } })
                    )
                ),
                el(c.PanelBody, { key: 'layout', title: __('Layout and Columns', 'nexura-logo-showcase'), initialOpen: false },
                    el(c.SelectControl, { label: __('Layout Type', 'nexura-logo-showcase'), value: a.layout, options: opts(data.layouts), onChange: function (v) { set({ layout: v }); }, __next40pxDefaultSize: true, __nextHasNoMarginBottom: true }),
                    el(c.RangeControl, { label: __('Desktop columns', 'nexura-logo-showcase'), value: a.columns, min: 1, max: 10, onChange: function (v) { set({ columns: v }); }, __next40pxDefaultSize: true, __nextHasNoMarginBottom: true }),
                    el(c.RangeControl, { label: __('Tablet columns', 'nexura-logo-showcase'), value: a.tablet_columns, min: 1, max: 8, onChange: function (v) { set({ tablet_columns: v }); }, __next40pxDefaultSize: true, __nextHasNoMarginBottom: true }),
                    el(c.RangeControl, { label: __('Mobile columns', 'nexura-logo-showcase'), value: a.mobile_columns, min: 1, max: 6, onChange: function (v) { set({ mobile_columns: v }); }, __next40pxDefaultSize: true, __nextHasNoMarginBottom: true }),
                    a.layout !== 'grid' && el(c.SelectControl, {
                        label: __('Direction', 'nexura-logo-showcase'), value: a.direction, options: [
                            { value: 'left', label: __('Left', 'nexura-logo-showcase') },
                            { value: 'right', label: __('Right', 'nexura-logo-showcase') }
                        ], onChange: function (v) { set({ direction: v }); }, __next40pxDefaultSize: true, __nextHasNoMarginBottom: true
                    })
                )
            ];

            if (isSlider) {
                panels.push(el(c.PanelBody, { key: 'slider', title: __('Slider Settings', 'nexura-logo-showcase'), initialOpen: false },
                    el(c.ToggleControl, { label: __('Show Arrows', 'nexura-logo-showcase'), checked: a.arrows, onChange: function (v) { set({ arrows: v }); }, __nextHasNoMarginBottom: true }),
                    a.arrows && el(c.SelectControl, { label: __('Arrow Position', 'nexura-logo-showcase'), value: a.arrow_position, options: opts(data.arrowPositions), onChange: function (v) { set({ arrow_position: v }); }, __next40pxDefaultSize: true, __nextHasNoMarginBottom: true }),
                    el(c.ToggleControl, { label: __('Show Dots', 'nexura-logo-showcase'), checked: a.dots, onChange: function (v) { set({ dots: v }); }, __nextHasNoMarginBottom: true }),
                    el(c.ToggleControl, { label: __('Autoplay', 'nexura-logo-showcase'), checked: a.autoplay, onChange: function (v) { set({ autoplay: v }); }, __nextHasNoMarginBottom: true }),
                    a.autoplay && el(c.RangeControl, { label: __('Autoplay delay (ms)', 'nexura-logo-showcase'), value: a.autoplay_speed, min: 200, max: 20000, step: 100, onChange: function (v) { set({ autoplay_speed: v }); }, __next40pxDefaultSize: true, __nextHasNoMarginBottom: true })
                ));
            }

            if (extras.length) {
                panels.push(el(c.PanelBody, { key: 'pro', title: __('Pro Features', 'nexura-logo-showcase'), initialOpen: false },
                    extras.map(function (f) { return extraControl(f, a, set); })
                ));
            } else if (!data.isPro && data.upgradeUrl) {
                panels.push(el(c.PanelBody, { key: 'upgrade', title: __('Pro Features', 'nexura-logo-showcase'), initialOpen: false },
                    el('p', null, __('Pro adds a continuous marquee ticker, 4 extra card styles, group filter tabs, tooltips, click tracking, and bulk logo import.', 'nexura-logo-showcase')),
                    el(c.ExternalLink, { href: data.upgradeUrl }, __('See Pro plans', 'nexura-logo-showcase'))
                ));
            }

            panels.push(el(c.PanelBody, { key: 'manage', title: __('Manage Logos', 'nexura-logo-showcase'), initialOpen: false },
                el(c.ExternalLink, { href: data.addLogoUrl }, __('Add a new logo', 'nexura-logo-showcase'))
            ));

            return el(Fragment, null,
                el(be.InspectorControls, null, panels),
                el('div', blockProps,
                    el(ServerSideRender, {
                        block: 'nexura/logo-showcase',
                        attributes: a,
                        skipBlockSupportAttributes: true,
                        EmptyResponsePlaceholder: function () {
                            return el(c.Placeholder, { icon: 'grid-view', label: __('Logo Showcase', 'nexura-logo-showcase') },
                                el('p', null, __('No logos found. Add logos under Logo Showcase > Add New.', 'nexura-logo-showcase'))
                            );
                        }
                    })
                )
            );
        },
        save: function () {
            return null;
        }
    });
})(window.wp);
