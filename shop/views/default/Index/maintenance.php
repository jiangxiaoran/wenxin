<style>
    .page-errors .page-error {
        height: 90vh
    }

    .page-error .error-mark {
        margin-bottom: 33px
    }

    .page-error header .icon:before {
        margin-bottom: 20px;
        font-size: 120px
    }

    .page-error header h1 {
        font-size: 120px;
        color: #76838f
    }

    .page-error header h3 {
        margin-top: 30px
    }

    .page-error header p {
        margin-bottom: 30px;
        text-transform: uppercase
    }

    main.site-page .page-error .page-copyright {
        display: none
    }

    .fa-warning {
        font-size: 120px;
    }
</style>
<div class="site-page">
    <div class="page vertical-align text-center animation-scale-up page-error">
        <div class="page-content vertical-align-middle container">
            <header>
                <i class="fa fa-warning"></i>
                <h3><?=__('正在维护中')?>…</h3>
                <p><?=__('系统正在维护中，请稍后访问')?></p>
            </header>
        </div>
    </div>
</div>