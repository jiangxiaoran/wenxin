Vue.component("tree-item", {
    template: "#item-template",
    props: {
        item: Object,
        parent:Object,
        toolbar:Object,
        cateIndex : -1,
    },
    computed: {

    },
    methods: {
        setStyle:function (styles,callback){
            let style = {};
            let t = this.$emit("set-style", styles, val => {
                style = val;
            });
            if( callback ){
                return callback(style);
            } else {
                return style;
            }
        },
        setProperties:function(data){
            this.$emit("set-properties", data);
        },
        showToolBar:function(item,event){
            this.$emit("show-toolbar", item,event);
        },
        hideToolBar:function(item,event){
            this.$emit("hide-toolbar", item,event);
        },
        showAbove:function(event){
            this.$emit("show-above",event);
        },
        removeElement:function( item,parent ){
            this.$emit("remove-element",item,parent);
        },
        showResize:function(event){
            this.$emit("show-resize",event);
        },
        addItem:function(item){
            this.$emit("add-item",item);
        },
        ifAdd:function(item){
            if(!item){
                return false;
            }
            let array = ['Banner','Swiper','Navigation','TextList'];
            return $.inArray(item.component,array) > -1 ? true : false;
        },
        ifResize:function(item){
            if( item ){
                let array = ['Image','Flex','Col','Row','Module','Swiper','Banner','Category','Shortcut'];
                return $.inArray(item.component,array) > -1 ? true : false;

            }else{
                return false;
            }
        },
        ifRemove:function(){
            let array = ['Container','Footer','Flex','Col','Banner','Swiper','Shortcut','Navigation'];
            return $.inArray(this.item.component,array) > -1 ? true : false;
        },
    }
});
Vue.component("tool-bar", {
    template: "#toolbar-template",
    props: {
        toolbar: Object,
        parent:Object,
    },
    computed: {

    },
    methods: {
        showToolBar(item,event){
            this.$emit("show-toolbar", item,event);
        },
        hideToolBar(item,event){
            this.$emit("hide-toolbar", item,event);
        },
        setProperties(data){
            this.$emit("set-properties", data);
        },
        showAbove(event){
            this.$emit("show-above",event);
        },
        removeElement( item ){
            this.$emit("remove-element",item,this.parent);
        },
        showResize(event){
            this.$emit("show-resize",event);
        },
        addItem(item){
            this.$emit("add-item",item);
        }
    },
    created(){

    }
});
let app = new Vue({
    el: '#app',
    data : {
        env:'dev',//模式
        pageData:{},//页面数据
        banner:{},
        history:[],//历史记录,
        historyStep:-1,
        modify: 1,// 1：添加或者删除 2：前进或者后退
        tabIndex:-1,
        components:components,
        swipers:{},//轮播图
        editors:{},//编辑器
        resizes:{},//
        pickrs:{},//color picker
        style:style,//样式,
        properties:{
            component:'',
            content:{},
            style:JSON.parse(JSON.stringify(style)),
            class:''
        },//属性
        navs:[],//导航
        categorys:[],//分类
        cateIndex : -1,
        isChild:false
    },
    methods: {
        //切换模式 编辑或者预览
        changeEnv:function( env ){
            this.env = env;
        },
        //添加历史记录
        addHistory:function(){
            this.history.push(JSON.parse(JSON.stringify(this.pageData)));
            this.historyStep++;
        },
        //上一步
        prevStep:function(){
            if(this.historyStep == 0){
                return false;
            }
            this.pageData = this.history[--this.historyStep];
        },
        //下一步
        nextStep:function(){
            if(this.historyStep == this.history.length){
                return false;
            }
            this.pageData = this.history[this.historyStep++];
        },
        //获取随机数
        randomNumber:function() {
            return this.randomFromInterval(1, 1e6);
        },
        //获取随机数
        randomFromInterval:function(e, t) {
            return Math.floor(Math.random() * (t - e + 1) + e);
        },
        //修改组件ID
        handleComponent:function( component ){
            if( Object.prototype.toString.call(component) === '[object Object]') {
                if( component.component ){
                    component.id = component.component + '-' + this.randomNumber();
                    if(component.content){
                        for( let i in component.content ){
                            this.handleComponent(component.content[i]);
                        }
                    }
                }
            } else if( Object.prototype.toString.call(component) === '[object Array]'){
                for( let i in component ){
                    this.handleComponent( component[i] );
                }
            }
            return component;
        },
        //初始化Drag
        initDraggable:function(){
            $( ".drawer" ).draggable({ containment: ".main",cancel: ".card"});
        },
        //初始化拉伸
        initResizable:function(){
            $( ".drawer" ).resizable();
        },
        setResizable:function(component){
            this.resizes[component.id] = $('#' + component.id).resizable({
                containment:'.main',
                stop: ( event, ui ) => {
                    if( Object.prototype.toString.call(component.style) === '[object Array]' ){
                        component.style = {};
                    }
                    component.style.width = ui.size.width + 'px';
                    component.style.height = ui.size.height + 'px';
                    if(component.component == 'Banner' || component.component == 'Swiper'){
                        for( let i in component.content.items ){
                            component.content.items[i].style.width = ui.size.width + 'px';
                            component.content.items[i].style.height = ui.size.height + 'px';
                        }
                        this.swipers[component.id].update();
                    }
                },
            });
        },
        //初始化拖拽
        //初始化拖拽
        initSortable:function(){
            new Sortable(document.getElementById('container'), {
                group: {
                    name: 'demoShared',
                    pull: false,
                    put: ['gridShared','baseShared','sectionShared'] // Do not allow items to be put into this list
                },
                handle: '.handle', // handle's class
                filter: ".filter",
                onUpdate:  (evt) => {
                    let element = document.getElementById('container');
                    let newElement = element.children[evt.newIndex],
                        oldElement = element.children[evt.oldIndex];
                    // 先删除移动的节点
                    element.removeChild(newElement);
                    // 再插入移动的节点到原有节点，还原了移动的操作
                    if(evt.newIndex > evt.oldIndex) {
                        element.insertBefore(newElement,oldElement);
                    } else {
                        element.insertBefore(newElement,oldElement.nextSibling);
                    }
                    // 更新items数组
                    this.pageData.splice(evt.newIndex,0,this.pageData.splice(evt.oldIndex,1)[0]);
                    this.addHistory();
                    this.$nextTick(() => {
                        this.initScript(this.pageData);
                    })
                },
                animation: 150
            });
            new Sortable(document.getElementById('containerLayout'), {
                group: {
                    name: 'layoutShared',
                    pull: false,
                    put: false
                },
                filter: ".filter",
                onUpdate:  (evt) => {
                    let element = document.getElementById('containerLayout');
                    let newElement = element.children[evt.newIndex],
                        oldElement = element.children[evt.oldIndex];
                    // 先删除移动的节点
                    element.removeChild(newElement);
                    // 再插入移动的节点到原有节点，还原了移动的操作
                    if(evt.newIndex > evt.oldIndex) {
                        element.insertBefore(newElement,oldElement);
                    } else {
                        element.insertBefore(newElement,oldElement.nextSibling);
                    }
                    // 更新items数组
                    let data = this.pageData;
                    data.splice(evt.newIndex,0,data.splice(evt.oldIndex,1)[0]);
                    this.addHistory();
                    this.$nextTick(() => {
                        this.initScript(this.pageData);
                    })
                },
                animation: 150
            });
            this.setSortAble(this.$refs.gridComponent,'gridShared','gridComponent');
            this.setSortAble(this.$refs.baseComponent,'baseShared','baseComponent');
            this.setSortAble(this.$refs.sectionComponent,'sectionShared','sectionComponent');
        },
        setSortAble:function(el,name,group){
            new Sortable(el, {
                group: {
                    name: name,
                    pull: 'clone',
                    put: false
                },
                animation: 150,
                sort: false,
                onStart: function (evt) {},
                onEnd:  (evt) => {
                    if( evt.target == evt.to ){
                        return;
                    }
                    let component = JSON.parse(JSON.stringify(this.components[group][evt.oldIndex]));
                    component = this.handleComponent(component);
                    if( $(evt.to).css('display') == 'flex' && $(evt.to).css('flexDirection') == 'row' && (component.component == 'Flex' || component.component == 'Col')){
                        let width = $(evt.to).width();
                        $(evt.to).children('.lyrow').each(function () {
                            width -= $(this).width();
                        })
                        component.style.width = width + 'px';
                    }
                    evt.item.remove();
                    let id = evt.to.getAttribute('id');
                    if( id == 'container' ){
                        this.pageData.splice(evt.newIndex,0,component);
                    }else{
                        let data = this.getComponent(this.pageData,id);
                        data.content.items.splice(evt.newIndex,0,component);
                    }
                    this.addHistory();
                    this.$nextTick(() => {
                        this.setScript(component);
                    })
                },
            });
        },
        //初始化上传
        initUploader:function(){
            let $this = this;
            $('.drawer').on('click','.image-upload',function () {
                $("#image-uploader").click();
            })
            $('#image-uploader').fileupload({
                dataType: 'json',
                url : baseUrl + '/index.php?ctl=Media&met=uploadImage&typ=json',//请求发送的目标地址
                done:  (e, data) => {
                    let file = data.result.data;
                    this.properties.content.src = file.url;
                }
            });

            $('.drawer').on('click','.bg-upload',function () {
                $("#bg-uploader").click();
            })
            $('#bg-uploader').fileupload({
                dataType: 'json',
                url : baseUrl + '/index.php?ctl=Media&met=uploadImage&typ=json',//请求发送的目标地址
                done:  (e, data) => {
                    let file = data.result.data;
                    this.properties.style.backgroundImage = 'url(' + file.url + ')';
                }
            });

        },
        //初始化脚本
        initScript:function(items){
            for( let i in items ){
                this.setScript(items[i]);
            }
        },
        //设置脚本
        setScript:function(component){
            if( Object.prototype.toString.call(component) === '[object Object]'){
                if(!component.component) return false;
                if( component.component == 'Module' || component.component == 'Flex' || component.component == 'Category' || component.component == 'Col' || component.component == 'Row' || component.component == 'Banner' || component.component == 'Swiper' || component.component == 'Shortcut'){
                    this.setResizable(component);
                }
                if( component.component == 'Swiper' || component.component == 'Banner' ){
                    this.setSwiper(component.id);
                }else if(component.component == 'Title' || component.component == 'Text' || component.component == 'Button' || component.component == 'Link'){
                    if(this.editors[component.id]) this.editors[component.id].destroy();
                    this.setEditor(component.id);
                }else if(component.component == 'Col' || component.component == 'Flex'){
                    let sortableEle = document.getElementById(component.id);
                    new Sortable(sortableEle, {
                        group: {
                            name: 'flexShared',
                            pull: 'clone',
                            put: ['baseShared','sectionShared','gridShared']
                        },
                        handle: '.handle', // handle's class
                        animation: 150,
                        onEnd:  (evt) => {
                            let newElement = sortableEle.children[evt.newIndex],
                                oldElement = sortableEle.children[evt.oldIndex];
                            // 先删除移动的节点
                            sortableEle.removeChild(newElement)
                            // 再插入移动的节点到原有节点，还原了移动的操作
                            if(evt.newIndex > evt.oldIndex) {
                                sortableEle.insertBefore(newElement,oldElement)
                            } else {
                                sortableEle.insertBefore(newElement,oldElement.nextSibling)
                            }
                            let data = this.getComponent(this.pageData,component.id);
                            if( evt.newIndex > data.content.items.length ){
                                evt.newIndex -= 3;
                            }
                            if( evt.oldIndex > data.content.items.length ){
                                evt.oldIndex -= 3;
                            }
                            data.content.items.splice(evt.newIndex,0,data.content.items.splice(evt.oldIndex,1)[0]);

                            this.addHistory();
                            this.$nextTick(() => {
                                this.initScript(this.pageData);
                            })
                        }
                    });
                }else if(component.component == 'Image'  ){
                    $( "#" + component.id ).on("load",() => { //核心
                       this.setResizable(component);
                    });
                }else if(component.name == '模块五'){
                    this.swipers[component.content.group.id] = new Swiper('#' + component.content.group.id, {
                        navigation: {
                            nextEl: '.swiper-button-next',
                            prevEl: '.swiper-button-prev',
                        },
                    });
                }else if(component.name == '模块六'){
                    this.swipers[component.content.products.id] = new Swiper('#' + component.content.products.id, {
                        slidesPerView: 4,
                        navigation: {
                            nextEl: '.swiper-button-next',
                            prevEl: '.swiper-button-prev',
                        },
                    });
                }else if(component.name == '模块七'){
                    for( let i in component.content.tab.content.items ){
                        this.swipers[component.content.tab.content.items[i].id] = new Swiper('#' + component.content.tab.content.items[i].id, {
                            slidesPerView: 5,
                            spaceBetween: 5,
                            navigation: {
                                nextEl: '.swiper-button-next',
                                prevEl: '.swiper-button-prev',
                            },
                        });
                    }
                }
                if( component.content ){
                    for( let i in component.content ){
                        this.setScript(component.content[i]);
                    }
                }
            } else if( Object.prototype.toString.call(component) === '[object Array]'){
                for( let i in component ){
                    this.setScript( component[i] );
                }
            }
        },
        loadImage:function(component){
            component.style.height = document.getElementById(component.id).clientHeight + 'px';
        },
        //初始化编辑器
        initEditor:function(){

        },
        //设置编辑器
        setEditor:function(id){
            tinymce.init({
                inline: true,
                selector: '#' + id,
                width: 350,
                height:300,
                plugins: 'image link',
                images_upload_handler: function(blobInfo, success, failure) {
                    var form = new FormData();
                    form.append('file', blobInfo.blob(), blobInfo.filename());
                    $.ajax({
                        url: baseUrl + '/index.php?ctl=Media&met=uploadImage&typ=json',
                        type: "post",
                        data: form,
                        processData: false,
                        contentType: false,
                        dataType: 'json', //添加这一条语句
                        success: function(data) {
                            let file = data.files[0];
                            success(file.url);
                            //success(data.location);
                        },
                        error: function(e) {
                            alert("图片上传失败");
                        }
                    });
                },
                toolbar: [
                    'undo redo  | bold italic underline | alignleft aligncenter alignright lineheight',
                    'fontsizeselect | forecolor backcolor | image link',
                ],
                menubar : false,
                color_cols: 5,
                color_map: [
                    '#BFEDD2', 'Light Green',
                    '#FBEEB8', 'Light Yellow',
                    '#F8CAC6', 'Light Red',
                    '#ECCAFA', 'Light Purple',
                    '#C2E0F4', 'Light Blue',

                    '#2DC26B', 'Green',
                    '#F1C40F', 'Yellow',
                    '#E03E2D', 'Red',
                    '#B96AD9', 'Purple',
                    '#3598DB', 'Blue',

                    '#169179', 'Dark Turquoise',
                    '#E67E23', 'Orange',
                    '#BA372A', 'Dark Red',
                    '#843FA1', 'Dark Purple',
                    '#236FA1', 'Dark Blue',

                    '#ECF0F1', 'Light Gray',
                    '#CED4D9', 'Medium Gray',
                    '#95A5A6', 'Gray',
                    '#7E8C8D', 'Dark Gray',
                    '#34495E', 'Navy Blue',

                    '#000000', 'Black',
                    '#ffffff', 'White'
                ],
                setup: (editor) => {
                    this.editors[id] = editor;
                    editor.on('change undo redo',(e) => {
                        let component = this.getComponent(this.pageData,id);
                        component.content.html = editor.getContent();
                    })
                }
            });

        },
        initSwiper:function(){

        },
        //设置轮播图
        setSwiper:function( id ){
            this.swipers[id] = new Swiper('#' + id + '>.swiper-container' , {
                loop : true,
                noSwiping:true,
                onlyExternal:true,
                navigation: {
                    nextEl: '.swiper-button-next',
                    prevEl: '.swiper-button-prev',
                },
                pagination: {
                    el: '.swiper-pagination',
                    clickable : true
                },
                on: {
                    resize: function(){
                        this.update(); //窗口变化时，更新Swiper的一些属性，如宽高等
                    },
                },
            });
        },
        //添加轮播图
        addSlide:function(component){
            let imageId = "image-" + this.randomNumber();
            let imageComponent = {
                id: imageId,
                component : 'Image',
                name:'图片',
                content : {
                    src:'https://res5.vmallres.com/shopdc/pic/202178/2abcc55a-9bea-4b0b-9ed3-10d045363e76.png',
                    href:'#',
                    alt:'image'
                },
                style : {
                    width : '100%',
                    height : '100%'
                },
                class: '',
                tips:"建议图片尺寸1485*500",
            };
            component.content.items.push(imageComponent);
            this.setProperties( imageComponent );
            this.$nextTick(() => {
                this.swipers[component.id].update();
                this.swipers[component.id].slideTo(component.content.items.length, 1000, false);
            })
            this.addHistory();
        },
        //删除轮播图
        delSlide:function(swiperId,slideId){
            this.removeElement(slideId);
            this.$nextTick(() => {
                this.swipers[swiperId].update()
            })
        },
        initPicker:function(){
            //this.setPickr('fontColor','font-color');
            this.setPickr('backgroundColor','background-color');
        },
        //设置颜色选择器
        setPickr:function(el,appClass){
            this.pickrs[el] = new Pickr({
                el: '.' + el,
                theme: 'monolith',
                inline: false,
                appClass: appClass ? appClass : 'custom-class',
                autoReposition: true,
                components: {
                    palette: true,
                    preview: true, // Display comparison between previous state and new color
                    opacity: true, // Display opacity slider
                    hue: true,     // Display hue slider
                    interaction: {
                        hex: false,
                        rgba: false,
                        hsva: false,
                        input: true,
                        clear: true,
                        save: true
                    },
                },
                i18n: {
                    'btn:save': '保存',
                    'btn:cancel': '取消',
                    'btn:clear': '清除'
                }
            });
            this.pickrs[el].on('save', (color, instance) => {
                if( el == 'fontColor' ){
                    this.properties.style.color = color.toHEXA().toString();
                }
                if( el == 'backgroundColor' ){
                    this.properties.style.background = color.toHEXA().toString();
                }
                instance.hide(); // Hide modal
            });

        },
        //设置样式
        setStyle:function(styles,callback){
            let style = {};
            for( let i in styles){
                if( styles[i] != ''){
                    style[i] = styles[i];
                    //style += i.replace(/([A-Z])/g,"-$1").toLowerCase() + ':' + styles[i] + ';';
                }
            }
            callback(style);
        },
        //设置属性
        setProperties:function( data ){
            this.$set(data,'style',Object.assign(JSON.parse(JSON.stringify(this.style)), data.style));
            this.properties = data;
            this.tabIndex = 2;
        },
        initEvent:function(){
            $(document).on('click','.main', (event) => {
                if($(event.target).hasClass('ui-wrapper') || $(event.target).parents('.ui-wrapper').length){
                    return false;
                }
                $('.container .ui-wrapper').removeClass('active');
            });
            $(document).on('click','.ui-wrapper', (event) => {
                $('.ui-wrapper').removeClass('active');
                if( $(event.target).hasClass('ui-wrapper') ){
                    $(event.target).addClass('active')
                } else if( $(event.target).parents('.ui-wrapper').length ){
                    $(event.target).parents('.ui-wrapper').first().addClass('active');
                }
            });

            $(document).on('click','.nav-item', (event,index) => {
                let i = $(event.currentTarget).index();
                $(event.currentTarget).addClass('active').siblings().removeClass('active');
                $(event.currentTarget).parents('.module').first().find('.tab-content').children('.tab-item').eq(i).addClass('active').siblings().removeClass('active');
                if( $(event.currentTarget).parents('.module').first().find('.tab-content').children('.tab-item').eq(i).find('.swiper-container').length){
                    let id = $(event.currentTarget).parents('.module').first().find('.tab-content').children('.tab-item').eq(i).find('.swiper-container').attr('id');
                    this.swipers[id].update();
                }
            });

            $('.category .category-nav-item').hover(function () {
                let i = $(this).index();
                $(this).addClass('active').siblings().removeClass('active');
                $('.category').find('.category-tab').show();
                $('.category').find('.category-tab').children('.category-tab-panel').eq(i).show().siblings().hide();
            },function () {
                $('.category').find('.category-tab').hide();
            })

            $('.category .category-tab').hover(function () {
                $(this).show();
            },function () {
                $(this).hide();
            })

            $('.cart .cart-button').hover(function () {
                $(this).parent().addClass('show');
                $(this).next().show();
            },function () {
                $(this).parent().removeClass('show');
                $(this).next().hide();
            })

            $('.cart .cart-dropdown').hover(function () {
                $(this).show();
            },function () {
                $(this).hide();
            })

        },
        initCategory:function(){

        },
        getComponent:function(items,id){
            let component = {};
            for( let i in items ){
                if( Object.prototype.toString.call(items[i]) === '[object Array]' ){
                    component = this.getComponent(items[i],id);
                } else if( Object.prototype.toString.call(items[i]) === '[object Object]' ){
                    if( items[i].component && items[i].id == id  ){
                        component = items[i];
                        break;
                    }
                }
                if(items[i] != null){

                }else{
                    continue ;
                }

                if( !component.id && items[i].content ){
                    component = this.getComponent(items[i].content,id);
                }
            }
            return component;
        },
        getComponentData:function(component){
            for( let i in this.pageData ){
                if( this.pageData[i].component == component ){
                    return this.pageData[i];
                }
            }
        },
        addChildData:function(items,pid,index,component,prop){
            for( let i in items ){
                if( Object.prototype.toString.call(items[i]) === '[object Array]' ){
                    this.addChildData(items[i],pid,index,component,prop);
                } else if( Object.prototype.toString.call(items[i]) === '[object Object]' ){
                    if( items[i].component && items[i].id == pid && items[i].content[prop] && Object.prototype.toString.call(items[i].content[prop]) === '[object Array]' ){
                        items[i].content[prop].splice(index, 0, component);
                        break;
                        return;
                    }
                }
                if( items[i].content ){
                    this.addChildData(items[i].content,pid,index,component,prop);
                }
            }
        },
        isChildComponent:function(id){
            for( let i in this.pageData ){
                if( pageData[i].id == id ){
                    return false;
                }
            }
            return true;
        },
        getItemsParent:function(items,id){
            let component = {};
            for( let i in items ){
                if( items[i].content.items ){
                    for( let n in items[i].content.items ){
                        if( items[i].content.items[n].id == id ){
                            component = items[i];
                            break;
                        }
                        let item = this.getItemsParent(items[i].content.items[n],id);
                        if( item.id ){
                            component = item;
                            break;
                        }
                    }
                }
                if( component.id ){
                    break;
                }
            }
            return component;
        },
        getModuleByChildId:function(id){
            let moduleId = $('#' + id).parents('.module').first().attr('id');
            let module = this.getComponent(this.pageData,moduleId);
            return module;
        },
        getSection:function(component){
            for( let i in this.sections ){
                for( let n in this.sections[i] ){
                    if( component.name == this.sections[i][n].name ){
                        return this.sections[i][n];
                    }
                }
            }
        },
        getNavTab:function(id,items){
            let component = {};
            for( let i in items ){
                if( Object.prototype.toString.call(items[i]) === '[object Array]' ){
                    component = this.getNavTab(id,items[i]);
                } else if( Object.prototype.toString.call(items[i]) === '[object Object]' && items[i].content && items[i].content.nav && items[i].content.nav.id == id ){
                    component = items[i];
                }
                if(!component.id && items[i].content){
                    component = this.getNavTab(id,items[i].content);
                }
            }
            return component;
        },
        getGroup:function(id,items){
            let component = {};
            for( let i in items ){
                if( Object.prototype.toString.call(items[i]) === '[object Array]' ){
                    component = this.getGroup(id,items[i]);
                } else if( Object.prototype.toString.call(items[i]) === '[object Object]' && items[i].content && items[i].content.group && items[i].content.group.id == id ){
                    component = items[i];
                }
                if(!component.id && items[i].content){
                    component = this.getGroup(id,items[i].content);
                }
            }
            return component;
        },
        //添加导航
        addNavItem:function(item){
            let component = this.getNavTab(item.id,this.pageData);
            let section = this.getSection(component);
            component.content.nav.content.items.push(section.content.nav.content.items[0]);
            component.content.tab.content.items.push(section.content.tab.content.items[0]);
            this.handleComponent(component);
            this.$nextTick(() => {
                this.setScript(component);
            })
        },
        setNavId:function(nav){
            this.$set(nav,'id','Title-' + this.randomNumber());
        },
        delNavItem:function(id,index) {
            let component = this.getNavTab(id,this.pageData);
            component.content.nav.content.items.splice(index,1);
            component.content.tab.content.items.splice(index,1);
        },
        addItem:function(component){
            if( component.component == 'Navigation' ){
                this.addNavItem(component);
            } else if( component.component == 'LinkNavigation' ){
                component.content.items.push({
                    component : 'Link',
                    name:'链接',
                    content : {
                        html : '链接',
                        href : '#',
                        target : '_blank',
                        title : 'title',
                    },
                    style : {
                        fontSize:'',
                        color:'',
                        background:'',
                        lineHeight:'',
                    },
                    class: ''
                });
            } else if( component.component == 'Banner' || component.component == 'Swiper' ){
                this.addSlide(component);
            } else if( component.component == 'TextList' ){
                let id = 'TextList-' + this.randomNumber();
                component.content.items.push({
                    id:id,
                    component : 'Text',
                    name:'文本',
                    content : {
                        html : '文本'
                    },
                    style : {
                        fontSize:'',
                        color:'',
                        background:'',
                        lineHeight:'',
                    },
                    class: ''
                })
                this.$nextTick(() => {
                    this.setEditor(id);
                })
            } else {
                let section = this.getSection(component);
                if( component ){
                    let item = JSON.parse(JSON.stringify(section.content.items[0]));
                    item = this.handleComponent(item)
                    component.content.items.push(item);
                    this.$nextTick(() => {
                        this.setScript(item);
                    })
                }
            }
        },
        initPageData:function(){
            this.pageData = pageData;
        },
        initBanner:function(){
            if( banner ){
                this.banner = banner;
            }else{
                this.banner = this.handleComponent(defaultBanner);
            }
            this.setScript(this.banner);
        },
        setPageData:function(id,data,prop){
            let component = this.getComponent(this.pageData,id);
            if( component ){
                if( prop ){
                    Object.assign(component[prop], data);
                }else{
                    component = data;
                }
            }
            this.addHistory();
        },
        removeBannerElement:function( item,parent ){
            var items = this.banner.content.items;
            for (var i in items){
                if(items[i].id == item.id){
                    items.splice(i,1);
                }
            }
            this.banner.content.items = items ;

            if(parent && (parent.component == 'Banner' || parent.component == 'Swiper')){
                this.$nextTick(() => {
                    this.swipers[parent.id].update()
                })
            }
            this.addHistory();
        },
        removeElement:function( item,parent ){


            this.removeComponent(this.pageData,item.id);
            if(parent && (parent.component == 'Banner' || parent.component == 'Swiper')){
                this.$nextTick(() => {
                    this.swipers[parent.id].update()
                })
            }
            this.addHistory();
        },
        removeComponent:function(items,id){

            for(var  i in items ){

                eletypes = Object.prototype.toString.call(items[i]) ;

                if(eletypes == '[object Object]' && typeof items[i].id != 'undefined' ){
                    console.log("id:"+items[i].id);
                }


                if(eletypes == '[object Object]' && typeof items[i].id != 'undefined' && items[i].id == id ){
                    console.log("HHHHH");
                    items.splice(i,1);
                    return;
                }
                // 数组循环
                if(eletypes == '[object Array]' ){
                    this.removeComponent(items[i],id);
                    continue ;
                }


                if( items[i] &&  items[i].content){
                    if (typeof items[i].content.items != 'undefined'){
                        this.removeComponent(items[i].content.items,id);
                    }
                    if (typeof items[i].content.more != 'undefined'){
                        this.removeComponent(items[i].content.more,id);
                    }
                    if (typeof items[i].content.nav != 'undefined'){
                        this.removeComponent(items[i].content.nav,id);
                    }
                    if (typeof items[i].content.tab != 'undefined'){
                        this.removeComponent(items[i].content.tab,id);
                    }
                    if (typeof items[i].content.title != 'undefined'){
                        this.removeComponent(items[i].content.title,id);
                    }

                    if (typeof items[i].content.image1 != 'undefined'){
                        this.removeComponent(items[i].content.image1,id);
                    }
                    if (typeof items[i].content.image2 != 'undefined'){
                        this.removeComponent(items[i].content.image2,id);
                    }
                    if (typeof items[i].content.image3 != 'undefined'){
                        this.removeComponent(items[i].content.image3,id);
                    }
                    if (typeof items[i].content.center != 'undefined'){
                        this.removeComponent(items[i].content.center,id);
                    }
                    if (typeof items[i].content.left != 'undefined'){
                        this.removeComponent(items[i].content.left,id);
                    }
                    if (typeof items[i].content.right != 'undefined'){
                        this.removeComponent(items[i].content.right,id);
                    }
                    if (typeof items[i].content.brand != 'undefined'){
                        this.removeComponent(items[i].content.brand,id);
                    }
                    if (typeof items[i].content.banner != 'undefined'){
                        this.removeComponent(items[i].content.banner,id);
                    }

                }

                if( items[i] && items[i].content ){
                    this.removeComponent(items[i].content,id);
                }

                /*****
                 *
                if( Object.prototype.toString.call(items[i]) === '[object Array]' ){
                    this.removeComponent(items[i],id);
                } else if( Object.prototype.toString.call(items[i]) === '[object Object]' ){
                    if( items[i].component && items[i].id == id ){
                        items.splice(i,1);
                        return;
                    }
                }
                if( items[i] && items[i].content ){
                    this.removeComponent(items[i].content,id);
                }
                 ***/


            }
        },
        //显示操作条
        showToolBar:function(item,event){
            if( this.env == 'prod' ) return false;
            $(event.target).parents('.lyrow').removeClass('active').children('.toolbar').css('display','none')
            $(event.target).addClass('active').children('.toolbar').css('display','flex');
        },
        //隐藏操作条
        hideToolBar:function(item,event){
            $(event.target).removeClass('active').children('.toolbar').css('display','none');
        },
        //显示父操作条
        showAbove:function(event){
            let left = $(event.target).parents('.toolbar').first().offset().left - $(event.target).parents('.lyrow').first().parents('.lyrow').first().offset().left;
            $(event.target).parents('.lyrow').first().parents('.lyrow').first().addClass('active').children('.toolbar').css({'display':'flex','left':left});
            $(event.target).parents('.lyrow').first().removeClass('active').children('.toolbar').css('display','none');
        },
        showResize:function(item){
            $('.ui-wrapper,.ui-resizable').removeClass('active');
            if( item.component == 'Image'){
                $('#' + item.id).parent().addClass('active');
            }else{
                $('#' + item.id).addClass('active');
            }
        },
        scrollTo:function( id ){
            $("html,body").animate({scrollTop: $("#"+id).offset().top - 65}, 1000);
        },
        //导航
        openNavsModal:function(){
            nav.init();
        },
        //分类
        openCategoryModal:function(){
            cate.init();
        },
        //图片库
        openAlbumModal:function(){
            album.init(this.properties,this.modalCallback);
        },
        //商品
        openProdModal:function(type){
            this.properties.dataType = type;
            if( type == 'request' && !this.properties.request){
                this.properties.request = {
                    page:1,
                    rows:this.properties.limit ? this.properties.limit : 12,
                    product_name:'',
                    category_id:0,
                    store_id:0,
                    product_is_new:0
                }
            }
            let module = this.getModuleByChildId(this.properties.id);
            prod.init( this.properties,module,this.modalCallback );
        },
        //店铺
        openStoreModal:function(type){
            this.properties.dataType = type;
            if( type == 'request' && !this.properties.request){
                this.properties.request = {
                    page:1,
                    rows:this.properties.limit ? this.properties.limit : 12,
                    store_name:'',
                    store_is_selfsupport:0,
                    store_is_new:0
                }
            }
            store.init( this.properties,this.modalCallback );
        },
        //品牌
        openBrandModal:function(type){
            this.properties.dataType = type;
            brand.init( this.properties,this.modalCallback );
        },
        modalCallback:function(item){
            if( this.swipers[item.id] ){
                this.$nextTick(() => {
                    this.swipers[item.id].update();
                })
            }
        },
        //保存数据
        savePage:function(){
            $.ajax({
                type : "post",
                url : baseUrl + '/administrator.php?mdu=&ctl=Page_Diy&met=editData&typ=json&id=' + id,
                dataType : "json",
                data : { data : JSON.stringify(this.pageData),banner:JSON.stringify(this.banner)},
                async:false,
                success : (res) => {
                    if( res.status == 200 ){
                        alert('保存成功')
                    }
                }
            });
        },
    },
    watch:{
        pageData:{
            deep:true,
            handler:function(newValue,oldValue){
                //this.addHistory();
            }
        },
        properties:{
            handler:function(val, oldVal){
                this.addHistory();
                this.setPageData(val.id,val);
            },
            deep:true
        },
        setStyleValue:function (){

        },
        getStyleValue:function (value){

        }
    },
    mounted() {
        this.$nextTick(() => {
            this.initDraggable();
            this.initResizable();
            this.initSortable();
            this.initPicker();
            this.initEvent();
            this.initUploader();
            this.initScript(this.pageData);
            this.setScript(this.banner);
        })
    },
    created(){
        if( pageData ){
            this.pageData = pageData;
        }else{
            this.pageData = defaultData;
        }
        if( banner ){
            this.banner = banner;
        }else{
            this.banner = this.handleComponent(defaultBanner);
        }
        this.style = style;
        this.addHistory();
    }
});

let album = new Vue({
    el: '#album',
    data: {
        baseUrl: baseUrl,
        albums :[],
        attachments : [],
        pagination : {},
        activeItem : {},
        search : {
            page:1,
            name:'',
            gallery_id : 0
        }
    },
    methods: {
        //获取相册
        getAlbum:function (){
            $.ajax({
                type : "get",
                url : baseUrl + '/administrator.php?mdu=seller&ctl=Store_MediaGallery&met=lists&typ=json&rows=10',
                dataType : "json",
                async:false,
                success : (res) => {
                    if( res.status == 200 ){
                        this.albums = res.data;
                    }
                }
            });
        },
        //获取附件
        getAttachment:function (){
            $.ajax({
                type : "get",
                url : baseUrl + '/administrator.php?mdu=seller&ctl=Store_Media&met=lists&typ=json',
                dataType : "json",
                data : this.search,
                async:false,
                success : (res) => {
                    if( res.status == 200 ){
                        this.attachments = res.data;
                        this.initPagination();
                    }
                }
            });
        },
        //初始化容器
        initContainer:function(){

        },
        //初始化上传
        initUploader:function(){

        },
        //初始化拖拽组件
        initSortAble:function(){

        },
        initPagination:function(){
            $('#album #pagination').twbsPagination({
                totalPages: this.attachments.total,
                visiblePages:5,
                startPage:1,
                first:"首页",
                last:"页尾",
                prev:"上一页",
                next:"下一页",
                onPageClick: (event, page) => {
                    if( page != this.search.page ){
                        this.search.page = page ;
                        this.getAttachment();
                    }
                }
            });
        },
        initEvent:function(){
            // 切换相册分类
            $(document).on('click','#album .folder .item',function () {
                $(this).addClass('open').siblings().removeClass('open')
            })

            // 选择相册图片
            $(document).on('click','.pictureBox.single .picture',function () {
                $(this).addClass('active').siblings().removeClass('active')
            })

        },
        //渲染相册
        renderAlbum:function(){

        },
        //渲染附件
        renderAttachment:function(){

        },
        albumtClickHandle:function(albumId){
            if( this.search.gallery_id != albumId ){
                this.search.gallery_id = albumId;
                this.search.page = 1;
                this.getAttachment();
            }
        },
        attachmentClickHandle:function(item){
            this.activeItem = item;
        },
        handleSearch:function(){
            this.search.page = 1;
            this.getAttachment();
        },
        open:function(){
            $('#album').show()
        },
        close:function(){
            $('#album').hide()
        },
        confirm:function(){
            this.close();
            if(this.component.component == 'Flex'){
                this.component.style.backgroundImage = 'url(' + this.activeItem.media_url + ')';
            }else{
                this.component.content.src = this.activeItem.media_url;
            }
            this.callback(this.component);
        },
        init:function(data,callback){
            this.component = data;
            this.callback = callback;
            this.open();
            this.getAlbum();
            this.getAttachment();
            this.initEvent();
        }
    }
})
let prod = new Vue({
    el: '#prod',
    data: {
        visible:false,
        baseUrl: baseUrl,
        products : {},
        categorys:[[],[],[]],
        activitys : [
            {
                value : 0,
                text : '选择活动'
            },
            {
                value : 1123,
                text : '团购'
            },
            {
                value : 1124,
                text : '砍价'
            },
            {
                value : 1103,
                text : '限时折扣'
            },
            {
                value : 1107,
                text : '满减'
            },
            {
                value : 1102,
                text : '满赠'
            },
            {
                value : 1101,
                text : '加价购'
            },
            {
                value : 1122,
                text : '限时秒杀'
            }
        ],
        stores:[],
        brands:[],
        pagination : {},
        selecteds : [],
        limit:'',
        search : {
            page:1,
            rows:12,
            product_name:'',
            brand_id:'',
            category_id:0,
            store_id:'',
            activity_type_id:'',
        },
        component:{},
        module:{},
        category1:0,
        category2:0,
        category3:0,
        callback:null
    },
    methods: {
        getProduct:function(){
            if( this.search.product_is_new ){
                this.search.product_is_new = 1;
            }
            if( this.search.product_is_popular ){
                this.search.product_is_popular = 1;
            }
            $.ajax({
                type : "get",
                url : baseUrl + "/administrator.php?mdu=&ctl=Product_Base&met=lists&typ=json",
                dataType : "json",
                data : this.search,
                async:false,
                success : (res) => {
                    if( res.status == 200 ){
                        this.products = res.data;
                    }
                }
            });
        },
        getCategory:function(pid,level){
            $.ajax({
                type : "get",
                url : baseUrl + "/index.php?ctl=Product&met=category&typ=json",
                dataType : "json",
                data : {category_id:pid,recursive:1},
                async:false,
                success : (res) => {
                    if( res.status == 200 ){
                        if(level == 1){
                            this.$set(this.categorys,0,res.data.items);
                            this.$set(this.categorys,1,[]);
                            this.$set(this.categorys,2,[]);
                        }else if( level == 2 ){
                            this.$set(this.categorys,1,res.data.items);
                            this.$set(this.categorys,2,[]);
                            this.category2 = 0;
                            this.category3 = 0;
                        }else if( level == 3 ){
                            this.$set(this.categorys,2,res.data.items);
                            this.category3 = 0;
                        }
                    }
                }
            });
        },
        getStore:function(){
            $.ajax({
                type : "get",
                url : baseUrl + "/administrator.php?ctl=Store_Base&met=lists&typ=json&store_is_open=1",
                dataType : "json",
                data : {page:1,rows:500},
                async:false,
                success : (res) => {
                    if( res.status == 200 ){
                        this.stores = res.data.items;
                    }
                }
            });
        },
        getBrand:function(){
            $.ajax({
                type : "get",
                url : baseUrl + "/administrator.php?ctl=Base_ProductBrand&met=lists&typ=json",
                dataType : "json",
                data : {page:1,rows:500},
                async:false,
                success : (res) => {
                    if( res.status == 200 ){
                        this.brands = res.data.items;
                    }
                }
            });
        },
        initPagination:function(){
            this.$nextTick(() => {
                if(!$('#prod #pagination').length){
                    return false;
                }
                $('#prod #pagination').empty();
                $('#prod #pagination').removeData('twbs-pagination');
                $('#prod #pagination').unbind('page');
                $('#prod #pagination').twbsPagination({
                    totalPages: this.products.total,
                    visiblePages:5,
                    startPage:1,
                    first:"首页",
                    last:"页尾",
                    prev:"上一页",
                    next:"下一页",
                    onPageClick: (event, page) => {
                        if( page != this.search.page ){
                            this.search.page = page ;
                            this.getProduct();
                        }
                    }
                });
            });
        },
        initSortable:function(){
            new Sortable(this.$refs.sortable, {
                group: {
                    name: 'sortable',
                    pull: false,
                    put: false
                },
                animation: 150,
                onEnd:  (evt) => {
                    let sortable = this.$refs.sortable,
                        newElement = sortable.children[evt.newIndex],
                        oldElement = sortable.children[evt.oldIndex];
                    // 先删除移动的节点
                    sortable.removeChild(newElement)
                    // 再插入移动的节点到原有节点，还原了移动的操作
                    if(evt.newIndex > evt.oldIndex) {
                        sortable.insertBefore(newElement,oldElement)
                    } else {
                        sortable.insertBefore(newElement,oldElement.nextSibling)
                    }
                    this.selecteds.splice(evt.newIndex,0,this.selecteds.splice(evt.oldIndex,1)[0]);
                }
            });
        },
        initSwitchery:function(){
            this.$nextTick(() => {
                var elems = Array.prototype.slice.call(document.getElementById('prod').querySelectorAll('.js-switch'));
                elems.forEach(function(html) {
                    if( $(html).next('.switchery').length == 0 ){
                        var switchery = new Switchery(html,{ size: 'small' });
                    }
                });
            });
        },
        initStoreSelect:function(){
            $("#storeSelect2").select2({
                placeholder: "请输入店铺名称",
                minimumInputLength: 0,
                ajax: {
                    url: baseUrl + "/administrator.php?ctl=Store_Base&met=lists&typ=json&store_is_open=1",
                    dataType: 'json',
                    quietMillis: 250,
                    data: function (term, page) { // page is the one-based page number tracked by Select2
                        return {
                            store_name:term.term,
                            page: page // page number
                        };
                    },
                    processResults : function(data, params) {
                        var options = new Array();
                        $(data.data.items).each(function(i, o) {
                            options.push({　　　　　　　　　　//获取select2个必要的字段，id与text
                                id : o.store_id,
                                text : o.store_name
                            });
                        });
                        return {
                            results : options    //获取查询后的结果
                        };
                    },
                    results: function (data, page) {
                        var more = (page * 30) < data.records; // whether or not there are more results available
                        // notice we return the value of more so Select2 knows if more results can be loaded
                        return { results: data, more: more };
                    }
                },
                language : "zh-CN",
                dropdownCssClass: "custom-drop", // apply css that makes the dropdown taller
                escapeMarkup: function (m) { return m; } // we do not want to escape markup since we are displaying html in results
            });
        },
        prodClickHandle:function(item){
            let index = this.inSelected(item.product_id);
            if( index > -1 ){
                this.selecteds.splice(index,1);
            }else{
                if( this.selecteds.length >= this.limit ){
                    alert( '只能选择' + this.limit + '个商品');
                    return;
                }
                let product = {
                    product_id:item.product_id,
                    product_name:item.product_name,
                    product_image:item.product_image,
                    product_unit_price:item.product_unit_price,
                    product_market_price:item.product_market_price,
                    store_id:item.store_id,
                    store_name : item.store_name
                };
                this.selecteds.push(product);
            }
        },
        inSelected:function(id){
            for( let i in this.selecteds ){
                if( this.selecteds[i].product_id == id ){
                    return i;
                }
            }
            return -1;
        },
        isSelected:function(id){
            if( this.inSelected(id) > -1 ){
                return true;
            } else {
                return false;
            }
        },
        removeSelected:function(index){
            this.selecteds.splice(index,1);
        },
        handleChanges:function(level){
            if(level == 1){
                this.category2 = 0;
                this.category3 = 0;
            }else if( level == 2 ){
                this.category3 = 0;
            }else if( level == 3 ){

            }
            this.search.category_id = this.getCategoryId();
            if(level == 3) return;
            this.getCategory(this.search.category_id,level + 1);
        },
        getCategoryId:function(){
            if( this.category3 ){
                return this.category3;
            }
            else if( this.category2 ){
                return this.category2;
            }
            else if( this.category1 ){
                return this.category1;
            } else {
                return 0;
            }
        },
        handleSearch:function(){
            this.search.page = 1;
            this.getProduct();
        },
        open:function(){
            this.visible = true;
        },
        close:function(){
            this.visible = false;
        },
        confirm:function(){
            if(this.component.dataType && this.component.dataType == 'request'){
                let selecteds = [];
                for( let i in this.products.items ){
                    let item = this.products.items[i];
                    let product = {
                        product_id:item.product_id,
                        product_name:item.product_name,
                        product_image:item.product_image,
                        product_unit_price:item.product_unit_price,
                        product_market_price:item.product_market_price,
                        store_id:item.store_id,
                        store_name : item.store_name
                    };
                    selecteds.push(product);
                }
                this.component.content.items = selecteds;
            }else{
                this.component.content.items = this.selecteds;
            }
            this.close();
            this.callback(this.component);
        },
        init:function( data,module,callback ){
            this.open();
            this.component = data;
            this.callback = callback;
            this.products = {};
            this.categorys[0] = [];
            this.getCategory(0,1);
            //this.getStore();
            this.$nextTick(() => {
                this.initStoreSelect();
            });
            this.getBrand();
            if( data.dataType && data.dataType == 'request'){
                this.search = data.request;
                this.initSwitchery();
            } else {
                this.selecteds = JSON.parse(JSON.stringify(data.content.items));
                this.search = {
                    page:1,
                    rows: 12,
                    product_name:'',
                    brand_id:'',
                    category_id:0,
                    store_id:'',
                    activity_type_id:'',
                };
                this.$nextTick(() => {
                    this.initSortable();
                });
            }
            this.module = module;
            this.getProduct();
            this.limit = data.limit;
        }
    },
    directives: {
        select2: {
            inserted: function (el, binding, vnode) {
                let options = binding.value || {};
                $(el).select2(options).on("select2:select", (e) => {
                    el.dispatchEvent(new Event('change', {target: e.target}));

                });
            },
            update: function (el, binding, vnode) {
                for (var i = 0; i < vnode.data.directives.length; i++) {
                    if (vnode.data.directives[i].name == "model") {
                        $(el).val(vnode.data.directives[i].value);
                    }
                }
                $(el).trigger("change");
            },
        }
    },
    watch: {
        'products.total'(newValue, oldValue) {
            this.initPagination();
        }
    },
    created:function(){

    }
});
let store = new Vue({
    el: '#store',
    data: {
        visible:false,
        baseUrl: baseUrl,
        stores : [],
        pagination : {},
        selecteds : [],
        limit:'',
        search : {
            page:1,
            rows:12,
            store_name : '',
        },
        component:{},
        callback:null
    },
    methods: {
        getStore:function(){
            $.ajax({
                type : "get",
                url : baseUrl + "/administrator.php?mdu=&ctl=Store_Base&met=lists&typ=json&diy=1&store_is_open=1",
                dataType : "json",
                data : this.search,
                async:false,
                success : (res) => {
                    if( res.status == 200 ){
                        this.stores = res.data;
                    }
                }
            });
        },
        initPagination:function(){
            this.$nextTick(() => {
                if(!$('#store #pagination').length){
                    return false;
                }
                $('#store #pagination').empty();
                $('#store #pagination').removeData('twbs-pagination');
                $('#store #pagination').unbind('page');
                $('#store #pagination').twbsPagination({
                    totalPages: this.stores.total,
                    visiblePages:5,
                    startPage:1,
                    first:"首页",
                    last:"页尾",
                    prev:"上一页",
                    next:"下一页",
                    onPageClick: (event, page) => {
                        if( page != this.search.page ){
                            this.search.page = page ;
                            this.getStore();
                        }
                    }
                });
            });
        },
        initSortable:function(){
            new Sortable(this.$refs.sortable, {
                group: {
                    name: 'sortable',
                    pull: false,
                    put: false
                },
                animation: 150,
                onEnd:  (evt) => {
                    let sortable = this.$refs.sortable,
                        newElement = sortable.children[evt.newIndex],
                        oldElement = sortable.children[evt.oldIndex];
                    // 先删除移动的节点
                    sortable.removeChild(newElement)
                    // 再插入移动的节点到原有节点，还原了移动的操作
                    if(evt.newIndex > evt.oldIndex) {
                        sortable.insertBefore(newElement,oldElement)
                    } else {
                        sortable.insertBefore(newElement,oldElement.nextSibling)
                    }
                    this.selecteds.splice(evt.newIndex,0,this.selecteds.splice(evt.oldIndex,1)[0]);
                }
            });
        },
        initSwitchery:function(){
            this.$nextTick(() => {
                var elems = Array.prototype.slice.call(document.getElementById('store').querySelectorAll('.js-switch'));
                elems.forEach(function(html) {
                    if( $(html).next('.switchery').length == 0 ){
                        var switchery = new Switchery(html,{ size: 'small' });
                    }
                });
            });
        },
        storeClickHandle:function(item){
            let index = this.inSelected(item.id);
            if( index > -1 ){
                this.selecteds.splice(index,1);
            }else{
                if( this.selecteds.length >= this.limit ){
                    alert( '只能选择' + this.limit + '个店铺');
                    return;
                }
                let store = {
                    store_id:item.store_id,
                    store_name:item.store_name,
                    store_logo:item.store_logo
                };
                this.selecteds.push(store);
            }
        },
        inSelected:function(id){
            for( let i in this.selecteds ){
                if( this.selecteds[i].store_id == id ){
                    return i;
                }
            }
            return -1;
        },
        isSelected:function(id){
            if( this.inSelected(id) > -1 ){
                return true;
            } else {
                return false;
            }
        },
        removeSelected:function(index){
            this.selecteds.splice(index,1);
        },
        handleSearch:function(){
            this.search.page = 1;
            this.getStore();
        },
        open:function(){
            this.visible = true;
        },
        close:function(){
            this.visible = false;
        },
        confirm:function(){
            if(this.component.dataType && this.component.dataType == 'request'){
                let selecteds = [];
                for( let i in this.stores.items ){
                    let item = this.stores.items[i];
                    let store = {
                        store_id:item.store_id,
                        store_name:item.store_name,
                        store_logo:item.store_logo
                    };
                    selecteds.push(store);
                }
                this.component.content.items = selecteds;
            }else{
                this.component.content.items = this.selecteds;
            }
            this.close();
            this.callback(this.component);
        },
        init:function( data,callback ){
            this.open();
            this.component = data;
            this.callback = callback;
            this.stores = {};
            if( data.dataType && data.dataType == 'request'){
                this.search = data.request;
                this.getStore();
                this.initSwitchery();
            } else {
                this.selecteds = JSON.parse(JSON.stringify(data.content.items));
                this.search = {
                    page:1,
                    rows:12,
                    store_name:'',
                    store_is_selfsupport:0,
                    store_is_new:0,
                    store_grade_id:'',
                };
                this.getStore();
                this.$nextTick(() => {
                    this.initSortable();
                });
            }
            console.log( data )
            this.limit = data.limit;
        }
    },
    watch: {
        'stores.total'(newValue, oldValue) {
            this.initPagination();
        }
    },
    created:function(){

    }
});
var brand = new Vue({
    el: '#brand',
    data: {
        visible:false,
        baseUrl: baseUrl,
        brands : [],
        pagination : {},
        selecteds : [],
        limit:'',
        search : {
            page:1,
            rows:12,
            brand_name : '',
        },
        component:{},
        callback:null
    },
    methods: {
        getBrand:function(){
            $.ajax({
                type : "get",
                url : baseUrl + "/administrator.php?ctl=Base_ProductBrand&met=lists&typ=json",
                dataType : "json",
                data : this.search,
                async:false,
                success : (res) => {
                    if( res.status == 200 ){
                        this.brands = res.data;
                    }
                }
            });
        },
        initPagination:function(){
            this.$nextTick(() => {
                if(!$('#brand #pagination').length){
                    return false;
                }
                $('#brand #pagination').empty();
                $('#brand #pagination').removeData('twbs-pagination');
                $('#brand #pagination').unbind('page');
                $('#brand #pagination').twbsPagination({
                    totalPages: this.brands.total,
                    visiblePages:5,
                    startPage:1,
                    first:"首页",
                    last:"页尾",
                    prev:"上一页",
                    next:"下一页",
                    onPageClick: (event, page) => {
                        if( page != this.search.page ){
                            this.search.page = page ;
                            this.getBrand();
                        }
                    }
                });
            });
        },
        initSortable:function(){
            new Sortable(this.$refs.sortable, {
                group: {
                    name: 'sortable',
                    pull: false,
                    put: false
                },
                animation: 150,
                onEnd:  (evt) => {
                    let sortable = this.$refs.sortable,
                        newElement = sortable.children[evt.newIndex],
                        oldElement = sortable.children[evt.oldIndex];
                    // 先删除移动的节点
                    sortable.removeChild(newElement)
                    // 再插入移动的节点到原有节点，还原了移动的操作
                    if(evt.newIndex > evt.oldIndex) {
                        sortable.insertBefore(newElement,oldElement)
                    } else {
                        sortable.insertBefore(newElement,oldElement.nextSibling)
                    }
                    this.selecteds.splice(evt.newIndex,0,this.selecteds.splice(evt.oldIndex,1)[0]);
                }
            });
        },
        brandClickHandle:function(item){
            let index = this.inSelected(item.brand_id);
            if( index > -1 ){
                this.selecteds.splice(index,1);
            }else{
                if( this.selecteds.length >= this.limit ){
                    alert( '只能选择' + this.limit + '个品牌');
                    return;
                }
                this.selecteds.push({
                    brand_id:item.brand_id,
                    brand_name:item.brand_name,
                    brand_image:item.brand_image
                });
            }
        },
        inSelected:function(id){
            for( let i in this.selecteds ){
                if( this.selecteds[i].brand_id == id ){
                    return i;
                }
            }
            return -1;
        },
        isSelected:function(id){
            if( this.inSelected(id) > -1 ){
                return true;
            } else {
                return false;
            }
        },
        removeSelected:function(index){
            this.selecteds.splice(index,1);
        },
        handleSearch:function(){
            this.search.page = 1;
            this.getBrand();
        },
        open:function(){
            this.visible = true;
        },
        close:function(){
            this.visible = false;
        },
        confirm:function(action){
            this.component.content.items = this.selecteds;
            this.close();
            this.callback(this.component);
        },
        init:function( data ,callback){
            this.component = data;
            this.callback = callback;
            this.selecteds = JSON.parse(JSON.stringify(data.content.items));
            this.limit = data.limit;
            this.open();
            this.getBrand();
            this.initSortable();
        }
    },
    watch: {
        'brands.total'(newValue, oldValue) {
            this.initPagination();
        }
    },
    created:function(){

    }
});
