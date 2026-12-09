package com.wenxin.wxpay.webviewdemo;

import android.annotation.SuppressLint;
import android.graphics.Bitmap;
import android.net.Uri;
import android.os.Bundle;
import android.view.KeyEvent;
import android.view.inputmethod.EditorInfo;
import android.webkit.JavascriptInterface;
import android.webkit.WebChromeClient;
import android.webkit.WebResourceRequest;
import android.webkit.WebSettings;
import android.webkit.WebView;
import android.webkit.WebViewClient;
import android.widget.Button;
import android.widget.EditText;
import android.widget.TextView;
import android.widget.Toast;

import androidx.annotation.Nullable;
import androidx.appcompat.app.AppCompatActivity;

/**
 * Demo 壳。合入重点：{@link PayUrlOpener}——只外开 weixin/intent，https 留 WebView。
 */
public class MainActivity extends AppCompatActivity {

    private WebView webView;
    private EditText urlInput;
    private TextView logView;

    @SuppressLint({"SetJavaScriptEnabled", "AddJavascriptInterface"})
    @Override
    protected void onCreate(@Nullable Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        setContentView(R.layout.activity_main);

        urlInput = findViewById(R.id.urlInput);
        logView = findViewById(R.id.logView);
        webView = findViewById(R.id.webView);
        Button btnGo = findViewById(R.id.btnGo);
        Button btnSelfTest = findViewById(R.id.btnSelfTest);
        Button btnBack = findViewById(R.id.btnBack);

        urlInput.setText(getString(R.string.default_start_url));

        WebSettings settings = webView.getSettings();
        settings.setJavaScriptEnabled(true);
        settings.setDomStorageEnabled(true);
        settings.setJavaScriptCanOpenWindowsAutomatically(true);
        settings.setSupportMultipleWindows(false);
        settings.setMixedContentMode(WebSettings.MIXED_CONTENT_COMPATIBILITY_MODE);
        // 支付中间页常依赖 Cookie / 第三方存储
        android.webkit.CookieManager.getInstance().setAcceptCookie(true);
        android.webkit.CookieManager.getInstance().setAcceptThirdPartyCookies(webView, true);

        webView.addJavascriptInterface(new DemoBridge(), "DemoBridge");

        webView.setWebChromeClient(new WebChromeClient());
        webView.setWebViewClient(new WebViewClient() {
            @Override
            public boolean shouldOverrideUrlLoading(WebView view, WebResourceRequest request) {
                Uri uri = request.getUrl();
                return handleUrl(view, uri != null ? uri.toString() : null);
            }

            @Override
            @SuppressWarnings("deprecation")
            public boolean shouldOverrideUrlLoading(WebView view, String url) {
                return handleUrl(view, url);
            }

            @Override
            public void onPageStarted(WebView view, String url, Bitmap favicon) {
                appendLog("PAGE  " + url);
            }
        });

        btnGo.setOnClickListener(v -> loadFromInput());
        btnSelfTest.setOnClickListener(v -> {
            String self = getString(R.string.selftest_url);
            urlInput.setText(self);
            webView.loadUrl(self);
        });
        btnBack.setOnClickListener(v -> {
            if (webView.canGoBack()) {
                webView.goBack();
            }
        });
        urlInput.setOnEditorActionListener((v, actionId, event) -> {
            if (actionId == EditorInfo.IME_ACTION_GO
                    || (event != null && event.getKeyCode() == KeyEvent.KEYCODE_ENTER
                    && event.getAction() == KeyEvent.ACTION_DOWN)) {
                loadFromInput();
                return true;
            }
            return false;
        });

        loadFromInput();
    }

    private void loadFromInput() {
        String raw = urlInput.getText() != null ? urlInput.getText().toString().trim() : "";
        if (raw.isEmpty()) {
            return;
        }
        webView.loadUrl(raw);
    }

    /**
     * @return true = 已处理（外开微信），WebView 不再自己加载该 URL
     */
    private boolean handleUrl(WebView view, String url) {
        if (url == null || url.trim().isEmpty()) {
            return false;
        }
        appendLog("NAV   " + url);

        if (!PayUrlOpener.shouldOpenExternally(url)) {
            // https 财付通等：交给 WebView 内开，保留 Referer
            return false;
        }

        boolean ok = PayUrlOpener.open(this, url, this::appendLog);
        if (!ok) {
            // intent 带回 http fallback 时：仍在 WebView 打开，绝不丢给 Chrome
            try {
                IntentParsedFallback f = IntentParsedFallback.from(url);
                if (f.httpFallback != null) {
                    appendLog("WV    " + f.httpFallback);
                    view.loadUrl(f.httpFallback);
                    return true;
                }
            } catch (Exception ignored) {
                // ignore
            }
            Toast.makeText(this, "无法唤起微信，请确认已安装", Toast.LENGTH_LONG).show();
        }
        return true;
    }

    private void appendLog(final String line) {
        runOnUiThread(() -> {
            CharSequence old = logView.getText();
            String next = (old == null || old.length() == 0) ? line : (line + "\n" + old);
            if (next.length() > 4000) {
                next = next.substring(0, 4000);
            }
            logView.setText(next);
        });
    }

    public class DemoBridge {
        @JavascriptInterface
        public void openExternal(final String url) {
            runOnUiThread(() -> handleUrl(webView, url));
        }
    }

    /** 仅解析 intent 的 http fallback，避免外开浏览器 */
    private static final class IntentParsedFallback {
        final String httpFallback;

        private IntentParsedFallback(String httpFallback) {
            this.httpFallback = httpFallback;
        }

        static IntentParsedFallback from(String url) throws Exception {
            if (url == null || !url.toLowerCase().startsWith("intent://")) {
                return new IntentParsedFallback(null);
            }
            android.content.Intent intent =
                    android.content.Intent.parseUri(url, android.content.Intent.URI_INTENT_SCHEME);
            String fallback = intent.getStringExtra("browser_fallback_url");
            if (fallback != null && fallback.toLowerCase().startsWith("http")) {
                return new IntentParsedFallback(fallback);
            }
            return new IntentParsedFallback(null);
        }
    }

    @Override
    @SuppressWarnings("deprecation")
    public void onBackPressed() {
        if (webView.canGoBack()) {
            webView.goBack();
        } else {
            super.onBackPressed();
        }
    }
}
