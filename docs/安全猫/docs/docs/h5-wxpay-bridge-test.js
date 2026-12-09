/**
 * Copy this script into the H5 page, then call testSaasWxPay with fresh App-pay
 * parameters returned by the merchant server. Do not use an mweb_url here.
 *
 * testSaasWxPay({
 *   partnerId: 'merchant-id',
 *   prepayId: 'prepay-id',
 *   nonceStr: 'nonce',
 *   timestamp: 'seconds-since-epoch',
 *   packageValue: 'Sign=WXPay',
 *   sign: 'server-generated-signature',
 *   // appId: 'optional-on-Android'
 * });
 */
(function () {
  function waitForBridge(timeoutMs) {
    return new Promise(function (resolve, reject) {
      var startedAt = Date.now();
      var timer = setInterval(function () {
        if (window.SaasPay && typeof window.SaasPay.wxPay === 'function') {
          clearInterval(timer);
          resolve(window.SaasPay);
        } else if (Date.now() - startedAt >= timeoutMs) {
          clearInterval(timer);
          reject(new Error('SaasPay bridge unavailable: open this page from the 安全猫积分商城 entry'));
        }
      }, 100);
    });
  }

  window.testSaasWxPay = async function (signedParams) {
    if (!signedParams || typeof signedParams !== 'object') {
      throw new TypeError('Pass the App-pay parameters returned by the merchant server');
    }

    var requestId = 'wxpay-test-' + Date.now() + '-' + Math.random().toString(36).slice(2);
    var params = Object.assign({}, signedParams, { requestId: requestId });
    var bridge = await waitForBridge(5000);
    console.log('[SaasPay] calling wxPay, requestId:', requestId);

    var result = await bridge.wxPay(params);
    console.log('[SaasPay] SDK result:', result);
    console.log('[SaasPay] Query the merchant server for the final order status.');
    return result;
  };
})();
