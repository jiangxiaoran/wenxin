package com.wenxin.wxpay.webviewdemo;

import android.content.ActivityNotFoundException;
import android.content.Context;
import android.content.Intent;
import android.net.Uri;
import android.util.Log;

/**
 * 跨机型通用：仅外开「能进微信」的 scheme。
 * <p>
 * 重要：不要把 https://wx.tenpay.com 等收银台丢给 Chrome/系统浏览器。
 * H5/MWEB 依赖 Referer/场景，第三方浏览器打开常报「参数错误 / 商家参数格式有误」。
 * 正确做法：财付通 https 留在 WebView 内加载，只拦截 weixin://、intent:// 唤起微信。
 */
public final class PayUrlOpener {

    private static final String TAG = "PayUrlOpener";

    public interface Logger {
        void log(String line);
    }

    private PayUrlOpener() {
    }

    /**
     * 是否外开。只对微信 scheme / intent，不对支付 https。
     */
    public static boolean shouldOpenExternally(String url) {
        if (url == null || url.isEmpty()) {
            return false;
        }
        String lower = url.toLowerCase();
        return lower.startsWith("weixin://")
                || lower.startsWith("weixin:")
                || lower.startsWith("intent://");
    }

    /**
     * 外开微信。成功返回 true。
     * https 收银台请继续让 WebView 加载，不要调用本方法。
     */
    public static boolean open(Context context, String url, Logger logger) {
        if (url == null || url.isEmpty()) {
            return false;
        }
        if (!shouldOpenExternally(url)) {
            log(logger, "SKIP https-in-webview " + url);
            return false;
        }
        log(logger, "OPEN  " + url);
        try {
            if (url.toLowerCase().startsWith("intent://")) {
                return openIntent(context, url, logger);
            }
            return openWeixin(context, url, logger);
        } catch (Exception e) {
            Log.e(TAG, "open failed: " + url, e);
            log(logger, "ERR   " + e.getClass().getSimpleName() + ": " + e.getMessage());
            return false;
        }
    }

    /** Chrome 常规 intent://：parseUri → 清 component → startActivity → fallback */
    private static boolean openIntent(Context context, String url, Logger logger) throws Exception {
        Intent intent = Intent.parseUri(url, Intent.URI_INTENT_SCHEME);
        intent.addCategory(Intent.CATEGORY_BROWSABLE);
        intent.setComponent(null);
        Intent selector = intent.getSelector();
        if (selector != null) {
            selector.addCategory(Intent.CATEGORY_BROWSABLE);
            selector.setComponent(null);
        }
        intent.addFlags(Intent.FLAG_ACTIVITY_NEW_TASK);

        try {
            context.startActivity(intent);
            return true;
        } catch (ActivityNotFoundException first) {
            Uri data = intent.getData();
            if (data != null && "weixin".equalsIgnoreCase(data.getScheme())) {
                log(logger, "intent -> " + data);
                return openWeixin(context, data.toString(), logger);
            }
            // 若 fallback 仍是 https 收银台：回到 WebView 由调用方 loadUrl，这里返回 false
            String fallback = intent.getStringExtra("browser_fallback_url");
            if (fallback != null && fallback.toLowerCase().startsWith("http")) {
                log(logger, "intent http-fallback keep WebView: " + fallback);
                return false;
            }
            throw first;
        }
    }

    private static boolean openWeixin(Context context, String url, Logger logger) {
        Intent intent = new Intent(Intent.ACTION_VIEW, Uri.parse(url));
        intent.addFlags(Intent.FLAG_ACTIVITY_NEW_TASK);
        try {
            context.startActivity(intent);
            return true;
        } catch (ActivityNotFoundException e) {
            // 少数 ROM：再试指定微信包名（仍属通用回退，非厂商定制）
            Intent pkg = new Intent(Intent.ACTION_VIEW, Uri.parse(url));
            pkg.setPackage("com.tencent.mm");
            pkg.addFlags(Intent.FLAG_ACTIVITY_NEW_TASK);
            context.startActivity(pkg);
            log(logger, "weixin via package");
            return true;
        }
    }

    private static void log(Logger logger, String line) {
        Log.i(TAG, line);
        if (logger != null) {
            logger.log(line);
        }
    }
}
