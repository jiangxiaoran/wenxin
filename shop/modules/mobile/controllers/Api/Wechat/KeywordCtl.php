<?php
/*   __________________________________________________
    |  zeroframework  1.8.8                          |
    |__________________________________________________|
*/
goto G4i2E;
G4i2E:
if (defined("\x52\x4f\x4f\124\x5f\x50\101\x54\110")) {
    goto CokrQ;
}
goto QAEZD;
QAEZD:
die("\116\157\x20\120\x65\162\x6d\x69\x73\163\151\x6f\156");
goto vDyDi;
vDyDi: CokrQ:
goto AxRvc;
AxRvc:

class Api_Wechat_KeywordCtl extends Api_WechatCtl
{
    public $wechatKeywordModel = null;
    public $allowEnableField = array("wk_enable");

    public function __construct(&$O_sLn, $ieF5q, $XMITi)
    {
        goto kvhp9;
        Xlynu:
        $this->wechatKeywordModel = Wechat_KeywordModel::getInstance();
        goto WLHoT;
        kvhp9:
        parent::__construct($O_sLn, $ieF5q, $XMITi);
        goto Xlynu;
        WLHoT:
        $this->model = $this->wechatKeywordModel;
        goto U6plv;
        U6plv:
    }

    public function index()
    {
        $this->render("\x64\145\x66\x61\x75\x6c\164");
    }

    public function manage()
    {
        $this->render("\x6d\141\x6e\141\147\x65");
    }

    public function lists()
    {
        goto CKUp1;
        CKUp1:
        $IuxYz = Zero_Perm::getUserId();
        goto rb0vK;
        jL_WO:
        $IuxYz = Zero_Perm::getUserId();
        goto nqbYh;
        PzjN2:
        $R4l4N = i("\162\157\167\163", 10);
        goto RA0ly;
        PVCXY:
        $B1FTg = i("\156\x6f\144\x65\151\144", 0);
        goto U8QzP;
        U8QzP:
        $wxWv4 = i("\x6e\x5f\x6c\x65\x76\145\154", 0);
        goto HZ13i;
        e8a14:
        $this->render("\144\145\146\141\x75\x6c\164", $data);
        goto g0fX6;
        HZ13i:
        $yGF8s = array();
        goto jL_WO;
        nqbYh:
        $data["\151\x74\145\155\x73"] = $this->wechatKeywordModel->getKeywordByParentId($B1FTg, true, $wxWv4);
        goto e8a14;
        rb0vK:
        $lk9mc = i("\160\x61\147\x65", 1);
        goto PzjN2;
        RA0ly:
        $K0JwW = grid_sort();
        goto PVCXY;
        g0fX6:
    }

    public function get()
    {
        goto KhKUs;
        KhKUs:
        $IuxYz = Zero_Perm::getUserId();
        goto iQgf0;
        r908P:
        if (Zero_Perm::checkDataRights($IuxYz, $R4l4N)) {
            goto jdrg7;
        }
        goto Zug1U;
        c0dKl: jdrg7:
        goto noF74;
        Zug1U:
        $R4l4N = array();
        goto c0dKl;
        noF74:
        $this->render("\x64\145\x66\141\x75\x6c\164", $R4l4N);
        goto S3xdp;
        EEyHL:
        $IuxYz = Zero_Perm::getUserId();
        goto r908P;
        iQgf0:
        $Nr2h3 = s("\x77\153\137\151\144");
        goto JoPUL;
        JoPUL:
        $bSyTP = explode("\x2c", $Nr2h3);
        goto Mx566;
        Mx566:
        $R4l4N = $this->wechatKeywordModel->get($bSyTP);
        goto EEyHL;
        S3xdp:
    }

    public function add()
    {
        goto u2JZ_;
        u2JZ_:
        $data["\167\x6b\x5f\151\144"] = i("\167\x6b\x5f\151\x64");
        goto S9pZ0;
        CO2Qj:
        $this->render("\x64\x65\146\x61\x75\x6c\164", $data, $msg, $oCRJj);
        goto nhBro;
        mWAXz:
        $data["\x77\153\137\x69\144"] = $g7FTs;
        goto CO2Qj;
        Q2ayJ:
        $data["\x77\153\x5f\x74\x69\x74\x6c\145"] = s("\x77\x6b\137\164\x69\x74\x6c\x65");
        goto y1iNx;
        jqHup: itOzk:
        goto mWAXz;
        S9pZ0:
        $data["\167\153\x5f\160\141\162\x65\156\x74\x5f\x69\144"] = i("\x77\153\137\160\141\162\x65\156\164\x5f\151\x64");
        goto wgvg4;
        y1iNx:
        $data["\x77\153\137\151\155\141\147\145"] = s("\x77\153\137\151\155\141\147\x65");
        goto PO5bX;
        BcCRB:
        $msg = __("\146\141\151\x6c\x75\x72\145");
        goto NYDeX;
        wPfIV:
        $msg = __("\163\165\143\143\145\x73\x73");
        goto ljzE0;
        W9Dya:
        $data["\x77\x6b\137\x74\171\x70\x65\x5f\151\x64"] = i("\x77\x6b\137\x74\x79\x70\145\x5f\151\x64");
        goto Povwx;
        Shib7:
        $data["\167\x6b\137\162\145\x6d\x61\x72\153"] = s("\x77\153\137\162\x65\155\141\162\153");
        goto FtuoO;
        uFcim:
        $data["\163\x74\157\x72\x65\137\x69\x64"] = i("\x73\164\x6f\162\x65\x5f\x69\144");
        goto pGrsm;
        Povwx:
        $data["\x77\x6b\137\165\162\x6c"] = s("\167\153\x5f\x75\162\x6c");
        goto pfg2E;
        FtuoO:
        $data["\x77\x6b\x5f\163\157\162\164"] = i("\x77\x6b\137\163\x6f\x72\x74");
        goto uFcim;
        wgvg4:
        $data["\x77\x6b\x5f\156\x61\155\145"] = s("\x77\x6b\137\x6e\141\155\145");
        goto W9Dya;
        PO5bX:
        $data["\167\153\137\x65\x6e\141\142\x6c\x65"] = i("\167\153\x5f\145\156\141\x62\154\x65");
        goto Shib7;
        G8oPD:
        if ($g7FTs) {
            goto YOxWf;
        }
        goto BcCRB;
        pGrsm:
        unset($data["\x77\x6b\x5f\x69\144"]);
        goto Q_PeG;
        rXzAk:
        goto itOzk;
        goto smowL;
        Q_PeG:
        $g7FTs = $this->wechatKeywordModel->add($data, true);
        goto G8oPD;
        ljzE0:
        $oCRJj = 200;
        goto jqHup;
        smowL: YOxWf:
        goto wPfIV;
        NYDeX:
        $oCRJj = 250;
        goto rXzAk;
        pfg2E:
        $data["\x77\153\x5f\x64\145\x73\x63"] = s("\x77\153\137\144\145\163\x63");
        goto Q2ayJ;
        nhBro:
    }

    public function remove()
    {
        goto KXoNo;
        om5jt:
        $msg = __("\146\x61\x69\154\x75\x72\145");
        goto eT6R0;
        tiXxt: Y0Ks1:
        goto YY7IF;
        Ght7h: S2vbl:
        goto szRGQ;
        szRGQ:
        $msg = __("\xe4\270\215\345\205\201\xe8\xae\270\xe5\210\240\xe9\231\xa4\xe7\xb3\xbb\xe7\xbb\237\345\206\x85\347\xbd\256\xe8\xae\260\xe5\275\225");
        goto NddOO;
        LNWOs: yYHzp:
        goto L82ix;
        SmGXX:
        $oCRJj = 200;
        goto lcRXR;
        KXoNo:
        $Nr2h3 = s("\x77\153\137\x69\x64");
        goto ZOWTk;
        NddOO:
        $oCRJj = 250;
        goto uLIWX;
        uLIWX: Wu1fW:
        goto y1Usf;
        XpdbD: IswxH:
        goto Q90il;
        WRdYG:
        $R4l4N = $this->wechatKeywordModel->get($bSyTP);
        goto G6KOG;
        ATnNA:
        $CCdqa = false;
        goto lC90K;
        Km9yp:
        foreach ($R4l4N as $DMW1Y) {
            goto mniBz;
            mniBz:
            if (!$DMW1Y["\x77\x6b\x5f\151\x73\137\142\165\151\x6c\x64\x69\x6e"]) {
                goto f_c1J;
            }
            goto E981e;
            UgPMy: FZYAW:
            goto lBpiO;
            H8wMT:
            goto ZXzsK;
            goto HKUzy;
            E981e:
            $CCdqa = false;
            goto H8wMT;
            HKUzy: f_c1J:
            goto UgPMy;
            lBpiO:
        }
        goto OsOEd;
        deZtc:
        if ($CCdqa !== false) {
            goto IswxH;
        }
        goto om5jt;
        lC90K:
        goto SqmYy;
        goto LNWOs;
        YY7IF:
        $CCdqa = true;
        goto Km9yp;
        OzM5q:
        $msg = __("\146\x61\x69\154\165\x72\x65");
        goto nqtqn;
        OsOEd: ZXzsK:
        goto E1ziW;
        yaAPf:
        goto Wu1fW;
        goto Ght7h;
        JFcMy:
        $this->render("\144\145\146\141\165\x6c\164", $data, $msg, $oCRJj);
        goto YBa20;
        ZOWTk:
        $bSyTP = explode("\54", $Nr2h3);
        goto ic3Qf;
        E1ziW:
        if (!$CCdqa) {
            goto S2vbl;
        }
        goto nHOZM;
        y1Usf: Kjlhs:
        goto osM1y;
        nHOZM:
        if ($R4l4N && $CCdqa) {
            goto yYHzp;
        }
        goto ATnNA;
        lcRXR: WY52K:
        goto yaAPf;
        osM1y:
        $data["\167\x6b\x5f\151\x64"] = $bSyTP;
        goto JFcMy;
        Q90il:
        $msg = __("\x73\x75\143\143\x65\x73\x73");
        goto SmGXX;
        nqtqn:
        $oCRJj = 250;
        goto FpXE6;
        p_Pri: SqmYy:
        goto deZtc;
        eyP9D:
        goto WY52K;
        goto XpdbD;
        ic3Qf:
        $IuxYz = Zero_Perm::getUserId();
        goto WRdYG;
        eT6R0:
        $oCRJj = 250;
        goto eyP9D;
        L82ix:
        $CCdqa = $this->wechatKeywordModel->remove($bSyTP);
        goto p_Pri;
        FpXE6:
        goto Kjlhs;
        goto tiXxt;
        G6KOG:
        if (Zero_Perm::checkDataRights($IuxYz, $R4l4N) || Zero_Api_Controller::getPlantformRole()) {
            goto Y0Ks1;
        }
        goto OzM5q;
        YBa20:
    }

    public function edit()
    {
        goto M8f1g;
        ZRvGa:
        $g7FTs = $data["\x77\x6b\x5f\151\144"];
        goto XPtE6;
        FQgtK:
        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($IuxYz, $R4l4N = $this->wechatKeywordModel->get($g7FTs))) {
            goto hgBLO;
        }
        goto Da4gJ;
        yYE_G:
        $CCdqa = $this->wechatKeywordModel->edit($g7FTs, $data);
        goto AQXUq;
        U0qkr:
        $data["\x77\x6b\x5f\164\x69\164\x6c\x65"] = s("\x77\x6b\x5f\x74\151\164\154\145");
        goto Sf3S3;
        P8C8L:
        $data["\x77\x6b\x5f\160\141\162\145\156\164\x5f\151\x64"] = i("\167\x6b\x5f\160\141\162\145\156\x74\x5f\x69\x64");
        goto agixs;
        nxvcD:
        $data["\x77\x6b\137\x75\162\154"] = s("\167\x6b\x5f\x75\x72\x6c");
        goto s45rI;
        mzQWV:
        $msg = __("\x73\x75\x63\143\145\163\163");
        goto rG3rn;
        AY8pY:
        $oCRJj = 250;
        goto tihMO;
        Fe9KK:
        $data["\167\x6b\x5f\164\x79\160\145\x5f\x69\x64"] = i("\x77\153\137\164\171\x70\145\137\x69\144");
        goto nxvcD;
        V_v74:
        $this->render("\144\x65\146\x61\165\x6c\164", $Hl6eC, $msg, $oCRJj);
        goto XHg4y;
        Sf3S3:
        $data["\167\x6b\x5f\151\x6d\x61\147\x65"] = s("\x77\153\x5f\151\155\x61\147\x65");
        goto dk22o;
        dk22o:
        $data["\x77\153\x5f\x65\x6e\141\x62\x6c\145"] = i("\x77\x6b\137\x65\x6e\141\x62\154\145");
        goto EMg97;
        VMoJ3:
        $msg = __("\x66\x61\x69\x6c\x75\x72\145");
        goto Nv5CW;
        agixs:
        $data["\167\x6b\137\156\x61\155\145"] = s("\x77\153\137\x6e\141\x6d\145");
        goto Fe9KK;
        mMKhd: bccYA:
        goto mzQWV;
        AQXUq:
        if ($CCdqa !== false) {
            goto bccYA;
        }
        goto VMoJ3;
        Da4gJ:
        $msg = __("\x66\141\x69\154\x75\162\145");
        goto AY8pY;
        s45rI:
        $data["\x77\153\137\x64\x65\x73\143"] = s("\x77\x6b\137\x64\145\163\x63");
        goto U0qkr;
        iK3gF: Jxn2U:
        goto V_v74;
        a19Xw:
        $IuxYz = Zero_Perm::getUserId();
        goto FQgtK;
        rG3rn:
        $oCRJj = 200;
        goto lneOR;
        hkMLu:
        goto pcDRa;
        goto mMKhd;
        Caehh: hgBLO:
        goto yYE_G;
        M8f1g:
        $data["\167\x6b\137\x69\x64"] = i("\167\153\x5f\x69\x64");
        goto P8C8L;
        Nv5CW:
        $oCRJj = 250;
        goto hkMLu;
        XPtE6:
        $Hl6eC = $data;
        goto ElVQm;
        tihMO:
        goto Jxn2U;
        goto Caehh;
        EMg97:
        $data["\x77\153\137\x72\145\x6d\x61\x72\153"] = s("\167\x6b\x5f\162\145\x6d\x61\x72\x6b");
        goto ZRvGa;
        ElVQm:
        unset($data["\167\x6b\137\x69\x64"]);
        goto a19Xw;
        lneOR: pcDRa:
        goto iK3gF;
        XHg4y:
    }

    public function enable($cQq9X = false)
    {
        $enable_name = s('enable_name');
        if (!in_array($enable_name, $this->allowEnableField)) {
            $this->render('default', array(), __("该字段不可使用enable方法修改"), 250);
        }

        goto QfBXE;
        X_RCN:
        parent::enable();
        goto g8Ysm;
        FEyCx:
        $g7FTs = s("\x77\153\x5f\x69\144");
        goto yi83r;
        g8Ysm: aU925:
        goto QfJhQ;
        QfBXE:
        $this->model = $this->wechatKeywordModel;
        goto FEyCx;
        yi83r:
        $IuxYz = Zero_Perm::getUserId();
        goto gajUN;
        gajUN:
        if (!(Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($IuxYz, $R4l4N = $this->wechatKeywordModel->get($g7FTs)))) {
            goto aU925;
        }
        goto X_RCN;
        QfJhQ:
    }
}
