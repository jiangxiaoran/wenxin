if (!window.console){
    var names = ["log", "debug", "info", "warn", "error", "assert", "dir", "dirxml", "group", "groupEnd", "time", "timeEnd", "count", "trace", "profile", "profileEnd"];

    window.console = {};
    for (var i = 0; i < names.length; ++i)
        window.console[names[i]] = function() {}
}

//解决IE10以下不支持Function.bind
if (!Function.prototype.bind) {
    Function.prototype.bind = function(oThis) {
        if (typeof this !== "function") {
            throw new TypeError("Function.prototype.bind - what is trying to be bound is not callable");
        }
        var aArgs = Array.prototype.slice.call(arguments, 1),
            fToBind = this,
            fNOP = function() {},
            fBound = function() {
                return fToBind.apply(this instanceof fNOP && oThis ? this : oThis,
                    aArgs.concat(Array.prototype.slice.call(arguments)));
            };
        fNOP.prototype = this.prototype;
        fBound.prototype = new fNOP();
        return fBound;
    };
}



//jquery 方法自定义扩展
//判断:当前元素是否是被筛选元素的子元素
$.fn.isChildOf = function(b){
    return (this.parents(b).length > 0);
};

//判断:当前元素是否是被筛选元素的子元素或者本身
$.fn.isChildAndSelfOf = function(b){
    return (this.closest(b).length > 0);
};

//数字输入框
$.fn.digital = function() {
    this.each(function(){
        $(this).keyup(function() {
            this.value = this.value.replace(/\D/g,'');
        })
    });
};

$.fn.json = $.fn.serializeJSON = $.fn.serializeJson = $.fn.serializeObject = function()
{
   var o = {};
   var a = this.serializeArray();
   $.each(a, function() {
       if (o[this.name]) {
           if (!o[this.name].push) {
               o[this.name] = [o[this.name]];
           }
           o[this.name].push(this.value || '');
       } else {
           o[this.name] = this.value || '';
       }
   });
   return o;
};

//为jquery.serializeArray()解决radio,checkbox未选中时没有序列化的问题
$.fn.serializeAll = function () {
    var a = this.serializeArray();
    var $radio = $('input[type=radio],input[type=checkbox]', this);
    var temp = {};
    $.each($radio, function () {
        if (!temp.hasOwnProperty(this.name)) {
            if ($("input[name='" + this.name + "']:checked").length == 0) {
                temp[this.name] = "";
                a.push({name: this.name, value: ""});
            }
        }
    });
    //console.log(a);
    return jQuery.param(a);
};

(function ($) {
    $.getUrlParam = function (name) {
        var reg = new RegExp("(^|&)" + name + "=([^&]*)(&|$)");
        var r = window.location.search.substr(1).match(reg);
        if (r != null) return unescape(r[2]); return null;
    }
})(jQuery);

$.extend({
    getUrlVars: function () {
        var vars = [], hash;
        var hashes = window.location.href.slice(window.location.href.indexOf('?') + 1).split('&');
        for (var i = 0; i < hashes.length; i++) {
            hash = hashes[i].split('=');
            vars.push(hash[0]);
            vars[hash[0]] = hash[1];
        }
        return vars;
    },
    getUrlVar: function (name) {
        return $.getUrlVars()[name];
    }
});


(function($) {
    $.extend({
        DateTime: {
            /**
             * 当前时间戳
             * @return <int>        unix时间戳(秒)
             */
            curTime: function(){
                return Date.parse(new Date())/1000;
            },
            /**
             * 日期 转换为 Unix时间戳
             * @param <string> 2014-01-01 20:20:20  日期格式
             * @return <int>        unix时间戳(秒)
             */
            dateToUnix: function(string) {
                var f = string.split(' ', 2);
                var d = (f[0] ? f[0] : '').split('-', 3);
                var t = (f[1] ? f[1] : '').split(':', 3);
                return (new Date(
                        parseInt(d[0], 10) || null,
                        (parseInt(d[1], 10) || 1) - 1,
                        parseInt(d[2], 10) || null,
                        parseInt(t[0], 10) || null,
                        parseInt(t[1], 10) || null,
                        parseInt(t[2], 10) || null
                    )).getTime() / 1000;
            },

            strtotime: function(text, now) {

                var parsed
                var match
                var today
                var year
                var date
                var days
                var ranges
                var len
                var times
                var regex
                var i
                var fail = false

                if (!text) {
                    return fail
                }

                // Unecessary spaces
                text = text.replace(/^\s+|\s+$/g, '')
                    .replace(/\s{2,}/g, ' ')
                    .replace(/[\t\r\n]/g, '')
                    .toLowerCase()

                // in contrast to php, js Date.parse function interprets:
                // dates given as yyyy-mm-dd as in timezone: UTC,
                // dates with "." or "-" as MDY instead of DMY
                // dates with two-digit years differently
                // etc...etc...
                // ...therefore we manually parse lots of common date formats
                var pattern = new RegExp([
                    '^(\\d{1,4})',
                    '([\\-\\.\\/:])',
                    '(\\d{1,2})',
                    '([\\-\\.\\/:])',
                    '(\\d{1,4})',
                    '(?:\\s(\\d{1,2}):(\\d{2})?:?(\\d{2})?)?',
                    '(?:\\s([A-Z]+)?)?$'
                ].join(''))
                match = text.match(pattern)

                if (match && match[2] === match[4]) {
                    if (match[1] > 1901) {
                        switch (match[2]) {
                            case '-':
                                // YYYY-M-D
                                if (match[3] > 12 || match[5] > 31) {
                                    return fail
                                }

                                return new Date(match[1], parseInt(match[3], 10) - 1, match[5],
                                        match[6] || 0, match[7] || 0, match[8] || 0, match[9] || 0) / 1000
                            case '.':
                                // YYYY.M.D is not parsed by strtotime()
                                return fail
                            case '/':
                                // YYYY/M/D
                                if (match[3] > 12 || match[5] > 31) {
                                    return fail
                                }

                                return new Date(match[1], parseInt(match[3], 10) - 1, match[5],
                                        match[6] || 0, match[7] || 0, match[8] || 0, match[9] || 0) / 1000
                        }
                    } else if (match[5] > 1901) {
                        switch (match[2]) {
                            case '-':
                                // D-M-YYYY
                                if (match[3] > 12 || match[1] > 31) {
                                    return fail
                                }

                                return new Date(match[5], parseInt(match[3], 10) - 1, match[1],
                                        match[6] || 0, match[7] || 0, match[8] || 0, match[9] || 0) / 1000
                            case '.':
                                // D.M.YYYY
                                if (match[3] > 12 || match[1] > 31) {
                                    return fail
                                }

                                return new Date(match[5], parseInt(match[3], 10) - 1, match[1],
                                        match[6] || 0, match[7] || 0, match[8] || 0, match[9] || 0) / 1000
                            case '/':
                                // M/D/YYYY
                                if (match[1] > 12 || match[3] > 31) {
                                    return fail
                                }

                                return new Date(match[5], parseInt(match[1], 10) - 1, match[3],
                                        match[6] || 0, match[7] || 0, match[8] || 0, match[9] || 0) / 1000
                        }
                    } else {
                        switch (match[2]) {
                            case '-':
                                // YY-M-D
                                if (match[3] > 12 || match[5] > 31 || (match[1] < 70 && match[1] > 38)) {
                                    return fail
                                }

                                year = match[1] >= 0 && match[1] <= 38 ? +match[1] + 2000 : match[1]
                                return new Date(year, parseInt(match[3], 10) - 1, match[5],
                                        match[6] || 0, match[7] || 0, match[8] || 0, match[9] || 0) / 1000
                            case '.':
                                // D.M.YY or H.MM.SS
                                if (match[5] >= 70) {
                                    // D.M.YY
                                    if (match[3] > 12 || match[1] > 31) {
                                        return fail
                                    }

                                    return new Date(match[5], parseInt(match[3], 10) - 1, match[1],
                                            match[6] || 0, match[7] || 0, match[8] || 0, match[9] || 0) / 1000
                                }
                                if (match[5] < 60 && !match[6]) {
                                    // H.MM.SS
                                    if (match[1] > 23 || match[3] > 59) {
                                        return fail
                                    }

                                    today = new Date()
                                    return new Date(today.getFullYear(), today.getMonth(), today.getDate(),
                                            match[1] || 0, match[3] || 0, match[5] || 0, match[9] || 0) / 1000
                                }

                                // invalid format, cannot be parsed
                                return fail
                            case '/':
                                // M/D/YY
                                if (match[1] > 12 || match[3] > 31 || (match[5] < 70 && match[5] > 38)) {
                                    return fail
                                }

                                year = match[5] >= 0 && match[5] <= 38 ? +match[5] + 2000 : match[5]
                                return new Date(year, parseInt(match[1], 10) - 1, match[3],
                                        match[6] || 0, match[7] || 0, match[8] || 0, match[9] || 0) / 1000
                            case ':':
                                // HH:MM:SS
                                if (match[1] > 23 || match[3] > 59 || match[5] > 59) {
                                    return fail
                                }

                                today = new Date()
                                return new Date(today.getFullYear(), today.getMonth(), today.getDate(),
                                        match[1] || 0, match[3] || 0, match[5] || 0) / 1000
                        }
                    }
                }

                // other formats and "now" should be parsed by Date.parse()
                if (text === 'now') {
                    return now === null || isNaN(now)
                        ? new Date().getTime() / 1000 | 0
                        : now | 0
                }
                if (!isNaN(parsed = Date.parse(text))) {
                    return parsed / 1000 | 0
                }
                // Browsers !== Chrome have problems parsing ISO 8601 date strings, as they do
                // not accept lower case characters, space, or shortened time zones.
                // Therefore, fix these problems and try again.
                // Examples:
                //   2015-04-15 20:33:59+02
                //   2015-04-15 20:33:59z
                //   2015-04-15t20:33:59+02:00
                pattern = new RegExp([
                    '^([0-9]{4}-[0-9]{2}-[0-9]{2})',
                    '[ t]',
                    '([0-9]{2}:[0-9]{2}:[0-9]{2}(\\.[0-9]+)?)',
                    '([\\+-][0-9]{2}(:[0-9]{2})?|z)'
                ].join(''))
                match = text.match(pattern)
                if (match) {
                    // @todo: time zone information
                    if (match[4] === 'z') {
                        match[4] = 'Z'
                    } else if (match[4].match(/^([\+-][0-9]{2})$/)) {
                        match[4] = match[4] + ':00'
                    }

                    if (!isNaN(parsed = Date.parse(match[1] + 'T' + match[2] + match[4]))) {
                        return parsed / 1000 | 0
                    }
                }

                date = now ? new Date(now * 1000) : new Date()
                days = {
                    'sun': 0,
                    'mon': 1,
                    'tue': 2,
                    'wed': 3,
                    'thu': 4,
                    'fri': 5,
                    'sat': 6
                }
                ranges = {
                    'yea': 'FullYear',
                    'mon': 'Month',
                    'day': 'Date',
                    'hou': 'Hours',
                    'min': 'Minutes',
                    'sec': 'Seconds'
                }

                function lastNext (type, range, modifier) {
                    var diff
                    var day = days[range]

                    if (typeof day !== 'undefined') {
                        diff = day - date.getDay()

                        if (diff === 0) {
                            diff = 7 * modifier
                        } else if (diff > 0 && type === 'last') {
                            diff -= 7
                        } else if (diff < 0 && type === 'next') {
                            diff += 7
                        }

                        date.setDate(date.getDate() + diff)
                    }
                }

                function process (val) {
                    // @todo: Reconcile this with regex using \s, taking into account
                    // browser issues with split and regexes
                    var splt = val.split(' ')
                    var type = splt[0]
                    var range = splt[1].substring(0, 3)
                    var typeIsNumber = /\d+/.test(type)
                    var ago = splt[2] === 'ago'
                    var num = (type === 'last' ? -1 : 1) * (ago ? -1 : 1)

                    if (typeIsNumber) {
                        num *= parseInt(type, 10)
                    }

                    if (ranges.hasOwnProperty(range) && !splt[1].match(/^mon(day|\.)?$/i)) {
                        return date['set' + ranges[range]](date['get' + ranges[range]]() + num)
                    }

                    if (range === 'wee') {
                        return date.setDate(date.getDate() + (num * 7))
                    }

                    if (type === 'next' || type === 'last') {
                        lastNext(type, range, num)
                    } else if (!typeIsNumber) {
                        return false
                    }

                    return true
                }

                times = '(years?|months?|weeks?|days?|hours?|minutes?|min|seconds?|sec' +
                    '|sunday|sun\\.?|monday|mon\\.?|tuesday|tue\\.?|wednesday|wed\\.?' +
                    '|thursday|thu\\.?|friday|fri\\.?|saturday|sat\\.?)'
                regex = '([+-]?\\d+\\s' + times + '|' + '(last|next)\\s' + times + ')(\\sago)?'

                match = text.match(new RegExp(regex, 'gi'))
                if (!match) {
                    return fail
                }

                for (i = 0, len = match.length; i < len; i++) {
                    if (!process(match[i])) {
                        return fail
                    }
                }

                return (date.getTime() / 1000)
            },

            /**
             * 时间戳转换日期
             * @param <int> unixTime    待时间戳(秒)
             * @param <bool> isFull    返回完整时间(Y-m-d 或者 Y-m-d H:i:s)
             * @param <int>  timeZone   时区
             */
            date: function(format, timestamp) {
                var jsdate, f
                // Keep this here (works, but for code commented-out below for file size reasons)
                // var tal= [];
                var txtWords = [
                    'Sun', 'Mon', 'Tues', 'Wednes', 'Thurs', 'Fri', 'Satur',
                    'January', 'February', 'March', 'April', 'May', 'June',
                    'July', 'August', 'September', 'October', 'November', 'December'
                ]
                // trailing backslash -> (dropped)
                // a backslash followed by any character (including backslash) -> the character
                // empty string -> empty string
                var formatChr = /\\?(.?)/gi
                var formatChrCb = function (t, s) {
                    return f[t] ? f[t]() : s
                }
                var _pad = function (n, c) {
                    n = String(n)
                    while (n.length < c) {
                        n = '0' + n
                    }
                    return n
                }
                f = {
                    // Day
                    d: function () {
                        // Day of month w/leading 0; 01..31
                        return _pad(f.j(), 2)
                    },
                    D: function () {
                        // Shorthand day name; Mon...Sun
                        return f.l()
                            .slice(0, 3)
                    },
                    j: function () {
                        // Day of month; 1..31
                        return jsdate.getDate()
                    },
                    l: function () {
                        // Full day name; Monday...Sunday
                        return txtWords[f.w()] + 'day'
                    },
                    N: function () {
                        // ISO-8601 day of week; 1[Mon]..7[Sun]
                        return f.w() || 7
                    },
                    S: function () {
                        // Ordinal suffix for day of month; st, nd, rd, th
                        var j = f.j()
                        var i = j % 10
                        if (i <= 3 && parseInt((j % 100) / 10, 10) === 1) {
                            i = 0
                        }
                        return ['st', 'nd', 'rd'][i - 1] || 'th'
                    },
                    w: function () {
                        // Day of week; 0[Sun]..6[Sat]
                        return jsdate.getDay()
                    },
                    z: function () {
                        // Day of year; 0..365
                        var a = new Date(f.Y(), f.n() - 1, f.j())
                        var b = new Date(f.Y(), 0, 1)
                        return Math.round((a - b) / 864e5)
                    },

                    // Week
                    W: function () {
                        // ISO-8601 week number
                        var a = new Date(f.Y(), f.n() - 1, f.j() - f.N() + 3)
                        var b = new Date(a.getFullYear(), 0, 4)
                        return _pad(1 + Math.round((a - b) / 864e5 / 7), 2)
                    },

                    // Month
                    F: function () {
                        // Full month name; January...December
                        return txtWords[6 + f.n()]
                    },
                    m: function () {
                        // Month w/leading 0; 01...12
                        return _pad(f.n(), 2)
                    },
                    M: function () {
                        // Shorthand month name; Jan...Dec
                        return f.F()
                            .slice(0, 3)
                    },
                    n: function () {
                        // Month; 1...12
                        return jsdate.getMonth() + 1
                    },
                    t: function () {
                        // Days in month; 28...31
                        return (new Date(f.Y(), f.n(), 0))
                            .getDate()
                    },

                    // Year
                    L: function () {
                        // Is leap year?; 0 or 1
                        var j = f.Y()
                        return j % 4 === 0 & j % 100 !== 0 | j % 400 === 0
                    },
                    o: function () {
                        // ISO-8601 year
                        var n = f.n()
                        var W = f.W()
                        var Y = f.Y()
                        return Y + (n === 12 && W < 9 ? 1 : n === 1 && W > 9 ? -1 : 0)
                    },
                    Y: function () {
                        // Full year; e.g. 1980...2010
                        return jsdate.getFullYear()
                    },
                    y: function () {
                        // Last two digits of year; 00...99
                        return f.Y()
                            .toString()
                            .slice(-2)
                    },

                    // Time
                    a: function () {
                        // am or pm
                        return jsdate.getHours() > 11 ? 'pm' : 'am'
                    },
                    A: function () {
                        // AM or PM
                        return f.a()
                            .toUpperCase()
                    },
                    B: function () {
                        // Swatch Internet time; 000..999
                        var H = jsdate.getUTCHours() * 36e2
                        // Hours
                        var i = jsdate.getUTCMinutes() * 60
                        // Minutes
                        // Seconds
                        var s = jsdate.getUTCSeconds()
                        return _pad(Math.floor((H + i + s + 36e2) / 86.4) % 1e3, 3)
                    },
                    g: function () {
                        // 12-Hours; 1..12
                        return f.G() % 12 || 12
                    },
                    G: function () {
                        // 24-Hours; 0..23
                        return jsdate.getHours()
                    },
                    h: function () {
                        // 12-Hours w/leading 0; 01..12
                        return _pad(f.g(), 2)
                    },
                    H: function () {
                        // 24-Hours w/leading 0; 00..23
                        return _pad(f.G(), 2)
                    },
                    i: function () {
                        // Minutes w/leading 0; 00..59
                        return _pad(jsdate.getMinutes(), 2)
                    },
                    s: function () {
                        // Seconds w/leading 0; 00..59
                        return _pad(jsdate.getSeconds(), 2)
                    },
                    u: function () {
                        // Microseconds; 000000-999000
                        return _pad(jsdate.getMilliseconds() * 1000, 6)
                    },

                    // Timezone
                    e: function () {
                        // Timezone identifier; e.g. Atlantic/Azores, ...
                        // The following works, but requires inclusion of the very large
                        // timezone_abbreviations_list() function.
                        /*              return that.date_default_timezone_get();
                         */
                        var msg = 'Not supported (see source code of date() for timezone on how to add support)'
                        throw new Error(msg)
                    },
                    I: function () {
                        // DST observed?; 0 or 1
                        // Compares Jan 1 minus Jan 1 UTC to Jul 1 minus Jul 1 UTC.
                        // If they are not equal, then DST is observed.
                        var a = new Date(f.Y(), 0)
                        // Jan 1
                        var c = Date.UTC(f.Y(), 0)
                        // Jan 1 UTC
                        var b = new Date(f.Y(), 6)
                        // Jul 1
                        // Jul 1 UTC
                        var d = Date.UTC(f.Y(), 6)
                        return ((a - c) !== (b - d)) ? 1 : 0
                    },
                    O: function () {
                        // Difference to GMT in hour format; e.g. +0200
                        var tzo = jsdate.getTimezoneOffset()
                        var a = Math.abs(tzo)
                        return (tzo > 0 ? '-' : '+') + _pad(Math.floor(a / 60) * 100 + a % 60, 4)
                    },
                    P: function () {
                        // Difference to GMT w/colon; e.g. +02:00
                        var O = f.O()
                        return (O.substr(0, 3) + ':' + O.substr(3, 2))
                    },
                    T: function () {
                        // The following works, but requires inclusion of the very
                        // large timezone_abbreviations_list() function.
                        /*              var abbr, i, os, _default;
                         if (!tal.length) {
                         tal = that.timezone_abbreviations_list();
                         }
                         if ($locutus && $locutus.default_timezone) {
                         _default = $locutus.default_timezone;
                         for (abbr in tal) {
                         for (i = 0; i < tal[abbr].length; i++) {
                         if (tal[abbr][i].timezone_id === _default) {
                         return abbr.toUpperCase();
                         }
                         }
                         }
                         }
                         for (abbr in tal) {
                         for (i = 0; i < tal[abbr].length; i++) {
                         os = -jsdate.getTimezoneOffset() * 60;
                         if (tal[abbr][i].offset === os) {
                         return abbr.toUpperCase();
                         }
                         }
                         }
                         */
                        return 'UTC'
                    },
                    Z: function () {
                        // Timezone offset in seconds (-43200...50400)
                        return -jsdate.getTimezoneOffset() * 60
                    },

                    // Full Date/Time
                    c: function () {
                        // ISO-8601 date.
                        return 'Y-m-d\\TH:i:sP'.replace(formatChr, formatChrCb)
                    },
                    r: function () {
                        // RFC 2822
                        return 'D, d M Y H:i:s O'.replace(formatChr, formatChrCb)
                    },
                    U: function () {
                        // Seconds since UNIX epoch
                        return jsdate / 1000 | 0
                    }
                }

                var _date = function (format, timestamp) {
                    jsdate = (timestamp === undefined ? new Date() // Not provided
                            : (timestamp instanceof Date) ? new Date(timestamp) // JS Date()
                            : new Date(timestamp * 1000) // UNIX timestamp (auto-convert to int)
                    )
                    return format.replace(formatChr, formatChrCb)
                }

                return _date(format, timestamp)
            }
        }
    });
})(jQuery);




//
/*
 This function will be called in the event when browser breakpoint changes
 */

var public_vars = public_vars || {};

jQuery.extend(public_vars, {

    breakpoints: {
        largescreen: 	[991, -1],
        tabletscreen: 	[768, 990],
        devicescreen: 	[420, 767],
        sdevicescreen:	[0, 419]
    },

    lastBreakpoint: null
});


/* Main Function that will be called each time when the screen breakpoint changes */
function resizable(breakpoint)
{
    var sb_with_animation;

    // Large Screen Specific Script
    if(is('largescreen'))
    {
    }


    // Tablet or larger screen
    if(ismdxl())
    {
    }


    // Tablet Screen Specific Script
    if(is('tabletscreen'))
    {
    }


    // Tablet device screen
    if(is('tabletscreen'))
    {
        public_vars.$sidebarMenu.addClass('collapsed');
        ps_destroy();
    }


    // Tablet Screen Specific Script
    if(isxs())
    {
    }


    // Trigger Event
    jQuery(window).trigger('qianyi.resize');
}



/* Functions  */
/* 窗口函数  */

// Get current breakpoint
function get_current_breakpoint()
{
    var width = jQuery(window).width(),
        breakpoints = public_vars.breakpoints;

    for(var breakpont_label in breakpoints)
    {
        var bp_arr = breakpoints[breakpont_label],
            min = bp_arr[0],
            max = bp_arr[1];

        if(max == -1)
            max = width;

        if(min <= width && max >= width)
        {
            return breakpont_label;
        }
    }

    return null;
}


// Check current screen breakpoint
function is(screen_label)
{
    return get_current_breakpoint() == screen_label;
}


// Is xs device
function isxs()
{
    return is('devicescreen') || is('sdevicescreen');
}

// Is md or xl
function ismdxl()
{
    return is('tabletscreen') || is('largescreen');
}


// Trigger Resizable Function
function trigger_resizable()
{
    if(public_vars.lastBreakpoint != get_current_breakpoint())
    {
        public_vars.lastBreakpoint = get_current_breakpoint();
        resizable(public_vars.lastBreakpoint);
    }


    // Trigger Event (Repeated)
    jQuery(window).trigger('qianyi.resized');
}

function bytes_to_size(bytes)
{
    if (bytes === 0)
    {
        return '0 B';
    }

    var k = 1024, // or 1024
        sizes = ['B', 'KB', 'MB', 'GB', 'TB', 'PB', 'EB', 'ZB', 'YB'],
        i = Math.floor(Math.log(bytes) / Math.log(k));

    return (bytes / Math.pow(k, i)).toPrecision(3) + ' ' + sizes[i];
}
