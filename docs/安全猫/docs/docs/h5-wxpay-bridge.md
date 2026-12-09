# 安全猫积分商城 H5 微信支付接入说明

本文供积分商城 H5 开发人员接入安全猫 App 内的微信 **App 支付**。H5 从商城服务端取得已签名的 App 支付参数，调用客户端提供的 `window.SaasPay.wxPay` 唤起微信。客户端只转发参数和返回微信 SDK 的结果；订单状态由商城服务端确认。

## 使用条件

- 页面须从**安全猫 App 的积分商城入口**打开。普通浏览器、微信内置浏览器及安全猫其他 H5 页面不提供此接口。
- 在 H5 **主页面**调用，不能从 iframe 调用。Android 在页面加载完成后注入接口，因此调用前须等待 `window.SaasPay?.wxPay` 可用。
- 商城服务端须生成微信 **App 支付**参数，使用安全猫已注册的微信 AppID `wxc0114978e4daa15e` 及与其绑定的商户号。H5 支付的 `mweb_url` 不能传给此接口。
- 用户设备须安装微信。每次支付使用服务端新生成的预支付订单和签名；不要复用过期参数或示例值。

## 接口

```ts
window.SaasPay.wxPay(params: {
  requestId: string;
  partnerId: string;
  prepayId: string;
  nonceStr: string;
  timestamp: string;
  packageValue: string;
  sign: string;
  appId?: string;
}): Promise<{
  requestId: string;
  status: 'sdkSuccess' | 'cancel' | 'failed';
  errorCode?: string;
}>
```

| 字段 | 必填 | 说明 |
| --- | --- | --- |
| `requestId` | 是 | H5 为每次调用生成的唯一字符串，最长 128 个字符；用于关联本次回调，不是订单号。 |
| `partnerId` | 是 | 微信商户号。若服务端字段名为 `mchId`，H5 调用前映射为 `partnerId`。 |
| `prepayId` | 是 | 微信 App 支付的预支付交易会话标识。 |
| `nonceStr` | 是 | 服务端生成签名时使用的随机字符串。 |
| `timestamp` | 是 | 服务端生成签名时使用的**秒级**时间戳，以字符串传入；须为正整数。 |
| `packageValue` | 是 | 微信 App 支付的 package 值，通常为 `Sign=WXPay`。 |
| `sign` | 是 | 服务端生成的 App 支付签名。 |
| `appId` | 否 | 不做客户端校验。建议省略：Android 使用安全猫当前注册的 AppID，iOS 使用启动时注册的 AppID。无论是否传入，服务端签名都须对应安全猫 AppID。 |

除可选的 `appId` 外，所有字段必须是非空字符串。`timestamp` 的值应与服务端签名所用值完全一致；H5 不要自行重新生成时间戳或签名。

### 返回值

| `status` | 含义 | H5 后续处理 |
| --- | --- | --- |
| `sdkSuccess` | 微信 SDK 返回成功。 | **向商城服务端查单**，以服务端订单状态决定是否展示支付成功。 |
| `cancel` | 用户取消了微信支付。 | 恢复待支付页面；必要时查单。 |
| `failed` | 参数错误、无法唤起微信，或微信 SDK 返回错误。 | 展示失败提示；记录 `errorCode` 并允许用户重试。 |

`failed` 时 `errorCode` 可能是 `INVALID_REQUEST_ID`、`INVALID_PARAMS`、`BUSY`、`WX_NOT_INSTALLED`、`REGISTER_FAILED`、`LAUNCH_FAILED`，或微信 SDK 的数字错误码。不同平台对相同底层错误可能返回不同代码，页面应以 `status` 处理主流程，并将 `errorCode` 用于排查。

## H5 调用示例

```js
function waitForSaasPay(timeoutMs = 5000) {
  return new Promise((resolve, reject) => {
    const startedAt = Date.now();
    const timer = setInterval(() => {
      if (typeof window.SaasPay?.wxPay === 'function') {
        clearInterval(timer);
        resolve(window.SaasPay);
      } else if (Date.now() - startedAt >= timeoutMs) {
        clearInterval(timer);
        reject(new Error('当前页面没有安全猫支付桥接'));
      }
    }, 100);
  });
}

async function startWechatPay(orderId) {
  // 替换为商城自己的接口：为该订单生成新的微信 App 支付参数。
  const pay = await getWechatAppPayParams(orderId);
  const bridge = await waitForSaasPay();
  const result = await bridge.wxPay({
    requestId: `${Date.now()}-${Math.random().toString(36).slice(2)}`,
    partnerId: pay.partnerId, // 如果服务端返回 mchId，此处写 pay.mchId
    prepayId: pay.prepayId,
    nonceStr: pay.nonceStr,
    timestamp: String(pay.timestamp),
    packageValue: pay.packageValue,
    sign: pay.sign
  });

  // 替换为商城自己的查单接口。SDK 结果不能作为最终支付凭据。
  const order = await queryOrderStatus(orderId);
  return { result, order };
}
```

从微信返回时，页面可能已经刷新或跳转，原 Promise 不一定收到回调。请在页面重新显示时（如 `visibilitychange`、`pageshow`）再次查询当前订单状态。支付中避免重复点击；同一时间只发起一笔支付。

## 联调检查

1. 用包含该桥接的安全猫 App 从积分商城入口打开页面，确认 `typeof window.SaasPay?.wxPay === 'function'`。
2. 使用服务端新生成的**真实 App 支付参数**测试唤起微信、成功返回、取消和失败；占位商户号、签名及过期时间戳无法用于真实支付。
3. 确认 `sdkSuccess` 后由商城服务端查单，再展示最终结果；测试支付中离开页面后重新进入时的查单流程。
4. 如未唤起微信，记录 `requestId`、返回的 `status`/`errorCode`、设备平台和时间，交双方排查。不要在日志或工单中公开完整签名及预支付参数。

联调辅助脚本见 [`h5-wxpay-bridge-test.js`](./h5-wxpay-bridge-test.js)；脚本需要传入服务端新生成的真实 App 支付参数。
