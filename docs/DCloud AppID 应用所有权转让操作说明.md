# DCloud AppID 应用所有权转让操作说明

**转让目的：** 将现有 uni-app 项目的 DCloud AppID 所有权转让给新账号，便于后续项目维护、编译和发布。

## 一、转让信息

| 项目 | 信息 |
|---|---|
| 原 DCloud AppID | `__UNI__A50473A` |
| 新所有者 DCloud 账号 | `lialice2131@gmail.com` |
| 原微信小程序 AppID | `wx334b909f5300c622` |
| 转让方式 | DCloud 官方应用转让 |

**注意：本次只转让现有 DCloud 应用，不创建新应用，不更换 AppID。**

## 二、原开发人员操作步骤

### 第 1 步：登录原 DCloud 账号

打开 DCloud 开发者中心：

https://dev.dcloud.net.cn/

使用当前拥有 `__UNI__A50473A` 的原 DCloud 账号登录。

### 第 2 步：找到原应用

进入应用列表，找到当前项目对应的应用。

请核对应用的 DCloud AppID：

`__UNI__A50473A`

确认无误后进入应用管理页面。

### 第 3 步：发起应用转让

在应用管理页面找到「应用转让」功能。

填写新所有者的 DCloud 账号：

`lialice2131@gmail.com`

按照页面提示提交转让申请。

提交前请再次确认：
- 转让的 AppID 是 `__UNI__A50473A`。
- 接收账号是 `lialice2131@gmail.com`。
- 转让的是原有应用，而不是新建应用。

### 第 4 步：通知新所有者接受转让

转让发起后，请及时通知我。

如果 DCloud 发送了转让确认邮件或生成了转让链接，请告知我及时处理。

## 三、新所有者接受转让

我将使用 `lialice2131@gmail.com` 对应的 DCloud 账号登录：

https://dev.dcloud.net.cn/

然后：
1. 打开 DCloud 转让通知邮件或转让链接。
2. 登录自己的 DCloud 账号。
3. 核对应用名称及 AppID。
4. 确认接受应用转让。

请注意转让链接的有效时间，收到通知后及时完成接受操作。

## 四、转让完成后的确认

转让成功后，请双方确认：

| 检查项目 | 预期结果 |
|---|---|
| DCloud AppID | 仍为 `__UNI__A50473A` |
| 应用所有者 | `lialice2131@gmail.com` 对应账号 |
| 原项目源码 | 不需要修改 |
| manifest.json | 不需要更换 AppID |
| 微信小程序 AppID | 仍为 `wx334b909f5300c622` |
| 原有业务后端 | 不需要迁移 |

## 五、特别说明

1. 不要删除原应用。
2. 不要重新创建 DCloud 应用。
3. 不要修改原项目 `manifest.json` 中的 DCloud AppID。
4. 不要修改微信小程序 AppID。
5. 转让完成后，如原开发人员还需要继续参与维护，可由新所有者重新添加项目成员。

**本次操作的最终目标：保留原 DCloud AppID `__UNI__A50473A`，将应用所有权正式转移到新账号 `lialice2131@gmail.com`。**

另外项目中资源文件方便一起提供下 
    "splashscreen" : {
                "androidStyle" : "common",
                "iosStyle" : "common",
                "android" : {
                    "hdpi" : "D:/客户项目/01文心科技/app_start.png",
                    "xhdpi" : "D:/客户项目/01文心科技/app_start.png",
                    "xxhdpi" : "D:/客户项目/01文心科技/app_start.png"
                },
                "ios" : {
                    "iphone" : {
                        "portrait-896h@3x" : "D:/客户项目/01文心科技/app_start.png",
                        "landscape-896h@3x" : "D:/客户项目/01文心科技/app_start.png",
                        "portrait-896h@2x" : "D:/客户项目/01文心科技/app_start.png",
                        "landscape-896h@2x" : "D:/客户项目/01文心科技/app_start.png",
                        "iphonex" : "D:/客户项目/01文心科技/app_start.png",
                        "iphonexl" : "D:/客户项目/01文心科技/app_start.png",
                        "retina55" : "D:/客户项目/01文心科技/app_start.png",
                        "retina55l" : "D:/客户项目/01文心科技/app_start.png",
                        "retina47" : "D:/客户项目/01文心科技/app_start.png",
                        "retina47l" : "D:/客户项目/01文心科技/app_start.png",
                        "retina40" : "D:/客户项目/01文心科技/app_start.png",
                        "retina35" : "D:/客户项目/01文心科技/app_start.png",
                        "retina40l" : "D:/客户项目/01文心科技/app_start.png"
                    },
                    "ipad" : {
                        "landscape7" : "D:/客户项目/01文心科技/app_start.png",
                        "portrait7" : "D:/客户项目/01文心科技/app_start.png",
                        "landscape-retina7" : "D:/客户项目/01文心科技/app_start.png",
                        "portrait-retina7" : "D:/客户项目/01文心科技/app_start.png",
                        "landscape-1112h@2x" : "D:/客户项目/01文心科技/app_start.png",
                        "portrait-1112h@2x" : "D:/客户项目/01文心科技/app_start.png",
                        "landscape-1194h@2x" : "D:/客户项目/01文心科技/app_start.png",
                        "portrait-1194h@2x" : "D:/客户项目/01文心科技/app_start.png",
                        "landscape-1366h@2x" : "D:/客户项目/01文心科技/app_start.png",
                        "portrait-1366h@2x" : "D:/客户项目/01文心科技/app_start.png"
                    }
                }
            },