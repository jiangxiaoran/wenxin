function getGridComponent( name ,cols ){
    let component = {
        component : 'Row',
        name:name,
        content : {
            items : []
        },
        style : {},
        class: 'flex'
    };
    let items = [];
    for( var i in cols ){
        items.push({
            component : 'Col',
            content : {
                items : []
            },
            style : {},
            class: 'flex-' + cols[i]
        })
    }
    component.content.items = items;
    return component;
}

let components = {
    gridComponent : [
        getGridComponent('布局一',[12]),
        getGridComponent('布局二',[6,6]),
        getGridComponent('布局三',[4,4,4]),
        getGridComponent('布局四',[3,3,3,3]),
        {
            component : 'Flex',
            name:'浮动盒子',
            content : {
                items: []
            },
            style : {
                display:"flex",
                flexDirection:"",
                flexWrap:"",
                justifyContent:"",
                alignItems:""
            },
            class: ''
        },
    ],
    baseComponent : [
        {
            component : 'Title',
            name:'标题',
            content : {
                html : 'Hello world'
            },
            style : {
                fontSize:'',
                color:'',
                background:'',
                lineHeight:'',
            },
            class: ''
        },
        {
            component : 'Text',
            name:'文本',
            content : {
                html : 'Hello world'
            },
            style : {
                fontSize:'',
                color:'',
                background:'',
                lineHeight:'',
            },
            class: ''
        },
        {
            component : 'Button',
            name:'按钮',
            content : {
                href: '#',
                title : 'btn',
                target : '_blank',
                html : '按钮'
            },
            style : {
                fontSize:'',
                color:'',
                background:'',
                lineHeight:'',
            },
            class: ''
        },
        {
            component : 'Image',
            name:'图片',
            content : {
                src:'https://res5.vmallres.com/shopdc/pic/202178/2abcc55a-9bea-4b0b-9ed3-10d045363e76.png',
                alt:'image',
                href:'#',
                target : '_blank',
                title:''
            },
            style : {
                width: '',
                height: '',
            },
            class: ''
        },
        {
            component : 'Video',
            name:'视频',
            content : {
                src:'https://upos-hz-mirrorakam.akamaized.net/upgcxcode/20/24/90602420/90602420-1-208.mp4?e=ig8euxZM2rNcNbh3hzdVhwdlhz4zhwdVhoNvNC8BqJIzNbfq9rVEuxTEnE8L5F6VnEsSTx0vkX8fqJeYTj_lta53NCM=&uipk=5&nbs=1&deadline=1626784036&gen=playurlv2&os=akam&oi=1815978915&trid=195812a38385416ba480d06992922406T&platform=html5&upsig=dc692ab566d61ce357040ae9d47d3226&uparams=e,uipk,nbs,deadline,gen,os,oi,trid,platform&hdnts=exp=1626776836~hmac=f70720bc31103aee69ae9a4e7089bb13b058f75ec17f8a8a7a440672193e5f0c&mid=580104086&bvc=vod&nettype=0&orderid=0,1&logo=80000000',
            },
            style : {
                width:'100%',
                height:'500px',
            },
            class: ''
        },
        {
            component:'Swiper',
            name:'轮播图',
            content:{
                items : [
                    {
                        name:'图片',
                        component:'Image',
                        content: {
                            src:assetUrl + '/img/banner.png',
                            alt:'image',
                            href:'#',
                            target : '_blank',
                            title:'image'
                        },
                        style: {
                            width:'100%',
                            height:'100%'
                        },
                        class: ''
                    },
                    {
                        name:'图片',
                        component:'Image',
                        content: {
                            src:assetUrl + '/img/banner.png',
                            alt:'image',
                            href:'#',
                            target : '_blank',
                            title:'image'
                        },
                        style: {
                            width:'100%',
                            height:'100%'
                        },
                        class: ''
                    }
                ]
            },
            style : {
                width: '600px',
                height: '325px'
            },
            class: '',
        }
    ],
    sectionComponent : [
        {
            component : 'Module',
            name:'模块一',
            content : {
                title:{
                    name:'标题',
                    component : 'Title',
                    content : {
                        html : '加价购'
                    },
                    style : {},
                    class: ''
                },
                more:{
                    name:'链接',
                    component : 'Link',
                    content : {
                        html : '更多',
                        href : '#',
                        target : '_blank',
                        title : 'title',
                    },
                    style : {},
                    class: ''
                },
                products : {
                    name:'商品',
                    component : 'Product',
                    limit:3,
                    content : {
                        items : [
                            {
                                product_id : 1,
                                product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                product_image : assetUrl + '/img/phone.jpeg',
                                product_unit_price : 1799
                            },
                            {
                                id : 2,
                                product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                product_image : assetUrl + '/img/phone.jpeg',
                                product_unit_price : 1799
                            },
                            {
                                id : 3,
                                product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                product_image : assetUrl + '/img/phone.jpeg',
                                product_unit_price : 1799
                            }
                        ]
                    },
                    style : {},
                    class: ''
                }
            },
            style : {
                width:'595px',
            },
            class: ''
        },
        {
            component: "Module",
            name: "模块二",
            content : {
                title:{
                    name:'标题',
                    component : 'Title',
                    content : {
                        html : '满即送'
                    },
                    style : {},
                    class: ''
                },
                more:{
                    name:'链接',
                    component : 'Link',
                    content : {
                        html : '更多',
                        href : '#',
                        title:'',
                        target:''
                    },
                    style : {},
                    class: ''
                },
                nav:{
                    name:'导航',
                    component : 'Navigation',
                    content : {
                        items : [
                            {
                                component : 'Text',
                                name:'文本',
                                content : {
                                    html : '分类1'
                                },
                                style : {
                                    fontSize:'',
                                    color:'',
                                    background:'',
                                    lineHeight:'',
                                },
                                class: ''
                            },
                            {
                                component : 'Text',
                                name:'文本',
                                content : {
                                    html : '分类2'
                                },
                                style : {
                                    fontSize:'',
                                    color:'',
                                    background:'',
                                    lineHeight:'',
                                },
                                class: ''
                            }
                        ]
                    },
                    style : {},
                    class: ''
                },
                tab:{
                    name:'选项卡',
                    component : 'Tab',
                    content : {
                        items : [
                            {
                                name:'商品',
                                component : 'Product',
                                limit:3,
                                content : {
                                    items : [
                                        {
                                            product_id : 1,
                                            product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_image : assetUrl + '/img/phone.jpeg',
                                            product_unit_price : 1799
                                        },
                                        {
                                            product_id : 2,
                                            product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_image : assetUrl + '/img/phone.jpeg',
                                            product_unit_price : 1799
                                        },
                                        {
                                            product_id : 3,
                                            product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_image : assetUrl + '/img/phone.jpeg',
                                            product_unit_price : 1799
                                        }
                                    ]
                                },
                                style : {},
                                class: ''
                            },
                            {
                                name:'商品',
                                component : 'Product',
                                limit:3,
                                content : {
                                    items : [
                                        {
                                            product_id : 1,
                                            product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_image : assetUrl + '/img/phone.jpeg',
                                            product_unit_price : 1799
                                        },
                                        {
                                            product_id : 2,
                                            product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_image : assetUrl + '/img/phone.jpeg',
                                            product_unit_price : 1799
                                        },
                                        {
                                            product_id : 3,
                                            product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_image : assetUrl + '/img/phone.jpeg',
                                            product_unit_price : 1799
                                        }
                                    ]
                                },
                                style : {},
                                class: ''
                            }
                        ],
                    },
                    style : {},
                    class: ''
                }
            },
            style: {
                width: "595px",
                height: "",
            },
            class: ""
        },
        {
            component: "Module",
            name: "模块三",
            content : {
                title:{
                    name:'标题',
                    component : 'Title',
                    content : {
                        html : '满即送'
                    },
                    style : {},
                    class: ''
                },
                more:{
                    name:'链接',
                    component : 'Link',
                    content : {
                        html : '更多',
                        href : '#',
                        title:'',
                        target:''
                    },
                    style : {},
                    class: ''
                },
                items : [
                    {
                        component : 'Image',
                        name:'图片',
                        content : {
                            src:assetUrl + '/img/discount-01.png',
                            href:'#',
                            alt:'image',
                            target : '',
                            title: '',
                        },
                        style : {
                            width: '180px',
                            height: '245px',
                        },
                        class: ''
                    },
                    {
                        component : 'Image',
                        name:'图片',
                        content : {
                            src:assetUrl + '/img/discount-02.png',
                            href:'#',
                            alt:'image',
                            target : '',
                            title: '',
                        },
                        style : {
                            width: '180px',
                            height: '245px',
                        },
                        class: ''
                    },
                    {
                        component : 'Image',
                        name:'图片',
                        content : {
                            src:assetUrl + '/img/discount-03.png',
                            href:'#',
                            alt:'image',
                            target : '',
                            title: '',
                        },
                        style : {
                            width: '180px',
                            height: '245px',
                        },
                        class: ''
                    }
                ],
            },
            style: {
                width: "595px",
                height: "",
            },
            class: ""
        },
        {
            component: "Module",
            name: "模块四",
            content : {
                title:{
                    name:'标题',
                    component : 'Title',
                    content : {
                        html : '逛好店'
                    },
                    style : {},
                    class: ''
                },
                more:{
                    name:'链接',
                    component : 'Link',
                    content : {
                        html : '更多',
                        href : '#',
                        title:'',
                        target:''
                    },
                    style : {},
                    class: ''
                },
                nav:{
                    name:'导航',
                    component : 'Navigation',
                    content : {
                        items : [
                            {
                                component : 'Text',
                                name:'文本',
                                content : {
                                    html : '分类1'
                                },
                                style : {
                                    fontSize:'',
                                    color:'',
                                    background:'',
                                    lineHeight:'',
                                },
                                class: ''
                            },
                            {
                                component : 'Text',
                                name:'文本',
                                content : {
                                    html : '分类2'
                                },
                                style : {
                                    fontSize:'',
                                    color:'',
                                    background:'',
                                    lineHeight:'',
                                },
                                class: ''
                            }
                        ]
                    },
                    style : {},
                    class: ''
                },
                tab:{
                    name:'选项卡',
                    component : 'Tab',
                    content : {
                        items : [
                            {
                                name:'店铺',
                                component : 'Store',
                                limit:4,
                                content : {
                                    items : [
                                        {
                                            store_id : 1,
                                            store_name:'雅诗兰黛官方旗舰店',
                                            store_logo:assetUrl + '/img/store_03.png',
                                            store_is_selfsupport:1
                                        },
                                        {
                                            store_id : 2,
                                            store_name:'雅诗兰黛官方旗舰店',
                                            store_logo:assetUrl + '/img/store_03.png',
                                            store_is_selfsupport:1
                                        },
                                        {
                                            store_id : 3,
                                            store_name:'雅诗兰黛官方旗舰店',
                                            store_logo:assetUrl + '/img/store_03.png',
                                            store_is_selfsupport:1
                                        },
                                        {
                                            store_id : 4,
                                            store_name:'雅诗兰黛官方旗舰店',
                                            store_logo:assetUrl + '/img/store_03.png',
                                            store_is_selfsupport:1
                                        },
                                    ]
                                },
                                style : {},
                                class: ''
                            },
                            {
                                name:'店铺',
                                component : 'Store',
                                limit:4,
                                content : {
                                    items : [
                                        {
                                            store_id : 1,
                                            store_name:'雅诗兰黛官方旗舰店',
                                            store_logo:assetUrl + '/img/store_03.png',
                                            store_is_selfsupport:1
                                        },
                                        {
                                            store_id : 2,
                                            store_name:'雅诗兰黛官方旗舰店',
                                            store_logo:assetUrl + '/img/store_03.png',
                                            store_is_selfsupport:1
                                        },
                                        {
                                            store_id : 3,
                                            store_name:'雅诗兰黛官方旗舰店',
                                            store_logo:assetUrl + '/img/store_03.png',
                                            store_is_selfsupport:1
                                        },
                                        {
                                            store_id : 4,
                                            store_name:'雅诗兰黛官方旗舰店',
                                            store_logo:assetUrl + '/img/store_03.png',
                                            store_is_selfsupport:1
                                        },
                                    ]
                                },
                                style : {},
                                class: ''
                            }
                        ],
                    },
                    style : {},
                    class: ''
                }
            },
            style: {
                width: "595px",
                height: "",
            },
            class: ""
        },
        {
            component : 'Module',
            name:'模块五',
            content : {
                title:{
                    name:'标题',
                    component : 'Title',
                    content : {
                        html : '加价购'
                    },
                    style : {},
                    class: ''
                },
                more:{
                    name:'链接',
                    component : 'Link',
                    content : {
                        html : '更多',
                        href : '#',
                        title:'',
                        target : '_blank'
                    },
                    style : {},
                    class: ''
                },
                group:{
                    name:'分组',
                    component : 'Group',
                    content : {
                        items : [
                            {
                                name:'商品',
                                component : 'Product',
                                limit:6,
                                content : {
                                    items : [
                                        {
                                            product_id : 1,
                                            product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_image : assetUrl + '/img/phone.jpeg',
                                            product_unit_price : 1799
                                        },
                                        {
                                            product_id : 2,
                                            product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_image : assetUrl + '/img/phone.jpeg',
                                            product_unit_price : 1799
                                        },
                                        {
                                            product_id : 3,
                                            product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_image : assetUrl + '/img/phone.jpeg',
                                            product_unit_price : 1799
                                        },
                                        {
                                            product_id : 4,
                                            product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_image : assetUrl + '/img/phone.jpeg',
                                            product_unit_price : 1799
                                        },
                                        {
                                            product_id : 5,
                                            product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_image : assetUrl + '/img/phone.jpeg',
                                            product_unit_price : 1799
                                        },
                                        {
                                            product_id : 6,
                                            product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_image : assetUrl + '/img/phone.jpeg',
                                            product_unit_price : 1799
                                        }
                                    ]
                                },
                                style : {},
                                class: ''
                            },
                            {
                                name:'商品',
                                component : 'Product',
                                limit:6,
                                content : {
                                    items : [
                                        {
                                            product_id : 1,
                                            product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_image : assetUrl + '/img/phone.jpeg',
                                            product_unit_price : 1799
                                        },
                                        {
                                            product_id : 2,
                                            product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_image : assetUrl + '/img/phone.jpeg',
                                            product_unit_price : 1799
                                        },
                                        {
                                            product_id : 3,
                                            product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_image : assetUrl + '/img/phone.jpeg',
                                            product_unit_price : 1799
                                        },
                                        {
                                            product_id : 4,
                                            product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_image : assetUrl + '/img/phone.jpeg',
                                            product_unit_price : 1799
                                        },
                                        {
                                            product_id : 5,
                                            product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_image : assetUrl + '/img/phone.jpeg',
                                            product_unit_price : 1799
                                        },
                                        {
                                            product_id : 6,
                                            product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_image : assetUrl + '/img/phone.jpeg',
                                            product_unit_price : 1799
                                        }
                                    ]
                                },
                                style : {},
                                class: ''
                            },
                        ]
                    },
                    style : {
                    },
                    class: ''
                },

            },
            style : {
                width: '595px',
            },
            class: ''
        },
        {
            component : 'Module',
            name:'模块六',
            content : {
                products : {
                    name:'商品',
                    component : 'Product',
                    limit:8,
                    content : {
                        items : [
                            {
                                product_id : 1,
                                product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                product_image : assetUrl + '/img/phone.jpeg',
                                product_unit_price : 1799
                            },
                            {
                                product_id : 2,
                                product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                product_image : assetUrl + '/img/phone.jpeg',
                                product_unit_price : 1799
                            },
                            {
                                product_id : 3,
                                product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                product_image : assetUrl + '/img/phone.jpeg',
                                product_unit_price : 1799
                            },
                            {
                                product_id : 4,
                                product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                product_image : assetUrl + '/img/phone.jpeg',
                                product_unit_price : 1799
                            },
                            {
                                product_id : 5,
                                product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                product_image : assetUrl + '/img/phone.jpeg',
                                product_unit_price : 1799
                            },
                            {
                                product_id : 6,
                                product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                product_image : assetUrl + '/img/phone.jpeg',
                                product_unit_price : 1799
                            },
                            {
                                product_id : 7,
                                product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                product_image : assetUrl + '/img/phone.jpeg',
                                product_unit_price : 1799
                            },
                            {
                                product_id : 8,
                                product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                product_image : assetUrl + '/img/phone.jpeg',
                                product_unit_price : 1799
                            }
                        ]
                    },
                    style : {},
                    class: ''
                },
                image : {
                    name:'图片',
                    component:'Image',
                    content: {
                        src: assetUrl + '/img/image-10.png',
                        href:'#',
                        target : '_blank',
                        title:'',
                        alt:'image'
                    },
                    style: {
                        width:'240px',
                        height:''
                    },
                    class: ''
                }
            },
            style : {},
            class: ''
        },
        {
            component: "Module",
            name: "模块七",
            content : {
                title:{
                    name:'标题',
                    component : 'Title',
                    content : {
                        html : '满即送'
                    },
                    style : {},
                    class: ''
                },
                more:{
                    name:'链接',
                    component : 'Link',
                    content : {
                        html : '更多',
                        href : '#',
                        title:'',
                        target:''
                    },
                    style : {},
                    class: ''
                },
                nav:{
                    name:'导航',
                    component : 'Navigation',
                    content : {
                        items : [
                            {
                                component : 'Text',
                                name:'文本',
                                content : {
                                    html : '分类1'
                                },
                                style : {
                                    fontSize:'',
                                    color:'',
                                    background:'',
                                    lineHeight:'',
                                },
                                class: ''
                            },
                            {
                                component : 'Text',
                                name:'文本',
                                content : {
                                    html : '分类2'
                                },
                                style : {
                                    fontSize:'',
                                    color:'',
                                    background:'',
                                    lineHeight:'',
                                },
                                class: ''
                            }
                        ]
                    },
                    style : {},
                    class: ''
                },
                tab:{
                    name:'选项卡',
                    component : 'Tab',
                    content : {
                        items : [
                            {
                                name:'商品',
                                component : 'Product',
                                limit:8,
                                content : {
                                    items : [
                                        {
                                            product_id : 1,
                                            product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_image : assetUrl + '/img/phone.jpeg',
                                            product_unit_price : 1799
                                        },
                                        {
                                            product_id : 2,
                                            product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_image : assetUrl + '/img/phone.jpeg',
                                            product_unit_price : 1799
                                        },
                                        {
                                            product_id : 3,
                                            product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_image : assetUrl + '/img/phone.jpeg',
                                            product_unit_price : 1799
                                        },
                                        {
                                            product_id : 4,
                                            product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_image : assetUrl + '/img/phone.jpeg',
                                            product_unit_price : 1799
                                        },
                                        {
                                            product_id : 5,
                                            product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_image : assetUrl + '/img/phone.jpeg',
                                            product_unit_price : 1799
                                        },
                                    ]
                                },
                                style : {},
                                class: ''
                            },
                            {
                                name:'商品',
                                component : 'Product',
                                limit:8,
                                content : {
                                    items : [
                                        {
                                            product_id : 1,
                                            product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_image : assetUrl + '/img/phone.jpeg',
                                            product_unit_price : 1799
                                        },
                                        {
                                            product_id : 2,
                                            product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_image : assetUrl + '/img/phone.jpeg',
                                            product_unit_price : 1799
                                        },
                                        {
                                            product_id : 3,
                                            product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_image : assetUrl + '/img/phone.jpeg',
                                            product_unit_price : 1799
                                        },
                                        {
                                            product_id : 4,
                                            product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_image : assetUrl + '/img/phone.jpeg',
                                            product_unit_price : 1799
                                        },
                                        {
                                            product_id : 5,
                                            product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_image : assetUrl + '/img/phone.jpeg',
                                            product_unit_price : 1799
                                        },
                                    ]
                                },
                                style : {},
                                class: ''
                            }
                        ],
                    },
                    style : {},
                    class: ''
                }
            },
            style: {
                width: "",
                height: "",
            },
            class: ""
        },
        {
            component : 'Module',
            name:'模块八',
            content : {
                products : {
                    name:'商品',
                    component : 'Product',
                    limit:15,
                    content : {
                        items : [
                            {
                                product_id : 1,
                                product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                product_image : assetUrl + '/img/phone.jpeg',
                                product_unit_price : 1799
                            },
                            {
                                product_id : 2,
                                product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                product_image : assetUrl + '/img/phone.jpeg',
                                product_unit_price : 1799
                            },
                            {
                                product_id : 3,
                                product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                product_image : assetUrl + '/img/phone.jpeg',
                                product_unit_price : 1799
                            },
                            {
                                product_id : 4,
                                product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                product_image : assetUrl + '/img/phone.jpeg',
                                product_unit_price : 1799
                            },
                            {
                                product_id : 5,
                                product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                product_image : assetUrl + '/img/phone.jpeg',
                                product_unit_price : 1799
                            },
                            {
                                product_id : 6,
                                product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                product_image : assetUrl + '/img/phone.jpeg',
                                product_unit_price : 1799
                            },
                            {
                                product_id : 7,
                                product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                product_image : assetUrl + '/img/phone.jpeg',
                                product_unit_price : 1799
                            },
                            {
                                product_id : 8,
                                product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                product_image : assetUrl + '/img/phone.jpeg',
                                product_unit_price : 1799
                            },
                            {
                                product_id : 9,
                                product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                product_image : assetUrl + '/img/phone.jpeg',
                                product_unit_price : 1799
                            },
                            {
                                product_id : 10,
                                product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                product_image : assetUrl + '/img/phone.jpeg',
                                product_unit_price : 1799
                            },
                            {
                                product_id : 11,
                                product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                product_image : assetUrl + '/img/phone.jpeg',
                                product_unit_price : 1799
                            },
                            {
                                product_id : 12,
                                product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                product_image : assetUrl + '/img/phone.jpeg',
                                product_unit_price : 1799
                            },
                            {
                                product_id : 13,
                                product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                product_image : assetUrl + '/img/phone.jpeg',
                                product_unit_price : 1799
                            },
                            {
                                product_id : 14,
                                product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                product_image : assetUrl + '/img/phone.jpeg',
                                product_unit_price : 1799
                            },
                            {
                                product_id : 15,
                                product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                product_image : assetUrl + '/img/phone.jpeg',
                                product_unit_price : 1799
                            }
                        ]
                    },
                    style : {},
                    class: ''
                }
            },
            style : {},
            class: ''
        },
        {
            component : 'Module',
            name:'模块九',
            content : {
                nav:{
                    name:'导航',
                    component : 'Navigation',
                    content : {
                        items : [
                            {
                                component : 'Div',
                                name:'Div',
                                content : {
                                    title:{
                                        component : 'Title',
                                        name:'标题',
                                        content : {
                                            html : '标题1'
                                        },
                                        style : {
                                            fontSize:'',
                                            color:'',
                                            background:'',
                                            lineHeight:'',
                                        },
                                        class: 'title'
                                    },
                                    text:{
                                        component : 'Text',
                                        name:'文本',
                                        content : {
                                            html : '文本1'
                                        },
                                        style : {
                                            fontSize:'',
                                            color:'',
                                            background:'',
                                            lineHeight:'',
                                        },
                                        class: 'text'
                                    }
                                },
                                style : {},
                                class: ''
                            },
                            {
                                component : 'Div',
                                name:'Div',
                                content : {
                                    title:{
                                        component : 'Title',
                                        name:'标题',
                                        content : {
                                            html : '标题2'
                                        },
                                        style : {
                                            fontSize:'',
                                            color:'',
                                            background:'',
                                            lineHeight:'',
                                        },
                                        class: 'title'
                                    },
                                    text:{
                                        component : 'Text',
                                        name:'文本',
                                        content : {
                                            html : '文2'
                                        },
                                        style : {
                                            fontSize:'',
                                            color:'',
                                            background:'',
                                            lineHeight:'',
                                        },
                                        class: 'text'
                                    }
                                },
                                style : {},
                                class: ''
                            },
                            {
                                component : 'Div',
                                name:'Div',
                                content : {
                                    title:{
                                        component : 'Title',
                                        name:'标题',
                                        content : {
                                            html : '标题3'
                                        },
                                        style : {
                                            fontSize:'',
                                            color:'',
                                            background:'',
                                            lineHeight:'',
                                        },
                                        class: 'title'
                                    },
                                    text:{
                                        component : 'Text',
                                        name:'文本',
                                        content : {
                                            html : '文3'
                                        },
                                        style : {
                                            fontSize:'',
                                            color:'',
                                            background:'',
                                            lineHeight:'',
                                        },
                                        class: 'text'
                                    }
                                },
                                style : {},
                                class: ''
                            },
                        ]
                    },
                    style : {},
                    class: ''
                },
                tab:{
                    name:'选项卡',
                    component : 'Tab',
                    content : {
                        items : [
                            {
                                name:'商品',
                                component : 'Product',
                                limit:15,
                                content : {
                                    items : [
                                        {
                                            product_id : 1,
                                            product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_image : assetUrl + '/img/phone.jpeg',
                                            product_unit_price : 1799
                                        },
                                        {
                                            product_id : 2,
                                            product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_image : assetUrl + '/img/phone.jpeg',
                                            product_unit_price : 1799
                                        },
                                        {
                                            product_id : 3,
                                            product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_image : assetUrl + '/img/phone.jpeg',
                                            product_unit_price : 1799
                                        },
                                        {
                                            product_id : 4,
                                            product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_image : assetUrl + '/img/phone.jpeg',
                                            product_unit_price : 1799
                                        },
                                        {
                                            product_id : 5,
                                            product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_image : assetUrl + '/img/phone.jpeg',
                                            product_unit_price : 1799
                                        },
                                    ]
                                },
                                style : {},
                                class: ''
                            },
                            {
                                name:'商品',
                                component : 'Product',
                                limit:15,
                                content : {
                                    items : [
                                        {
                                            product_id : 1,
                                            product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_image : assetUrl + '/img/phone.jpeg',
                                            product_unit_price : 1799
                                        },
                                        {
                                            product_id : 2,
                                            product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_image : assetUrl + '/img/phone.jpeg',
                                            product_unit_price : 1799
                                        },
                                        {
                                            product_id : 3,
                                            product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_image : assetUrl + '/img/phone.jpeg',
                                            product_unit_price : 1799
                                        },
                                        {
                                            product_id : 4,
                                            product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_image : assetUrl + '/img/phone.jpeg',
                                            product_unit_price : 1799
                                        },
                                        {
                                            product_id : 5,
                                            product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_image : assetUrl + '/img/phone.jpeg',
                                            product_unit_price : 1799
                                        },
                                    ]
                                },
                                style : {},
                                class: ''
                            },
                            {
                                name:'商品',
                                component : 'Product',
                                limit:15,
                                content : {
                                    items : [
                                        {
                                            product_id : 1,
                                            product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_image : assetUrl + '/img/phone.jpeg',
                                            product_unit_price : 1799
                                        },
                                        {
                                            product_id : 2,
                                            product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_image : assetUrl + '/img/phone.jpeg',
                                            product_unit_price : 1799
                                        },
                                        {
                                            product_id : 3,
                                            product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_image : assetUrl + '/img/phone.jpeg',
                                            product_unit_price : 1799
                                        },
                                        {
                                            product_id : 4,
                                            product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_image : assetUrl + '/img/phone.jpeg',
                                            product_unit_price : 1799
                                        },
                                        {
                                            product_id : 5,
                                            product_name:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_desc:'小米天玑1100液冷游戏芯 67W快充 120Hz旗舰变速金刚屏',
                                            product_image : assetUrl + '/img/phone.jpeg',
                                            product_unit_price : 1799
                                        },
                                    ]
                                },
                                style : {},
                                class: ''
                            }
                        ],
                    },
                    style : {},
                    class: ''
                }

            },
            style : {},
            class: ''
        },
        {
            component: "Module",
            name: "模块十",
            content : {
                brand:{
                    name:'品牌',
                    component : 'Brand',
                    content : {
                        items : [
                            {
                                brand_id:1,
                                brand_name : '奥康',
                                brand_image:assetUrl + '/img/brand-01.png',
                            },
                            {
                                brand_id:2,
                                brand_name : '奥康',
                                brand_image:assetUrl + '/img/brand-01.png',
                            },
                            {
                                brand_id:3,
                                brand_name : '奥康',
                                brand_image:assetUrl + '/img/brand-01.png',
                            },
                            {
                                brand_id:4,
                                brand_name : '奥康',
                                brand_image:assetUrl + '/img/brand-01.png',
                            },
                            {
                                brand_id:5,
                                brand_name : '奥康',
                                brand_image:assetUrl + '/img/brand-01.png',
                            },
                            {
                                brand_id:6,
                                brand_name : '奥康',
                                brand_image:assetUrl + '/img/brand-01.png',
                            },
                            {
                                brand_id:7,
                                brand_name : '奥康',
                                brand_image:assetUrl + '/img/brand-01.png',
                            },
                            {
                                brand_id:8,
                                brand_name : '奥康',
                                brand_image:assetUrl + '/img/brand-01.png',
                            },
                            {
                                brand_id:9,
                                brand_name : '奥康',
                                brand_image:assetUrl + '/img/brand-01.png',
                            },
                            {
                                brand_id:10,
                                brand_name : '奥康',
                                brand_image:assetUrl + '/img/brand-01.png',
                            },
                            {
                                brand_id:11,
                                brand_name : '奥康',
                                brand_image:assetUrl + '/img/brand-01.png',
                            },
                            {
                                brand_id:12,
                                brand_name : '奥康',
                                brand_image:assetUrl + '/img/brand-01.png',
                            },
                            {
                                brand_id:13,
                                brand_name : '奥康',
                                brand_image:assetUrl + '/img/brand-01.png',
                            },
                            {
                                brand_id:14,
                                brand_name : '奥康',
                                brand_image:assetUrl + '/img/brand-01.png',
                            },
                            {
                                brand_id:15,
                                brand_name : '奥康',
                                brand_image:assetUrl + '/img/brand-01.png',
                            },
                            {
                                brand_id:16,
                                brand_name : '奥康',
                                brand_image:assetUrl + '/img/brand-01.png',
                            },
                            {
                                brand_id:17,
                                brand_name : '奥康',
                                brand_image:assetUrl + '/img/brand-01.png',
                            },
                            {
                                brand_id:18,
                                brand_name : '奥康',
                                brand_image:assetUrl + '/img/brand-01.png',
                            }
                        ]
                    },
                    style : {},
                    class: ''
                }
            },
            style: {
                width: "",
                height: "",
            },
            class: ""
        },
        {
            component : 'Module',
            name:'模块十一',
            content : {
                title:{
                    name:'标题',
                    component : 'Title',
                    content : {
                        html : '热门店铺'
                    },
                    style : {},
                    class: ''
                },
                more:{
                    name:'链接',
                    component : 'Link',
                    content : {
                        html : '更多',
                        href : '#',
                        title:'',
                        target:''
                    },
                    style : {},
                    class: ''
                },
                stores:{
                    name:'店铺',
                    component : 'Store',
                    limit:12,
                    content : {
                        items : [
                            {
                                store_id:1,
                                store_name:'小米官方旗舰店',
                                store_logo:assetUrl + '/img/image-04.png'
                            },
                            {
                                store_id:2,
                                store_name:'小米官方旗舰店',
                                store_logo:assetUrl + '/img/image-04.png'
                            },
                            {
                                store_id:3,
                                store_name:'小米官方旗舰店',
                                store_logo:assetUrl + '/img/image-04.png'
                            },
                            {
                                store_id:4,
                                store_name:'小米官方旗舰店',
                                store_logo:assetUrl + '/img/image-04.png'
                            },
                            {
                                store_id:5,
                                store_name:'小米官方旗舰店',
                                store_logo:assetUrl + '/img/image-04.png'
                            },
                            {
                                store_id:6,
                                store_name:'小米官方旗舰店',
                                store_logo:assetUrl + '/img/image-04.png'
                            },
                            {
                                store_id:7,
                                store_name:'小米官方旗舰店',
                                store_logo:assetUrl + '/img/image-04.png'
                            },
                            {
                                store_id:8,
                                store_name:'小米官方旗舰店',
                                store_logo:assetUrl + '/img/image-04.png'
                            },
                            {
                                store_id:9,
                                store_name:'小米官方旗舰店',
                                store_logo:assetUrl + '/img/image-04.png'
                            },
                            {
                                store_id:10,
                                store_name:'小米官方旗舰店',
                                store_logo:assetUrl + '/img/image-04.png'
                            },
                            {
                                store_id:11,
                                store_name:'小米官方旗舰店',
                                store_logo:assetUrl + '/img/image-04.png'
                            },
                            {
                                store_id:12,
                                store_name:'小米官方旗舰店',
                                store_logo:assetUrl + '/img/image-04.png'
                            }
                        ]
                    },
                    style : {},
                    class: ''
                }
            },
            style : {},
            class: ''
        },
        {
            component : 'Module',
            name:'模块十二',
            content : {
                image1:{
                    component : 'Image',
                    name:'图片',
                    content : {
                        src:assetUrl + '/img/banner-01.png',
                        alt:'image',
                        href:'#',
                        target : '_blank',
                        title:''
                    },
                    style : {
                        width: '393px',
                        height: '180px',
                    },
                    class: '',
                    tips:"建议图片尺寸393*180",
                },
                image2:{
                    component : 'Image',
                    name:'图片',
                    content : {
                        src:assetUrl + '/img/banner-02.png',
                        alt:'image',
                        href:'#',
                        target : '_blank',
                        title:''
                    },
                    style : {
                        width: '393px',
                        height: '180px',
                    },
                    class: '',
                    tips:"建议图片尺寸393*180",
                },
                image3:{
                    component : 'Image',
                    name:'图片',
                    content : {
                        src:assetUrl + '/img/banner-03.png',
                        alt:'image',
                        href:'#',
                        target : '_blank',
                        title:''
                    },
                    style : {
                        width: '393px',
                        height: '180px',
                    },
                    class: '',
                    tips:"建议图片尺寸393*180",
                }
            },
            style : {},
            class: ''
        },
        {
            component : 'Module',
            name:'模块十三',
            content : {
                title:{
                    name:'标题',
                    component : 'Title',
                    content : {
                        html : '加价购'
                    },
                    style : {},
                    class: ''
                },
                nav:{
                    name:'导航',
                    component : 'LinkNavigation',
                    content : {
                        items : [
                            {
                                name:'链接',
                                component : 'Link',
                                content : {
                                    html : '链接',
                                    href : '#',
                                    title:'',
                                    target:''
                                },
                                style : {},
                                class: ''
                            },
                            {
                                name:'链接',
                                component : 'Link',
                                content : {
                                    html : '链接',
                                    href : '#',
                                    title:'',
                                    target:''
                                },
                                style : {},
                                class: ''
                            },
                        ]
                    },
                    style : {},
                    class: ''
                },
                left:{
                    component : 'Image',
                    name:'图片',
                    content : {
                        src:assetUrl + '/img/banner-04.png',
                        alt:'image',
                        href:'#',
                        target : '_blank',
                        title:''
                    },
                    style : {
                        width: '278px',
                        height: '480px',
                    },
                    class: '',
                    tips:"建议图片尺寸278*480",
                },
                center:{
                    component : 'Flex',
                    name:'Flex',
                    content : {
                        items:[
                            {
                                component : 'Image',
                                name:'图片',
                                content : {
                                    src:assetUrl + '/img/banner-05.png',
                                    alt:'image',
                                    href:'#',
                                    target : '_blank',
                                    title:''
                                },
                                style : {
                                    width: '327px',
                                    height: '239px',
                                },
                                class: '',
                                tips:"建议图片尺寸327*239",
                            },
                            {
                                component : 'Image',
                                name:'图片',
                                content : {
                                    src:assetUrl + '/img/banner-06.png',
                                    alt:'image',
                                    href:'#',
                                    target : '_blank',
                                    title:''
                                },
                                style : {
                                    width: '327px',
                                    height: '239px',
                                },
                                class: '',
                                tips:"建议图片尺寸327*239",
                            },
                            {
                                component : 'Image',
                                name:'图片',
                                content : {
                                    src:assetUrl + '/img/banner-07.png',
                                    alt:'image',
                                    href:'#',
                                    target : '_blank',
                                    title:''
                                },
                                style : {
                                    width: '327px',
                                    height: '239px',
                                },
                                class: '',
                                tips:"建议图片尺寸327*239",
                            },
                            {
                                component : 'Image',
                                name:'图片',
                                content : {
                                    src:assetUrl + '/img/banner-08.png',
                                    alt:'image',
                                    href:'#',
                                    target : '_blank',
                                    title:''
                                },
                                style : {
                                    width: '327px',
                                    height: '239px',
                                },
                                class: '',
                                tips:"建议图片尺寸327*239",
                            }
                        ]
                    },
                    style : {
                        width: '656px',
                        height: '480px',
                        display:"flex",
                        flexDirection:"row",
                        flexWrap:"wrap",
                        justifyContent: 'space-between'
                    },
                    class: ''
                },
                right:{
                    component : 'Flex',
                    name:'Flex',
                    content : {
                        items:[
                            {
                                component : 'Image',
                                name:'图片',
                                content : {
                                    src:assetUrl + '/img/banner-09.jpg',
                                    alt:'image',
                                    href:'#',
                                    target : '_blank',
                                    title:''
                                },
                                style : {
                                    width: '266px',
                                    height: '120px',
                                },
                                class: '',
                                tips:"建议图片尺寸266*120",
                            },
                            {
                                component : 'Image',
                                name:'图片',
                                content : {
                                    src:assetUrl + '/img/banner-10.jpg',
                                    alt:'image',
                                    href:'#',
                                    target : '_blank',
                                    title:''
                                },
                                style : {
                                    width: '266px',
                                    height: '120px',
                                },
                                class: '',
                                tips:"建议图片尺寸266*120",
                            },
                            {
                                component : 'Image',
                                name:'图片',
                                content : {
                                    src:assetUrl + '/img/banner-11.jpg',
                                    alt:'image',
                                    href:'#',
                                    target : '_blank',
                                    title:''
                                },
                                style : {
                                    width: '266px',
                                    height: '120px',
                                },
                                class: '',
                                tips:"建议图片尺寸266*120",
                            },
                            {
                                component : 'Image',
                                name:'图片',
                                content : {
                                    src:assetUrl + '/img/banner-12.jpg',
                                    alt:'image',
                                    href:'#',
                                    target : '_blank',
                                    title:''
                                },
                                style : {
                                    width: '266px',
                                    height: '120px',
                                },
                                class: '',
                                tips:"建议图片尺寸266*120",
                            }
                        ]
                    },
                    style : {
                        width: '266px',
                        height: '480px',
                        display:"flex",
                        flexDirection:"column",
                    },
                    class: ''
                },
            },
            style : {},
            class: ''
        },
        {
            component : 'Module',
            name:'模块十四',
            content : {
                title:{
                    name:'标题',
                    component : 'Title',
                    content : {
                        html : '加价购'
                    },
                    style : {},
                    class: ''
                },
                nav:{
                    name:'导航',
                    component : 'LinkNavigation',
                    content : {
                        items : [
                            {
                                name:'链接',
                                component : 'Link',
                                content : {
                                    html : '链接',
                                    href : '#',
                                    title:'',
                                    target:''
                                },
                                style : {},
                                class: ''
                            },
                            {
                                name:'链接',
                                component : 'Link',
                                content : {
                                    html : '链接',
                                    href : '#',
                                    title:'',
                                    target:''
                                },
                                style : {},
                                class: ''
                            },
                        ]
                    },
                    style : {},
                    class: ''
                },
                left:{
                    component : 'Image',
                    name:'图片',
                    content : {
                        src:assetUrl + '/img/banner-13.png',
                        alt:'image',
                        href:'#',
                        target : '_blank',
                        title:''
                    },
                    style : {
                        width: '210px',
                        height: '480px',
                    },
                    class: '',
                    tips:"建议图片尺寸210*480 ",
                },
                right:{
                    component : 'Flex',
                    name:'Flex',
                    content : {
                        items:[
                            {
                                component : 'Image',
                                name:'图片',
                                content : {
                                    src:assetUrl + '/img/banner-14.jpg',
                                    alt:'image',
                                    href:'#',
                                    target : '_blank',
                                    title:''
                                },
                                style : {
                                    width: '245px',
                                    height: '237px',
                                },
                                class: '',
                                tips:"建议图片尺寸245*237 ",
                            },
                            {
                                component : 'Image',
                                name:'图片',
                                content : {
                                    src:assetUrl + '/img/banner-15.jpg',
                                    alt:'image',
                                    href:'#',
                                    target : '_blank',
                                    title:''
                                },
                                style : {
                                    width: '245px',
                                    height: '237px',
                                },
                                class: '',
                                tips:"建议图片尺寸245*237 ",
                            },
                            {
                                component : 'Image',
                                name:'图片',
                                content : {
                                    src:assetUrl + '/img/banner-16.jpg',
                                    alt:'image',
                                    href:'#',
                                    target : '_blank',
                                    title:''
                                },
                                style : {
                                    width: '245px',
                                    height: '237px',
                                },
                                class: '',
                                tips:"建议图片尺寸245*237 ",
                            },
                            {
                                component : 'Image',
                                name:'图片',
                                content : {
                                    src:assetUrl + '/img/banner-17.jpg',
                                    alt:'image',
                                    href:'#',
                                    target : '_blank',
                                    title:''
                                },
                                style : {
                                    width: '245px',
                                    height: '237px',
                                },
                                class: '',
                                tips:"建议图片尺寸245*237 ",
                            },
                            {
                                component : 'Image',
                                name:'图片',
                                content : {
                                    src:assetUrl + '/img/banner-18.jpg',
                                    alt:'image',
                                    href:'#',
                                    target : '_blank',
                                    title:''
                                },
                                style : {
                                    width: '245px',
                                    height: '237px',
                                },
                                class: '',
                                tips:"建议图片尺寸245*237 ",
                            },
                            {
                                component : 'Image',
                                name:'图片',
                                content : {
                                    src:assetUrl + '/img/banner-19.jpg',
                                    alt:'image',
                                    href:'#',
                                    target : '_blank',
                                    title:''
                                },
                                style : {
                                    width: '493px',
                                    height: '237px',
                                },
                                class: '',
                                tips:"建议图片尺寸293*237 ",
                            },
                            {
                                component : 'Image',
                                name:'图片',
                                content : {
                                    src:assetUrl + '/img/banner-20.jpg',
                                    alt:'image',
                                    href:'#',
                                    target : '_blank',
                                    title:''
                                },
                                style : {
                                    width: '245px',
                                    height: '237px',
                                },
                                class: '',
                                tips:"建议图片尺寸245*237 ",
                            }
                        ]
                    },
                    style : {
                        width: '990px',
                        height: '480px',
                        display:"flex",
                        flexWrap:"wrap",
                    },
                    class: ''
                },
            },
            style : {},
            class: ''
        },
        {
            component : 'Module',
            name:'模块十五',
            content : {
                title:{
                    name:'标题',
                    component : 'Title',
                    content : {
                        html : '加价购'
                    },
                    style : {},
                    class: ''
                },
                nav:{
                    name:'导航',
                    component : 'LinkNavigation',
                    content : {
                        items : [
                            {
                                name:'链接',
                                component : 'Link',
                                content : {
                                    html : '链接',
                                    href : '#',
                                    title:'',
                                    target:''
                                },
                                style : {},
                                class: ''
                            },
                            {
                                name:'链接',
                                component : 'Link',
                                content : {
                                    html : '链接',
                                    href : '#',
                                    title:'',
                                    target:''
                                },
                                style : {},
                                class: ''
                            },
                        ]
                    },
                    style : {},
                    class: ''
                },
                left:{
                    component : 'Image',
                    name:'图片',
                    content : {
                        src:assetUrl + '/img/banner-21.png',
                        alt:'image',
                        href:'#',
                        target : '_blank',
                        title:''
                    },
                    style : {
                        width: '450px',
                        height: '480px',
                    },
                    class: '',
                    tips:"建议图片尺寸450*480 ",
                },
                right:{
                    component : 'Flex',
                    name:'Flex',
                    content : {
                        items:[
                            {
                                component : 'Image',
                                name:'图片',
                                content : {
                                    src:assetUrl + '/img/banner-14.jpg',
                                    alt:'image',
                                    href:'#',
                                    target : '_blank',
                                    title:''
                                },
                                style : {
                                    width: '249px',
                                    height: '237px',
                                },
                                class: '',
                                tips:"建议图片尺寸249*237 ",
                            },
                            {
                                component : 'Image',
                                name:'图片',
                                content : {
                                    src:assetUrl + '/img/banner-15.jpg',
                                    alt:'image',
                                    href:'#',
                                    target : '_blank',
                                    title:''
                                },
                                style : {
                                    width: '249px',
                                    height: '237px',
                                },
                                class: '',
                                tips:"建议图片尺寸249*237 ",
                            },
                            {
                                component : 'Image',
                                name:'图片',
                                content : {
                                    src:assetUrl + '/img/banner-16.jpg',
                                    alt:'image',
                                    href:'#',
                                    target : '_blank',
                                    title:''
                                },
                                style : {
                                    width: '249px',
                                    height: '237px',
                                },
                                class: '',
                                tips:"建议图片尺寸249*237 ",
                            },
                            {
                                component : 'Image',
                                name:'图片',
                                content : {
                                    src:assetUrl + '/img/banner-17.jpg',
                                    alt:'image',
                                    href:'#',
                                    target : '_blank',
                                    title:''
                                },
                                style : {
                                    width: '249px',
                                    height: '237px',
                                },
                                class: '',
                                tips:"建议图片尺寸249*237 ",
                            },
                            {
                                component : 'Image',
                                name:'图片',
                                content : {
                                    src:assetUrl + '/img/banner-19.jpg',
                                    alt:'image',
                                    href:'#',
                                    target : '_blank',
                                    title:''
                                },
                                style : {
                                    width: '499px',
                                    height: '237px',
                                },
                                class: '',
                                tips:"建议图片尺寸499*237 ",
                            }
                        ]
                    },
                    style : {
                        width: '750px',
                        height: '480px',
                        display:"flex",
                        flexWrap:"wrap",
                    },
                    class: ''
                },
            },
            style : {},
            class: ''
        },
        {
            component : 'Module',
            name:'模块十六',
            content : {
                title:{
                    name:'标题',
                    component : 'Title',
                    content : {
                        html : '加价购'
                    },
                    style : {},
                    class: ''
                },
                nav:{
                    name:'导航',
                    component : 'LinkNavigation',
                    content : {
                        items : [
                            {
                                name:'链接',
                                component : 'Link',
                                content : {
                                    html : '链接',
                                    href : '#',
                                    title:'',
                                    target:''
                                },
                                style : {},
                                class: ''
                            },
                            {
                                name:'链接',
                                component : 'Link',
                                content : {
                                    html : '链接',
                                    href : '#',
                                    title:'',
                                    target:''
                                },
                                style : {},
                                class: ''
                            },
                        ]
                    },
                    style : {},
                    class: ''
                },
                left:{
                    component : 'Image',
                    name:'图片',
                    content : {
                        src:assetUrl + '/img/banner-22.png',
                        alt:'image',
                        href:'#',
                        target : '_blank',
                        title:''
                    },
                    style : {
                        width: '250px',
                        height: '380px',
                    },
                    class: '',
                    tips:"建议图片尺寸250*380 ",
                },
                center:{
                    component : 'Image',
                    name:'图片',
                    content : {
                        src:assetUrl + '/img/banner-23.png',
                        alt:'image',
                        href:'#',
                        target : '_blank',
                        title:''
                    },
                    style : {
                        width: '455px',
                        height: '380px',
                    },
                    class: '',
                    tips:"建议图片尺寸455*380 ",
                },
                right:{
                    component : 'Flex',
                    name:'Flex',
                    content : {
                        items:[
                            {
                                component : 'Image',
                                name:'图片',
                                content : {
                                    src:assetUrl + '/img/banner-14.jpg',
                                    alt:'image',
                                    href:'#',
                                    target : '_blank',
                                    title:''
                                },
                                style : {
                                    width: '247px',
                                    height: '189px',
                                },
                                class: '',
                                tips:"建议图片尺寸247*189 ",
                            },
                            {
                                component : 'Image',
                                name:'图片',
                                content : {
                                    src:assetUrl + '/img/banner-15.jpg',
                                    alt:'image',
                                    href:'#',
                                    target : '_blank',
                                    title:''
                                },
                                style : {
                                    width: '247px',
                                    height: '189px',
                                },
                                class: '',
                                tips:"建议图片尺寸247*189 ",
                            },
                            {
                                component : 'Image',
                                name:'图片',
                                content : {
                                    src:assetUrl + '/img/banner-16.jpg',
                                    alt:'image',
                                    href:'#',
                                    target : '_blank',
                                    title:''
                                },
                                style : {
                                    width: '247px',
                                    height: '189px',
                                },
                                class: '',
                                tips:"建议图片尺寸247*189 ",
                            },
                            {
                                component : 'Image',
                                name:'图片',
                                content : {
                                    src:assetUrl + '/img/banner-17.jpg',
                                    alt:'image',
                                    href:'#',
                                    target : '_blank',
                                    title:''
                                },
                                style : {
                                    width: '247px',
                                    height: '189px',
                                },
                                class: '',
                                tips:"建议图片尺寸247*189 ",
                            }
                        ]
                    },
                    style : {
                        width: '495px',
                        height: '380px',
                        display:"flex",
                        flexWrap:"wrap",
                    },
                    class: ''
                },
            },
            style : {},
            class: ''
        },
        {
            component : 'Module',
            name:'模块十七',
            content : {
                banner:{
                    component : 'Flex',
                    name:'Flex',
                    content : {
                        items:[
                            {
                                component : 'Image',
                                name:'图片',
                                content : {
                                    src:assetUrl + '/img/banner-24.jpg',
                                    alt:'image',
                                    href:'#',
                                    target : '_blank',
                                    title:''
                                },
                                style : {
                                    width: '225px',
                                    height: '460px',
                                },
                                class: '',
                                tips:"建议图片尺寸225*460 ",
                            },
                            {
                                component : 'Image',
                                name:'图片',
                                content : {
                                    src:assetUrl + '/img/banner-25.jpg',
                                    alt:'image',
                                    href:'#',
                                    target : '_blank',
                                    title:''
                                },
                                style : {
                                    width: '225px',
                                    height: '460px',
                                },
                                class: '',
                                tips:"建议图片尺寸225*460 ",
                            },
                            {
                                component : 'Image',
                                name:'图片',
                                content : {
                                    src:assetUrl + '/img/banner-26.jpg',
                                    alt:'image',
                                    href:'#',
                                    target : '_blank',
                                    title:''
                                },
                                style : {
                                    width: '225px',
                                    height: '460px',
                                },
                                class: '',
                                tips:"建议图片尺寸225*460 ",
                            },
                            {
                                component : 'Image',
                                name:'图片',
                                content : {
                                    src:assetUrl + '/img/banner-27.jpg',
                                    alt:'image',
                                    href:'#',
                                    target : '_blank',
                                    title:''
                                },
                                style : {
                                    width: '225px',
                                    height: '460px',
                                },
                                class: '',
                                tips:"建议图片尺寸225*460 ",
                            },
                            {
                                component : 'Image',
                                name:'图片',
                                content : {
                                    src:assetUrl + '/img/banner-28.jpg',
                                    alt:'image',
                                    href:'#',
                                    target : '_blank',
                                    title:''
                                },
                                style : {
                                    width: '225px',
                                    height: '460px',
                                },
                                class: '',
                                tips:"建议图片尺寸225*460 ",
                            }
                        ]
                    },
                    style : {
                        width: '',
                        height: '460px',
                        display:"flex",
                        flexWrap:"wrap",
                    },
                    class: ''
                },
            },
            style : {},
            class: ''
        }
    ]
};
let defaultData  = [];
let defaultBanner = {
    component:'Banner',
    name:'Banner',
    content:{
        items : [
            {
                name: '图片',
                component:'Image',
                content: {
                    src:'https://www.xunyoutest.com/image.php/shop/data/upload/media/plantform/image/20210629/1624959900453449.png',
                    alt:'image',
                    href:'#',
                    target : '_blank',
                    title:'image'
                },
                style: {
                    width:'100%',
                    height:'500px'
                },
                class: ''
            },
            {
                name: '图片',
                component:'Image',
                content: {
                    src:'https://www.xunyoutest.com/image.php/shop/data/upload/media/plantform/image/20210616/1623835113251792.png!1920x500.png',
                    alt:'image',
                    href:'#',
                    target : '_blank',
                    title:'image'
                },
                style: {
                    width:'100%',
                    height:'500px'
                },
                class: ''
            },
            {
                name: '图片',
                component:'Image',
                content: {
                    src:'https://www.xunyoutest.com/image.php/shop/data/upload/media/plantform/image/20210629/1624959923358217.png',
                    alt:'image',
                    href:'#',
                    target : '_blank',
                    title:'image'
                },
                style: {
                    width:'100%',
                    height:'500px'
                },
                class: ''
            },
            {
                name: '图片',
                component:'Image',
                content: {
                    src:'https://www.xunyoutest.com/image.php/shop/data/upload/media/plantform/image/20210616/1623836092693704.png!1920x500.png',
                    alt:'image',
                    href:'#',
                    target : '_blank',
                    title:'image'
                },
                style: {
                    width:'100%',
                    height:'500px'
                },
                class: ''
            }
        ]
    },
    style : {
        width: '100%',
        height: '500px'
    },
    class: '',
};
let style = {
    width:'',
    height : '',
    color:'',
    background:'',
    fontSize:'',
    fontStyle:'',
    lineHeight:'',
    textAlign:'',
    display:'',
    position:'',
    top:'',
    left:'',
    bottom:'',
    right:'',
    margin:'',
    marginTop:'',
    marginLeft:'',
    marginRight:'',
    marginBottom:'',
    padding:'',
    paddingTop:'',
    paddingLeft:'',
    paddingBottom:'',
    paddingRight:'',
    borderColor:'',
    borderStyle:'',
    borderWidth:'',
    borderTopWidth:'',
    borderLeftWidth:'',
    borderRightWidth:'',
    borderBottomWidth:'',
    flexDirection:'',
    flexWrap:'',
    flexFlow:'',
    justifyContent:'',
    alignItems: '',
    backgroundImage : '',
    backgroundRepeat : '',
    backgroundPosition :'',
    backgroundSize :'',
    backgroundAttachment : ''
};