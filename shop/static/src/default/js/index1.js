$.extend($.fn,{
    //懒人建站 http://www.51xuediannao.com/
    fnTimeCountDown:function(d){
        this.each(function(){
            var $this = $(this);
            var o = {

                sec: $this.find(".sec"),
                mini: $this.find(".mini"),
                hour: $this.find(".hour"),
                day: $this.find(".day"),

            };
            var f = {
                zero: function(n){
                    var _n = parseInt(n, 10);//解析字符串,返回整数
                    if(_n > 0){
                        if(_n <= 9){
                            //_n = "0" + _n
                            _n = _n
                        }
                        return String(_n);
                    }else{
                        return "0";
                    }
                },
                dv: function(){
                    //d = d || Date.UTC(2050, 0, 1); //如果未定义时间，则我们设定倒计时日期是2050年1月1日
                    var _d = $this.data("end") || d;
                    var _s= $this.data("start") || d;
                    pms = {
                        sec: "00",
                        mini: "00",
                        hour: "00",
                        day: "00"
                    };
                    if(_s && _d)
                    {
                        var now = new Date();
                        startDate = new Date(Date.parse(_s.replace(/-/g, "/")));
                        endDate = new Date(Date.parse(_d.replace(/-/g, "/")));
                        //console.log(msToDate(now).hasTime);
                        //console.log(msToDate(startDate).hasTime);
                        //console.log(msToDate(endDate).hasTime);
                        if(msToDate(now).hasTime < msToDate(startDate).hasTime)
                        {
                            //alert('a');
                            var dur = (startDate - now.getTime()) / 1000 , mss = startDate - now.getTime();
                            if(mss > 0)
                            {
                                sec = f.zero(dur % 60);
                                mini = Math.floor((dur / 60)) > 0? f.zero(Math.floor((dur / 60)) % 60) : "0";
                                hour = Math.floor((dur / 3600)) > 0? f.zero(Math.floor((dur / 3600)) % 24) : "0";
                                day = Math.floor((dur / 86400)) > 0? f.zero(Math.floor((dur / 86400))) : "0";

                                pms.sec = (String(sec).length >= 2) ? sec : '0' + sec;
                                pms.mini = (String(mini).length >= 2) ? mini : '0' + mini;
                                pms.hour = (String(hour).length >= 2) ? hour : '0' + hour;
                                pms.day = (String(day).length >= 2) ? day : '0' + day;


                            }
                            else
                            {
                                pms.day=pms.hour=pms.mini=pms.sec="00";
                            }
                            var id=$this.data("id");
                            $('.unit_'+id).css('display','none');
                            $("[data-id='"+id+"']").prev(".one").html("距离活动开始");


                            return pms;
                        }

                        if(msToDate(now).hasTime >= msToDate(startDate).hasTime  && msToDate(now).hasTime <= msToDate(endDate).hasTime)
                        {
                            var dur = (endDate - now.getTime()) / 1000;
                            mss = endDate - now.getTime();

                            if (mss > 0)
                            {
                                sec = f.zero(dur % 60);
                                mini = Math.floor((dur / 60)) > 0? f.zero(Math.floor((dur / 60)) % 60) : "0";
                                hour = Math.floor((dur / 3600)) > 0? f.zero(Math.floor((dur / 3600)) % 24) : "0";
                                day = Math.floor((dur / 86400)) > 0? f.zero(Math.floor((dur / 86400))) : "0";

                                pms.sec = (String(sec).length >= 2) ? sec : '0' + sec;
                                pms.mini = (String(mini).length >= 2) ? mini : '0' + mini;
                                pms.hour = (String(hour).length >= 2) ? hour : '0' + hour;
                                pms.day = (String(day).length >= 2) ? day : '0' + day;
                            }
                            else
                            {
                                pms.day=pms.hour=pms.mini=pms.sec="00";
                            }
                            //console.log(pms);

                            var id=$this.data("id");
                            $('.sale_'+id).css('display','none');
                            $("[data-id='"+id+"']").prev(".one").html("距离活动结束");
                            return pms;

                        }

                        if(msToDate(now).hasTime > msToDate(endDate).hasTime)
                        {
                            //alert('b');
                            var id=$this.data("id");
                            $('.unit_'+id).css('display','none');
                            $('.sale_'+id).css('display','inline');
                            $("[data-id='"+id+"']").prev(".one").html("本活动已结束");
                            pms.sec = '00';
                            pms.mini = '00';
                            pms.hour = '00';
                            pms.day = '00';
                            return pms;
                        }
                    }
                    else {
                        var id=$this.data("id");
                        //alert(id);
                        $('.unit_'+id).css('display','none');
                        $("[data-id='"+id+"']").prev(".one").html("本活动已结束");
                        pms.sec = '00';
                        pms.mini = '00';
                        pms.hour = '00';
                        pms.day = '00';
                        return pms;
                    }


                },
                ui: function(){
                    //console.log(f.dv());
                    if(o.sec){
                        o.sec.html(f.dv().sec);
                    }
                    if(o.mini){
                        o.mini.html(f.dv().mini);
                    }
                    if(o.hour){
                        o.hour.html(f.dv().hour);
                    }
                    if(o.day){
                        o.day.html(f.dv().day);
                    }
                    setTimeout(f.ui, 1);
                }
            };
            f.ui();
        });
    },
    countendtime:function(){
      // 距离活动结束时间
      this.each(function(){
          
           var $this = $(this);
            
           var pretime = $this.attr("pretime");
           var handle = null ;
            
            var h={
                    timeStamp:function(second_time){
                      
                      var time = parseInt(second_time) + "秒";
                      if(parseInt(second_time )> 60){
                            var second = parseInt(second_time) % 60;
                            var min = parseInt(second_time / 60);
                            time = min + "分" + second + "秒";
                            if( min > 60 ){
                                min = parseInt(second_time / 60) % 60;
                                var hour = parseInt( parseInt(second_time / 60) /60 );
                                time = hour + "小时" + min + "分" + second + "秒";
                                if( hour > 24 ){
                                    hour = parseInt( parseInt(second_time / 60) /60 ) % 24;
                                    var day = parseInt( parseInt( parseInt(second_time / 60) /60 ) / 24 );
                                    time = day + "天" + hour + "小时" + min + "分" + second + "秒";
                                }
                            }
                        }

                        time = "距离活动开始：" +  time ; 
                      return time;  
                    },
                    downcount:function(){
                      handle = setInterval(function(){
                        if(pretime >0){
                              var time_str = h.timeStamp(pretime);
                              $this.html(time_str);
                              pretime = pretime - 1;
                        }else{
                            $this.hide();
                            $this.html("");
                            clearInterval(handle);
                        }  
                      },1000);
                    }

            }



           if(pretime >0){
               h.downcount();
           }  
           

      });



    }

});


var timer = $(".time");
timer.fnTimeCountDown();
$("#actpretime").countendtime();


$('.category-type').hover(function(){
    //$('.category-tab-content').show();
});
function msToDate (msec) {
    let datetime = new Date(msec);
    let year = datetime.getFullYear();
    let month = datetime.getMonth();
    let date = datetime.getDate();
    let hour = datetime.getHours();
    let minute = datetime.getMinutes();
    let second = datetime.getSeconds();

    let result1 = year +
        '-' +
        ((month + 1) >= 10 ? (month + 1) : '0' + (month + 1)) +
        '-' +
        ((date + 1) < 10 ? '0' + date : date) +
        ' ' +
        ((hour + 1) < 10 ? '0' + hour : hour) +
        ':' +
        ((minute + 1) < 10 ? '0' + minute : minute) +
        ':' +
        ((second + 1) < 10 ? '0' + second : second);

    let result = {
        hasTime: result1,
    };

    return result;
}