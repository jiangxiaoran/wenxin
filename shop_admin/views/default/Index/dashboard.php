<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Document</title>
    <link rel="stylesheet" type="text/css" href="./common.css" />
    <link rel="stylesheet" type="text/css" href="./index.css" />
    <?php if (!defined('ROOT_PATH')){exit('No Permission');} ?>
    <?php 
    echo "<script type='text/javascript' language='javascript' src='shop_admin/static/src/default/js/al_font/iconfont.js'></script>";
    echo "<script type='text/javascript' language='javascript' src='shop_admin/static/src/default/js/echarts.min.js'></script>";
    ?>
    <script src="<?=$this->js('devexpress-web-14.1/js/globalize.min', true)?>"></script>
    <script src="<?=$this->js('devexpress-web-14.1/js/dx.chartjs', true)?>"></script>
  </head>
  <style type="text/css">
    body * {
  box-sizing: border-box;
  }
  body {
    font-family: PingFangSC-Regular, Roboto, Helvetica Neue, Helvetica, Tahoma,
      Arial, PingFang SC-Light, Microsoft YaHei;
  }
  button {
    margin: 0;
    padding: 0;
    border: 1px solid transparent;
    outline: none;
    background-color: transparent;
  }

  button:active {
    opacity: 0.6;
  }
  .current{
    border-bottom: 4px solid #3A85FF;
  }
  .flex-col {
    display: flex;
    flex-direction: column;
  }
  .flex-row {
    display: flex;
    flex-direction: row;
  }
  .page {
  z-index: 1;
  position: relative;
  width: 1158px;
  height: 1698px;
  overflow: hidden;
}

.box1 {
  z-index: 2;
  height: 1698px;
  background-color: #F5F6FA;
  width: 1158px;
  justify-content: flex-start;
  padding-top: 26px;
  align-items: center;
}

.mod1 {
  z-index: auto;
  width: 1116px;
  height: 1639px;
}

.section1 {
  z-index: auto;
  width: 1116px;
  height: 90px;
  justify-content: space-between;
}

.layer1 {
  z-index: 3;
  height: 90px;
  background-color: rgba(255, 255, 255, 1);
  width: 272px;
  justify-content: flex-end;
}

.box2 {
  z-index: auto;
  width: 272px;
  height: 71px;
}

.wrap1 {
  z-index: auto;
  width: 96px;
  height: 20px;
  margin-left: 21px;
  justify-content: space-between;
}

.main1 {
  z-index: 162;
  width: 10px;
  height: 10px;
  border-radius: 50%;
 /* background: url(https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPngc3ded468654290144abc293565957bd3e11ad3da7f6f3cc176aa4530f63fa506) -2px -2px
    no-repeat;*/
  margin-top: 5px;
}

.word1 {
  z-index: 86;
  width: 70px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 14px;
  line-height: 20px;
  text-align: center;
}

.wrap2 {
  z-index: auto;
  width: 211px;
  height: 25px;
  margin: 7px 0 0 47px;
}

.word2 {
  z-index: 93;
  width: 44px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 18px;
  font-family: PingFang-SC-Bold;
  line-height: 25px;
  text-align: left;
}

.txt1 {
  z-index: 155;
  width: 30px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: left;
  margin: 5px 0 0 71px;
}

.icon1 {
  z-index: 166;
  width: 11px;
  height: 7px;
  margin: 9px 0 0 10px;
}

.txt2 {
  z-index: 154;
  width: 35px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 14px;
  line-height: 20px;
  text-align: left;
  margin: 2px 0 0 10px;
}

.wrap3 {
  z-index: 82;
  width: 272px;
  height: 4px;
  background-color: rgba(58, 133, 255, 1);
  align-self: center;
  margin-top: 15px;
}

.layer2 {
  z-index: 79;
  height: 90px;
  background-color: rgba(255, 255, 255, 1);
  width: 272px;
  justify-content: flex-end;
}

.group1 {
  z-index: auto;
  width: 272px;
  height: 71px;
}

.section2 {
  z-index: auto;
  width: 134px;
  height: 20px;
  margin-left: 21px;
  justify-content: space-between;
}

.main2 {
  z-index: 163;
  width: 10px;
  height: 10px;
  border-radius: 50%;
  /*background: url(https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng9240b430dce1915d949da3374c547e66fdc6f07f5e4d5d3a8c6949218db3f189) -2px -2px
    no-repeat;*/
  margin-top: 5px;
}

.word3 {
  z-index: 90;
  width: 108px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 14px;
  line-height: 20px;
  text-align: left;
}

.section3 {
  z-index: auto;
  width: 211px;
  height: 25px;
  margin: 7px 0 0 47px;
}

.word4 {
  z-index: 151;
  width: 70px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 18px;
  font-family: PingFang-SC-Bold;
  line-height: 25px;
  text-align: left;
}

.word5 {
  z-index: 156;
  width: 30px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: left;
  margin: 5px 0 0 45px;
}

.label1 {
  z-index: 167;
  width: 11px;
  height: 7px;
  margin: 9px 0 0 10px;
}

.info1 {
  z-index: 159;
  width: 35px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 14px;
  line-height: 20px;
  text-align: left;
  margin: 2px 0 0 10px;
}

.section4 {
  z-index: 83;
  width: 272px;
  height: 4px;
  background-color: rgba(109, 116, 255, 1);
  align-self: center;
  margin-top: 15px;
}

.layer3 {
  z-index: 80;
  height: 90px;
  background-color: rgba(255, 255, 255, 1);
  width: 272px;
  justify-content: flex-end;
}

.box3 {
  z-index: auto;
  width: 272px;
  height: 71px;
}

.box4 {
  z-index: auto;
  width: 110px;
  height: 20px;
  margin-left: 21px;
  justify-content: space-between;
}

.group2 {
  z-index: 164;
  width: 10px;
  height: 10px;
  border-radius: 50%;
  /*background: url(https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPngaa2498c6b2a9f641a8b1603460ca2fc89fae741316b609831ff75619669d342d) -2px -2px
    no-repeat;*/
  margin-top: 5px;
}

.info2 {
  z-index: 91;
  width: 84px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 14px;
  line-height: 20px;
  text-align: left;
}

.box5 {
  z-index: auto;
  width: 210px;
  height: 25px;
  margin: 7px 0 0 47px;
}

.txt3 {
  z-index: 152;
  width: 22px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 18px;
  font-family: PingFang-SC-Bold;
  line-height: 25px;
  text-align: left;
}

.word6 {
  z-index: 157;
  width: 30px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: left;
  margin: 5px 0 0 92px;
}

.label2 {
  z-index: 168;
  width: 11px;
  height: 7px;
  margin: 9px 0 0 10px;
}

.info3 {
  z-index: 160;
  width: 35px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 14px;
  line-height: 20px;
  text-align: left;
  margin: 2px 0 0 10px;
}

.box6 {
  z-index: 84;
  width: 272px;
  height: 4px;
  background-color: rgba(71, 215, 223, 1);
  align-self: center;
  margin-top: 15px;
}

.layer4 {
  z-index: 81;
  height: 90px;
  background-color: rgba(255, 255, 255, 1);
  width: 272px;
  justify-content: flex-end;
}

.bd1 {
  z-index: auto;
  width: 272px;
  height: 71px;
}

.layer5 {
  z-index: auto;
  width: 162px;
  height: 20px;
  margin-left: 21px;
  justify-content: space-between;
}

.outer1 {
  z-index: 165;
  width: 10px;
  height: 10px;
  border-radius: 50%;

  margin-top: 5px;
}

.word7 {
  z-index: 92;
  width: 136px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 14px;
  line-height: 20px;
  text-align: left;
}

.layer6 {
  z-index: auto;
  width: 210px;
  height: 25px;
  margin: 7px 0 0 47px;
}

.word8 {
  z-index: 153;
  width: 59px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 18px;
  font-family: PingFang-SC-Bold;
  line-height: 25px;
  text-align: left;
}

.txt4 {
  z-index: 158;
  width: 30px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: left;
  margin: 5px 0 0 55px;
}

.label3 {
  z-index: 169;
  width: 11px;
  height: 7px;
  margin: 9px 0 0 10px;
}

.info4 {
  z-index: 161;
  width: 35px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 14px;
  line-height: 20px;
  text-align: left;
  margin: 2px 0 0 10px;
}

.layer7 {
  z-index: 85;
  width: 272px;
  height: 4px;
  background-color: rgba(255, 173, 96, 1);
  align-self: center;
  margin-top: 15px;
}

.section5 {
  z-index: auto;
  width: 1116px;
  height: 121px;
  margin-top: 24px;
  justify-content: space-between;
}

.block1 {
  z-index: 4;
  height: 121px;
  background-color: rgba(255, 255, 255, 1);
  width: 363px;
  justify-content: center;
  align-items: flex-start;
  padding-left: 40px;
}

.outer2 {
  z-index: auto;
  width: 188px;
  height: 60px;
  justify-content: space-between;
}

.pic1 {
  z-index: 170;
  width: 58px;
  height: 58px;
  margin-top: 2px;
}

.block2 {
  z-index: auto;
  width: 92px;
  height: 60px;
}

.info5 {
  z-index: 87;
  width: 80px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 14px;
  line-height: 20px;
  text-align: left;
  align-self: flex-start;
}

.txt5 {
  z-index: 94;
  width: 92px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 18px;
  font-family: PingFang-SC-Bold;
  line-height: 25px;
  text-align: left;
  align-self: center;
  margin-top: 15px;
}

.block3 {
  z-index: 75;
  height: 121px;
  background-color: rgba(255, 255, 255, 1);
  width: 364px;
  justify-content: center;
  align-items: flex-start;
  padding-left: 48px;
}

.main3 {
  z-index: auto;
  width: 176px;
  height: 60px;
  justify-content: space-between;
}

.img1 {
  z-index: 198;
  width: 58px;
  height: 58px;
  margin-top: 2px;
}

.box7 {
  z-index: auto;
  width: 80px;
  height: 60px;
}

.info6 {
  z-index: 88;
  width: 80px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 14px;
  line-height: 20px;
  text-align: left;
  align-self: center;
}

.txt6 {
  z-index: 149;
  width: 54px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 18px;
  font-family: PingFang-SC-Bold;
  line-height: 25px;
  text-align: left;
  align-self: flex-start;
  margin-top: 15px;
}

.block4 {
  z-index: 77;
  height: 121px;
  background-color: rgba(255, 255, 255, 1);
  width: 363px;
  justify-content: center;
  align-items: flex-start;
  padding-left: 46px;
}

.section6 {
  z-index: auto;
  width: 176px;
  height: 60px;
  justify-content: space-between;
}

.pic2 {
  z-index: 214;
  width: 58px;
  height: 58px;
  margin-top: 2px;
}

.layer8 {
  z-index: auto;
  width: 80px;
  height: 60px;
}

.txt7 {
  z-index: 89;
  width: 80px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 14px;
  line-height: 20px;
  text-align: left;
  align-self: center;
}

.word9 {
  z-index: 150;
  width: 65px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 18px;
  font-family: PingFang-SC-Bold;
  line-height: 25px;
  text-align: left;
  align-self: flex-start;
  margin-top: 15px;
}

.section7 {
  z-index: auto;
  width: 1116px;
  height: 121px;
  margin-top: 24px;
  justify-content: space-between;
}

.bd2 {
  z-index: 5;
  height: 121px;
  background-color: rgba(255, 241, 223, 1);
  width: 363px;
  position: relative;
}

.layer9 {
  z-index: auto;
  width: 24px;
  height: 17px;
  margin: 19px 0 0 40px;
}

.word10 {
  z-index: 258;
  width: 24px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 12px;
  font-family: PingFang-SC-Bold;
  line-height: 17px;
  text-align: left;
}

.layer10 {
  z-index: auto;
  width: 124px;
  height: 42px;
  justify-content: space-between;
  margin: 18px 0 0 40px;
}

.icon2 {
  z-index: 245;
  width: 42px;
  height: 42px;
}

.word11 {
  z-index: 257;
  width: 64px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 16px;
  font-family: PingFang-SC-Bold;
  line-height: 22px;
  text-align: left;
  margin-top: 10px;
}

.layer11 {
  z-index: 255;
  height: 12px;
  border-radius: 6px;
  border: 1px solid rgba(252, 78, 72, 1);
  background-color: rgba(252, 78, 72, 1);
  width: 16px;
  justify-content: center;
  align-items: center;
  position: absolute;
  left: 68px;
  top: 52px;
}

.txt8 {
  z-index: 256;
  width: 6px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(255, 255, 255, 1);
  font-size: 10px;
  line-height: 6px;
  text-align: left;
}

.bd3 {
  z-index: 76;
  height: 121px;
  background-color: rgba(243, 240, 254, 1);
  width: 364px;
}

.section8 {
  z-index: auto;
  width: 24px;
  height: 17px;
  margin: 20px 0 0 29px;
}

.word12 {
  z-index: 276;
  width: 24px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 12px;
  font-family: PingFang-SC-Bold;
  line-height: 17px;
  text-align: left;
}

.section9 {
  z-index: auto;
  width: 305px;
  height: 43px;
  margin: 16px 0 0 29px;
}

.label4 {
  z-index: 259;
  width: 42px;
  height: 42px;
  margin-top: 1px;
}

.info7 {
  z-index: 274;
  width: 64px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 16px;
  font-family: PingFang-SC-Bold;
  line-height: 22px;
  text-align: left;
  margin: 11px 0 0 18px;
}

.section10 {
  z-index: 268;
  height: 42px;
  border-radius: 50%;
  /*background: url(https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng81bae50673b15e6224fb9722c90378d26c7079099642679e448bca50468f024e)
    100% no-repeat;*/
  margin-left: 57px;
  width: 42px;
  justify-content: center;
  align-items: center;
}

.layer12 {
  z-index: 269;
  width: 22px;
  height: 24px;
  /*background: url(https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng208f2307392ba9f7a18996b5337333274aed6b203e7306db83b2b4efebb54945)
    0px -1px no-repeat;*/
}

.info8 {
  z-index: 275;
  width: 64px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 16px;
  font-family: PingFang-SC-Bold;
  line-height: 22px;
  text-align: left;
  margin: 10px 0 0 18px;
}

.bd4 {
  z-index: 78;
  height: 121px;
  background-color: rgba(230, 245, 255, 1);
  width: 363px;
}

.layer13 {
  z-index: auto;
  width: 48px;
  height: 17px;
  margin: 20px 0 0 30px;
}

.txt9 {
  z-index: 299;
  width: 48px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 12px;
  font-family: PingFang-SC-Bold;
  line-height: 17px;
  text-align: left;
}

.layer14 {
  z-index: auto;
  width: 304px;
  height: 42px;
  margin: 16px 0 0 30px;
}

.layer15 {
  z-index: 278;
  height: 42px;
  border-radius: 50%;
  /*background: url(https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng8c6964e10416727bb01057a0fecafae2e529acabc38f547ee36a6320b82bb981)
    100% no-repeat;*/
  width: 42px;
  justify-content: center;
  align-items: center;
}

.label5 {
  z-index: 279;
  width: 22px;
  height: 19px;
}

.word13 {
  z-index: 297;
  width: 64px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 16px;
  font-family: PingFang-SC-Bold;
  line-height: 22px;
  text-align: left;
  margin: 11px 0 0 22px;
}

.layer16 {
  z-index: 287;
  height: 42px;
  border-radius: 50%;
  /*background: url(https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng8c6964e10416727bb01057a0fecafae2e529acabc38f547ee36a6320b82bb981)
    100% no-repeat;*/
  margin-left: 52px;
  width: 42px;
  justify-content: center;
  align-items: flex-end;
  padding-right: 8px;
}

.icon3 {
  z-index: 288;
  width: 22px;
  height: 23px;
}

.word14 {
  z-index: 298;
  width: 64px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 16px;
  font-family: PingFang-SC-Bold;
  line-height: 22px;
  text-align: left;
  margin: 11px 0 0 18px;
}

.section11 {
  z-index: auto;
  width: 1116px;
  height: 121px;
  margin-top: 21px;
  justify-content: space-between;
}

.section12 {
  z-index: 7;
  height: 121px;
  background-color: rgba(255, 255, 255, 1);
  width: 272px;
  justify-content: center;
  align-items: flex-end;
  padding-right: 35px;
}

.box8 {
  z-index: auto;
  width: 189px;
  height: 85px;
}

.group3 {
  z-index: auto;
  width: 40px;
  height: 76px;
  margin-top: 8px;
}

.label6 {
  z-index: 300;
  width: 31px;
  height: 28px;
  align-self: center;
}

.txt10 {
  z-index: 18;
  width: 40px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: center;
  align-self: center;
  margin-top: 10px;
}

.info9 {
  z-index: 26;
  width: 31px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 16px;
  font-family: DINAlternate-Bold;
  line-height: 19px;
  text-align: center;
  align-self: center;
  margin-top: 5px;
}

.group4 {
  z-index: 34;
  width: 1px;
  height: 85px;
  /**/
  margin-left: 48px;
}

.group5 {
  z-index: auto;
  width: 70px;
  height: 76px;
  margin: 8px 0 0 30px;
}

.label7 {
  z-index: 302;
  width: 29px;
  height: 28px;
  align-self: center;
}

.word15 {
  z-index: 22;
  width: 70px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: center;
  align-self: center;
  margin-top: 10px;
}

.word16 {
  z-index: 30;
  width: 24px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 16px;
  font-family: DINAlternate-Bold;
  line-height: 19px;
  text-align: center;
  align-self: center;
  margin-top: 5px;
}

.section13 {
  z-index: 6;
  height: 121px;
  background-color: rgba(255, 255, 255, 1);
  width: 272px;
  justify-content: center;
  align-items: flex-end;
  padding-right: 45px;
}

.outer3 {
  z-index: auto;
  width: 179px;
  height: 85px;
}

.main4 {
  z-index: auto;
  width: 40px;
  height: 76px;
  margin-top: 8px;
}

.icon4 {
  z-index: 10;
  width: 20px;
  height: 28px;
  align-self: center;
}

.info10 {
  z-index: 17;
  width: 40px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: center;
  align-self: center;
  margin-top: 10px;
}

.info11 {
  z-index: 25;
  width: 31px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 16px;
  font-family: DINAlternate-Bold;
  line-height: 19px;
  text-align: center;
  align-self: center;
  margin-top: 5px;
}

.main5 {
  z-index: 33;
  width: 1px;
  height: 85px;
  /**/
  margin-left: 48px;
}

.main6 {
  z-index: auto;
  width: 50px;
  height: 76px;
  margin: 8px 0 0 40px;
}

.icon5 {
  z-index: 37;
  width: 20px;
  height: 28px;
  align-self: center;
}

.info12 {
  z-index: 21;
  width: 50px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: center;
  align-self: center;
  margin-top: 10px;
}

.info13 {
  z-index: 29;
  width: 24px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 16px;
  font-family: DINAlternate-Bold;
  line-height: 19px;
  text-align: center;
  align-self: center;
  margin-top: 5px;
}

.section14 {
  z-index: 8;
  height: 121px;
  background-color: rgba(255, 255, 255, 1);
  width: 272px;
  justify-content: center;
  align-items: flex-end;
  padding-right: 39px;
}

.layer17 {
  z-index: auto;
  width: 189px;
  height: 85px;
}

.mod2 {
  z-index: auto;
  width: 50px;
  height: 75px;
  margin-top: 9px;
}

.icon6 {
  z-index: 43;
  width: 25px;
  height: 26px;
  align-self: center;
}

.word17 {
  z-index: 19;
  width: 50px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: center;
  align-self: center;
  margin-top: 11px;
}

.word18 {
  z-index: 27;
  width: 31px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 16px;
  font-family: DINAlternate-Bold;
  line-height: 19px;
  text-align: center;
  align-self: center;
  margin-top: 5px;
}

.mod3 {
  z-index: 35;
  width: 1px;
  height: 85px;
 /* */
  margin-left: 42px;
}

.mod4 {
  z-index: auto;
  width: 60px;
  height: 75px;
  margin: 9px 0 0 36px;
}

.icon7 {
  z-index: 47;
  width: 24px;
  height: 26px;
  align-self: center;
}

.txt11 {
  z-index: 23;
  width: 60px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: center;
  align-self: center;
  margin-top: 11px;
}

.info14 {
  z-index: 31;
  width: 24px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 16px;
  font-family: DINAlternate-Bold;
  line-height: 19px;
  text-align: center;
  align-self: center;
  margin-top: 5px;
}

.section15 {
  z-index: 9;
  height: 121px;
  background-color: rgba(255, 255, 255, 1);
  width: 272px;
  justify-content: center;
  align-items: flex-end;
  padding-right: 39px;
}

.bd5 {
  z-index: auto;
  width: 190px;
  height: 85px;
  justify-content: space-between;
}

.mod5 {
  z-index: auto;
  width: 50px;
  height: 74px;
  margin-top: 10px;
}

.icon8 {
  z-index: 52;
  width: 25px;
  height: 26px;
  align-self: center;
}

.info15 {
  z-index: 20;
  width: 50px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: center;
  align-self: center;
  margin-top: 10px;
}

.info16 {
  z-index: 28;
  width: 31px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 16px;
  font-family: DINAlternate-Bold;
  line-height: 19px;
  text-align: center;
  align-self: center;
  margin-top: 5px;
}

.mod6 {
  z-index: 36;
  width: 1px;
  height: 85px;
  
}

.mod7 {
  z-index: auto;
  width: 60px;
  height: 75px;
  margin-top: 9px;
}

.icon9 {
  z-index: 57;
  width: 23px;
  height: 27px;
  align-self: center;
}

.word19 {
  z-index: 24;
  width: 60px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: center;
  align-self: center;
  margin-top: 10px;
}

.word20 {
  z-index: 32;
  width: 24px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 16px;
  font-family: DINAlternate-Bold;
  line-height: 19px;
  text-align: center;
  align-self: center;
  margin-top: 5px;
}

.section16 {
  z-index: 63;
  height: 405px;
  background-color: rgba(255, 255, 255, 1);
  align-self: center;
  margin-top: 22px;
  width: 1116px;
  justify-content: flex-end;
  padding-bottom: 14px;
  align-items: center;
}

.bd6 {
  z-index: auto;
  width: 1053px;
  height: 374px;
}

.box9 {
  z-index: auto;
  width: 1052px;
  height: 30px;
  margin-left: 1px;
}

.word21 {
  z-index: 95;
  width: 72px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 18px;
  font-family: PingFang-SC-Bold;
  line-height: 25px;
  text-align: left;
  margin-top: 3px;
}

.word22 {
  z-index: 96;
  width: 72px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 18px;
  line-height: 25px;
  text-align: left;
  margin: 3px 0 0 42px;
}

.word23 {
  z-index: 97;
  width: 72px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 18px;
  line-height: 25px;
  text-align: left;
  margin: 3px 0 0 42px;
}

.word24 {
  z-index: 99;
  width: 28px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 14px;
  line-height: 20px;
  text-align: left;
  margin: 5px 0 0 370px;
}

.txt12 {
  z-index: 100;
  width: 28px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 14px;
  line-height: 20px;
  text-align: left;
  margin: 5px 0 0 29px;
}

.word25 {
  z-index: 101;
  width: 28px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 14px;
  line-height: 20px;
  text-align: left;
  margin: 5px 0 0 29px;
}

.layer18 {
  z-index: 102;
  height: 30px;
  border: 0.5px solid rgba(199, 199, 199, 1);
  background-color: rgba(255, 255, 255, 1);
  margin-left: 29px;
  width: 211px;
  justify-content: center;
  align-items: flex-end;
  padding-right: 7px;
}

.bd7 {
  z-index: auto;
  width: 194px;
  height: 20px;
  justify-content: space-between;
}

.txt13 {
  z-index: 103;
  width: 167px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 14px;
  line-height: 20px;
  text-align: left;
}

.icon10 {
  z-index: 104;
  width: 16px;
  height: 16px;
  margin-top: 2px;
}

.box10 {
  z-index: 225;
  width: 38px;
  height: 4px;
  border-radius: 2px;
  background-color: rgba(58, 133, 255, 1);
  align-self: flex-start;
  margin: 5px 0 0 18px;
}

.box11 {
  z-index: 226;
  height: 313px;

  align-self: center;
  margin-top: 22px;
  width: 1052px;
  position: relative;
}

.box12 {
  z-index: auto;
  width: 225px;
  height: 21px;
  justify-content: space-between;
  margin: 27px 0 0 18px;
}

.info17 {
  z-index: 308;
  width: 72px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(152, 152, 152, 1);
  font-size: 12px;
  line-height: 17px;
  text-align: left;
}

.word26 {
  z-index: 307;
  width: 84px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(152, 152, 152, 1);
  font-size: 12px;
  line-height: 17px;
  text-align: left;
  margin-top: 4px;
}

.box13 {
  z-index: auto;
  width: 483px;
  height: 161px;
  justify-content: space-between;
  margin: 41px 0 0 18px;
}

.info18 {
  z-index: 309;
  width: 72px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(152, 152, 152, 1);
  font-size: 12px;
  line-height: 17px;
  text-align: left;
  margin-top: 33px;
}

.main7 {
  z-index: 227;
  width: 1px;
  height: 161px;

}

.box14 {
  z-index: 232;
  position: absolute;
  left: 199px;
  top: 89px;
  width: 844px;
  height: 1px;

}

.box15 {
  z-index: 242;
  height: 51px;
  border-radius: 3px;
  background-color: rgba(0, 0, 0, 0.8);
  width: 72px;
  justify-content: flex-end;
  align-items: flex-start;
  position: absolute;
  left: 523px;
  top: 116px;
  padding: 0 0 10px 13px;
}

.mod8 {
  z-index: 243;
  width: 8px;
  height: 8px;
  background-color: rgba(80, 123, 253, 1);
  border-radius: 50%;
}

.infoBox1 {
  z-index: 244;
  position: absolute;
  left: 13px;
  top: 6px;
  width: 42px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(255, 255, 255, 1);
  font-size: 14px;
  line-height: 20px;
  text-align: left;
}

.box16 {
  z-index: 236;
  position: absolute;
  left: 288px;
  top: 122px;
  width: 5px;
  height: 5px;
  background-color: rgba(80, 123, 253, 1);
  border-radius: 50%;
}

.box17 {
  z-index: 233;
  height: 76px;

  width: 847px;
  position: absolute;
  left: 200px;
  top: 125px;
}

.section17 {
  z-index: auto;
  width: 5px;
  height: 5px;
  margin: 59px 0 0 157px;
}

.layer19 {
  z-index: 237;
  width: 5px;
  height: 5px;
  background-color: rgba(80, 123, 253, 1);
  border-radius: 50%;
}

.section18 {
  z-index: auto;
  width: 261px;
  height: 8px;
  justify-content: space-between;
  margin: -54px 0 0 297px;
}

.group6 {
  z-index: 234;
  width: 8px;
  height: 8px;
  background-color: rgba(80, 123, 253, 1);
  border-radius: 50%;
}

.group7 {
  z-index: 239;
  width: 5px;
  height: 5px;
  background-color: rgba(80, 123, 253, 1);
  border-radius: 50%;
  margin-top: 2px;
}

.section19 {
  z-index: auto;
  width: 5px;
  height: 5px;
  margin: -16px 0 0 791px;
}

.group8 {
  z-index: 241;
  width: 5px;
  height: 5px;
  background-color: rgba(80, 123, 253, 1);
  border-radius: 50%;
}

.box18 {
  z-index: 230;
  position: absolute;
  left: 199px;
  top: 129px;
  width: 844px;
  height: 1px;

}

.box19 {
  z-index: 235;
  position: absolute;
  left: 196px;
  top: 167px;
  width: 5px;
  height: 5px;
  background-color: rgba(80, 123, 253, 1);
  border-radius: 50%;
}

.box20 {
  z-index: 231;
  position: absolute;
  left: 199px;
  top: 169px;
  width: 844px;
  height: 1px;

}

.box21 {
  z-index: 240;
  position: absolute;
  left: 877px;
  top: 197px;
  width: 5px;
  height: 5px;
  background-color: rgba(80, 123, 253, 1);
  border-radius: 50%;
}

.box22 {
  z-index: 238;
  position: absolute;
  left: 605px;
  top: 197px;
  width: 5px;
  height: 5px;
  background-color: rgba(80, 123, 253, 1);
  border-radius: 50%;
}

.box23 {
  z-index: 229;
  position: absolute;
  left: 199px;
  top: 209px;
  width: 844px;
  height: 1px;

}

.box24 {
  z-index: 228;
  position: absolute;
  left: 199px;
  top: 249px;
  width: 846px;
  height: 1px;

}

.section20 {
  z-index: auto;
  width: 1116px;
  height: 272px;
  margin-top: 21px;
  justify-content: space-between;
}

.section21 {
  z-index: 64;
  height: 272px;
  background-color: rgba(255, 255, 255, 1);
  width: 550px;
  justify-content: flex-end;
  align-items: flex-start;
  padding: 0 0 12px 15px;
}

.section22 {
  z-index: auto;
  width: 516px;
  height: 244px;
}

.layer20 {
  z-index: auto;
  width: 516px;
  height: 30px;
}

.word27 {
  z-index: 65;
  width: 98px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 14px;
  font-family: PingFang-SC-Bold;
  line-height: 20px;
  text-align: left;
  margin-top: 5px;
}

.word28 {
  z-index: 133;
  width: 28px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 14px;
  line-height: 20px;
  text-align: left;
  margin: 5px 0 0 36px;
}

.word29 {
  z-index: 134;
  width: 28px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 14px;
  line-height: 20px;
  text-align: left;
  margin: 5px 0 0 29px;
}

.txt14 {
  z-index: 135;
  width: 28px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 14px;
  line-height: 20px;
  text-align: left;
  margin: 5px 0 0 29px;
}

.bd8 {
  z-index: 136;
  height: 30px;
  border: 0.5px solid rgba(199, 199, 199, 1);
  background-color: rgba(255, 255, 255, 1);
  margin-left: 29px;
  width: 211px;
  justify-content: center;
  align-items: flex-end;
  padding-right: 7px;
}

.layer21 {
  z-index: auto;
  width: 194px;
  height: 20px;
  justify-content: space-between;
}

.txt15 {
  z-index: 137;
  width: 167px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 14px;
  line-height: 20px;
  text-align: left;
}

.label8 {
  z-index: 138;
  width: 16px;
  height: 16px;
  margin-top: 2px;
}

.layer22 {
  z-index: auto;
  width: 253px;
  height: 14px;
  margin: 26px 0 0 136px;
}

.layer23 {
  z-index: 70;
  width: 21px;
  height: 10px;
  border-radius: 2px;
  background-color: rgba(67, 128, 230, 1);
  margin-top: 2px;
}

.info19 {
  z-index: 68;
  width: 80px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: left;
  margin-left: 5px;
}

.layer24 {
  z-index: 71;
  width: 21px;
  height: 10px;
  border-radius: 2px;
  background-color: rgba(255, 173, 96, 1);
  margin: 2px 0 0 41px;
}

.word30 {
  z-index: 69;
  width: 80px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: left;
  margin-left: 5px;
}

.layer25 {
  z-index: 66;
  height: 156px;

  align-self: center;
  margin-top: 18px;
  width: 515px;
  justify-content: flex-start;
  align-items: flex-end;
  position: relative;
  padding: 37px 5px 0 0;
}

.main8 {
  z-index: 361;
  height: 66px;

  width: 474px;
}

.outer4 {
  z-index: auto;
  width: 3px;
  height: 3px;
  margin: 10px 0 0 89px;
}

.group9 {
  z-index: 363;
  width: 3px;
  height: 3px;
  background-color: rgba(255, 173, 96, 1);
  border-radius: 50%;
}

.outer5 {
  z-index: auto;
  width: 3px;
  height: 3px;
  margin: 50px 0 0 379px;
}

.section23 {
  z-index: 372;
  width: 3px;
  height: 3px;
  background-color: rgba(255, 173, 96, 1);
  border-radius: 50%;
}

.main9 {
  z-index: 362;
  position: absolute;
  left: 34px;
  top: 94px;
  width: 3px;
  height: 3px;
  background-color: rgba(255, 173, 96, 1);
  border-radius: 50%;
}

.main10 {
  z-index: 364;
  position: absolute;
  left: 226px;
  top: 99px;
  width: 5px;
  height: 5px;
  background-color: rgba(255, 173, 96, 1);
  border-radius: 50%;
}

.main11 {
  z-index: 366;
  height: 52px;
  border-radius: 3px;
  background-color: rgba(0, 0, 0, 0.92);
  width: 113px;
  justify-content: center;
  align-items: flex-end;
  padding-right: 45px;
  position: absolute;
  left: 243px;
  top: 36px;
}

.layer26 {
  z-index: auto;
  width: 8px;
  height: 29px;
}

.bd9 {
  z-index: 367;
  width: 8px;
  height: 8px;
  background-color: rgba(80, 123, 253, 1);
  border-radius: 50%;
  align-self: center;
}

.bd10 {
  z-index: 368;
  width: 8px;
  height: 8px;
  background-color: rgba(255, 173, 96, 1);
  border-radius: 50%;
  align-self: center;
  margin-top: 13px;
}

.txt16 {
  z-index: 369;
  position: absolute;
  left: 11px;
  top: 6px;
  width: 90px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(255, 255, 255, 1);
  font-size: 14px;
  line-height: 20px;
  text-align: left;
}

.info20 {
  z-index: 370;
  position: absolute;
  left: 11px;
  top: 26px;
  width: 90px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(255, 255, 255, 1);
  font-size: 14px;
  line-height: 20px;
  text-align: left;
}

.main12 {
  z-index: 371;
  position: absolute;
  left: 365px;
  top: 35px;
  width: 3px;
  height: 3px;
  background-color: rgba(255, 173, 96, 1);
  border-radius: 50%;
}

.section24 {
  z-index: 72;
  height: 272px;
  background-color: rgba(255, 255, 255, 1);
  width: 550px;
  justify-content: flex-start;
  align-items: flex-end;
  padding: 16px 17px 0 0;
}

.bd11 {
  z-index: auto;
  width: 506px;
  height: 220px;
}

.group10 {
  z-index: auto;
  width: 506px;
  height: 30px;
  justify-content: space-between;
}

.word31 {
  z-index: 73;
  width: 98px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 14px;
  font-family: PingFang-SC-Bold;
  line-height: 20px;
  text-align: left;
  margin-top: 5px;
}

.word32 {
  z-index: 116;
  width: 28px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 14px;
  line-height: 20px;
  text-align: left;
  margin-top: 5px;
}

.word33 {
  z-index: 117;
  width: 28px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 14px;
  line-height: 20px;
  text-align: left;
  margin-top: 5px;
}

.txt17 {
  z-index: 118;
  width: 28px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 14px;
  line-height: 20px;
  text-align: left;
  margin-top: 5px;
}

.bd12 {
  z-index: 119;
  height: 30px;
  border: 0.5px solid rgba(199, 199, 199, 1);
  background-color: rgba(255, 255, 255, 1);
  width: 211px;
  justify-content: center;
  align-items: flex-end;
  padding-right: 7px;
}

.section25 {
  z-index: auto;
  width: 194px;
  height: 20px;
  justify-content: space-between;
}

.info21 {
  z-index: 120;
  width: 167px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 14px;
  line-height: 20px;
  text-align: left;
}

.label9 {
  z-index: 121;
  width: 16px;
  height: 16px;
  margin-top: 2px;
}

.img2 {
  z-index: 74;
  width: 461px;
  height: 164px;
  align-self: flex-start;
  margin: 26px 0 0 21px;
}

.section26 {
  z-index: 310;
  height: 376px;
  background-color: rgba(255, 255, 255, 1);
  align-self: center;
  margin-top: 21px;
  width: 1116px;
}

.outer6 {
  z-index: auto;
  width: 1069px;
  height: 30px;
  margin: 22px 0 0 15px;
}

.word34 {
  z-index: 328;
  width: 42px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 14px;
  font-family: PingFang-SC-Bold;
  line-height: 20px;
  text-align: left;
}

.word35 {
  z-index: 312;
  width: 28px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 14px;
  line-height: 20px;
  text-align: left;
  margin: 5px 0 0 645px;
}

.txt18 {
  z-index: 313;
  width: 28px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 14px;
  line-height: 20px;
  text-align: left;
  margin: 5px 0 0 29px;
}

.info22 {
  z-index: 314;
  width: 28px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 14px;
  line-height: 20px;
  text-align: left;
  margin: 5px 0 0 29px;
}

.section27 {
  z-index: 315;
  height: 30px;
  border: 0.5px solid rgba(199, 199, 199, 1);
  background-color: rgba(255, 255, 255, 1);
  margin-left: 29px;
  width: 211px;
  justify-content: center;
  align-items: flex-end;
  padding-right: 7px;
}

.outer7 {
  z-index: auto;
  width: 194px;
  height: 20px;
  justify-content: space-between;
}

.word36 {
  z-index: 316;
  width: 167px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 14px;
  line-height: 20px;
  text-align: left;
}

.label10 {
  z-index: 317;
  width: 16px;
  height: 16px;
  margin-top: 2px;
}

.outer8 {
  z-index: auto;
  width: 624px;
  height: 249px;
  margin: 35px 0 0 269px;
}

.box25 {
  z-index: 330;
  height: 249px;

  width: 273px;
  justify-content: center;
  align-items: center;
}

.bd13 {
  z-index: auto;
  width: 84px;
  height: 48px;
}

.word37 {
  z-index: 332;
  width: 48px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(153, 153, 153, 1);
  font-size: 16px;
  line-height: 22px;
  text-align: left;
  align-self: center;
}

.word38 {
  z-index: 331;
  width: 84px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 16px;
  font-family: PingFang-SC-Bold;
  line-height: 22px;
  text-align: left;
  align-self: center;
  margin-top: 4px;
}

.box26 {
  z-index: auto;
  width: 8px;
  height: 224px;
  margin: 15px 0 0 165px;
}

.box27 {
  z-index: 354;
  width: 8px;
  height: 8px;
  border-radius: 4px;
  background-color: rgba(24, 144, 255, 1);
  align-self: center;
}

.box28 {
  z-index: 355;
  width: 8px;
  height: 8px;
  border-radius: 4px;
  background-color: rgba(255, 169, 58, 1);
  align-self: center;
  margin-top: 28px;
}

.box29 {
  z-index: 356;
  width: 8px;
  height: 8px;
  border-radius: 4px;
  background-color: rgba(85, 204, 117, 1);
  align-self: center;
  margin-top: 28px;
}

.box30 {
  z-index: 357;
  width: 8px;
  height: 8px;
  border-radius: 4px;
  background-color: rgba(20, 194, 194, 1);
  align-self: center;
  margin-top: 28px;
}

.box31 {
  z-index: 358;
  width: 8px;
  height: 8px;
  border-radius: 4px;
  background-color: rgba(187, 139, 255, 1);
  align-self: center;
  margin-top: 28px;
}

.box32 {
  z-index: 359;
  width: 8px;
  height: 8px;
  border-radius: 4px;
  background-color: rgba(91, 110, 150, 1);
  align-self: center;
  margin-top: 28px;
}

.box33 {
  z-index: 360;
  width: 8px;
  height: 8px;
  border-radius: 4px;
  background-color: rgba(67, 128, 230, 1);
  align-self: center;
  margin-top: 28px;
}

.box34 {
  z-index: auto;
  width: 40px;
  height: 230px;
  margin: 11px 0 0 6px;
}

.txt19 {
  z-index: 334;
  width: 40px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: left;
  align-self: center;
}

.word39 {
  z-index: 348;
  width: 20px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: left;
  align-self: flex-start;
  margin-top: 22px;
}

.txt20 {
  z-index: 349;
  width: 40px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: left;
  align-self: center;
  margin-top: 22px;
}

.txt21 {
  z-index: 350;
  width: 40px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: left;
  align-self: center;
  margin-top: 22px;
}

.word40 {
  z-index: 351;
  width: 40px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: left;
  align-self: center;
  margin-top: 22px;
}

.info23 {
  z-index: 352;
  width: 20px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: left;
  align-self: flex-start;
  margin-top: 22px;
}

.word41 {
  z-index: 353;
  width: 40px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: left;
  align-self: center;
  margin-top: 22px;
}

.box35 {
  z-index: auto;
  width: 89px;
  height: 230px;
  margin: 11px 0 0 43px;
}

.word42 {
  z-index: 335;
  width: 89px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(153, 153, 153, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: left;
  align-self: center;
}

.main13 {
  z-index: auto;
  width: 87px;
  height: 14px;
  margin-top: 22px;
  justify-content: space-between;
}

.txt22 {
  z-index: 336;
  width: 28px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(153, 153, 153, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: left;
}

.txt23 {
  z-index: 337;
  width: 18px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(153, 153, 153, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: right;
}

.main14 {
  z-index: auto;
  width: 87px;
  height: 14px;
  margin-top: 22px;
  justify-content: space-between;
}

.info24 {
  z-index: 343;
  width: 28px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(153, 153, 153, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: left;
}

.info25 {
  z-index: 338;
  width: 18px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(153, 153, 153, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: right;
}

.main15 {
  z-index: auto;
  width: 87px;
  height: 14px;
  margin-top: 22px;
  justify-content: space-between;
}

.info26 {
  z-index: 344;
  width: 33px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(153, 153, 153, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: left;
}

.word43 {
  z-index: 339;
  width: 18px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(153, 153, 153, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: right;
}

.main16 {
  z-index: auto;
  width: 87px;
  height: 14px;
  margin-top: 22px;
  justify-content: space-between;
}

.word44 {
  z-index: 345;
  width: 30px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(153, 153, 153, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: left;
}

.word45 {
  z-index: 340;
  width: 18px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(153, 153, 153, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: right;
}

.main17 {
  z-index: auto;
  width: 87px;
  height: 14px;
  margin-top: 22px;
  justify-content: space-between;
}

.txt24 {
  z-index: 346;
  width: 28px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(153, 153, 153, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: left;
}

.info27 {
  z-index: 341;
  width: 18px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(153, 153, 153, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: right;
}

.main18 {
  z-index: auto;
  width: 87px;
  height: 14px;
  margin-top: 22px;
  justify-content: space-between;
}

.word46 {
  z-index: 347;
  width: 26px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(153, 153, 153, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: left;
}

.txt25 {
  z-index: 342;
  width: 18px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(153, 153, 153, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: right;
}
html {
  font-size: 37.5px;
}

.page {
  z-index: 1;
  position: relative;
  width: 30.88rem;
  height: 45.28rem;
  overflow: hidden;
}

.box1 {
  z-index: 2;
  height: 45.28rem;
  background-color: #F5F6FA;
  width: 30.88rem;
  justify-content: flex-start;
  padding-top: 0.694rem;
  align-items: center;
}

.mod1 {
  z-index: auto;
  width: 29.76rem;
  height: 43.707rem;
}

.section1 {
  z-index: auto;
  width: 29.76rem;
  height: 2.4rem;
  justify-content: space-between;
}

.layer1 {
  z-index: 3;
  height: 2.4rem;
  background-color: rgba(255, 255, 255, 1);
  width: 7.254rem;
  justify-content: flex-end;
}

.box2 {
  z-index: auto;
  width: 7.254rem;
  height: 1.894rem;
}

.wrap1 {
  z-index: auto;
  width: 2.56rem;
  height: 0.534rem;
  margin-left: 0.56rem;
  justify-content: space-between;
}

.main1 {
  z-index: 162;
  width: 0.267rem;
  height: 0.267rem;
  border-radius: 50%;

  background-size: 0.374rem 0.374rem;
  margin-top: 0.134rem;
}

.word1 {
  z-index: 86;
  width: 1.867rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.373rem;
  line-height: 0.534rem;
  text-align: center;
}

.wrap2 {
  z-index: auto;
  width: 5.627rem;
  height: 0.667rem;
  margin: 0.187rem 0 0 1.254rem;
}

.word2 {
  z-index: 93;
  width: 1.174rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.48rem;
  font-family: PingFang-SC-Bold;
  line-height: 0.667rem;
  text-align: left;
}

.txt1 {
  z-index: 155;
  width: 0.8rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: left;
  margin: 0.134rem 0 0 1.894rem;
}

.icon1 {
  z-index: 166;
  width: 0.294rem;
  height: 0.187rem;
  margin: 0.24rem 0 0 0.267rem;
}

.txt2 {
  z-index: 154;
  width: 0.934rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.373rem;
  line-height: 0.534rem;
  text-align: left;
  margin: 0.054rem 0 0 0.267rem;
}

.wrap3 {
  z-index: 82;
  width: 7.254rem;
  height: 0.107rem;
  background-color: rgba(58, 133, 255, 1);
  align-self: center;
  margin-top: 0.4rem;
}

.layer2 {
  z-index: 79;
  height: 2.4rem;
  background-color: rgba(255, 255, 255, 1);
  width: 7.254rem;
  justify-content: flex-end;
}

.group1 {
  z-index: auto;
  width: 7.254rem;
  height: 1.894rem;
}

.section2 {
  z-index: auto;
  width: 3.574rem;
  height: 0.534rem;
  margin-left: 0.56rem;
  justify-content: space-between;
}

.main2 {
  z-index: 163;
  width: 0.267rem;
  height: 0.267rem;
  border-radius: 50%;

  background-size: 0.374rem 0.374rem;
  margin-top: 0.134rem;
}

.word3 {
  z-index: 90;
  width: 2.88rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.373rem;
  line-height: 0.534rem;
  text-align: left;
}

.section3 {
  z-index: auto;
  width: 5.627rem;
  height: 0.667rem;
  margin: 0.187rem 0 0 1.254rem;
}

.word4 {
  z-index: 151;
  width: 1.867rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.48rem;
  font-family: PingFang-SC-Bold;
  line-height: 0.667rem;
  text-align: left;
}

.word5 {
  z-index: 156;
  width: 0.8rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: left;
  margin: 0.134rem 0 0 1.2rem;
}

.label1 {
  z-index: 167;
  width: 0.294rem;
  height: 0.187rem;
  margin: 0.24rem 0 0 0.267rem;
}

.info1 {
  z-index: 159;
  width: 0.934rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.373rem;
  line-height: 0.534rem;
  text-align: left;
  margin: 0.054rem 0 0 0.267rem;
}

.section4 {
  z-index: 83;
  width: 7.254rem;
  height: 0.107rem;
  background-color: rgba(109, 116, 255, 1);
  align-self: center;
  margin-top: 0.4rem;
}

.layer3 {
  z-index: 80;
  height: 2.4rem;
  background-color: rgba(255, 255, 255, 1);
  width: 7.254rem;
  justify-content: flex-end;
}

.box3 {
  z-index: auto;
  width: 7.254rem;
  height: 1.894rem;
}

.box4 {
  z-index: auto;
  width: 2.934rem;
  height: 0.534rem;
  margin-left: 0.56rem;
  justify-content: space-between;
}

.group2 {
  z-index: 164;
  width: 0.267rem;
  height: 0.267rem;
  border-radius: 50%;

  background-size: 0.374rem 0.374rem;
  margin-top: 0.134rem;
}

.info2 {
  z-index: 91;
  width: 2.24rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.373rem;
  line-height: 0.534rem;
  text-align: left;
}

.box5 {
  z-index: auto;
  width: 5.6rem;
  height: 0.667rem;
  margin: 0.187rem 0 0 1.254rem;
}

.txt3 {
  z-index: 152;
  width: 0.587rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.48rem;
  font-family: PingFang-SC-Bold;
  line-height: 0.667rem;
  text-align: left;
}

.word6 {
  z-index: 157;
  width: 0.8rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: left;
  margin: 0.134rem 0 0 2.454rem;
}

.label2 {
  z-index: 168;
  width: 0.294rem;
  height: 0.187rem;
  margin: 0.24rem 0 0 0.267rem;
}

.info3 {
  z-index: 160;
  width: 0.934rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.373rem;
  line-height: 0.534rem;
  text-align: left;
  margin: 0.054rem 0 0 0.267rem;
}

.box6 {
  z-index: 84;
  width: 7.254rem;
  height: 0.107rem;
  background-color: rgba(71, 215, 223, 1);
  align-self: center;
  margin-top: 0.4rem;
}

.layer4 {
  z-index: 81;
  height: 2.4rem;
  background-color: rgba(255, 255, 255, 1);
  width: 7.254rem;
  justify-content: flex-end;
}

.bd1 {
  z-index: auto;
  width: 7.254rem;
  height: 1.894rem;
}

.layer5 {
  z-index: auto;
  width: 4.32rem;
  height: 0.534rem;
  margin-left: 0.56rem;
  justify-content: space-between;
}

.outer1 {
  z-index: 165;
  width: 0.267rem;
  height: 0.267rem;
  border-radius: 50%;

  background-size: 0.374rem 0.374rem;
  margin-top: 0.134rem;
}

.word7 {
  z-index: 92;
  width: 3.627rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.373rem;
  line-height: 0.534rem;
  text-align: left;
}

.layer6 {
  z-index: auto;
  width: 5.6rem;
  height: 0.667rem;
  margin: 0.187rem 0 0 1.254rem;
}

.word8 {
  z-index: 153;
  width: 1.574rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.48rem;
  font-family: PingFang-SC-Bold;
  line-height: 0.667rem;
  text-align: left;
}

.txt4 {
  z-index: 158;
  width: 0.8rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: left;
  margin: 0.134rem 0 0 1.467rem;
}

.label3 {
  z-index: 169;
  width: 0.294rem;
  height: 0.187rem;
  margin: 0.24rem 0 0 0.267rem;
}

.info4 {
  z-index: 161;
  width: 0.934rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.373rem;
  line-height: 0.534rem;
  text-align: left;
  margin: 0.054rem 0 0 0.267rem;
}

.layer7 {
  z-index: 85;
  width: 7.254rem;
  height: 0.107rem;
  background-color: rgba(255, 173, 96, 1);
  align-self: center;
  margin-top: 0.4rem;
}

.section5 {
  z-index: auto;
  width: 29.76rem;
  height: 3.227rem;
  margin-top: 0.64rem;
  justify-content: space-between;
}

.block1 {
  z-index: 4;
  height: 3.227rem;
  background-color: rgba(255, 255, 255, 1);
  width: 9.68rem;
  justify-content: center;
  align-items: flex-start;
  padding-left: 1.067rem;
}

.outer2 {
  z-index: auto;
  width: 5.014rem;
  height: 1.6rem;
  justify-content: space-between;
}

.pic1 {
  z-index: 170;
  width: 1.547rem;
  height: 1.547rem;
  margin-top: 0.054rem;
}

.block2 {
  z-index: auto;
  width: 2.454rem;
  height: 1.6rem;
}

.info5 {
  z-index: 87;
  width: 2.134rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.373rem;
  line-height: 0.534rem;
  text-align: left;
  align-self: flex-start;
}

.txt5 {
  z-index: 94;
  width: 2.454rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.48rem;
  font-family: PingFang-SC-Bold;
  line-height: 0.667rem;
  text-align: left;
  align-self: center;
  margin-top: 0.4rem;
}

.block3 {
  z-index: 75;
  height: 3.227rem;
  background-color: rgba(255, 255, 255, 1);
  width: 9.707rem;
  justify-content: center;
  align-items: flex-start;
  padding-left: 1.28rem;
}

.main3 {
  z-index: auto;
  width: 4.694rem;
  height: 1.6rem;
  justify-content: space-between;
}

.img1 {
  z-index: 198;
  width: 1.547rem;
  height: 1.547rem;
  margin-top: 0.054rem;
}

.box7 {
  z-index: auto;
  width: 2.134rem;
  height: 1.6rem;
}

.info6 {
  z-index: 88;
  width: 2.134rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.373rem;
  line-height: 0.534rem;
  text-align: left;
  align-self: center;
}

.txt6 {
  z-index: 149;
  width: 1.44rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.48rem;
  font-family: PingFang-SC-Bold;
  line-height: 0.667rem;
  text-align: left;
  align-self: flex-start;
  margin-top: 0.4rem;
}

.block4 {
  z-index: 77;
  height: 3.227rem;
  background-color: rgba(255, 255, 255, 1);
  width: 9.68rem;
  justify-content: center;
  align-items: flex-start;
  padding-left: 1.227rem;
}

.section6 {
  z-index: auto;
  width: 4.694rem;
  height: 1.6rem;
  justify-content: space-between;
}

.pic2 {
  z-index: 214;
  width: 1.547rem;
  height: 1.547rem;
  margin-top: 0.054rem;
}

.layer8 {
  z-index: auto;
  width: 2.134rem;
  height: 1.6rem;
}

.txt7 {
  z-index: 89;
  width: 2.134rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.373rem;
  line-height: 0.534rem;
  text-align: left;
  align-self: center;
}

.word9 {
  z-index: 150;
  width: 1.734rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.48rem;
  font-family: PingFang-SC-Bold;
  line-height: 0.667rem;
  text-align: left;
  align-self: flex-start;
  margin-top: 0.4rem;
}

.section7 {
  z-index: auto;
  width: 29.76rem;
  height: 3.227rem;
  margin-top: 0.64rem;
  justify-content: space-between;
}

.bd2 {
  z-index: 5;
  height: 3.227rem;
  background-color: rgba(255, 241, 223, 1);
  width: 9.68rem;
  position: relative;
}

.layer9 {
  z-index: auto;
  width: 0.64rem;
  height: 0.454rem;
  margin: 0.507rem 0 0 1.067rem;
}

.word10 {
  z-index: 258;
  width: 0.64rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.32rem;
  font-family: PingFang-SC-Bold;
  line-height: 0.454rem;
  text-align: left;
}

.layer10 {
  z-index: auto;
  width: 3.307rem;
  height: 1.12rem;
  justify-content: space-between;
  margin: 0.48rem 0 0 1.067rem;
}

.icon2 {
  z-index: 245;
  width: 1.12rem;
  height: 1.12rem;
}

.word11 {
  z-index: 257;
  width: 1.707rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.426rem;
  font-family: PingFang-SC-Bold;
  line-height: 0.587rem;
  text-align: left;
  margin-top: 0.267rem;
}

.layer11 {
  z-index: 255;
  height: 0.32rem;
  border-radius: 6px;
  border: 1px solid rgba(252, 78, 72, 1);
  background-color: rgba(252, 78, 72, 1);
  width: 0.427rem;
  justify-content: center;
  align-items: center;
  position: absolute;
  left: 1.814rem;
  top: 1.387rem;
}

.txt8 {
  z-index: 256;
  width: 0.16rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(255, 255, 255, 1);
  font-size: 0.266rem;
  line-height: 0.16rem;
  text-align: left;
}

.bd3 {
  z-index: 76;
  height: 3.227rem;
  background-color: rgba(243, 240, 254, 1);
  width: 9.707rem;
}

.section8 {
  z-index: auto;
  width: 0.64rem;
  height: 0.454rem;
  margin: 0.534rem 0 0 0.774rem;
}

.word12 {
  z-index: 276;
  width: 0.64rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.32rem;
  font-family: PingFang-SC-Bold;
  line-height: 0.454rem;
  text-align: left;
}

.section9 {
  z-index: auto;
  width: 8.134rem;
  height: 1.147rem;
  margin: 0.427rem 0 0 0.774rem;
}

.label4 {
  z-index: 259;
  width: 1.12rem;
  height: 1.12rem;
  margin-top: 0.027rem;
}

.info7 {
  z-index: 274;
  width: 1.707rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.426rem;
  font-family: PingFang-SC-Bold;
  line-height: 0.587rem;
  text-align: left;
  margin: 0.294rem 0 0 0.48rem;
}

.section10 {
  z-index: 268;
  height: 1.12rem;
  border-radius: 50%;

  margin-left: 1.52rem;
  width: 1.12rem;
  justify-content: center;
  align-items: center;
}

.layer12 {
  z-index: 269;
  width: 0.587rem;
  height: 0.64rem;

  background-size: 0.614rem 0.667rem;
}

.info8 {
  z-index: 275;
  width: 1.707rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.426rem;
  font-family: PingFang-SC-Bold;
  line-height: 0.587rem;
  text-align: left;
  margin: 0.267rem 0 0 0.48rem;
}

.bd4 {
  z-index: 78;
  height: 3.227rem;
  background-color: rgba(230, 245, 255, 1);
  width: 9.68rem;
}

.layer13 {
  z-index: auto;
  width: 1.28rem;
  height: 0.454rem;
  margin: 0.534rem 0 0 0.8rem;
}

.txt9 {
  z-index: 299;
  width: 1.28rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.32rem;
  font-family: PingFang-SC-Bold;
  line-height: 0.454rem;
  text-align: left;
}

.layer14 {
  z-index: auto;
  width: 8.107rem;
  height: 1.12rem;
  margin: 0.427rem 0 0 0.8rem;
}

.layer15 {
  z-index: 278;
  height: 1.12rem;
  border-radius: 50%;

  width: 1.12rem;
  justify-content: center;
  align-items: center;
}

.label5 {
  z-index: 279;
  width: 0.587rem;
  height: 0.507rem;
}

.word13 {
  z-index: 297;
  width: 1.707rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.426rem;
  font-family: PingFang-SC-Bold;
  line-height: 0.587rem;
  text-align: left;
  margin: 0.294rem 0 0 0.587rem;
}

.layer16 {
  z-index: 287;
  height: 1.12rem;
  border-radius: 50%;

  margin-left: 1.387rem;
  width: 1.12rem;
  justify-content: center;
  align-items: flex-end;
  padding-right: 0.214rem;
}

.icon3 {
  z-index: 288;
  width: 0.587rem;
  height: 0.614rem;
}

.word14 {
  z-index: 298;
  width: 1.707rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.426rem;
  font-family: PingFang-SC-Bold;
  line-height: 0.587rem;
  text-align: left;
  margin: 0.294rem 0 0 0.48rem;
}

.section11 {
  z-index: auto;
  width: 29.76rem;
  height: 3.227rem;
  margin-top: 0.56rem;
  justify-content: space-between;
}

.section12 {
  z-index: 7;
  height: 3.227rem;
  background-color: rgba(255, 255, 255, 1);
  width: 7.254rem;
  justify-content: center;
  align-items: flex-end;
  padding-right: 0.934rem;
}

.box8 {
  z-index: auto;
  width: 5.04rem;
  height: 2.267rem;
}

.group3 {
  z-index: auto;
  width: 1.067rem;
  height: 2.027rem;
  margin-top: 0.214rem;
}

.label6 {
  z-index: 300;
  width: 0.827rem;
  height: 0.747rem;
  align-self: center;
}

.txt10 {
  z-index: 18;
  width: 1.067rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: center;
  align-self: center;
  margin-top: 0.267rem;
}

.info9 {
  z-index: 26;
  width: 0.827rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.426rem;
  font-family: DINAlternate-Bold;
  line-height: 0.507rem;
  text-align: center;
  align-self: center;
  margin-top: 0.134rem;
}

.group4 {
  z-index: 34;
  width: 0.027rem;
  height: 2.267rem;
  
  margin-left: 1.28rem;
}

.group5 {
  z-index: auto;
  width: 1.867rem;
  height: 2.027rem;
  margin: 0.214rem 0 0 0.8rem;
}

.label7 {
  z-index: 302;
  width: 0.774rem;
  height: 0.747rem;
  align-self: center;
}

.word15 {
  z-index: 22;
  width: 1.867rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: center;
  align-self: center;
  margin-top: 0.267rem;
}

.word16 {
  z-index: 30;
  width: 0.64rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.426rem;
  font-family: DINAlternate-Bold;
  line-height: 0.507rem;
  text-align: center;
  align-self: center;
  margin-top: 0.134rem;
}

.section13 {
  z-index: 6;
  height: 3.227rem;
  background-color: rgba(255, 255, 255, 1);
  width: 7.254rem;
  justify-content: center;
  align-items: flex-end;
  padding-right: 1.2rem;
}

.outer3 {
  z-index: auto;
  width: 4.774rem;
  height: 2.267rem;
}

.main4 {
  z-index: auto;
  width: 1.067rem;
  height: 2.027rem;
  margin-top: 0.214rem;
}

.icon4 {
  z-index: 10;
  width: 0.534rem;
  height: 0.747rem;
  align-self: center;
}

.info10 {
  z-index: 17;
  width: 1.067rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: center;
  align-self: center;
  margin-top: 0.267rem;
}

.info11 {
  z-index: 25;
  width: 0.827rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.426rem;
  font-family: DINAlternate-Bold;
  line-height: 0.507rem;
  text-align: center;
  align-self: center;
  margin-top: 0.134rem;
}

.main5 {
  z-index: 33;
  width: 0.027rem;
  height: 2.267rem;
  
  margin-left: 1.28rem;
}

.main6 {
  z-index: auto;
  width: 1.334rem;
  height: 2.027rem;
  margin: 0.214rem 0 0 1.067rem;
}

.icon5 {
  z-index: 37;
  width: 0.534rem;
  height: 0.747rem;
  align-self: center;
}

.info12 {
  z-index: 21;
  width: 1.334rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: center;
  align-self: center;
  margin-top: 0.267rem;
}

.info13 {
  z-index: 29;
  width: 0.64rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.426rem;
  font-family: DINAlternate-Bold;
  line-height: 0.507rem;
  text-align: center;
  align-self: center;
  margin-top: 0.134rem;
}

.section14 {
  z-index: 8;
  height: 3.227rem;
  background-color: rgba(255, 255, 255, 1);
  width: 7.254rem;
  justify-content: center;
  align-items: flex-end;
  padding-right: 1.04rem;
}

.layer17 {
  z-index: auto;
  width: 5.04rem;
  height: 2.267rem;
}

.mod2 {
  z-index: auto;
  width: 1.334rem;
  height: 2rem;
  margin-top: 0.24rem;
}

.icon6 {
  z-index: 43;
  width: 0.667rem;
  height: 0.694rem;
  align-self: center;
}

.word17 {
  z-index: 19;
  width: 1.334rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: center;
  align-self: center;
  margin-top: 0.294rem;
}

.word18 {
  z-index: 27;
  width: 0.827rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.426rem;
  font-family: DINAlternate-Bold;
  line-height: 0.507rem;
  text-align: center;
  align-self: center;
  margin-top: 0.134rem;
}

.mod3 {
  z-index: 35;
  width: 0.027rem;
  height: 2.267rem;
  
  margin-left: 1.12rem;
}

.mod4 {
  z-index: auto;
  width: 1.6rem;
  height: 2rem;
  margin: 0.24rem 0 0 0.96rem;
}

.icon7 {
  z-index: 47;
  width: 0.64rem;
  height: 0.694rem;
  align-self: center;
}

.txt11 {
  z-index: 23;
  width: 1.6rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: center;
  align-self: center;
  margin-top: 0.294rem;
}

.info14 {
  z-index: 31;
  width: 0.64rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.426rem;
  font-family: DINAlternate-Bold;
  line-height: 0.507rem;
  text-align: center;
  align-self: center;
  margin-top: 0.134rem;
}

.section15 {
  z-index: 9;
  height: 3.227rem;
  background-color: rgba(255, 255, 255, 1);
  width: 7.254rem;
  justify-content: center;
  align-items: flex-end;
  padding-right: 1.04rem;
}

.bd5 {
  z-index: auto;
  width: 5.067rem;
  height: 2.267rem;
  justify-content: space-between;
}

.mod5 {
  z-index: auto;
  width: 1.334rem;
  height: 1.974rem;
  margin-top: 0.267rem;
}

.icon8 {
  z-index: 52;
  width: 0.667rem;
  height: 0.694rem;
  align-self: center;
}

.info15 {
  z-index: 20;
  width: 1.334rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: center;
  align-self: center;
  margin-top: 0.267rem;
}

.info16 {
  z-index: 28;
  width: 0.827rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.426rem;
  font-family: DINAlternate-Bold;
  line-height: 0.507rem;
  text-align: center;
  align-self: center;
  margin-top: 0.134rem;
}

.mod6 {
  z-index: 36;
  width: 0.027rem;
  height: 2.267rem;
  
}

.mod7 {
  z-index: auto;
  width: 1.6rem;
  height: 2rem;
  margin-top: 0.24rem;
}

.icon9 {
  z-index: 57;
  width: 0.614rem;
  height: 0.72rem;
  align-self: center;
}

.word19 {
  z-index: 24;
  width: 1.6rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: center;
  align-self: center;
  margin-top: 0.267rem;
}

.word20 {
  z-index: 32;
  width: 0.64rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.426rem;
  font-family: DINAlternate-Bold;
  line-height: 0.507rem;
  text-align: center;
  align-self: center;
  margin-top: 0.134rem;
}

.section16 {
  z-index: 63;
  height: 10.8rem;
  background-color: rgba(255, 255, 255, 1);
  align-self: center;
  margin-top: 0.587rem;
  width: 29.76rem;
  justify-content: flex-end;
  padding-bottom: 0.374rem;
  align-items: center;
}

.bd6 {
  z-index: auto;
  width: 28.08rem;
  height: 9.974rem;
}

.box9 {
  z-index: auto;
  width: 28.054rem;
  height: 0.8rem;
  margin-left: 0.027rem;
}

.word21 {
  z-index: 95;
  width: 1.92rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.48rem;
  font-family: PingFang-SC-Bold;
  line-height: 0.667rem;
  text-align: left;
  margin-top: 0.08rem;
}

.word22 {
  z-index: 96;
  width: 1.92rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.48rem;
  line-height: 0.667rem;
  text-align: left;
  margin: 0.08rem 0 0 1.12rem;
}

.word23 {
  z-index: 97;
  width: 1.92rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.48rem;
  line-height: 0.667rem;
  text-align: left;
  margin: 0.08rem 0 0 1.12rem;
}

.word24 {
  z-index: 99;
  width: 0.747rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.373rem;
  line-height: 0.534rem;
  text-align: left;
  margin: 0.134rem 0 0 9.867rem;
}

.txt12 {
  z-index: 100;
  width: 0.747rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.373rem;
  line-height: 0.534rem;
  text-align: left;
  margin: 0.134rem 0 0 0.774rem;
}

.word25 {
  z-index: 101;
  width: 0.747rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.373rem;
  line-height: 0.534rem;
  text-align: left;
  margin: 0.134rem 0 0 0.774rem;
}

.layer18 {
  z-index: 102;
  height: 0.8rem;
  border: 0.5px solid rgba(199, 199, 199, 1);
  background-color: rgba(255, 255, 255, 1);
  margin-left: 0.774rem;
  width: 5.627rem;
  justify-content: center;
  align-items: flex-end;
  padding-right: 0.187rem;
}

.bd7 {
  z-index: auto;
  width: 5.174rem;
  height: 0.534rem;
  justify-content: space-between;
}

.txt13 {
  z-index: 103;
  width: 4.454rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.373rem;
  line-height: 0.534rem;
  text-align: left;
}

.icon10 {
  z-index: 104;
  width: 0.427rem;
  height: 0.427rem;
  margin-top: 0.054rem;
}

.box10 {
  z-index: 225;
  width: 1.014rem;
  height: 0.107rem;
  border-radius: 2px;
  background-color: rgba(58, 133, 255, 1);
  align-self: flex-start;
  margin: 0.134rem 0 0 0.48rem;
}

.box11 {
  z-index: 226;
  height: 8.347rem;

  align-self: center;
  margin-top: 0.587rem;
  width: 28.054rem;
  position: relative;
}

.box12 {
  z-index: auto;
  width: 6rem;
  height: 0.56rem;
  justify-content: space-between;
  margin: 0.72rem 0 0 0.48rem;
}

.info17 {
  z-index: 308;
  width: 1.92rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(152, 152, 152, 1);
  font-size: 0.32rem;
  line-height: 0.454rem;
  text-align: left;
}

.word26 {
  z-index: 307;
  width: 2.24rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(152, 152, 152, 1);
  font-size: 0.32rem;
  line-height: 0.454rem;
  text-align: left;
  margin-top: 0.107rem;
}

.box13 {
  z-index: auto;
  width: 12.88rem;
  height: 4.294rem;
  justify-content: space-between;
  margin: 1.094rem 0 0 0.48rem;
}

.info18 {
  z-index: 309;
  width: 1.92rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(152, 152, 152, 1);
  font-size: 0.32rem;
  line-height: 0.454rem;
  text-align: left;
  margin-top: 0.88rem;
}

.main7 {
  z-index: 227;
  width: 0.027rem;
  height: 4.294rem;

}

.box14 {
  z-index: 232;
  position: absolute;
  left: 5.307rem;
  top: 2.374rem;
  width: 22.507rem;
  height: 0.027rem;

}

.box15 {
  z-index: 242;
  height: 1.36rem;
  border-radius: 3px;
  background-color: rgba(0, 0, 0, 0.8);
  width: 1.92rem;
  justify-content: flex-end;
  align-items: flex-start;
  position: absolute;
  left: 13.947rem;
  top: 3.094rem;
  padding: 0 0 0.267rem 0.347rem;
}

.mod8 {
  z-index: 243;
  width: 0.214rem;
  height: 0.214rem;
  background-color: rgba(80, 123, 253, 1);
  border-radius: 50%;
}

.infoBox1 {
  z-index: 244;
  position: absolute;
  left: 0.347rem;
  top: 0.16rem;
  width: 1.12rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(255, 255, 255, 1);
  font-size: 0.373rem;
  line-height: 0.534rem;
  text-align: left;
}

.box16 {
  z-index: 236;
  position: absolute;
  left: 7.68rem;
  top: 3.254rem;
  width: 0.134rem;
  height: 0.134rem;
  background-color: rgba(80, 123, 253, 1);
  border-radius: 50%;
}

.box17 {
  z-index: 233;
  height: 2.027rem;

  background-size: 22.587rem 2.054rem;
  width: 22.587rem;
  position: absolute;
  left: 5.334rem;
  top: 3.334rem;
}

.section17 {
  z-index: auto;
  width: 0.134rem;
  height: 0.134rem;
  margin: 1.574rem 0 0 4.187rem;
}

.layer19 {
  z-index: 237;
  width: 0.134rem;
  height: 0.134rem;
  background-color: rgba(80, 123, 253, 1);
  border-radius: 50%;
}

.section18 {
  z-index: auto;
  width: 6.96rem;
  height: 0.214rem;
  justify-content: space-between;
  margin: -1.44rem 0 0 7.92rem;
}

.group6 {
  z-index: 234;
  width: 0.214rem;
  height: 0.214rem;
  background-color: rgba(80, 123, 253, 1);
  border-radius: 50%;
}

.group7 {
  z-index: 239;
  width: 0.134rem;
  height: 0.134rem;
  background-color: rgba(80, 123, 253, 1);
  border-radius: 50%;
  margin-top: 0.054rem;
}

.section19 {
  z-index: auto;
  width: 0.134rem;
  height: 0.134rem;
  margin: -0.427rem 0 0 21.094rem;
}

.group8 {
  z-index: 241;
  width: 0.134rem;
  height: 0.134rem;
  background-color: rgba(80, 123, 253, 1);
  border-radius: 50%;
}

.box18 {
  z-index: 230;
  position: absolute;
  left: 5.307rem;
  top: 3.44rem;
  width: 22.507rem;
  height: 0.027rem;

}

.box19 {
  z-index: 235;
  position: absolute;
  left: 5.227rem;
  top: 4.454rem;
  width: 0.134rem;
  height: 0.134rem;
  background-color: rgba(80, 123, 253, 1);
  border-radius: 50%;
}

.box20 {
  z-index: 231;
  position: absolute;
  left: 5.307rem;
  top: 4.507rem;
  width: 22.507rem;
  height: 0.027rem;

}

.box21 {
  z-index: 240;
  position: absolute;
  left: 23.387rem;
  top: 5.254rem;
  width: 0.134rem;
  height: 0.134rem;
  background-color: rgba(80, 123, 253, 1);
  border-radius: 50%;
}

.box22 {
  z-index: 238;
  position: absolute;
  left: 16.134rem;
  top: 5.254rem;
  width: 0.134rem;
  height: 0.134rem;
  background-color: rgba(80, 123, 253, 1);
  border-radius: 50%;
}

.box23 {
  z-index: 229;
  position: absolute;
  left: 5.307rem;
  top: 5.574rem;
  width: 22.507rem;
  height: 0.027rem;

}

.box24 {
  z-index: 228;
  position: absolute;
  left: 5.307rem;
  top: 6.64rem;
  width: 22.56rem;
  height: 0.027rem;

}

.section20 {
  z-index: auto;
  width: 29.76rem;
  height: 7.254rem;
  margin-top: 0.56rem;
  justify-content: space-between;
}

.section21 {
  z-index: 64;
  height: 7.254rem;
  background-color: rgba(255, 255, 255, 1);
  width: 14.667rem;
  justify-content: flex-end;
  align-items: flex-start;
  padding: 0 0 0.32rem 0.4rem;
}

.section22 {
  z-index: auto;
  width: 13.76rem;
  height: 6.507rem;
}

.layer20 {
  z-index: auto;
  width: 13.76rem;
  height: 0.8rem;
}

.word27 {
  z-index: 65;
  width: 2.614rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.373rem;
  font-family: PingFang-SC-Bold;
  line-height: 0.534rem;
  text-align: left;
  margin-top: 0.134rem;
}

.word28 {
  z-index: 133;
  width: 0.747rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.373rem;
  line-height: 0.534rem;
  text-align: left;
  margin: 0.134rem 0 0 0.96rem;
}

.word29 {
  z-index: 134;
  width: 0.747rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.373rem;
  line-height: 0.534rem;
  text-align: left;
  margin: 0.134rem 0 0 0.774rem;
}

.txt14 {
  z-index: 135;
  width: 0.747rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.373rem;
  line-height: 0.534rem;
  text-align: left;
  margin: 0.134rem 0 0 0.774rem;
}

.bd8 {
  z-index: 136;
  height: 0.8rem;
  border: 0.5px solid rgba(199, 199, 199, 1);
  background-color: rgba(255, 255, 255, 1);
  margin-left: 0.774rem;
  width: 5.627rem;
  justify-content: center;
  align-items: flex-end;
  padding-right: 0.187rem;
}

.layer21 {
  z-index: auto;
  width: 5.174rem;
  height: 0.534rem;
  justify-content: space-between;
}

.txt15 {
  z-index: 137;
  width: 4.454rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.373rem;
  line-height: 0.534rem;
  text-align: left;
}

.label8 {
  z-index: 138;
  width: 0.427rem;
  height: 0.427rem;
  margin-top: 0.054rem;
}

.layer22 {
  z-index: auto;
  width: 6.747rem;
  height: 0.374rem;
  margin: 0.694rem 0 0 3.627rem;
}

.layer23 {
  z-index: 70;
  width: 0.56rem;
  height: 0.267rem;
  border-radius: 2px;
  background-color: rgba(67, 128, 230, 1);
  margin-top: 0.054rem;
}

.info19 {
  z-index: 68;
  width: 2.134rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: left;
  margin-left: 0.134rem;
}

.layer24 {
  z-index: 71;
  width: 0.56rem;
  height: 0.267rem;
  border-radius: 2px;
  background-color: rgba(255, 173, 96, 1);
  margin: 0.054rem 0 0 1.094rem;
}

.word30 {
  z-index: 69;
  width: 2.134rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: left;
  margin-left: 0.134rem;
}

.layer25 {
  z-index: 66;
  height: 4.16rem;

  align-self: center;
  margin-top: 0.48rem;
  width: 13.734rem;
  justify-content: flex-start;
  align-items: flex-end;
  position: relative;
  padding: 0.987rem 0.134rem 0 0;
}

.main8 {
  z-index: 361;
  height: 1.76rem;

  background-size: 12.64rem 1.787rem;
  width: 12.64rem;
}

.outer4 {
  z-index: auto;
  width: 0.08rem;
  height: 0.08rem;
  margin: 0.267rem 0 0 2.374rem;
}

.group9 {
  z-index: 363;
  width: 0.08rem;
  height: 0.08rem;
  background-color: rgba(255, 173, 96, 1);
  border-radius: 50%;
}

.outer5 {
  z-index: auto;
  width: 0.08rem;
  height: 0.08rem;
  margin: 1.334rem 0 0 10.107rem;
}

.section23 {
  z-index: 372;
  width: 0.08rem;
  height: 0.08rem;
  background-color: rgba(255, 173, 96, 1);
  border-radius: 50%;
}

.main9 {
  z-index: 362;
  position: absolute;
  left: 0.907rem;
  top: 2.507rem;
  width: 0.08rem;
  height: 0.08rem;
  background-color: rgba(255, 173, 96, 1);
  border-radius: 50%;
}

.main10 {
  z-index: 364;
  position: absolute;
  left: 6.027rem;
  top: 2.64rem;
  width: 0.134rem;
  height: 0.134rem;
  background-color: rgba(255, 173, 96, 1);
  border-radius: 50%;
}

.main11 {
  z-index: 366;
  height: 1.387rem;
  border-radius: 3px;
  background-color: rgba(0, 0, 0, 0.92);
  width: 3.014rem;
  justify-content: center;
  align-items: flex-end;
  padding-right: 1.2rem;
  position: absolute;
  left: 6.48rem;
  top: 0.96rem;
}

.layer26 {
  z-index: auto;
  width: 0.214rem;
  height: 0.774rem;
}

.bd9 {
  z-index: 367;
  width: 0.214rem;
  height: 0.214rem;
  background-color: rgba(80, 123, 253, 1);
  border-radius: 50%;
  align-self: center;
}

.bd10 {
  z-index: 368;
  width: 0.214rem;
  height: 0.214rem;
  background-color: rgba(255, 173, 96, 1);
  border-radius: 50%;
  align-self: center;
  margin-top: 0.347rem;
}

.txt16 {
  z-index: 369;
  position: absolute;
  left: 0.294rem;
  top: 0.16rem;
  width: 2.4rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(255, 255, 255, 1);
  font-size: 0.373rem;
  line-height: 0.534rem;
  text-align: left;
}

.info20 {
  z-index: 370;
  position: absolute;
  left: 0.294rem;
  top: 0.694rem;
  width: 2.4rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(255, 255, 255, 1);
  font-size: 0.373rem;
  line-height: 0.534rem;
  text-align: left;
}

.main12 {
  z-index: 371;
  position: absolute;
  left: 9.734rem;
  top: 0.934rem;
  width: 0.08rem;
  height: 0.08rem;
  background-color: rgba(255, 173, 96, 1);
  border-radius: 50%;
}

.section24 {
  z-index: 72;
  height: 7.254rem;
  background-color: rgba(255, 255, 255, 1);
  width: 14.667rem;
  justify-content: flex-start;
  align-items: flex-end;
  padding: 0.427rem 0.454rem 0 0;
}

.bd11 {
  z-index: auto;
  width: 13.494rem;
  height: 5.867rem;
}

.group10 {
  z-index: auto;
  width: 13.494rem;
  height: 0.8rem;
  justify-content: space-between;
}

.word31 {
  z-index: 73;
  width: 2.614rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.373rem;
  font-family: PingFang-SC-Bold;
  line-height: 0.534rem;
  text-align: left;
  margin-top: 0.134rem;
}

.word32 {
  z-index: 116;
  width: 0.747rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.373rem;
  line-height: 0.534rem;
  text-align: left;
  margin-top: 0.134rem;
}

.word33 {
  z-index: 117;
  width: 0.747rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.373rem;
  line-height: 0.534rem;
  text-align: left;
  margin-top: 0.134rem;
}

.txt17 {
  z-index: 118;
  width: 0.747rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.373rem;
  line-height: 0.534rem;
  text-align: left;
  margin-top: 0.134rem;
}

.bd12 {
  z-index: 119;
  height: 0.8rem;
  border: 0.5px solid rgba(199, 199, 199, 1);
  background-color: rgba(255, 255, 255, 1);
  width: 5.627rem;
  justify-content: center;
  align-items: flex-end;
  padding-right: 0.187rem;
}

.section25 {
  z-index: auto;
  width: 5.174rem;
  height: 0.534rem;
  justify-content: space-between;
}

.info21 {
  z-index: 120;
  width: 4.454rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.373rem;
  line-height: 0.534rem;
  text-align: left;
}

.label9 {
  z-index: 121;
  width: 0.427rem;
  height: 0.427rem;
  margin-top: 0.054rem;
}

.img2 {
  z-index: 74;
  width: 12.294rem;
  height: 4.374rem;
  align-self: flex-start;
  margin: 0.694rem 0 0 0.56rem;
}

.section26 {
  z-index: 310;
  height: 10.027rem;
  background-color: rgba(255, 255, 255, 1);
  align-self: center;
  margin-top: 0.56rem;
  width: 29.76rem;
}

.outer6 {
  z-index: auto;
  width: 28.507rem;
  height: 0.8rem;
  margin: 0.587rem 0 0 0.4rem;
}

.word34 {
  z-index: 328;
  width: 1.12rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.373rem;
  font-family: PingFang-SC-Bold;
  line-height: 0.534rem;
  text-align: left;
}

.word35 {
  z-index: 312;
  width: 0.747rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.373rem;
  line-height: 0.534rem;
  text-align: left;
  margin: 0.134rem 0 0 17.2rem;
}

.txt18 {
  z-index: 313;
  width: 0.747rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.373rem;
  line-height: 0.534rem;
  text-align: left;
  margin: 0.134rem 0 0 0.774rem;
}

.info22 {
  z-index: 314;
  width: 0.747rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.373rem;
  line-height: 0.534rem;
  text-align: left;
  margin: 0.134rem 0 0 0.774rem;
}

.section27 {
  z-index: 315;
  height: 0.8rem;
  border: 0.5px solid rgba(199, 199, 199, 1);
  background-color: rgba(255, 255, 255, 1);
  margin-left: 0.774rem;
  width: 5.627rem;
  justify-content: center;
  align-items: flex-end;
  padding-right: 0.187rem;
}

.outer7 {
  z-index: auto;
  width: 5.174rem;
  height: 0.534rem;
  justify-content: space-between;
}

.word36 {
  z-index: 316;
  width: 4.454rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.373rem;
  line-height: 0.534rem;
  text-align: left;
}

.label10 {
  z-index: 317;
  width: 0.427rem;
  height: 0.427rem;
  margin-top: 0.054rem;
}

.outer8 {
  z-index: auto;
  width: 16.64rem;
  height: 6.64rem;
  margin: 0.934rem 0 0 7.174rem;
}

.box25 {
  z-index: 330;
  height: 6.64rem;
  background: url(https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng8a61d47c45a9c0f41c479ab878a5010fc756c7f795df4adebf4ce219014c4215)
    100% no-repeat;
  width: 7.28rem;
  justify-content: center;
  align-items: center;
}

.bd13 {
  z-index: auto;
  width: 2.24rem;
  height: 1.28rem;
}

.word37 {
  z-index: 332;
  width: 1.28rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(153, 153, 153, 1);
  font-size: 0.426rem;
  line-height: 0.587rem;
  text-align: left;
  align-self: center;
}

.word38 {
  z-index: 331;
  width: 2.24rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.426rem;
  font-family: PingFang-SC-Bold;
  line-height: 0.587rem;
  text-align: left;
  align-self: center;
  margin-top: 0.107rem;
}

.box26 {
  z-index: auto;
  width: 0.214rem;
  height: 5.974rem;
  margin: 0.4rem 0 0 4.4rem;
}

.box27 {
  z-index: 354;
  width: 0.214rem;
  height: 0.214rem;
  border-radius: 4px;
  background-color: rgba(24, 144, 255, 1);
  align-self: center;
}

.box28 {
  z-index: 355;
  width: 0.214rem;
  height: 0.214rem;
  border-radius: 4px;
  background-color: rgba(255, 169, 58, 1);
  align-self: center;
  margin-top: 0.747rem;
}

.box29 {
  z-index: 356;
  width: 0.214rem;
  height: 0.214rem;
  border-radius: 4px;
  background-color: rgba(85, 204, 117, 1);
  align-self: center;
  margin-top: 0.747rem;
}

.box30 {
  z-index: 357;
  width: 0.214rem;
  height: 0.214rem;
  border-radius: 4px;
  background-color: rgba(20, 194, 194, 1);
  align-self: center;
  margin-top: 0.747rem;
}

.box31 {
  z-index: 358;
  width: 0.214rem;
  height: 0.214rem;
  border-radius: 4px;
  background-color: rgba(187, 139, 255, 1);
  align-self: center;
  margin-top: 0.747rem;
}

.box32 {
  z-index: 359;
  width: 0.214rem;
  height: 0.214rem;
  border-radius: 4px;
  background-color: rgba(91, 110, 150, 1);
  align-self: center;
  margin-top: 0.747rem;
}

.box33 {
  z-index: 360;
  width: 0.214rem;
  height: 0.214rem;
  border-radius: 4px;
  background-color: rgba(67, 128, 230, 1);
  align-self: center;
  margin-top: 0.747rem;
}

.box34 {
  z-index: auto;
  width: 1.067rem;
  height: 6.134rem;
  margin: 0.294rem 0 0 0.16rem;
}

.txt19 {
  z-index: 334;
  width: 1.067rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: left;
  align-self: center;
}

.word39 {
  z-index: 348;
  width: 0.534rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: left;
  align-self: flex-start;
  margin-top: 0.587rem;
}

.txt20 {
  z-index: 349;
  width: 1.067rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: left;
  align-self: center;
  margin-top: 0.587rem;
}

.txt21 {
  z-index: 350;
  width: 1.067rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: left;
  align-self: center;
  margin-top: 0.587rem;
}

.word40 {
  z-index: 351;
  width: 1.067rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: left;
  align-self: center;
  margin-top: 0.587rem;
}

.info23 {
  z-index: 352;
  width: 0.534rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: left;
  align-self: flex-start;
  margin-top: 0.587rem;
}

.word41 {
  z-index: 353;
  width: 1.067rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: left;
  align-self: center;
  margin-top: 0.587rem;
}

.box35 {
  z-index: auto;
  width: 2.374rem;
  height: 6.134rem;
  margin: 0.294rem 0 0 1.147rem;
}

.word42 {
  z-index: 335;
  width: 2.374rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(153, 153, 153, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: left;
  align-self: center;
}

.main13 {
  z-index: auto;
  width: 2.32rem;
  height: 0.374rem;
  margin-top: 0.587rem;
  justify-content: space-between;
}

.txt22 {
  z-index: 336;
  width: 0.747rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(153, 153, 153, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: left;
}

.txt23 {
  z-index: 337;
  width: 0.48rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(153, 153, 153, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: right;
}

.main14 {
  z-index: auto;
  width: 2.32rem;
  height: 0.374rem;
  margin-top: 0.587rem;
  justify-content: space-between;
}

.info24 {
  z-index: 343;
  width: 0.747rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(153, 153, 153, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: left;
}

.info25 {
  z-index: 338;
  width: 0.48rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(153, 153, 153, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: right;
}

.main15 {
  z-index: auto;
  width: 2.32rem;
  height: 0.374rem;
  margin-top: 0.587rem;
  justify-content: space-between;
}

.info26 {
  z-index: 344;
  width: 0.88rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(153, 153, 153, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: left;
}

.word43 {
  z-index: 339;
  width: 0.48rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(153, 153, 153, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: right;
}

.main16 {
  z-index: auto;
  width: 2.32rem;
  height: 0.374rem;
  margin-top: 0.587rem;
  justify-content: space-between;
}

.word44 {
  z-index: 345;
  width: 0.8rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(153, 153, 153, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: left;
}

.word45 {
  z-index: 340;
  width: 0.48rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(153, 153, 153, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: right;
}

.main17 {
  z-index: auto;
  width: 2.32rem;
  height: 0.374rem;
  margin-top: 0.587rem;
  justify-content: space-between;
}

.txt24 {
  z-index: 346;
  width: 0.747rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(153, 153, 153, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: left;
}

.info27 {
  z-index: 341;
  width: 0.48rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(153, 153, 153, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: right;
}

.main18 {
  z-index: auto;
  width: 2.32rem;
  height: 0.374rem;
  margin-top: 0.587rem;
  justify-content: space-between;
}

.word46 {
  z-index: 347;
  width: 0.694rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(153, 153, 153, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: left;
}

.txt25 {
  z-index: 342;
  width: 0.48rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(153, 153, 153, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: right;
}
.page {
  z-index: 1;
  position: relative;
  width: 100vw;
  height: 146.64vw;
  overflow: hidden;
}

.box1 {
  z-index: 2;
  height: 146.64vw;
  background-color: #F5F6FA;
  width: 100vw;
  justify-content: flex-start;
  padding-top: 2.25vw;
  align-items: center;
}

.mod1 {
  z-index: auto;
  width: 96.38vw;
  height: 141.54vw;
}

.section1 {
  z-index: auto;
  width: 96.38vw;
  height: 7.78vw;
  justify-content: space-between;
}

.layer1 {
  z-index: 3;
  height: 7.78vw;
  background-color: rgba(255, 255, 255, 1);
  width: 23.49vw;
  justify-content: flex-end;
}

.box2 {
  z-index: auto;
  width: 23.49vw;
  height: 6.14vw;
}

.wrap1 {
  z-index: auto;
  width: 8.3vw;
  height: 1.73vw;
  margin-left: 1.82vw;
  justify-content: space-between;
}

.main1 {
  z-index: 162;
  width: 0.87vw;
  height: 0.87vw;
  border-radius: 50%;

  background-size: 1.2vw 1.2vw;
  margin-top: 0.44vw;
}

.word1 {
  z-index: 86;
  width: 6.05vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 1.2vw;
  line-height: 1.73vw;
  text-align: center;
}

.wrap2 {
  z-index: auto;
  width: 18.23vw;
  height: 2.16vw;
  margin: 0.6vw 0 0 4.05vw;
}

.word2 {
  z-index: 93;
  width: 3.8vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 1.55vw;
  font-family: PingFang-SC-Bold;
  line-height: 2.16vw;
  text-align: left;
}

.txt1 {
  z-index: 155;
  width: 2.6vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: left;
  margin: 0.43vw 0 0 6.13vw;
}

.icon1 {
  z-index: 166;
  width: 0.95vw;
  height: 0.61vw;
  margin: 0.77vw 0 0 0.86vw;
}

.txt2 {
  z-index: 154;
  width: 3.03vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 1.2vw;
  line-height: 1.73vw;
  text-align: left;
  margin: 0.17vw 0 0 0.86vw;
}

.wrap3 {
  z-index: 82;
  width: 23.49vw;
  height: 0.35vw;
  background-color: rgba(58, 133, 255, 1);
  align-self: center;
  margin-top: 1.3vw;
}

.layer2 {
  z-index: 79;
  height: 7.78vw;
  background-color: rgba(255, 255, 255, 1);
  width: 23.49vw;
  justify-content: flex-end;
}

.group1 {
  z-index: auto;
  width: 23.49vw;
  height: 6.14vw;
}

.section2 {
  z-index: auto;
  width: 11.58vw;
  height: 1.73vw;
  margin-left: 1.82vw;
  justify-content: space-between;
}

.main2 {
  z-index: 163;
  width: 0.87vw;
  height: 0.87vw;
  border-radius: 50%;

  background-size: 1.2vw 1.2vw;
  margin-top: 0.44vw;
}

.word3 {
  z-index: 90;
  width: 9.33vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 1.2vw;
  line-height: 1.73vw;
  text-align: left;
}

.section3 {
  z-index: auto;
  width: 18.23vw;
  height: 2.16vw;
  margin: 0.6vw 0 0 4.05vw;
}

.word4 {
  z-index: 151;
  width: 6.05vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 1.55vw;
  font-family: PingFang-SC-Bold;
  line-height: 2.16vw;
  text-align: left;
}

.word5 {
  z-index: 156;
  width: 2.6vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: left;
  margin: 0.43vw 0 0 3.88vw;
}

.label1 {
  z-index: 167;
  width: 0.95vw;
  height: 0.61vw;
  margin: 0.77vw 0 0 0.86vw;
}

.info1 {
  z-index: 159;
  width: 3.03vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 1.2vw;
  line-height: 1.73vw;
  text-align: left;
  margin: 0.17vw 0 0 0.86vw;
}

.section4 {
  z-index: 83;
  width: 23.49vw;
  height: 0.35vw;
  background-color: rgba(109, 116, 255, 1);
  align-self: center;
  margin-top: 1.3vw;
}

.layer3 {
  z-index: 80;
  height: 7.78vw;
  background-color: rgba(255, 255, 255, 1);
  width: 23.49vw;
  justify-content: flex-end;
}

.box3 {
  z-index: auto;
  width: 23.49vw;
  height: 6.14vw;
}

.box4 {
  z-index: auto;
  width: 9.5vw;
  height: 1.73vw;
  margin-left: 1.82vw;
  justify-content: space-between;
}

.group2 {
  z-index: 164;
  width: 0.87vw;
  height: 0.87vw;
  border-radius: 50%;

  background-size: 1.2vw 1.2vw;
  margin-top: 0.44vw;
}

.info2 {
  z-index: 91;
  width: 7.26vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 1.2vw;
  line-height: 1.73vw;
  text-align: left;
}

.box5 {
  z-index: auto;
  width: 18.14vw;
  height: 2.16vw;
  margin: 0.6vw 0 0 4.05vw;
}

.txt3 {
  z-index: 152;
  width: 1.9vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 1.55vw;
  font-family: PingFang-SC-Bold;
  line-height: 2.16vw;
  text-align: left;
}

.word6 {
  z-index: 157;
  width: 2.6vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: left;
  margin: 0.43vw 0 0 7.94vw;
}

.label2 {
  z-index: 168;
  width: 0.95vw;
  height: 0.61vw;
  margin: 0.77vw 0 0 0.86vw;
}

.info3 {
  z-index: 160;
  width: 3.03vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 1.2vw;
  line-height: 1.73vw;
  text-align: left;
  margin: 0.17vw 0 0 0.86vw;
}

.box6 {
  z-index: 84;
  width: 23.49vw;
  height: 0.35vw;
  background-color: rgba(71, 215, 223, 1);
  align-self: center;
  margin-top: 1.3vw;
}

.layer4 {
  z-index: 81;
  height: 7.78vw;
  background-color: rgba(255, 255, 255, 1);
  width: 23.49vw;
  justify-content: flex-end;
}

.bd1 {
  z-index: auto;
  width: 23.49vw;
  height: 6.14vw;
}

.layer5 {
  z-index: auto;
  width: 13.99vw;
  height: 1.73vw;
  margin-left: 1.82vw;
  justify-content: space-between;
}

.outer1 {
  z-index: 165;
  width: 0.87vw;
  height: 0.87vw;
  border-radius: 50%;

  background-size: 1.2vw 1.2vw;
  margin-top: 0.44vw;
}

.word7 {
  z-index: 92;
  width: 11.75vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 1.2vw;
  line-height: 1.73vw;
  text-align: left;
}

.layer6 {
  z-index: auto;
  width: 18.14vw;
  height: 2.16vw;
  margin: 0.6vw 0 0 4.05vw;
}

.word8 {
  z-index: 153;
  width: 5.1vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 1.55vw;
  font-family: PingFang-SC-Bold;
  line-height: 2.16vw;
  text-align: left;
}

.txt4 {
  z-index: 158;
  width: 2.6vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: left;
  margin: 0.43vw 0 0 4.74vw;
}

.label3 {
  z-index: 169;
  width: 0.95vw;
  height: 0.61vw;
  margin: 0.77vw 0 0 0.86vw;
}

.info4 {
  z-index: 161;
  width: 3.03vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 1.2vw;
  line-height: 1.73vw;
  text-align: left;
  margin: 0.17vw 0 0 0.86vw;
}

.layer7 {
  z-index: 85;
  width: 23.49vw;
  height: 0.35vw;
  background-color: rgba(255, 173, 96, 1);
  align-self: center;
  margin-top: 1.3vw;
}

.section5 {
  z-index: auto;
  width: 96.38vw;
  height: 10.45vw;
  margin-top: 2.08vw;
  justify-content: space-between;
}

.block1 {
  z-index: 4;
  height: 10.45vw;
  background-color: rgba(255, 255, 255, 1);
  width: 31.35vw;
  justify-content: center;
  align-items: flex-start;
  padding-left: 3.46vw;
}

.outer2 {
  z-index: auto;
  width: 16.24vw;
  height: 5.19vw;
  justify-content: space-between;
}

.pic1 {
  z-index: 170;
  width: 5.01vw;
  height: 5.01vw;
  margin-top: 0.18vw;
}

.block2 {
  z-index: auto;
  width: 7.95vw;
  height: 5.19vw;
}

.info5 {
  z-index: 87;
  width: 6.91vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 1.2vw;
  line-height: 1.73vw;
  text-align: left;
  align-self: flex-start;
}

.txt5 {
  z-index: 94;
  width: 7.95vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 1.55vw;
  font-family: PingFang-SC-Bold;
  line-height: 2.16vw;
  text-align: left;
  align-self: center;
  margin-top: 1.3vw;
}

.block3 {
  z-index: 75;
  height: 10.45vw;
  background-color: rgba(255, 255, 255, 1);
  width: 31.44vw;
  justify-content: center;
  align-items: flex-start;
  padding-left: 4.15vw;
}

.main3 {
  z-index: auto;
  width: 15.2vw;
  height: 5.19vw;
  justify-content: space-between;
}

.img1 {
  z-index: 198;
  width: 5.01vw;
  height: 5.01vw;
  margin-top: 0.18vw;
}

.box7 {
  z-index: auto;
  width: 6.91vw;
  height: 5.19vw;
}

.info6 {
  z-index: 88;
  width: 6.91vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 1.2vw;
  line-height: 1.73vw;
  text-align: left;
  align-self: center;
}

.txt6 {
  z-index: 149;
  width: 8.67vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 1.55vw;
  font-family: PingFang-SC-Bold;
  line-height: 2.16vw;
  text-align: left;
  align-self: flex-start;
  margin-top: 1.3vw;
}

.block4 {
  z-index: 77;
  height: 10.45vw;
  background-color: rgba(255, 255, 255, 1);
  width: 31.35vw;
  justify-content: center;
  align-items: flex-start;
  padding-left: 3.98vw;
}

.section6 {
  z-index: auto;
  width: 15.2vw;
  height: 5.19vw;
  justify-content: space-between;
}

.pic2 {
  z-index: 214;
  width: 5.01vw;
  height: 5.01vw;
  margin-top: 0.18vw;
}

.layer8 {
  z-index: auto;
  width: 6.91vw;
  height: 5.19vw;
}

.txt7 {
  z-index: 89;
  width: 6.91vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 1.2vw;
  line-height: 1.73vw;
  text-align: left;
  align-self: center;
}

.word9 {
  z-index: 150;
  width: 8.62vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 1.55vw;
  font-family: PingFang-SC-Bold;
  line-height: 2.16vw;
  text-align: left;
  align-self: flex-start;
  margin-top: 1.3vw;
}

.section7 {
  z-index: auto;
  width: 96.38vw;
  height: 10.45vw;
  margin-top: 2.08vw;
  justify-content: space-between;
}

.bd2 {
  z-index: 5;
  height: 10.45vw;
  background-color: rgba(255, 241, 223, 1);
  width: 31.35vw;
  position: relative;
}

.layer9 {
  z-index: auto;
  width: 2.08vw;
  height: 1.47vw;
  margin: 1.64vw 0 0 3.45vw;
}

.word10 {
  z-index: 258;
  width: 2.08vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 1.03vw;
  font-family: PingFang-SC-Bold;
  line-height: 1.47vw;
  text-align: left;
}

.layer10 {
  z-index: auto;
  width: 10.71vw;
  height: 3.63vw;
  justify-content: space-between;
  margin: 1.55vw 0 0 3.45vw;
}

.icon2 {
  z-index: 245;
  width: 3.63vw;
  height: 3.63vw;
}

.word11 {
  z-index: 257;
  width: 5.53vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 1.38vw;
  font-family: PingFang-SC-Bold;
  line-height: 1.9vw;
  text-align: left;
  margin-top: 0.87vw;
}

.layer11 {
  z-index: 255;
  height: 1.04vw;
  border-radius: 6px;
  border: 1px solid rgba(252, 78, 72, 1);
  background-color: rgba(252, 78, 72, 1);
  width: 1.39vw;
  justify-content: center;
  align-items: center;
  position: absolute;
  left: 5.88vw;
  top: 4.5vw;
}

.txt8 {
  z-index: 256;
  width: 1vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(255, 255, 255, 1);
  font-size: 0.86vw;
  line-height: 0.52vw;
  text-align: left;
}

.bd3 {
  z-index: 76;
  height: 10.45vw;
  background-color: rgba(243, 240, 254, 1);
  width: 31.44vw;
}

.section8 {
  z-index: auto;
  width: 2.08vw;
  height: 1.47vw;
  margin: 1.72vw 0 0 2.5vw;
}

.word12 {
  z-index: 276;
  width: 2.08vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 1.03vw;
  font-family: PingFang-SC-Bold;
  line-height: 1.47vw;
  text-align: left;
}

.section9 {
  z-index: auto;
  width: 26.34vw;
  height: 3.72vw;
  margin: 1.38vw 0 0 2.5vw;
}

.label4 {
  z-index: 259;
  width: 3.63vw;
  height: 3.63vw;
  margin-top: 0.09vw;
}

.info7 {
  z-index: 274;
  width: 5.53vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 1.38vw;
  font-family: PingFang-SC-Bold;
  line-height: 1.9vw;
  text-align: left;
  margin: 0.94vw 0 0 1.55vw;
}

.section10 {
  z-index: 268;
  height: 3.63vw;
  border-radius: 50%;

  margin-left: 4.93vw;
  width: 3.63vw;
  justify-content: center;
  align-items: center;
}

.layer12 {
  z-index: 269;
  width: 1.9vw;
  height: 2.08vw;

  background-size: 1.98vw 2.15vw;
}

.info8 {
  z-index: 275;
  width: 5.53vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 1.38vw;
  font-family: PingFang-SC-Bold;
  line-height: 1.9vw;
  text-align: left;
  margin: 0.86vw 0 0 0.55vw;
}

.bd4 {
  z-index: 78;
  height: 10.45vw;
  background-color: rgba(230, 245, 255, 1);
  width: 31.35vw;
}

.layer13 {
  z-index: auto;
  width: 4.15vw;
  height: 1.47vw;
  margin: 1.72vw 0 0 2.59vw;
}

.txt9 {
  z-index: 299;
  width: 4.15vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 1.03vw;
  font-family: PingFang-SC-Bold;
  line-height: 1.47vw;
  text-align: left;
}

.layer14 {
  z-index: auto;
  width: 26.26vw;
  height: 3.63vw;
  margin: 1.38vw 0 0 2.59vw;
}

.layer15 {
  z-index: 278;
  height: 3.63vw;
  border-radius: 50%;

  width: 3.63vw;
  justify-content: center;
  align-items: center;
}

.label5 {
  z-index: 279;
  width: 1.9vw;
  height: 1.65vw;
}

.word13 {
  z-index: 297;
  width: 5.53vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 1.38vw;
  font-family: PingFang-SC-Bold;
  line-height: 1.9vw;
  text-align: left;
  margin: 0.94vw 0 0 1.89vw;
}

.layer16 {
  z-index: 287;
  height: 3.63vw;
  border-radius: 50%;

  margin-left: 4.5vw;
  width: 3.63vw;
  justify-content: center;
  align-items: flex-end;
  padding-right: 0.7vw;
}

.icon3 {
  z-index: 288;
  width: 1.9vw;
  height: 1.99vw;
}

.word14 {
  z-index: 298;
  width: 5.53vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 1.38vw;
  font-family: PingFang-SC-Bold;
  line-height: 1.9vw;
  text-align: left;
  margin: 0.94vw 0 0 1.55vw;
}

.section11 {
  z-index: auto;
  width: 96.38vw;
  height: 10.45vw;
  margin-top: 1.82vw;
  justify-content: space-between;
}

.section12 {
  z-index: 7;
  height: 10.45vw;
  background-color: rgba(255, 255, 255, 1);
  width: 23.49vw;
  justify-content: center;
  align-items: flex-end;
  padding-right: 3.03vw;
}

.box8 {
  z-index: auto;
  width: 16.33vw;
  height: 7.35vw;
}

.group3 {
  z-index: auto;
  width: 3.46vw;
  height: 6.57vw;
  margin-top: 0.7vw;
}

.label6 {
  z-index: 300;
  width: 2.68vw;
  height: 2.42vw;
  align-self: center;
}

.txt10 {
  z-index: 18;
  width: 3.46vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: center;
  align-self: center;
  margin-top: 0.87vw;
}

.info9 {
  z-index: 26;
  width: 3.68vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 1.38vw;
  font-family: DINAlternate-Bold;
  line-height: 1.65vw;
  text-align: center;
  align-self: center;
  margin-top: 0.44vw;
}

.group4 {
  z-index: 34;
  width: 0.09vw;
  height: 7.35vw;
  
  margin-left: 4.15vw;
}

.group5 {
  z-index: auto;
  width: 6vw;
  height: 6.57vw;
  margin: 0.69vw 0 0 2.59vw;
}

.label7 {
  z-index: 302;
  width: 2.51vw;
  height: 2.42vw;
  align-self: center;
}

.word15 {
  z-index: 22;
  width: 6.05vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: center;
  align-self: center;
  margin-top: 0.87vw;
}

.word16 {
  z-index: 30;
  width: 3.68vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 1.38vw;
  font-family: DINAlternate-Bold;
  line-height: 1.65vw;
  text-align: center;
  align-self: center;
  margin-top: 0.44vw;
}

.section13 {
  z-index: 6;
  height: 10.45vw;
  background-color: rgba(255, 255, 255, 1);
  width: 23.49vw;
  justify-content: center;
  align-items: flex-end;
  padding-right: 3.89vw;
}

.outer3 {
  z-index: auto;
  width: 15.46vw;
  height: 7.35vw;
}

.main4 {
  z-index: auto;
  width: 3.46vw;
  height: 6.57vw;
  margin-top: 0.7vw;
}

.icon4 {
  z-index: 10;
  width: 1.73vw;
  height: 2.42vw;
  align-self: center;
}

.info10 {
  z-index: 17;
  width: 3.46vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: center;
  align-self: center;
  margin-top: 0.87vw;
}

.info11 {
  z-index: 25;
  width: 3.68vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 1.38vw;
  font-family: DINAlternate-Bold;
  line-height: 1.65vw;
  text-align: center;
  align-self: center;
  margin-top: 0.44vw;
}

.main5 {
  z-index: 33;
  width: 0.09vw;
  height: 7.35vw;
  
  margin-left: 4.15vw;
}

.main6 {
  z-index: auto;
  width: 3.32vw;
  height: 6.57vw;
  margin: 0.69vw 0 0 3.45vw;
}

.icon5 {
  z-index: 37;
  width: 1.73vw;
  height: 2.42vw;
  align-self: center;
}

.info12 {
  z-index: 21;
  width: 4.32vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: center;
  align-self: center;
  margin-top: 0.87vw;
}

.info13 {
  z-index: 29;
  width: 3.68vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 1.38vw;
  font-family: DINAlternate-Bold;
  line-height: 1.65vw;
  text-align: center;
  align-self: center;
  margin-top: 0.44vw;
}

.section14 {
  z-index: 8;
  height: 10.45vw;
  background-color: rgba(255, 255, 255, 1);
  width: 23.49vw;
  justify-content: center;
  align-items: flex-end;
  padding-right: 3.37vw;
}

.layer17 {
  z-index: auto;
  width: 16.33vw;
  height: 7.35vw;
}

.mod2 {
  z-index: auto;
  width: 4.32vw;
  height: 6.48vw;
  margin-top: 0.78vw;
}

.icon6 {
  z-index: 43;
  width: 2.16vw;
  height: 2.25vw;
  align-self: center;
}

.word17 {
  z-index: 19;
  width: 4.32vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: center;
  align-self: center;
  margin-top: 0.95vw;
}

.word18 {
  z-index: 27;
  width: 3.68vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 1.38vw;
  font-family: DINAlternate-Bold;
  line-height: 1.65vw;
  text-align: center;
  align-self: center;
  margin-top: 0.44vw;
}

.mod3 {
  z-index: 35;
  width: 0.09vw;
  height: 7.35vw;
  
  margin-left: 3.63vw;
}

.mod4 {
  z-index: auto;
  width: 5.19vw;
  height: 6.48vw;
  margin: 0.77vw 0 0 3.1vw;
}

.icon7 {
  z-index: 47;
  width: 2.08vw;
  height: 2.25vw;
  align-self: center;
}

.txt11 {
  z-index: 23;
  width: 5.19vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: center;
  align-self: center;
  margin-top: 0.95vw;
}

.info14 {
  z-index: 31;
  width: 3.68vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 1.38vw;
  font-family: DINAlternate-Bold;
  line-height: 1.65vw;
  text-align: center;
  align-self: center;
  margin-top: 0.44vw;
}

.section15 {
  z-index: 9;
  height: 10.45vw;
  background-color: rgba(255, 255, 255, 1);
  width: 23.49vw;
  justify-content: center;
  align-items: flex-end;
  padding-right: 3.37vw;
}

.bd5 {
  z-index: auto;
  width: 16.41vw;
  height: 7.35vw;
  justify-content: space-between;
}

.mod5 {
  z-index: auto;
  width: 4.32vw;
  height: 6.4vw;
  margin-top: 0.87vw;
}

.icon8 {
  z-index: 52;
  width: 2.16vw;
  height: 2.25vw;
  align-self: center;
}

.info15 {
  z-index: 20;
  width: 4.32vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: center;
  align-self: center;
  margin-top: 0.87vw;
}

.info16 {
  z-index: 28;
  width: 8.68vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 1.38vw;
  font-family: DINAlternate-Bold;
  line-height: 1.65vw;
  text-align: center;
  align-self: center;
  margin-top: 0.44vw;
}

.mod6 {
  z-index: 36;
  width: 0.09vw;
  height: 7.35vw;
  
}

.mod7 {
  z-index: auto;
  width: 5.19vw;
  height: 6.48vw;
  margin-top: 0.78vw;
}

.icon9 {
  z-index: 57;
  width: 1.99vw;
  height: 2.34vw;
  align-self: center;
}

.word19 {
  z-index: 24;
  width: 5.19vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: center;
  align-self: center;
  margin-top: 0.87vw;
}

.word20 {
  z-index: 32;
  width: 3.68vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 1.38vw;
  font-family: DINAlternate-Bold;
  line-height: 1.65vw;
  text-align: center;
  align-self: center;
  margin-top: 0.44vw;
}

.section16 {
  z-index: 63;
  height: 34.98vw;
  background-color: rgba(255, 255, 255, 1);
  align-self: center;
  margin-top: 1.9vw;
  width: 96.38vw;
  justify-content: flex-end;
  padding-bottom: 1.21vw;
  align-items: center;
}

.bd6 {
  z-index: auto;
  width: 90.94vw;
  height: 32.3vw;
}

.box9 {
  z-index: auto;
  width: 90.85vw;
  height: 2.6vw;
  margin-left: 0.09vw;
}

.word21 {
  z-index: 95;
  width: 6.22vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 1.55vw;
  font-family: PingFang-SC-Bold;
  line-height: 2.16vw;
  text-align: left;
  margin-top: 0.26vw;
}

.word22 {
  z-index: 96;
  width: 6.22vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 1.55vw;
  line-height: 2.16vw;
  text-align: left;
  margin: 0.25vw 0 0 3.62vw;
}

.word23 {
  z-index: 97;
  width: 6.22vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 1.55vw;
  line-height: 2.16vw;
  text-align: left;
  margin: 0.25vw 0 0 3.62vw;
}

.word24 {
  z-index: 99;
  width: 2.42vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 1.2vw;
  line-height: 1.73vw;
  text-align: left;
  margin: 0.43vw 0 0 31.95vw;
}

.txt12 {
  z-index: 100;
  width: 2.42vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 1.2vw;
  line-height: 1.73vw;
  text-align: left;
  margin: 0.43vw 0 0 2.5vw;
}

.word25 {
  z-index: 101;
  width: 2.42vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 1.2vw;
  line-height: 1.73vw;
  text-align: left;
  margin: 0.43vw 0 0 2.5vw;
}

.layer18 {
  z-index: 102;
  height: 2.6vw;
  border: 0.5px solid rgba(199, 199, 199, 1);
  background-color: rgba(255, 255, 255, 1);
  margin-left: 2.51vw;
  width: 18.23vw;
  justify-content: center;
  align-items: flex-end;
  padding-right: 0.61vw;
}

.bd7 {
  z-index: auto;
  width: 16.76vw;
  height: 1.73vw;
  justify-content: space-between;
}

.txt13 {
  z-index: 103;
  width: 14.43vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 1.2vw;
  line-height: 1.73vw;
  text-align: left;
}

.icon10 {
  z-index: 104;
  width: 1.39vw;
  height: 1.39vw;
  margin-top: 0.18vw;
}

.box10 {
  z-index: 225;
  width: 3.29vw;
  height: 0.35vw;
  border-radius: 2px;
  background-color: rgba(58, 133, 255, 1);
  align-self: flex-start;
  margin: 0.43vw 0 0 1.55vw;
}

.box11 {
  z-index: 226;
  height: 27.03vw;
 
  align-self: center;
  margin-top: 1.9vw;
  width: 90.85vw;
  position: relative;
}

.box12 {
  z-index: auto;
  width: 19.44vw;
  height: 1.82vw;
  justify-content: space-between;
  margin: 2.33vw 0 0 1.55vw;
}

.info17 {
  z-index: 308;
  width: 6.22vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(152, 152, 152, 1);
  font-size: 1.03vw;
  line-height: 1.47vw;
  text-align: left;
}

.word26 {
  z-index: 307;
  width: 7.26vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(152, 152, 152, 1);
  font-size: 1.03vw;
  line-height: 1.47vw;
  text-align: left;
  margin-top: 0.35vw;
}

.box13 {
  z-index: auto;
  width: 41.71vw;
  height: 13.91vw;
  justify-content: space-between;
  margin: 3.54vw 0 0 1.55vw;
}

.info18 {
  z-index: 309;
  width: 6.22vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(152, 152, 152, 1);
  font-size: 1.03vw;
  line-height: 1.47vw;
  text-align: left;
  margin-top: 2.85vw;
}

.main7 {
  z-index: 227;
  width: 0.09vw;
  height: 13.91vw;

}

.box14 {
  z-index: 232;
  position: absolute;
  left: 17.19vw;
  top: 7.69vw;
  width: 72.89vw;
  height: 0.09vw;

}

.box15 {
  z-index: 242;
  height: 4.41vw;
  border-radius: 3px;
  background-color: rgba(0, 0, 0, 0.8);
  width: 6.22vw;
  justify-content: flex-end;
  align-items: flex-start;
  position: absolute;
  left: 45.17vw;
  top: 10.02vw;
  padding: 0 0 0.86vw 1.12vw;
}

.mod8 {
  z-index: 243;
  width: 0.7vw;
  height: 0.7vw;
  background-color: rgba(80, 123, 253, 1);
  border-radius: 50%;
}

.infoBox1 {
  z-index: 244;
  position: absolute;
  left: 1.13vw;
  top: 0.52vw;
  width: 3.63vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(255, 255, 255, 1);
  font-size: 1.2vw;
  line-height: 1.73vw;
  text-align: left;
}

.box16 {
  z-index: 236;
  position: absolute;
  left: 24.88vw;
  top: 10.54vw;
  width: 0.44vw;
  height: 0.44vw;
  background-color: rgba(80, 123, 253, 1);
  border-radius: 50%;
}

.box17 {
  z-index: 233;
  height: 6.57vw;
  background: url(https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPngc295eab9b4025ea0d822ae0b2e7817d30c688bea71e2eab415fc395b1fa863e1)
    0vw 0vw no-repeat;
  background-size: 73.14vw 6.64vw;
  width: 73.15vw;
  position: absolute;
  left: 17.28vw;
  top: 10.8vw;
}

.section17 {
  z-index: auto;
  width: 0.44vw;
  height: 0.44vw;
  margin: 5.09vw 0 0 13.55vw;
}

.layer19 {
  z-index: 237;
  width: 0.44vw;
  height: 0.44vw;
  background-color: rgba(80, 123, 253, 1);
  border-radius: 50%;
}

.section18 {
  z-index: auto;
  width: 22.54vw;
  height: 0.7vw;
  justify-content: space-between;
  margin: -4.66vw 0 0 25.64vw;
}

.group6 {
  z-index: 234;
  width: 0.7vw;
  height: 0.7vw;
  background-color: rgba(80, 123, 253, 1);
  border-radius: 50%;
}

.group7 {
  z-index: 239;
  width: 0.44vw;
  height: 0.44vw;
  background-color: rgba(80, 123, 253, 1);
  border-radius: 50%;
  margin-top: 0.18vw;
}

.section19 {
  z-index: auto;
  width: 0.44vw;
  height: 0.44vw;
  margin: -1.38vw 0 0 68.3vw;
}

.group8 {
  z-index: 241;
  width: 0.44vw;
  height: 0.44vw;
  background-color: rgba(80, 123, 253, 1);
  border-radius: 50%;
}

.box18 {
  z-index: 230;
  position: absolute;
  left: 17.19vw;
  top: 11.14vw;
  width: 72.89vw;
  height: 0.09vw;

}

.box19 {
  z-index: 235;
  position: absolute;
  left: 16.93vw;
  top: 14.43vw;
  width: 0.44vw;
  height: 0.44vw;
  background-color: rgba(80, 123, 253, 1);
  border-radius: 50%;
}

.box20 {
  z-index: 231;
  position: absolute;
  left: 17.19vw;
  top: 14.6vw;
  width: 72.89vw;
  height: 0.09vw;

}

.box21 {
  z-index: 240;
  position: absolute;
  left: 75.74vw;
  top: 17.02vw;
  width: 0.44vw;
  height: 0.44vw;
  background-color: rgba(80, 123, 253, 1);
  border-radius: 50%;
}

.box22 {
  z-index: 238;
  position: absolute;
  left: 52.25vw;
  top: 17.02vw;
  width: 0.44vw;
  height: 0.44vw;
  background-color: rgba(80, 123, 253, 1);
  border-radius: 50%;
}

.box23 {
  z-index: 229;
  position: absolute;
  left: 17.19vw;
  top: 18.05vw;
  width: 72.89vw;
  height: 0.09vw;

}

.box24 {
  z-index: 228;
  position: absolute;
  left: 17.19vw;
  top: 21.51vw;
  width: 73.06vw;
  height: 0.09vw;

}

.section20 {
  z-index: auto;
  width: 96.38vw;
  height: 23.49vw;
  margin-top: 1.82vw;
  justify-content: space-between;
}

.section21 {
  z-index: 64;
  height: 23.49vw;
  background-color: rgba(255, 255, 255, 1);
  width: 47.5vw;
  justify-content: flex-end;
  align-items: flex-start;
  padding: 0 0 1.03vw 1.29vw;
}

.section22 {
  z-index: auto;
  width: 44.56vw;
  height: 21.08vw;
}

.layer20 {
  z-index: auto;
  width: 44.56vw;
  height: 2.6vw;
}

.word27 {
  z-index: 65;
  width: 8.47vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 1.2vw;
  font-family: PingFang-SC-Bold;
  line-height: 1.73vw;
  text-align: left;
  margin-top: 0.44vw;
}

.word28 {
  z-index: 133;
  width: 2.42vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 1.2vw;
  line-height: 1.73vw;
  text-align: left;
  margin: 0.43vw 0 0 3.1vw;
}

.word29 {
  z-index: 134;
  width: 2.42vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 1.2vw;
  line-height: 1.73vw;
  text-align: left;
  margin: 0.43vw 0 0 2.5vw;
}

.txt14 {
  z-index: 135;
  width: 2.42vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 1.2vw;
  line-height: 1.73vw;
  text-align: left;
  margin: 0.43vw 0 0 2.5vw;
}

.bd8 {
  z-index: 136;
  height: 2.6vw;
  border: 0.5px solid rgba(199, 199, 199, 1);
  background-color: rgba(255, 255, 255, 1);
  margin-left: 2.51vw;
  width: 17.23vw;
  justify-content: center;
  align-items: flex-end;
  padding-right: 0.61vw;
}

.layer21 {
  z-index: auto;
  width: 16.76vw;
  height: 1.73vw;
  justify-content: space-between;
}

.txt15 {
  z-index: 137;
  width: 14.43vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 1.2vw;
  line-height: 1.73vw;
  text-align: left;
}

.label8 {
  z-index: 138;
  width: 1.39vw;
  height: 1.39vw;
  margin-top: 0.18vw;
}

.layer22 {
  z-index: auto;
  width: 21.85vw;
  height: 1.21vw;
  margin: 2.24vw 0 0 11.74vw;
}

.layer23 {
  z-index: 70;
  width: 1.82vw;
  height: 0.87vw;
  border-radius: 2px;
  background-color: rgba(67, 128, 230, 1);
  margin-top: 0.18vw;
}

.info19 {
  z-index: 68;
  width: 6.91vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: left;
  margin-left: 0.44vw;
}

.layer24 {
  z-index: 71;
  width: 1.82vw;
  height: 0.87vw;
  border-radius: 2px;
  background-color: rgba(255, 173, 96, 1);
  margin: 0.17vw 0 0 3.54vw;
}

.word30 {
  z-index: 69;
  width: 6.91vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: left;
  margin-left: 0.44vw;
}

.layer25 {
  z-index: 66;
  height: 13.48vw;
  background: url(https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPngc251c338013c568b349ff435944cfc7f2c2fd537e35bbe0e5df3ce9ac39e373c)
    100% no-repeat;
  align-self: center;
  margin-top: 1.56vw;
  width: 44.48vw;
  justify-content: flex-start;
  align-items: flex-end;
  position: relative;
  padding: 3.19vw 0.43vw 0 0;
}

.main8 {
  z-index: 361;
  height: 5.7vw;
  background: url(https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPngb592e9d9bf25222c67faa761c95cca4fc4d75b0353cda31ffcb6b9c171b9ee22)
    0vw -0.09vw no-repeat;
  background-size: 40.93vw 5.78vw;
  width: 40.94vw;
}

.outer4 {
  z-index: auto;
  width: 0.26vw;
  height: 0.26vw;
  margin: 0.86vw 0 0 7.68vw;
}

.group9 {
  z-index: 363;
  width: 0.26vw;
  height: 0.26vw;
  background-color: rgba(255, 173, 96, 1);
  border-radius: 50%;
}

.outer5 {
  z-index: auto;
  width: 0.26vw;
  height: 0.26vw;
  margin: 4.31vw 0 0 32.72vw;
}

.section23 {
  z-index: 372;
  width: 0.26vw;
  height: 0.26vw;
  background-color: rgba(255, 173, 96, 1);
  border-radius: 50%;
}

.main9 {
  z-index: 362;
  position: absolute;
  left: 2.94vw;
  top: 8.12vw;
  width: 0.26vw;
  height: 0.26vw;
  background-color: rgba(255, 173, 96, 1);
  border-radius: 50%;
}

.main10 {
  z-index: 364;
  position: absolute;
  left: 19.52vw;
  top: 8.55vw;
  width: 0.44vw;
  height: 0.44vw;
  background-color: rgba(255, 173, 96, 1);
  border-radius: 50%;
}

.main11 {
  z-index: 366;
  height: 4.5vw;
  border-radius: 3px;
  background-color: rgba(0, 0, 0, 0.92);
  width: 9.76vw;
  justify-content: center;
  align-items: flex-end;
  padding-right: 3.89vw;
  position: absolute;
  left: 20.99vw;
  top: 3.11vw;
}

.layer26 {
  z-index: auto;
  width: 0.7vw;
  height: 2.51vw;
}

.bd9 {
  z-index: 367;
  width: 0.7vw;
  height: 0.7vw;
  background-color: rgba(80, 123, 253, 1);
  border-radius: 50%;
  align-self: center;
}

.bd10 {
  z-index: 368;
  width: 0.7vw;
  height: 0.7vw;
  background-color: rgba(255, 173, 96, 1);
  border-radius: 50%;
  align-self: center;
  margin-top: 1.13vw;
}

.txt16 {
  z-index: 369;
  position: absolute;
  left: 0.95vw;
  top: 0.52vw;
  width: 7.78vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(255, 255, 255, 1);
  font-size: 1.2vw;
  line-height: 1.73vw;
  text-align: left;
}

.info20 {
  z-index: 370;
  position: absolute;
  left: 0.95vw;
  top: 2.25vw;
  width: 7.78vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(255, 255, 255, 1);
  font-size: 1.2vw;
  line-height: 1.73vw;
  text-align: left;
}

.main12 {
  z-index: 371;
  position: absolute;
  left: 31.52vw;
  top: 3.03vw;
  width: 0.26vw;
  height: 0.26vw;
  background-color: rgba(255, 173, 96, 1);
  border-radius: 50%;
}

.section24 {
  z-index: 72;
  height: 23.49vw;
  background-color: rgba(255, 255, 255, 1);
  width: 47.5vw;
  justify-content: flex-start;
  align-items: flex-end;
  padding: 1.38vw 1.46vw 0 0;
}

.bd11 {
  z-index: auto;
  width: 43.7vw;
  height: 19vw;
}

.group10 {
  z-index: auto;
  width: 43.7vw;
  height: 2.6vw;
  justify-content: space-between;
}

.word31 {
  z-index: 73;
  width: 8.47vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 1.2vw;
  font-family: PingFang-SC-Bold;
  line-height: 1.73vw;
  text-align: left;
  margin-top: 0.44vw;
}

.word32 {
  z-index: 116;
  width: 2.42vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 1.2vw;
  line-height: 1.73vw;
  text-align: left;
  margin-top: 0.44vw;
}

.word33 {
  z-index: 117;
  width: 2.42vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 1.2vw;
  line-height: 1.73vw;
  text-align: left;
  margin-top: 0.44vw;
}

.txt17 {
  z-index: 118;
  width: 2.42vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 1.2vw;
  line-height: 1.73vw;
  text-align: left;
  margin-top: 0.44vw;
}

.bd12 {
  z-index: 119;
  height: 2.6vw;
  border: 0.5px solid rgba(199, 199, 199, 1);
  background-color: rgba(255, 255, 255, 1);
  width: 18.23vw;
  justify-content: center;
  align-items: flex-end;
  padding-right: 0.61vw;
}

.section25 {
  z-index: auto;
  width: 16.76vw;
  height: 1.73vw;
  justify-content: space-between;
}

.info21 {
  z-index: 120;
  width: 14.43vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 1.2vw;
  line-height: 1.73vw;
  text-align: left;
}

.label9 {
  z-index: 121;
  width: 1.39vw;
  height: 1.39vw;
  margin-top: 0.18vw;
}

.img2 {
  z-index: 74;
  width: 39.82vw;
  height: 14.17vw;
  align-self: flex-start;
  margin: 2.24vw 0 0 1.81vw;
}

.section26 {
  z-index: 310;
  height: 32.47vw;
  background-color: rgba(255, 255, 255, 1);
  align-self: center;
  margin-top: 1.82vw;
  width: 96.38vw;
}

.outer6 {
  z-index: auto;
  width: 92.32vw;
  height: 2.6vw;
  margin: 1.89vw 0 0 1.29vw;
}

.word34 {
  z-index: 328;
  width: 3.63vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 1.2vw;
  font-family: PingFang-SC-Bold;
  line-height: 1.73vw;
  text-align: left;
}

.word35 {
  z-index: 312;
  width: 2.42vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 1.2vw;
  line-height: 1.73vw;
  text-align: left;
  margin: 0.43vw 0 0 55.69vw;
}

.txt18 {
  z-index: 313;
  width: 2.42vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 1.2vw;
  line-height: 1.73vw;
  text-align: left;
  margin: 0.43vw 0 0 2.5vw;
}

.info22 {
  z-index: 314;
  width: 2.42vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 1.2vw;
  line-height: 1.73vw;
  text-align: left;
  margin: 0.43vw 0 0 2.5vw;
}

.section27 {
  z-index: 315;
  height: 2.6vw;
  border: 0.5px solid rgba(199, 199, 199, 1);
  background-color: rgba(255, 255, 255, 1);
  margin-left: 2.51vw;
  width: 18.23vw;
  justify-content: center;
  align-items: flex-end;
  padding-right: 0.61vw;
}

.outer7 {
  z-index: auto;
  width: 16.76vw;
  height: 1.73vw;
  justify-content: space-between;
}

.word36 {
  z-index: 316;
  width: 14.43vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 1.2vw;
  line-height: 1.73vw;
  text-align: left;
}

.label10 {
  z-index: 317;
  width: 1.39vw;
  height: 1.39vw;
  margin-top: 0.18vw;
}

.outer8 {
  z-index: auto;
  width: 53.89vw;
  height: 21.51vw;
  margin: 3.02vw 0 0 23.22vw;
}

.box25 {
  z-index: 330;
  height: 21.51vw;
  background: url(https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng8a61d47c45a9c0f41c479ab878a5010fc756c7f795df4adebf4ce219014c4215)
    100% no-repeat;
  width: 23.58vw;
  justify-content: center;
  align-items: center;
}

.bd13 {
  z-index: auto;
  width: 7.26vw;
  height: 4.15vw;
}

.word37 {
  z-index: 332;
  width: 4.15vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(153, 153, 153, 1);
  font-size: 1.38vw;
  line-height: 1.9vw;
  text-align: left;
  align-self: center;
}

.word38 {
  z-index: 331;
  width: 7.26vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 1.38vw;
  font-family: PingFang-SC-Bold;
  line-height: 1.9vw;
  text-align: left;
  align-self: center;
  margin-top: 0.35vw;
}

.box26 {
  z-index: auto;
  width: 0.7vw;
  height: 19.35vw;
  margin: 1.29vw 0 0 14.24vw;
}

.box27 {
  z-index: 354;
  width: 0.7vw;
  height: 0.7vw;
  border-radius: 4px;
  background-color: rgba(24, 144, 255, 1);
  align-self: center;
}

.box28 {
  z-index: 355;
  width: 0.7vw;
  height: 0.7vw;
  border-radius: 4px;
  background-color: rgba(255, 169, 58, 1);
  align-self: center;
  margin-top: 2.42vw;
}

.box29 {
  z-index: 356;
  width: 0.7vw;
  height: 0.7vw;
  border-radius: 4px;
  background-color: rgba(85, 204, 117, 1);
  align-self: center;
  margin-top: 2.42vw;
}

.box30 {
  z-index: 357;
  width: 0.7vw;
  height: 0.7vw;
  border-radius: 4px;
  background-color: rgba(20, 194, 194, 1);
  align-self: center;
  margin-top: 2.42vw;
}

.box31 {
  z-index: 358;
  width: 0.7vw;
  height: 0.7vw;
  border-radius: 4px;
  background-color: rgba(187, 139, 255, 1);
  align-self: center;
  margin-top: 2.42vw;
}

.box32 {
  z-index: 359;
  width: 0.7vw;
  height: 0.7vw;
  border-radius: 4px;
  background-color: rgba(91, 110, 150, 1);
  align-self: center;
  margin-top: 2.42vw;
}

.box33 {
  z-index: 360;
  width: 0.7vw;
  height: 0.7vw;
  border-radius: 4px;
  background-color: rgba(67, 128, 230, 1);
  align-self: center;
  margin-top: 2.42vw;
}

.box34 {
  z-index: auto;
  width: 3.46vw;
  height: 19.87vw;
  margin: 0.94vw 0 0 0.51vw;
}

.txt19 {
  z-index: 334;
  width: 3.46vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: left;
  align-self: center;
}

.word39 {
  z-index: 348;
  width: 1.73vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: left;
  align-self: flex-start;
  margin-top: 1.9vw;
}

.txt20 {
  z-index: 349;
  width: 3.46vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: left;
  align-self: center;
  margin-top: 1.9vw;
}

.txt21 {
  z-index: 350;
  width: 3.46vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: left;
  align-self: center;
  margin-top: 1.9vw;
}

.word40 {
  z-index: 351;
  width: 3.46vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: left;
  align-self: center;
  margin-top: 1.9vw;
}

.info23 {
  z-index: 352;
  width: 1.73vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: left;
  align-self: flex-start;
  margin-top: 1.9vw;
}

.word41 {
  z-index: 353;
  width: 3.46vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: left;
  align-self: center;
  margin-top: 1.9vw;
}

.box35 {
  z-index: auto;
  width: 7.69vw;
  height: 19.87vw;
  margin: 0.94vw 0 0 3.71vw;
}

.word42 {
  z-index: 335;
  width: 7.69vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(153, 153, 153, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: left;
  align-self: center;
}

.main13 {
  z-index: auto;
  width: 7.52vw;
  height: 1.21vw;
  margin-top: 1.9vw;
  justify-content: space-between;
}

.txt22 {
  z-index: 336;
  width: 2.42vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(153, 153, 153, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: left;
}

.txt23 {
  z-index: 337;
  width: 1.56vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(153, 153, 153, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: right;
}

.main14 {
  z-index: auto;
  width: 7.52vw;
  height: 1.21vw;
  margin-top: 1.9vw;
  justify-content: space-between;
}

.info24 {
  z-index: 343;
  width: 2.42vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(153, 153, 153, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: left;
}

.info25 {
  z-index: 338;
  width: 1.56vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(153, 153, 153, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: right;
}

.main15 {
  z-index: auto;
  width: 7.52vw;
  height: 1.21vw;
  margin-top: 1.9vw;
  justify-content: space-between;
}

.info26 {
  z-index: 344;
  width: 2.85vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(153, 153, 153, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: left;
}

.word43 {
  z-index: 339;
  width: 1.56vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(153, 153, 153, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: right;
}

.main16 {
  z-index: auto;
  width: 7.52vw;
  height: 1.21vw;
  margin-top: 1.9vw;
  justify-content: space-between;
}

.word44 {
  z-index: 345;
  width: 2.6vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(153, 153, 153, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: left;
}

.word45 {
  z-index: 340;
  width: 1.56vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(153, 153, 153, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: right;
}

.main17 {
  z-index: auto;
  width: 7.52vw;
  height: 1.21vw;
  margin-top: 1.9vw;
  justify-content: space-between;
}

.txt24 {
  z-index: 346;
  width: 2.42vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(153, 153, 153, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: left;
}

.info27 {
  z-index: 341;
  width: 1.56vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(153, 153, 153, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: right;
}

.main18 {
  z-index: auto;
  width: 7.52vw;
  height: 1.21vw;
  margin-top: 1.9vw;
  justify-content: space-between;
}

.word46 {
  z-index: 347;
  width: 2.25vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(153, 153, 153, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: left;
}

.txt25 {
  z-index: 342;
  width: 1.56vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(153, 153, 153, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: right;
}

  </style>
  <body>
    <div class="page flex-col">
      <div class="box1 flex-col">
        <div class="mod1 flex-col">
          <div class="section1 flex-row">
            <div class="layer1 flex-col">
              <div class="box2 flex-col">
                <div class="wrap1 flex-row">
                  <div class="main1 flex-col"></div>
                  <span class="word1">今日订单数</span>
                </div>
                <div class="wrap2 flex-row">
                  <span class="word2"><?=intval($data['statistics']['order_num'])?></span>
                  <span class="txt1">较昨日</span>
                  <?php if(intval($data['bai']['order_num'])>=0){?>
                    <img
                      class="icon1"
                      referrerpolicy="no-referrer"
                      src="https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng726579a345496b45a12f366e897012e3b19c92fc6334c872e6fbdd3926e09f1e"
                    />
                  <?php }else{ ?>
                      <img
                      class="icon1"
                      referrerpolicy="no-referrer"
                      src="https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng4842d256a4068ff72d69fead7101a8dd4fb4ab38c32c89dcce21373e7b2c670f"
                    />
                  <?php }?>
                  <span class="txt2"><?=$data['bai']['order_num']>0?intval($data['bai']['order_num']):intval($data['bai']['order_num']*-1)?>%</span>
                </div>
                <div class="wrap3 flex-col"></div>
              </div>
            </div>
            <div class="layer2 flex-col">
              <div class="group1 flex-col">
                <div class="section2 flex-row">
                  <div class="main2 flex-col"></div>
                  <span class="word3">今日订单收入(元)</span>
                </div>
                <div class="section3 flex-row">
                  <span class="word4"><?=$data['statistics']['order_amount']?></span>
                  <span class="word5">较昨日</span>
                  
                   <?php if(intval($data['bai']['order_amount'])>=0){?>
                    <img
                      class="label1"
                      referrerpolicy="no-referrer"
                      src="https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng726579a345496b45a12f366e897012e3b19c92fc6334c872e6fbdd3926e09f1e"
                    />
                  <?php }else{ ?>
                      <img
                      class="label1"
                      referrerpolicy="no-referrer"
                      src="https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng4842d256a4068ff72d69fead7101a8dd4fb4ab38c32c89dcce21373e7b2c670f"
                    />
                  <?php }?>
                  <span class="info1"><?=$data['bai']['order_amount']>0?intval($data['bai']['order_amount']):intval($data['bai']['order_amount']*-1)?>%</span>
                </div>
                <div class="section4 flex-col"></div>
              </div>
            </div>
            <div class="layer3 flex-col">
              <div class="box3 flex-col">
                <div class="box4 flex-row">
                  <div class="group2 flex-col"></div>
                  <span class="info2">今日退款单数</span>
                </div>
                <div class="box5 flex-row">
                  <span class="txt3"><?=intval($data['statistics']['order_return'])?></span>
                  <span class="word6">较昨日</span>
                  <?php if(intval($data['bai']['order_return'])>=0){?>
                    <img
                      class="label2"
                      referrerpolicy="no-referrer"
                      src="https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng726579a345496b45a12f366e897012e3b19c92fc6334c872e6fbdd3926e09f1e"
                    />
                  <?php }else{ ?>
                      <img
                      class="label2"
                      referrerpolicy="no-referrer"
                      src="https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng4842d256a4068ff72d69fead7101a8dd4fb4ab38c32c89dcce21373e7b2c670f"
                    />
                  <?php }?>
                  <span class="info3"><?=$data['bai']['order_return']>0?intval($data['bai']['order_return']):intval($data['bai']['order_return']*-1)?>%</span>
                </div>
                <div class="box6 flex-col"></div>
              </div>
            </div>
            <div class="layer4 flex-col">
              <div class="bd1 flex-col">
                <div class="layer5 flex-row">
                  <div class="outer1 flex-col"></div>
                  <span class="word7">今日退款订单总额(元)</span>
                </div>
                <div class="layer6 flex-row">
                  <span class="word8"><?=$data['statistics']['return_order_amount']?></span>
                  <span class="txt4">较昨日</span>
                   <?php if(intval($data['bai']['return_order_amount'])>=0){?>
                    <img
                      class="label3"
                      referrerpolicy="no-referrer"
                      src="https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng726579a345496b45a12f366e897012e3b19c92fc6334c872e6fbdd3926e09f1e"
                    />
                  <?php }else{ ?>
                      <img
                      class="label3"
                      referrerpolicy="no-referrer"
                      src="https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng4842d256a4068ff72d69fead7101a8dd4fb4ab38c32c89dcce21373e7b2c670f"
                    />
                  <?php }?>
                  <span class="info4"><?=$data['bai']['return_order_amount']>0?intval($data['bai']['return_order_amount']):intval($data['bai']['return_order_amount']*-1)?>%</span>
                </div>
                <div class="layer7 flex-col"></div>
              </div>
            </div>
          </div>
          <div class="section5 flex-row">
            <div class="block1 flex-col">
              <div class="outer2 flex-row">
                <img
                  class="pic1"
                  referrerpolicy="no-referrer"
                  src="https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng313ef87581b210f64ba333c0d5c85e97e9460b263862f0fd93fb5b3cb8fb4193"
                />
                <div class="block2 flex-col">
                  <span class="info5">交易总额(元)</span>
                  <span class="txt5"><?=$data['zong']['order_payment_amount_sum']?></span>
                </div>
              </div>
            </div>
            <div class="block3 flex-col">
              <div class="main3 flex-row">
                <img
                  class="img1"
                  referrerpolicy="no-referrer"
                  src="https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPnge4cf744a77899277663b6f69d8219bc35388f94d73f229c8a22f63a9cfb5f0a3"
                />
                <div class="box7 flex-col">
                  <span class="info6">退款总额(元)</span>
                  <span class="txt6"><?=$data['zong']['return_order_payment_amount_sum']?></span>
                </div>
              </div>
            </div>
            <div class="block4 flex-col">
              <div class="section6 flex-row">
                <img
                  class="pic2"
                  referrerpolicy="no-referrer"
                  src="https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPngd9f8672d025ade1f70ee74f5084d2d410b4c258641930f6f9ed1d22b9b08be92"
                />
                <div class="layer8 flex-col">
                  <span class="txt7">提现总额(元)</span>
                  <span class="word9"><?=$data['zong']['withdraw_amount_sum']?></span>
                </div>
              </div>
            </div>
          </div>
          <div class="section7 flex-row">
            <div class="bd2 flex-col" id="delay_store_num">
              <div class="layer9 flex-row">
                <span class="word10">店铺</span>
              </div>
              <div class="layer10 flex-row">
                <img
                  class="icon2"
                  referrerpolicy="no-referrer"
                  src="https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPngd8c34ef48ef956d286edf04a8bb66181c6f87e533ca750583f1fed4c83adf3fe"
                />
                <span class="word11">开店审核</span>
              </div>
              <div class="layer11 flex-col"><span class="txt8"><?=$data['zong']['store_num']?></span></div>
            </div>
            <div class="bd3 flex-col" >
              <div class="section8 flex-row">
                <span class="word12">商品</span>
              </div>
              <div class="section9 flex-row">
                <img
                  class="label4"
                  referrerpolicy="no-referrer"
                  src="https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng51095078a83576f347ed02e0c5410c422759045b76b56acbee3cad93bc439682"
                />
                <span class="info7" id="delay_product_num">商品审核</span>
                <div class="section10 flex-col">
                  <div class="layer12 flex-col"></div>
                </div>
              </div>
            </div>
            <div class="bd4 flex-col" id="delay_withdraw_num">
              <div class="layer13 flex-row">
                <span class="txt9">结算对账</span>
              </div>
              <div class="layer14 flex-row">
                <div class="layer15 flex-col">
                  <img
                    class="label5"
                    referrerpolicy="no-referrer"
                    src="https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng4a01da76271512a7ca3091688071814d5e7375e279a3b62491a397f607ca45b0"
                  />
                </div>
                <span class="word13">用户提现</span>
                <div class="layer16 flex-col">
                  <img
                    class="icon3"
                    referrerpolicy="no-referrer"
                    src="https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng9ff2340b570392a6371798cc9a6b7b5612e7596ebc11b93ee55394812c37e37c"
                  />
                </div>
                <span class="word14">账单审核</span>
              </div>
            </div>
          </div>
          <div class="section11 flex-row">
            <div class="section12 flex-col">
              <div class="box8 flex-row">
                <div class="group3 flex-col">
                  <img
                    class="label6"
                    referrerpolicy="no-referrer"
                    src="https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng5489fe2f592b7a79f71e597814897ebb54e2d6b9ad2e681120897252fa8f5151"
                  />
                  <span class="txt10">总用户数</span>
                  <span class="info9"><?=intval($data['zong']['user_num'])?></span>
                </div>
                <div class="group4 flex-col"></div>
                <div class="group5 flex-col">
                  <img
                    class="label7"
                    referrerpolicy="no-referrer"
                    src="https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPnga7426ad5ba4873538825f427e784648efe1cf4ae85aa500e145fa42dde23d600"
                  />
                  <span class="word15">本月新增用户数</span>
                  <span class="word16"><?=intval($data['zong']['new_user_num'])?></span>
                </div>
              </div>
            </div>
            <div class="section13 flex-col">
              <div class="outer3 flex-row">
                <div class="main4 flex-col">
                  <img
                    class="icon4"
                    referrerpolicy="no-referrer"
                    src="https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPngec251e49722b2cee23dbc19e4086634eeb9486c67a229704079bee17e71f77ae"
                  />
                  <span class="info10">总订单数</span>
                  <span class="info11"><?=intval($data['zong']['order_num'])?></span>
                </div>
                <div class="main5 flex-col"></div>
                <div class="main6 flex-col">
                  <img
                    class="icon5"
                    referrerpolicy="no-referrer"
                    src="https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng784cadd70606374190293e854a9d1e8f19d410e216cfac5275421f771c630921"
                  />
                  <span class="info12">本月订单数</span>
                  <span class="info13"><?=intval($data['zong']['new_order_num'])?></span>
                </div>
              </div>
            </div>
            <div class="section14 flex-col">
              <div class="layer17 flex-row">
                <div class="mod2 flex-col">
                  <img
                    class="icon6"
                    referrerpolicy="no-referrer"
                    src="https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPngc1a41b642a3629ce0855afb2db0f17be482b6d6a4cb4dd6c4624535d9604d3b2"
                  />
                  <span class="word17">总退款订单</span>
                  <span class="word18"><?=intval($data['zong']['return_order_num'])?></span>
                </div>
                <div class="mod3 flex-col"></div>
                <div class="mod4 flex-col">
                  <img
                    class="icon7"
                    referrerpolicy="no-referrer"
                    src="https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPngc76c041a403066ae3ce0aedd397481ed88fc9efb5f518a0e3bda53540fdadebb"
                  />
                  <span class="txt11">本月退款订单</span>
                  <span class="info14"><?=intval($data['zong']['new_return_order_num'])?></span>
                </div>
              </div>
            </div>
            <div class="section15 flex-col">
              <div class="bd5 flex-row">
                <div class="mod5 flex-col">
                  <img
                    class="icon8"
                    referrerpolicy="no-referrer"
                    src="https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPngaa404bea602d605323d3a185cda83660f0747550d6af08133f2f67f5594d7337"
                  />
                  <span class="info15">总提现金额</span>
                  <span class="info16"><?=$data['zong']['withdraw_amount_sum']?></span>
                </div>
                <div class="mod6 flex-col"></div>
                <div class="mod7 flex-col">
                  <img
                    class="icon9"
                    referrerpolicy="no-referrer"
                    src="https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng997d7a5019059f0e87f791a480ab7ae8edbb24e75cc0f6fc7cbc0c08a04d7595"
                  />
                  <span class="word19">本月提现金额</span>
                  <span class="word20"><?=$data['zong']['new_withdraw_amount_sum']?></span>
                </div>
              </div>
            </div>
          </div>
          <div class="section16 flex-col" id="users">
            <div class="bd6 flex-col">
              <div class="box9 flex-row">
                <span class="word21 current" data-for="kind" data-kind="user_num"><a href="javascript:;">会员统计</a></span>
                <span class="word22" data-for="kind" data-kind="order_num"><a href="javascript:;">订单统计</a></span>
                <span class="word23" data-for="kind" data-kind="goods_num"><a href="javascript:;">商品统计</a></span>
                <span class="word24 current" data-for="date" data-date="today"><a href="javascript:;">今日</a></span>
                <span class="txt12" data-for="date" data-date="week"><a href="javascript:;">本周</a></span>
                <span class="txt12" data-for="date" data-date="month"><a href="javascript:;">本月</a></span>
                <!-- <div class="layer18 flex-col">
                  <div class="bd7 flex-row">
                    <span class="txt13">2021-09-09~2021-09-10</span>
                    <img
                      class="icon10"
                      referrerpolicy="no-referrer"
                      src="https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPngd2c9d8f3b2d4ff47d27bf189bcc81047da1b529922f88ca496a7c93ab927f21c"
                    />
                  </div>
                </div> -->
              </div>
              
              <div class="box11 flex-col">
                <div class="box12 flex-row">
                  <span class="info17">本月会员总数 <?=$data['users']['month_num']?></span>
                </div>
                <div class="box13 flex-row">
                  <span class="info18">本周会员数量 <?=$data['users']['week_num']?></span>
                  
                  <div class="main7 flex-col"></div>
                </div>
                <div class="box14 flex-row" id="user" style="height: 400px;"></div>
              </div>
            </div>
          </div>
          <div class="section20 flex-row" id="order_sum">
            <div class="section21 flex-col">
              <div class="section22 flex-col">
                <div class="layer20 flex-row">
                  <span class="word27">订单金额趋势图</span>
                  <span class="word28 current" data-for="date" data-date="today"><a href="javascript:;">今日</a></span>
                  <span class="word29" data-for="date" data-date="week"><a href="javascript:;">本周</a></span>
                  <span class="txt14"  data-for="date" data-date="month"><a href="javascript:;">本月</a></span>
                  <!-- <div class="bd8 flex-col">
                    <div class="layer21 flex-row">
                      <span class="txt15">2021-09-09~2021-09-10</span>
                      <img
                        class="label8"
                        referrerpolicy="no-referrer"
                        src="https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPngd2c9d8f3b2d4ff47d27bf189bcc81047da1b529922f88ca496a7c93ab927f21c"
                      />
                    </div>
                  </div> -->
                </div>
                <div id="order_amount" style="width:47.5vw;height: 400px;"></div>
               
              </div>
            </div>
            <div class="section24 flex-col" id="order_money">
              <div class="bd11 flex-col">
                <div class="group10 flex-row">
                  <span class="word31">订单金额占比图</span>
                  <span class="word32 current" data-for="date-money" data-date="today"><a href="javascript:;">今日</a></span>
                  <span class="word33" data-for="date-money" data-date="week"><a href="javascript:;">本周</a></span>
                  <span class="txt17" data-for="date-money" data-date="month"><a href="javascript:;">本月</a></span>
                  <!-- <div class="bd12 flex-col">
                    <div class="section25 flex-row">
                      <span class="info21">2021-09-09~2021-09-10</span>
                      <img
                        class="label9"
                        referrerpolicy="no-referrer"
                        src="https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPngd2c9d8f3b2d4ff47d27bf189bcc81047da1b529922f88ca496a7c93ab927f21c"
                      />
                    </div>
                  </div>-->
                </div>
                <div id="order_amount_s" style="width:47.5vw;height: 400px;"></div>
              </div>
            </div>
          </div>

          <div class="section26 flex-col" id="buyMoney">
            <div class="outer6 flex-row">
              <span class="word34">销售额</span>
              <span class="word35 current" data-for="date-buy" data-date="today"><a href="javascript:;">今日</a></span>
              <span class="txt18" data-for="date-buy" data-date="week"><a href="javascript:;">本周</a></span>
              <span class="info22" data-for="date-buy" data-date="month"><a href="javascript:;">本月</a></span>
             <!--  <div class="section27 flex-col">
                <div class="outer7 flex-row">
                  <span class="word36">2021-09-09~2021-09-10</span>
                  <img
                    class="label10"
                    referrerpolicy="no-referrer"
                    src="https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPngd2c9d8f3b2d4ff47d27bf189bcc81047da1b529922f88ca496a7c93ab927f21c"
                  />
                </div>
              </div> -->
            </div>
            <div id="category_money_sum" style="position: absolute;left: 50%;top: 88%;z-index: 99999;font-size: 24px;font-weight: bold;"> <?=$data['category_money_sum']?></div>
            
            <div id="buy_money" class="outer8 flex-row">
              
            </div>
          </div>
        </div>
      </div>
    </div>
  </body>
</html>
<script type="text/javascript">
    $(function(){
        $('#delay_store_num').click(function(){
            var title = __('待审核店铺');
            var url = SYS.CONFIG.index_url + '?ctl=Store_Base&met=index&tab=verify';

            parent.tab.addTabItem({
                tabid: 'Store_Base-index',
                text : title,
                url  : url
            });
        });


      
        $('#delay_product_num').click(function(){
            var title = __('待审核商品');
            var url = SYS.CONFIG.index_url + '?ctl=Product_Base&met=index&tab=verify';

            parent.tab.addTabItem({
                tabid: 'Product_Base-index',
                text : title,
                url  : url
            });
        })


        $('#delay_order_num').click(function(){
            var title = __('待回复订单');
            var url = SYS.CONFIG.index_url + '?mdu=sns&ctl=Product_AskBase&met=index&act_ask_status=wait';

            parent.tab.addTabItem({
                tabid: 'Product_AskBase-index',
                text : title,
                url  : url
            });
        })

        $('#delay_settle_num').click(function(){
            var title = __('待审核结算');
            var url = SYS.CONFIG.index_url + '?ctl=Order_Settlement&met=index&act_os_state=waitveriy';

            parent.tab.addTabItem({
                tabid: 'Order_Settlement-index',
                text : title,
                url  : url
            });
        })


        $('#delay_withdraw_num').click(function(){
            var title = __('待审核提现');
            var url = SYS.CONFIG.index_url + '?mdu=pay&ctl=Consume_Withdraw&met=index&act_withdraw_state=waitveriy';

            parent.tab.addTabItem({
                tabid: 'Consume_Withdraw-index',
                text : title,
                url  : url
            });
        })


        $('#delay_activity_num').click(function(){
            var title = __('待发货订单');
            var url = SYS.CONFIG.index_url + '?ctl=Order_Base&met=index&act_order_state_id=waitshiping';

            parent.tab.addTabItem({
                tabid: 'Order_Base-delivery',
                text : title,
                url  : url
            });
        })

        $('#show_pv').click(function(){
            var title = __('PV列表');
            var url = SYS.CONFIG.index_url + '?mdu=&ctl=Log_Action&met=pv';

            parent.tab.addTabItem({
                tabid: 'Data-pv',
                text : title,
                url  : url
            });
        })

        $('#show_uv').click(function(){
            var title = __('UV列表');
            var url = SYS.CONFIG.index_url + '?mdu=&ctl=Log_Action&met=uv';

            parent.tab.addTabItem({
                tabid: 'Data-uv',
                text : title,
                url  : url
            });
        })

    })
</script>
<!--订单金额趋势图-->
<script type="text/javascript">
    // 基于准备好的dom，初始化echarts实例
    var ordersChart = echarts.init(document.getElementById('order_amount'));

    // 指定图表的配置项和数据
    var option =  {
        color: ['#3398DB'],
        tooltip : {
            trigger: 'axis',
            axisPointer : {            // 坐标轴指示器，坐标轴触发有效
                type : 'shadow'        // 默认为直线，可选为：'line' | 'shadow'
            }
        },
        grid: {
            left: '3%',
            bottom: '3%',
            right:'4%',
            containLabel: true
        },
        xAxis : [
            {
                type : 'category',
                data : ['0-4', '4-8', '8-12', '12-16', '16-20', '20-24'],
                axisTick: {
                    alignWithLabel: true
                }

            }
        ],
        yAxis : [
            {
                type : 'value'
            }
        ],
        series : [
            {
                name:'直接访问',
                type:'bar',
                barWidth: 30,
                itemStyle:{
                    normal:{
                        color:'#5e66b5',
                        barBorderRadius: [8, 8, 2, 2]
                    }
                },
                data:<?=json_encode(array_values($data['orders']['num']['items']));?>
            }
        ]
    };
    var option = {
    title: {
        
    },
    tooltip: {
        trigger: 'axis'
    },
    legend: {
        data: ['当天付款订单金额', '当天所有订单金额']
    },
    grid: {
        left: '3%',
        bottom: '3%',
        containLabel: true
    },
  
    xAxis: {
        type: 'category',
        boundaryGap: false,
        data: ['0-4', '4-8', '8-12', '12-16', '16-20', '20-24'],
       
    },
    yAxis: {
        type: 'value'
    },
    series: [
        {
            name: '当天付款订单金额',
            type: 'line',
            stack: '总量',
            data: [120, 132, 101, 134, 90, 230, 210]
        },
        {
            name: '当天所有订单金额',
            type: 'line',
            stack: '总量',
            data: [220, 182, 191, 234, 290, 330, 310]
        }
    ]
};


    // 使用刚指定的配置项和数据显示图表。
    ordersChart.setOption(option);
</script>

<!--会员图-->
<script type="text/javascript">
    // 基于准备好的dom，初始化echarts实例
    var usersChart = echarts.init(document.getElementById('user'));

    // 指定图表的配置项和数据
    var option =  option = {
        xAxis: {
            type: 'category',
            data: ['0-4', '4-8', '8-12', '12-16', '16-20', '20-24']
        },
        yAxis: {
            type: 'value'
        },
        series: [{
            data: <?=json_encode(array_values($data['users']['num']['items']));?>,
            type: 'line'
        }]
    };


    // 使用刚指定的配置项和数据显示图表。
    usersChart.setOption(option);

    $('#statistics [data-for="date"]').click(function(){
        var flag = $(this).hasClass('current');
        $('#statistics').find('[data-for="date"]').removeClass('current');
        $(this).addClass('current');
        
        if( !flag ){
            var date = $(this).data('date');
            renderStatisticsDate( date );
        }
    })

    $('#sales [data-for="kind"]').click(function(){
        var flag = $(this).hasClass('current');
        $('#sales').find('[data-for="kind"]').removeClass('current');
        $(this).addClass('current');
        
        if( !flag ){
            var kind = $(this).data('kind')
            var date = $('#sales').find('[data-for="date"].current').data('date');
            renderSalesTable( kind,date );
        }
    })


    $('#sales [data-for="date"]').click(function(){
        var flag = $(this).hasClass('current');
        $('#sales').find('[data-for="date"]').removeClass('current');
        $(this).addClass('current');
        
        if( !flag ){
            var date = $(this).data('date');
            var kind = $('#sales').find('[data-for="kind"].current').data('kind');
            renderSalesTable( kind,date );
        }
    })

    $('#users [data-for="kind"]').click(function(){
        var flag = $(this).hasClass('current');
        $(this).addClass('current').siblings('[data-for="kind"]').removeClass('current');

      //  if( !flag ){
            var kind = $(this).data('kind');
            var date = $('#orders').find('[data-for="date"].current').data('date');
            if(kind=='user_num'){
              renderUsersChare(date);
            }
            
            if(kind=='order_num'){
              kind = 'num';
              renderOrdersChart(kind,date);
            }

            if(kind=='goods_num'){
              kind = 'num';
              renderProductChart(kind,date);
            }
       // }

      
    })

    // $('#orders [data-for="date"]').click(function(){
    //     var flag = $(this).hasClass('current');
    //     $(this).addClass('current').siblings('[data-for="date"]').removeClass('current');

    //    // if( !flag ){
    //         var date = $(this).data('date');
    //         var kind = $('#orders').find('[data-for="kind"].current').data('kind');
    //         renderOrdersChart(kind,date);
    //    // }
    // })

    $('#users [data-for="date"]').click(function(){
      var flag = $(this).hasClass('current');
      $(this).addClass('current').siblings('[data-for="date"]').removeClass('current');
      var date = $(this).data('date');
      var kind = $('#users').find('[data-for="kind"].current').data('kind');
      if( !flag ){
          
          if(kind=='user_num'){
              renderUsersChare(date);
          }
            
          if(kind=='order_num'){
            kind = 'num';
            renderOrdersChart(kind,date);
          }

          if(kind=='goods_num'){
            kind = 'num';
            renderProductChart(kind,date);
          }
      }
    })

    $('#order_sum [data-for="date"]').click(function(){
        var flag = $(this).hasClass('current');
        $(this).addClass('current').siblings('[data-for="date"]').removeClass('current');

       // if( !flag ){
            var date = $(this).data('date');
            var kind = 'sum';
            renderOrdersChart(kind,date);
       // }
    })

    $('#order_money [data-for="date-money"]').click(function(){
        var flag = $(this).hasClass('current');
        $(this).addClass('current').siblings('[data-for="date-money"]').removeClass('current');

       // if( !flag ){
            var date = $(this).data('date');
            var kind = 'sum';
            renderOrdersChartMoney(kind,date);
       // }
    })


    $('#buyMoney [data-for="date-buy"]').click(function(){
        var flag = $(this).hasClass('current');
        $(this).addClass('current').siblings('[data-for="date-buy"]').removeClass('current');
        var date = $(this).data('date');
        renderOrdersChartBuy(date);
    })

    //渲染统计数据
    function renderStatisticsDate( date,sdate,edate ){
        $.ajax({
            url:SYS.CONFIG.index_url + '?ctl=Analytics&met=statisticsData&typ=json',
            data:{date:date,sdate:sdate,edate:edate},
            async:false,
            dataType:'JSON',
            success:function( res ){
                if( res.status == 200 ){
                    $('#statistics_order_num').html(res.data.order_num);
                    $('#statistics_product_num').html(res.data.product_num);
                    $('#statistics_store_num').html(res.data.store_num);
                    $('#statistics_trade_sum').html(res.data.trade_sum);

                    $('#statistics_settle_sum').html(res.data.settle_num);

                    
                }
            },
        })
    }

    
    
    //绘制订单图标
    function renderOrdersChart( kind,date,sdate,edate ){
        $.ajax({
            url:SYS.CONFIG.index_url + '?ctl=Analytics&met=ordersData&typ=json',
            data:{ kind:kind,date:date,sdate:sdate,edate:edate },
            dataType:'JSON',
            async:false,
            success:function( res ){
                if( res.status == 200 ){
                    if(kind=='num'){
                      usersChart.setOption({
                        series:[{
                            data: res.data.items                            
                        }],
                        xAxis:[{
                            data: res.data.abscissa
                        }]
                      });
                    }else{
                      ordersChart.setOption({
                        series: [
                            {
                                
                                data: res.data.pay_items
                            },
                            {
                               
                                data: res.data.items
                            }
                        ],
                        xAxis:[{
                            data: res.data.abscissa
                        }]
                      });
                    }
                    
                }
            },
        })
    }


    

    //绘制会员图表
    function renderUsersChare( date,sdate,edate ){
        $.ajax({
            url:SYS.CONFIG.index_url + '?ctl=Analytics&met=usersData&typ=json',
            data:{ date:date,sdate:sdate,edate:edate },
            dataType:'JSON',
            async:false,
            success:function( res ){
                if( res.status == 200 ){
                    usersChart.setOption({
                        series:[{
                            data: res.data.items                            
                        }],
                        xAxis:[{
                            data: res.data.abscissa
                        }]
                    });
                }
            },
        })
    }


     //绘制订单比例图标
    function renderOrdersChartMoney( kind,date,sdate,edate ){
        $.ajax({
            url:SYS.CONFIG.index_url + '?ctl=Analytics&met=ordersData&typ=json',
            data:{ kind:kind,date:date,sdate:sdate,edate:edate },
            dataType:'JSON',
            async:false,
            success:function( res ){
                if( res.status == 200 ){
                    moneyChart.setOption({
                        series: [
                            {
                                data: res.data.money_items
                            }
                        ]
                    });
                }
            },
        })
    }


    //绘制销量图表
    function renderOrdersChartBuy( date,sdate,edate ){
        $.ajax({
            url:SYS.CONFIG.index_url + '?ctl=Analytics&met=buyData&typ=json',
            data:{ date:date,sdate:sdate,edate:edate },
            dataType:'JSON',
            async:false,
            success:function( res ){
                if( res.status == 200 ){
                    buyChart.setOption({
                         series: [
                            {
                               
                                data: res.data.items,
                            }
                        ]
                    });

                    $('#category_money_sum').html(res.data.category_money_sum);
                }
            },
        })
    }

     //绘制订单图标
    function renderProductChart( kind,date,sdate,edate ){
        $.ajax({
            url:SYS.CONFIG.index_url + '?ctl=Analytics&met=productData&typ=json',
            data:{ kind:kind,date:date,sdate:sdate,edate:edate },
            dataType:'JSON',
            async:false,
            success:function( res ){
                if( res.status == 200 ){
                    if(kind=='num'){
                      usersChart.setOption({
                        series:[{
                            data: res.data.items                            
                        }],
                        xAxis:[{
                            data: res.data.abscissa
                        }]
                      });
                    }
                    
                }
            },
        })
    }
</script>

<!--订单金额占比-->
<script type="text/javascript">
   // 基于准备好的dom，初始化echarts实例
        var moneyChart = echarts.init(document.getElementById('order_amount_s'));
 
        moneyChart.setOption({
            series : [
                {
                    name: '订单金额占比图',
                    type: 'pie',    // 设置图表类型为饼图
                    radius: '70%',  // 饼图的半径，外半径为可视区尺寸（容器高宽中较小一项）的 55% 长度。
                    data:[          // 数据数组，name 为数据项名称，value 为数据项值
                        {value:235, name:'未付款订单'},
                        {value:274, name:'已付款订单'},
                        
                    ]
                }
            ]
        })
</script>

<!--销售额-->
<script type="text/javascript">
    // 基于准备好的dom，初始化echarts实例
    var buyChart = echarts.init(document.getElementById('buy_money'));

    // 指定图表的配置项和数据
    var option = {
    tooltip: {
        trigger: 'item'
    },
    legend: {
        orient: 'vertical',
        top: '15%',
        x: 'right'
    },
    series: [
        {
            name: '销售额',
            type: 'pie',
            radius: ['50%', '70%'],
            avoidLabelOverlap: false,
            label: {
                show: false,
                position: 'left',
                left:'-25%'

            },
            
            labelLine: {
                show: false
            },
            data: <?=json_encode(array_values($data['money']));?>,
        }
    ]
};


    // 使用刚指定的配置项和数据显示图表。
    buyChart.setOption(option);
</script>
<!-- Imported scripts on this page -->
<script src="<?=$this->js('plugins/jvectormap/jquery-jvectormap-1.2.2.min', true)?>"></script>
<script src="<?=$this->js('plugins/jvectormap/regions/jquery-jvectormap-world-mill-en', true)?>"></script>
<script src="<?=$this->js('qianyi-widgets')?>"></script>




