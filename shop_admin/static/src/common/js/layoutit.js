function supportstorage()
{
    return false;
    if (typeof window.localStorage == 'object')
    {
        return true;
    }
    else
    {
        return false;
    }
}

function handleSaveLayout()
{
    var e = $(".demo").html();
    //alert(!stopsave)
    //alert(e != window.demoHtml)
    if (!stopsave && e != window.demoHtml)
    {
        stopsave++;
        window.demoHtml = e;
        saveLayout();
        stopsave--;
    }
}

var layouthistory;
function saveLayout()
{
    var data = layouthistory;
    if (!data)
    {
        data = {};
        data.count = 0;
        data.list = [];
    }
    if (data.list.length > data.count)
    {
        for (i = data.count; i < data.list.length; i++)
        {
            data.list[i] = null;
        }
    }
    data.list[data.count] = window.demoHtml;
    data.count++;
    if (supportstorage())
    {
        localStorage.setItem("layoutdata", data);
    }
    layouthistory = data;


    downloadLayoutSrc();
    //$("#saveModal textarea").val($("#downloadModal textarea").val())
    //downloadLayoutSrc();

    $.ajax({
        type: "POST",
        url: "http://127.0.0.1/tt/branches/libraries/readme/test/json2html.php",
        data: {layout: $('.demo').html(), 'dist':$("#downloadModal textarea").val()},
        //data: {layout: $("#downloadModal textarea").val()},
        success: function (data)
        {
            //updateButtonsVisibility();
        }
    });

}

function downloadLayout()
{

    $.ajax({
        type: "POST",
        url: "/build/downloadLayout",
        data: {layout: $('#download-layout').html()},
        success: function (data)
        {
            window.location.href = '/build/download';
        }
    });
}

function downloadHtmlLayout()
{
    $.ajax({
        type: "POST",
        url: "/build/downloadLayout",
        data: {layout: $('#download-layout').html()},
        success: function (data)
        {
            window.location.href = '/build/downloadHtml';
        }
    });
}

function undoLayout()
{
    var data = layouthistory;
    //console.log(data);
    if (data)
    {
        if (data.count < 2)
        {
            return false;
        }
        window.demoHtml = data.list[data.count - 2];
        data.count--;
        $('.demo').html(window.demoHtml);
        if (supportstorage())
        {
            localStorage.setItem("layoutdata", data);
        }
        return true;
    }
    return false;
    /*$.ajax({
     type: "POST",
     url: "/build/getPreviousLayout",
     data: { },
     success: function(data) {
     undoOperation(data);
     }
     });*/
}

function redoLayout()
{
    var data = layouthistory;
    if (data)
    {
        if (data.list[data.count])
        {
            window.demoHtml = data.list[data.count];
            data.count++;
            $('.demo').html(window.demoHtml);
            if (supportstorage())
            {
                localStorage.setItem("layoutdata", data);
            }
            return true;
        }
    }
    return false;
    /*
     $.ajax({
     type: "POST",
     url: "/build/getPreviousLayout",
     data: { },
     success: function(data) {
     redoOperation(data);
     }
     });*/
}

function handleJsIds()
{
    handleModalIds();
    handleAccordionIds();
    handleCarouselIds();
    handleTabsIds()
}
function handleAccordionIds()
{
    var e = $(".demo #myAccordion");
    var t = randomNumber();
    var n = "panel-" + t;
    var r;
    e.attr("id", n);
    e.find(".panel").each(function (e, t)
    {
        r = "panel-element-" + randomNumber();
        $(t).find(".panel-title").each(function (e, t)
        {
            $(t).attr("data-parent", "#" + n);
            $(t).attr("href", "#" + r)
        });
        $(t).find(".panel-collapse").each(function (e, t)
        {
            $(t).attr("id", r)
        })
    })
}
function handleCarouselIds()
{
    var e = $(".demo #myCarousel");
    var t = randomNumber();
    var n = "carousel-" + t;
    e.attr("id", n);
    e.find(".carousel-indicators li").each(function (e, t)
    {
        $(t).attr("data-target", "#" + n)
    });
    e.find(".left").attr("href", "#" + n);
    e.find(".right").attr("href", "#" + n)
}
function handleModalIds()
{
    var e = $(".demo #myModalLink");
    var t = randomNumber();
    var n = "modal-container-" + t;
    var r = "modal-" + t;
    e.attr("id", r);
    e.attr("href", "#" + n);
    e.next().attr("id", n)
}
function handleTabsIds()
{
    var e = $(".demo #myTabs");
    var t = randomNumber();
    var n = "tabs-" + t;
    e.attr("id", n);
    e.find(".tab-pane").each(function (e, t)
    {
        var n = $(t).attr("id");
        var r = "panel-" + randomNumber();
        $(t).attr("id", r);
        $(t).parent().parent().find("a[href=#" + n + "]").attr("href", "#" + r)
    })
}
function randomNumber()
{
    return randomFromInterval(1, 1e6)
}
function randomFromInterval(e, t)
{
    return Math.floor(Math.random() * (t - e + 1) + e)
}
function gridSystemGenerator()
{
    $(".lyrow .preview input").bind("keyup", function ()
    {
        var e = 0;
        var t = "";
        var n = $(this).val().split(" ", 12);
        $.each(n, function (n, r)
        {
            e = e + parseInt(r);
            t += '<div class="span' + r + ' column"></div>'
        });
        if (e == 12)
        {
            $(this).parent().next().children().html(t);
            $(this).parent().prev().show()
        }
        else
        {
            $(this).parent().prev().hide()
        }
    })
}
function configurationElm(e, t)
{
    $(".demo").delegate(".configuration > a", "click", function (e)
    {
        e.preventDefault();
        var t = $(this).parent().next().next().children();
        $(this).toggleClass("active");
        t.toggleClass($(this).attr("rel"))
    });
    $(".demo").delegate(".configuration .dropdown-menu a", "click", function (e)
    {
        e.preventDefault();
        var t = $(this).parent().parent();
        var n = t.parent().parent().next().next().children();
        t.find("li").removeClass("active");
        $(this).parent().addClass("active");
        var r = "";
        t.find("a").each(function ()
        {
            r += $(this).attr("rel") + " "
        });
        t.parent().removeClass("open");
        n.removeClass(r);
        n.addClass($(this).attr("rel"))
    })
}
function removeElm()
{
    $(".demo").delegate(".remove", "click", function (e)
    {
        e.preventDefault();
        $(this).parent().remove();
        if (!$(".demo .lyrow").length > 0)
        {
            clearDemo()
        }
    })
}
function clearDemo()
{
    $(".demo").empty();
    layouthistory = null;
    if (supportstorage())
    {
        localStorage.removeItem("layoutdata");
    }
}
function removeMenuClasses()
{
    $("#menu-layoutit li button").removeClass("active")
}
function changeStructure(e, t)
{
    $("#download-layout ." + e).removeClass(e).addClass(t)
}
function cleanHtml(e)
{
    $(e).parent().append($(e).children().html())
}
function downloadLayoutSrc()
{
    var e = "";
    $("#download-layout").children().html($(".demo").html());
    var t = $("#download-layout").children();
    t.find(".preview, .configuration, .drag, .remove").remove();
    t.find(".lyrow").addClass("removeClean");
    t.find(".box-element").addClass("removeClean");
    t.find(".lyrow .lyrow .lyrow .lyrow .lyrow .removeClean").each(function ()
    {
        cleanHtml(this)
    });
    t.find(".lyrow .lyrow .lyrow .lyrow .removeClean").each(function ()
    {
        cleanHtml(this)
    });
    t.find(".lyrow .lyrow .lyrow .removeClean").each(function ()
    {
        cleanHtml(this)
    });
    t.find(".lyrow .lyrow .removeClean").each(function ()
    {
        cleanHtml(this)
    });
    t.find(".lyrow .removeClean").each(function ()
    {
        cleanHtml(this)
    });
    t.find(".removeClean").each(function ()
    {
        cleanHtml(this)
    });
    t.find(".removeClean").remove();
    $("#download-layout .column").removeClass("ui-sortable");
    $("#download-layout .row-fluid").removeClass("clearfix").children().removeClass("column");
    if ($("#download-layout .container").length > 0)
    {
        changeStructure("row-fluid", "row")
    }
    formatSrc = $.htmlClean($("#download-layout").html(), {
        format: true,
        allowedAttributes: [
            ["id"],
            ["class"],
            ["data-toggle"],
            ["data-target"],
            ["data-parent"],
            ["role"],
            ["data-dismiss"],
            ["aria-labelledby"],
            ["aria-hidden"],
            ["data-slide-to"],
            ["data-slide"]
        ]
    });
    $("#download-layout").html(formatSrc);
    $("#downloadModal textarea").empty();
    $("#downloadModal textarea").val(formatSrc)
}

var currentDocument = null;
var timerSave = 1000;
var stopsave = 0;
var startdrag = 0;
var demoHtml = $(".demo").html();
var currenteditor = null;
$(window).resize(function ()
{
    $("body").css("min-height", $(window).height() - 90);
    $(".demo").css("min-height", $(window).height() - 160)
});

function restoreData()
{
    if (supportstorage())
    {
        layouthistory = localStorage.getItem("layoutdata");
        if (!layouthistory)
        {
            return false;
        }
        window.demoHtml = layouthistory.list[layouthistory.count - 1];
        if (window.demoHtml)
        {
            $(".demo").html(window.demoHtml);
        }
    }
}

function initContainer()
{
    $(".demo, .demo .column").sortable({
        connectWith: ".column",
        opacity: .35,
        handle: ".drag",
        start: function (e, t)
        {
            if (!startdrag)
            {
                stopsave++;
            }
            startdrag = 1;
        },
        stop: function (e, t)
        {
            if (stopsave > 0)
            {
                stopsave--;
            }
            startdrag = 0;
        }
    });
    configurationElm();


    //$.common.initEvent($(".demo"));
}
$(document).ready(function ()
{
     //CKEDITOR.disableAutoInline = true;
     restoreData();

     var contenthandle = CKEDITOR.replace('contenteditor', {
     language: 'zh-cn',
     //contentsCss: ['./shop_admin/static/src/common/css/bootstrap.css'],
     allowedContent: true
     });

     var customContenthandle = $('#custom-module-body');
     $("body").css("min-height", $(window).height() - 90);
     $(".demo").css("min-height", $(window).height() - 160);
    /*
     */

    $(".sidebar-nav .lyrow").draggable({
        connectToSortable: ".demo",
        helper: "clone",
        handle: ".drag",
        start: function (e, t)
        {
            if (!startdrag)
            {
                stopsave++;
            }
            startdrag = 1;
        },
        drag: function (e, t)
        {
            t.helper.width(400)
        },
        stop: function (e, t)
        {
            $(".demo .column").sortable({
                opacity: .35,
                connectWith: ".column",
                start: function (e, t)
                {
                    if (!startdrag)
                    {
                        stopsave++;
                    }
                    startdrag = 1;
                },
                stop: function (e, t)
                {
                    if (stopsave > 0)
                    {
                        stopsave--;
                    }
                    startdrag = 0;
                }
            });
            if (stopsave > 0)
            {
                stopsave--;
            }
            startdrag = 0;
        }
    });

    $(".sidebar-nav .box").draggable({
        connectToSortable: ".column",
        helper: "clone",
        handle: ".drag",
        start: function (e, t)
        {
            if (!startdrag)
            {
                stopsave++;
            }
            startdrag = 1;
        },
        drag: function (e, t)
        {
            t.helper.width(400)
        },
        stop: function ()
        {
            handleJsIds();
            if (stopsave > 0)
            {
                stopsave--;
            }
            startdrag = 0;

            console.info('initEvent');
            $.common.initEvent($('.demo'));
        }
    });

    initContainer();
    removeElm();
    gridSystemGenerator();

    /*
    setInterval(function ()
    {
        handleSaveLayout()
    }, timerSave);
    */

    $('body.edit .demo').on("click", "[data-target='#editorModal']", function (e)
    {
        e.preventDefault();
        currenteditor = $(this).parent().parent().find('.view');
        var eText = currenteditor.html();
        contenthandle.setData(eText);
    });

    $('body.edit .demo').on("click", "[data-target='#editorCustomModal']", function (e)
    {
        e.preventDefault();

        //alert($(this).data('module_id'));

        currenteditor = $(this).parent().parent().find('.view');
        //currenteditor.html($(this).data('module_id'));

        //根据内容，生成JSON，根据数组，构造html填写选项   == 直接xml编辑呢？
        //填写编辑后，直接生成HTML，填回去预览。

        //通过JS模板来实现。

        customContenthandle.html($(this).data('module_id'));
        /*
        var self = $(this);

        $(this).parent().parent().find('.view');
        //独立窗口，启用dialog
        */

        //实时变化，实时保存。

        //currenteditor.html();
    });

    $("#saveCustomContent").click(function (e)
    {
        e.preventDefault();

        currenteditor.html(customContenthandle.html());
    });


    $("#savecontent").click(function (e)
    {
        e.preventDefault();
        currenteditor.html(contenthandle.getData());
    });

    $("[data-target='#downloadModal']").click(function (e)
    {
        e.preventDefault();
        downloadLayoutSrc();
    });
    $("[data-target='#saveModal']").click(function (e)
    {
        e.preventDefault();
        handleSaveLayout();
    });
    $("#download").click(function ()
    {
        downloadLayout();
        return false
    });
    $("#downloadhtml").click(function ()
    {
        downloadHtmlLayout();
        return false
    });
    $("#edit").click(function ()
    {
        $("body").removeClass("devpreview sourcepreview");
        $("body").addClass("edit");
        removeMenuClasses();
        $(this).addClass("active");
        return false
    });
    $("#clear").click(function (e)
    {
        e.preventDefault();
        clearDemo()
    });
    $("#devpreview").click(function ()
    {
        $("body").removeClass("edit sourcepreview");
        $("body").addClass("devpreview");
        removeMenuClasses();
        $(this).addClass("active");
        return false
    });
    $("#sourcepreview").click(function ()
    {
        $("body").removeClass("edit");
        $("body").addClass("devpreview sourcepreview");
        removeMenuClasses();
        $(this).addClass("active");
        return false
    });
    $("#fluidPage").click(function (e)
    {
        e.preventDefault();
        changeStructure("container", "container-fluid");
        $("#fixedPage").removeClass("active");
        $(this).addClass("active");
        downloadLayoutSrc()
    });
    $("#fixedPage").click(function (e)
    {
        e.preventDefault();
        changeStructure("container-fluid", "container");
        $("#fluidPage").removeClass("active");
        $(this).addClass("active");
        downloadLayoutSrc()
    });
    $(".nav-header").click(function ()
    {
        $(".sidebar-nav .boxes, .sidebar-nav .rows").hide();
        $(this).next().slideDown()
    });
    $('#undo').click(function ()
    {
        stopsave++;
        if (undoLayout())
        {
            initContainer();
        }
        stopsave--;
    });
    $('#redo').click(function ()
    {
        stopsave++;
        if (redoLayout())
        {
            initContainer();
        }
        stopsave--;
    });

    $(document).on('hidden.bs.modal', function (e)
    {
        $(e.target).removeData('bs.modal');
    });

    $('body').on('click', '#continue-share-non-logged', function ()
    {
        $('#share-not-logged').hide();
        $('#share-logged').removeClass('hide');
        $('#share-logged').show();
    });

    $('body').on('click', '#continue-download-non-logged', function ()
    {
        $('#download-not-logged').hide();
        $('#download').removeClass('hide');
        $('#download').show();
        $('#downloadhtml').removeClass('hide');
        $('#downloadhtml').show();
        $('#download-logged').removeClass('hide');
        $('#download-logged').show();
    });

    $('#modal-download-sign-in-button').click(function (event)
    {
        $('.help-inline').hide();
        var form = $('#boxDownloadLoginForm');
        var ajaxLoginUrl = '/login/ajaxLogin';
        jQuery.ajax({
            type: "post",
            dataType: "json",
            url: ajaxLoginUrl,
            data: form.serialize(),
            success: function (response)
            {
                if (response.success)
                {
                    $('#download-not-logged').hide();
                    $('#download').removeClass('hide');
                    $('#download').show();
                    $('#downloadhtml').removeClass('hide');
                    $('#downloadhtml').show();
                    $('#download-logged').removeClass('hide');
                    $('#download-logged').show();
                }
                else
                {
                    if (response.errors && response.errors.length > 0)
                    {
                        $.each(response.errors, function (i, item)
                        {
                            $('#' + item.field + '-download-error').html(item.error);
                            $('#' + item.field + '-download-error').show();
                        });
                    }
                }
            },
            error: function (response)
            {

            }
        });

        return false;
    });
})