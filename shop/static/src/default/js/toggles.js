var vars = vars || {};

// toggles.js
define(['jquery', 'jqueryext', 'underscore', 'public'], function ($, jqueryext, _, public){
    $(document).ready(function()
    {
        // Chat Toggler
        $('a[data-toggle="chat"]').each(function(i, el)
        {
            $(el).on('click', function(ev)
            {
                ev.preventDefault();

                vars.$body.toggleClass('chat-open');

                if($.isFunction($.fn.perfectScrollbar))
                {
                    setTimeout(function()
                    {
                        vars.$chat.find('.chat_inner').perfectScrollbar('update');
                        $(window).trigger('qianyi.resize');
                    }, 1);
                }
            });
        });


        // Settings Pane Toggler
        $('a[data-toggle="settings-pane"]').each(function(i, el)
        {
            $(el).on('click', function(ev)
            {
                ev.preventDefault();

                var use_animation = attrDefault($(el), 'animate', false) && ! isxs();

                var scroll = {
                    top: $(document).scrollTop(),
                    toTop: 0
                };

                if(vars.$body.hasClass('settings-pane-open'))
                {
                    scroll.toTop = scroll.top;
                }

                TweenMax.to(scroll, (use_animation ? .1 : 0), {top: scroll.toTop, roundProps: ['top'], ease: scroll.toTop < 10 ? null : Sine.easeOut, onUpdate: function()
                {
                    $(window).scrollTop( scroll.top );
                },
                    onComplete: function()
                    {
                        if(use_animation)
                        {
                            // With Animation
                            vars.$settingsPaneIn.addClass('with-animation');

                            // Opening
                            if( ! vars.$settingsPane.is(':visible'))
                            {
                                vars.$body.addClass('settings-pane-open');

                                var height = vars.$settingsPane.outerHeight(true);

                                vars.$settingsPane.css({
                                    height: 0
                                });

                                TweenMax.to(vars.$settingsPane, .25, {css: {height: height}, ease: Circ.easeInOut, onComplete: function()
                                {
                                    vars.$settingsPane.css({height: ''});
                                }});

                                vars.$settingsPaneIn.addClass('visible');
                            }
                            // Closing
                            else
                            {
                                vars.$settingsPaneIn.addClass('closing');

                                TweenMax.to(vars.$settingsPane, .25, {css: {height: 0}, delay: .15, ease: Power1.easeInOut, onComplete: function()
                                {
                                    vars.$body.removeClass('settings-pane-open');
                                    vars.$settingsPane.css({height: ''});
                                    vars.$settingsPaneIn.removeClass('closing visible');
                                }});
                            }
                        }
                        else
                        {
                            // Without Animation
                            vars.$body.toggleClass('settings-pane-open');
                            vars.$settingsPaneIn.removeClass('visible');
                            vars.$settingsPaneIn.removeClass('with-animation');
                        }
                    }
                });
            });
        });



        // Sidebar Toggle
        $('a[data-toggle="sidebar"]').each(function(i, el)
        {
            $(el).on('click', function(ev)
            {
                ev.preventDefault();


                if(vars.$sidebarMenu.hasClass('collapsed'))
                {
                    vars.$sidebarMenu.removeClass('collapsed');
                    ps_init();
                }
                else
                {
                    vars.$sidebarMenu.addClass('collapsed');
                    ps_destroy();
                }

                $(window).trigger('qianyi.resize');
            });
        });



        // Mobile Menu Trigger
        $('a[data-toggle="mobile-menu"]').on('click', function(ev)
        {
            ev.preventDefault();

            vars.$mainMenu.add(vars.$sidebarProfile).toggleClass('mobile-is-visible');
            ps_destroy();
        });



        // Mobile Menu Trigger for Horizontal Menu
        $('a[data-toggle="mobile-menu-horizontal"]').on('click', function(ev)
        {
            ev.preventDefault();

            vars.$horizontalMenu.toggleClass('mobile-is-visible');

        });



        // Mobile Menu Trigger for Sidebar & Horizontal Menu
        $('a[data-toggle="mobile-menu-both"]').on('click', function(ev)
        {
            ev.preventDefault();

            vars.$mainMenu.toggleClass('mobile-is-visible both-menus-visible');
            vars.$horizontalMenu.toggleClass('mobile-is-visible both-menus-visible');

        });



        // Mobile User Info Menu Trigger
        $('a[data-toggle="user-info-menu"]').on('click', function(ev)
        {
            ev.preventDefault();

            vars.$userInfoMenu.toggleClass('mobile-is-visible');

        });



        // Mobile User Info Menu Trigger for Horizontal Menu
        $('a[data-toggle="user-info-menu-horizontal"]').on('click', function(ev)
        {
            ev.preventDefault();

            vars.$userInfoMenuHor.find('.nav.nav-userinfo').toggleClass('mobile-is-visible');

        });



        // Panel Close
        $('body').on('click', '.panel a[data-toggle="remove"]', function(ev)
        {
            ev.preventDefault();

            var $panel = $(this).closest('.panel'),
                $panel_parent = $panel.parent();

            $panel.remove();

            if($panel_parent.children().length == 0)
            {
                $panel_parent.remove();
            }
        });



        // Panel Reload
        $('body').on('click', '.panel a[data-toggle="reload"]', function(ev)
        {
            ev.preventDefault();

            var $panel = $(this).closest('.panel');

            // This is just a simulation, nothing is going to be reloaded
            $panel.append('<div class="panel-disabled"><div class="loader-1"></div></div>');

            var $pd = $panel.find('.panel-disabled');

            setTimeout(function()
            {
                $pd.fadeOut('fast', function()
                {
                    $pd.remove();
                });

            }, 500 + 300 * (Math.random() * 5));
        });



        // Panel Expand/Collapse Toggle
        $('body').on('click', '.panel a[data-toggle="panel"]', function(ev)
        {
            ev.preventDefault();

            var $panel = $(this).closest('.panel');

            $panel.toggleClass('collapsed');
        });



        // Loading Text toggle
        $('[data-loading-text]').each(function(i, el) // Temporary for demo purpose only
        {
            var $this = $(el);

            $this.on('click', function(ev)
            {
                $this.button('loading');

                setTimeout(function(){ $this.button('reset'); }, 1800);
            });
        });




        // Popovers and tooltips
        $('[data-toggle="popover"]').each(function(i, el)
        {
            var $this = $(el),
                placement = attrDefault($this, 'placement', 'right'),
                trigger = attrDefault($this, 'trigger', 'click'),
                popover_class = $this.get(0).className.match(/(popover-[a-z0-9]+)/i);

            $this.popover({
                placement: placement,
                trigger: trigger
            });

            if(popover_class)
            {
                $this.removeClass(popover_class[1]);

                $this.on('show.bs.popover', function(ev)
                {
                    setTimeout(function()
                    {
                        var $popover = $this.next();
                        $popover.addClass(popover_class[1]);

                    }, 0);
                });
            }
        });

        $('[data-toggle="tooltip"]').each(function(i, el)
        {
            var $this = $(el),
                placement = attrDefault($this, 'placement', 'top'),
                trigger = attrDefault($this, 'trigger', 'hover'),
                tooltip_class = $this.get(0).className.match(/(tooltip-[a-z0-9]+)/i);

            $this.tooltip({
                placement: placement,
                trigger: trigger
            });

            if(tooltip_class)
            {
                $this.removeClass(tooltip_class[1]);

                $this.on('show.bs.tooltip', function(ev)
                {
                    setTimeout(function()
                    {
                        var $tooltip = $this.next();
                        $tooltip.addClass(tooltip_class[1]);

                    }, 0);
                });
            }
        });

    });

    return {
        vars: vars
    };
});